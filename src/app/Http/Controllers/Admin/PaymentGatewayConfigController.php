<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\AffiliateWebsite;
use App\Models\ErrorLog;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayConfig;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentGatewayConfigController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $payment_gateway_configs = PaymentGatewayConfig::query();

        if ($request->has('website')) {
            $payment_gateway_configs->affiliateWebsiteId($request->get('website'));
        }

        if ($request->has('key')) {
            $payment_gateway_configs->configKey($request->get('key'));
        }

        if ($request->has('value')) {
            $payment_gateway_configs->configValue($request->get('value'));
        }

        if ($request->has('payment_gateway_id')) {
            $payment_gateway_configs->paymentGatewayId($request->get('payment_gateway_id'));
        }

        $websites = AffiliateWebsite::query()->pluck('name', 'id');

        $paymentGateways = PaymentGateway::query()->pluck('name', 'id')->toArray();

        $payment_gateway_configs = $payment_gateway_configs->with(['affiliateWebsite:id,name', 'paymentGateway:id,name'])->latest('id');

        if ($export) {
            return $payment_gateway_configs;
        }

        $payment_gateway_configs = $payment_gateway_configs->paginate();

        return view('templates.crm.admin.payment_gateway_config.index', compact('payment_gateway_configs', 'request', 'websites', 'paymentGateways'));
    }

    public function create(Request $request)
    {
        $affiliate_websites = AffiliateWebsite::all();

        $gateway_id_selected = $request->get('payment_gateway_id');

        $paymentGateways = PaymentGateway::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.payment_gateway_config.create', compact('affiliate_websites', 'paymentGateways', 'gateway_id_selected', 'request'));
    }

    public function store(Request $request)
    {
        $key = $request->key;
        $affiliate_website_id = $request->affiliate_website_id;
        $payment_gateway_id = $request->payment_gateway_id;

        $payment_gateway_config = $this->validate(request(), [
            'affiliate_website_id' => 'required|exists:affiliate_websites,id,deleted_at,NULL',
            'payment_gateway_id' => 'required|exists:payment_gateways,id,deleted_at,NULL',
            'value' => 'required|string|max:5000',
            'key' => [
                'required',
                'string',
                'max:191',
                'alpha_dash',
                Rule::unique('payment_gateway_configs')->where(function ($q) use ($key, $affiliate_website_id, $payment_gateway_id) {
                    return $q
                        ->where('key', $key)
                        ->where('affiliate_website_id', $affiliate_website_id)
                        ->where('payment_gateway_id', $payment_gateway_id)
                        ->whereNull('deleted_at');
                }),
            ],
        ]);

        $payment_gateway_config['key'] = strtoupper(str_replace([' ', '-'], '_', $request->get('key')));
        PaymentGatewayConfig::query()->create($payment_gateway_config);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('payment-gateway-config.index');
    }

    public function show($id)
    {
        $readonly = null;

        if (!$this->user->can('edit-payment_gateway_config')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $payment_gateway_config = PaymentGatewayConfig::findOrFail($id);

        $paymentGateways = PaymentGateway::query()->pluck('name', 'id')->toArray();
        $affiliate_websites = AffiliateWebsite::all();

        return view('templates.crm.admin.payment_gateway_config.edit', compact('payment_gateway_config', 'paymentGateways', 'affiliate_websites', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $payment_gateway_config = PaymentGatewayConfig::findOrFail($id);

        $key = $request->key;
        $affiliate_website_id = $request->affiliate_website_id;
        $payment_gateway_id = $request->payment_gateway_id;

        $this->validate(request(), [
            'affiliate_website_id' => 'required|exists:affiliate_websites,id,deleted_at,NULL',
            'payment_gateway_id' => 'required|exists:payment_gateways,id,deleted_at,NULL',
            'value' => 'required|string|max:5000',
            'key' => [
                'required',
                'string',
                'max:191',
                'alpha_dash',
                Rule::unique('payment_gateway_configs')->where(function ($q) use ($key, $affiliate_website_id, $payment_gateway_id, $id) {
                    return $q
                        ->where('key', $key)
                        ->where('affiliate_website_id', $affiliate_website_id)
                        ->where('payment_gateway_id', $payment_gateway_id)
                        ->where('id', '!=', $id)
                        ->whereNull('deleted_at');
                }),
            ],
        ]);

        $payment_gateway_config->payment_gateway_id = $request->get('payment_gateway_id');
        $payment_gateway_config->affiliate_website_id = $request->get('affiliate_website_id');
        $payment_gateway_config->key = str_replace([' ', '-'], '_', $request->get('key'));
        $payment_gateway_config->value = $request->get('value');
        $payment_gateway_config->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('payment-gateway-config.index');
    }

    public function destroy(Request $request, $id)
    {
        $payment_gateway_config = PaymentGatewayConfig::findOrFail($id);
        $payment_gateway_config->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'payment_gateway_configs',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Payment Method Config',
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
}
