<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\ErrorLog;
use App\Models\TaxInvoice;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\TaxationService;
use App\Jobs\ProcessDataExportJob;
use App\Http\Controllers\Controller;
use App\Enums\TaxInvoiceStatusesEnum;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TaxInvoiceController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = false)
    {
        $invoices = TaxInvoice::query();

        if ($referenceNumber = $request->get('reference_number')) {
            $invoices->where('reference_number', $referenceNumber);
        }

        if ($request->has('status')) {
            $invoices->where('status', $request->get('status'));
        }

        if ($issueDate = $request->get('issue_date')) {
            $invoices->where('issue_date', $issueDate);
        }

        if ($request->boolean('is_return')) {
            $invoices->whereNotNull('origin_invoice_id');
        }

        $invoices = $invoices
            ->with('originInvoice')
            ->latest('issue_date');

        if ($export) {
            return $invoices;
        }

        $invoices = $invoices->paginate();

        $statuses = TaxInvoiceStatusesEnum::toSelectArray();

        return view(
            'templates.crm.admin.tax-invoices.index',
            compact('invoices', 'request', 'statuses')
        );
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('view-tax_invoices')) {
            $readonly = 'disabled';
        }

        $invoice = TaxInvoice::query()
            ->with([
                'returnInvoices' => fn ($query) => $query->latest(),
                'originInvoice',
            ])
            ->findOrFail($id);

        $allowedQuantity = $invoice->quantity - $invoice->returnInvoices->sum('quantity');

        return view(
            'templates.crm.admin.tax-invoices.show',
            compact('invoice', 'readonly', 'allowedQuantity')
        );
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'tax_invoices',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Tax Invoices',
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Exception $e) {
            session()->flash('info', __('content.request_failed'));

            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'export',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return redirect()->back();
    }

    public function return(Request $request, $id)
    {
        $originInvoice = TaxInvoice::query()->findOrFail($id);

        $returnInvoices = $originInvoice->returnInvoices()
            ->where('status', TaxInvoiceStatusesEnum::Submitted->value)
            ->get();

        if ($originInvoice->quantity == $returnInvoices->sum('quantity')) {
            return response()->json([
                'success' => false,
                'message' => __('content.all_quantity_returned'),
                'errors' => [],
            ], 400);
        }

        $maxQuantity = $originInvoice->quantity - $returnInvoices->sum('quantity');
        $maxAmount = $originInvoice->amount - $returnInvoices->sum('amount');

        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0|max:'.$maxAmount,
            'quantity' => 'required|numeric|max:'.$maxQuantity,
            'description' => 'required|string|max:128',
            'return_reason' => 'required|string|max:128',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->messages(),
            ], 400);
        }

        DB::beginTransaction();

        $returnInvoice = $originInvoice->returnInvoices()->create([
            'title' => 'Tax Invoice for #'.$originInvoice->issue_date->format('Y-m-d'),
            'currency' => $originInvoice->currency,
            'issue_date' => $originInvoice->issue_date,
            'amount' => $request->amount,
            'quantity' => $request->quantity,
            'description' => $request->description,
            'return_reason' => $request->return_reason,
        ]);

        $serviceResponse = resolve(TaxationService::class)->sendInvoice($returnInvoice);

        if ($serviceResponse['status'] != 'success') {
            $err_msg = null;
            if (array_key_exists('message', $serviceResponse)) {
                $err_msg = $serviceResponse['message'];

                preg_match('/{.*}/', $err_msg, $matches);

                if (!empty($matches)) {
                    $jsonString = $matches[0];
                    $decoded = json_decode($jsonString, true);
                    if (isset($decoded['errorsKeyMessage'][0]['message'])) {
                        $err_msg = $decoded['errorsKeyMessage'][0]['message'] ?? null;
                    }
                }
            }

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $err_msg ?? __('content.invoice_not_submitted'),
                'errors' => [],
            ], 400);
        }

        $returnInvoice->status = TaxInvoiceStatusesEnum::Submitted->value;
        $returnInvoice->qr_code = $serviceResponse['qr_code'];
        $returnInvoice->save();

        DB::commit();

        return response()->json([
            'success' => true,
        ], 200);
    }

    public function download($id)
    {
        $invoice = TaxInvoice::query()->findOrFail($id);

        $pdf = Pdf::loadView('templates.crm.admin.tax-invoices.pdf', compact('invoice'));

        return $pdf->download('invoice-'.$invoice->reference_number.'.pdf');
    }

    public function resubmit($id)
    {
        $invoice = TaxInvoice::query()->findOrFail($id);

        if ($invoice->status == TaxInvoiceStatusesEnum::Submitted) {
            session()->flash('fail', __('content.invoice_already_submitted'));

            return;
        }

        $serviceResponse = resolve(TaxationService::class)->sendInvoice($invoice);

        if ($serviceResponse['status'] != 'success') {
            session()->flash('fail', __('content.invoice_not_submitted'));

            return;
        }

        $invoice->update([
            'status' => TaxInvoiceStatusesEnum::Submitted->value,
            'qr_code' => $serviceResponse['qr_code'],
        ]);

        session()->flash('success', __('content.invoice_submitted'));
    }
}
