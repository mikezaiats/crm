<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\CheckList;
use App\Models\Country;
use App\Models\PaymentGateway;
use App\Models\RegulationEntity;
use App\Models\TransactionCheckList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CheckListController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index()
    {
        $checkLists = CheckList::query()->latest('id')->paginate();

        $countries = Country::query()->pluck('name', 'id')->toArray();

        $entities = RegulationEntity::query()->pluck('name', 'id')->toArray();

        $paymentGateways = PaymentGateway::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.check_list.index', compact('checkLists', 'countries', 'entities', 'paymentGateways'));
    }

    public function create()
    {
        $countries = Country::query()->pluck('name', 'id')->toArray();

        $entities = RegulationEntity::query()->pluck('name', 'id')->toArray();

        $paymentGateways = PaymentGateway::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.check_list.create', compact('countries', 'entities', 'paymentGateways'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'entities' => 'required|array',
            'entities.*' => 'required|numeric|exists:regulation_entities,id,deleted_at,NULL',
            'country_ids' => 'required|array',
            'country_ids.*' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'payment_ids' => 'required|array',
            'payment_ids.*' => 'required|numeric|exists:payment_gateways,id,deleted_at,NULL',
            'requirement' => 'required|boolean',
        ]);

        CheckList::query()->create([
            'mandatory' => $request->requirement,
            'payment_gateways' => $request->payment_ids,
            'entities' => $request->entities,
            'countries' => $request->country_ids,
            'name' => $request->name,
        ]);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('check-list.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-check_list')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $checkList = CheckList::findOrFail($id);

        $countries = Country::query()->pluck('name', 'id')->toArray();

        $entities = RegulationEntity::query()->pluck('name', 'id')->toArray();

        $paymentGateways = PaymentGateway::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.check_list.edit', compact(
            'checkList',
            'countries',
            'entities',
            'paymentGateways'
        ));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'entities' => 'required|array',
            'entities.*' => 'required|numeric|exists:regulation_entities,id,deleted_at,NULL',
            'country_ids' => 'required|array',
            'country_ids.*' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'payment_ids' => 'required|array',
            'payment_ids.*' => 'required|numeric|exists:payment_gateways,id,deleted_at,NULL',
            'requirement' => 'required|boolean',
        ]);

        $checkList = CheckList::findOrFail($id);
        $checkList->name = $request->name;
        $checkList->mandatory = $request->requirement;
        $checkList->payment_gateways = $request->payment_ids;
        $checkList->entities = $request->entities;
        $checkList->countries = $request->country_ids;
        $checkList->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('check-list.index');
    }

    public function destroy($id)
    {
        $checkList = CheckList::findOrFail($id);
        $checkList->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function checkItem(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'checklist_id' => 'required|numeric|exists:check_lists,id,deleted_at,NULL',
            'transaction_id' => 'required|numeric|exists:transactions,id,deleted_at,NULL,status,0',
            'attachment' => 'nullable|file|mimes:jpeg,png,jpg,pdf',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'invalid data found when processing input',
                'data' => $validator->messages(),
            ], 422);
        }

        $checkList = CheckList::findOrFail($request->checklist_id);

        $transaction = Transaction::findOrFail($request->transaction_id);

        $checkItem = TransactionCheckList::query()
            ->where('transaction_id', $transaction->id)
            ->where('check_list_id', $checkList->id)->first();

        if ($checkItem) {
            return response()->json(['success' => true], 200);
        } else {
            $transCheck = TransactionCheckList::query()->create([
                'transaction_id' => $transaction->id,
                'check_list_id' => $checkList->id,
                'status' => 1,
                'employee_id' => $this->user->id,
            ]);
            if ($request->hasFile('attachment')) {
                $attachment = $request->file('attachment');
                $file_name = file_upload('/storage/check-list/', $attachment);
                $transCheck->attachment = $file_name;
                $transCheck->save();
            }
            if ($request->comment) {
                $transCheck->comment = $request->comment;
                $transCheck->save();
            }

            return response()->json([
                'success' => true,
                'data' => $transCheck->loadMissing('user'),
            ], 202);
        }
    }
}
