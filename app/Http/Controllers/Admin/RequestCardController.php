<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\SuccessfullyRegisteredRequestCard;
use App\Models\AccountForm;
use App\Models\AppParentRelation;
use App\Models\Country;
use App\Models\Gender;
use App\Models\Order;
use App\Models\OrderType;
use App\Models\PaymentGatewayConfig;
use App\Models\User;
use App\Payments\GateToPay;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Rules\EnglishAlpha;
use App\Rules\ValidBirthdate;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class RequestCardController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function create()
    {
        abort_if(Order::query()->whereHas('orderType', function ($t) {
            $t->where('key', 'g2p_card_request');
        })->where([
            'user_id' => $this->user->id,
            'application_id' => $this->user->application_id,
        ])->whereIn('status', ['1'])->exists(), 403);

        $pending_order = Order::query()->whereHas('orderType', function ($t) {
            $t->where('key', 'g2p_card_request');
        })->where([
            'user_id' => $this->user->id,
            'application_id' => $this->user->application_id,
        ])->whereIn('status', ['0'])
            ->first();

        $user = User::query()
            ->where('id', $this->user->id)
            ->with([
                'userExtra',
                'application.affiliateWebsite:id,name'
            ])
            ->first();

        $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig(
            slug: 'gate-to-pay',
            affiliateName: $user->application->affiliateWebsite->name
        );

        abort_if(empty($paymentConfig) || !array_key_exists('BASE_CURRENCY', $paymentConfig), 403);

        $genders = Gender::getGenders();

        $nationalities = resolve(CountryRepositoryInterface::class)->getAllActiveCitizenships();

        $countries = resolve(CountryRepositoryInterface::class)->getAllActiveCountries();

        $transaction_request_card = AccountForm::getTranslatedContent(AccountForm::getData(new AccountForm(), [
            'where_in_arr' => [
                'key' => [
                    'terms-and-conditions-request-card',
                ]
            ],
            'where_json_contains' => ['countries' => ['all', $user->country_id]],
        ]), session('locale'))->pluck('file', 'name')->first();

        return view('templates.crm.members.request-card', compact(
            'genders',
            'nationalities',
            'countries',
            'user',
            'transaction_request_card',
            'pending_order',
        ));
    }

    public function store(Request $request)
    {
        $country_code = Country::query()->where('nationality_code', $request->nationality)->value('country_code');

        $this->validate(request(), [
            'gender' => 'required|exists:genders,id,deleted_at,NULL',
            'first_name' => ['required', 'string', 'max:191', new EnglishAlpha()],
            'middle_name' => ['required', 'string', 'max:191', new EnglishAlpha()],
            'last_name' => ['required', 'string', 'max:191', new EnglishAlpha()],
            'first_name_on_card' => ['required', 'string', 'max:191', new EnglishAlpha()],
            'last_name_on_card' => ['required', 'string', 'max:191', new EnglishAlpha()],
            'birthdate' => ['required', 'date', 'date_format:Y-m-d', new ValidBirthdate()],
            'id_number' => [
                'required',
                'max:20',
                Rule::when(
                    $country_code === 'JO',
                    ['regex:/^\d{10}$/'],
                    ['regex:/^[A-Z0-9]{6,20}$/i']
                ),
            ],
            'nationality' => 'required|string|exists:countries,nationality_code,deleted_at,NULL',
            'email' => 'required|string|max:191|email:rfc,spoof,filter',
            'phone_number' => ['required', 'numeric', 'regex:/^[1-9][0-9]*$/'],
            'post_code' => [
                'required',
                'string',
                'regex:/^\+?[0-9]{1,5}$/',
            ],
            'confirmation' => 'required|accepted',
            'country' => 'required|string|exists:countries,name,deleted_at,NULL',
            'city' => 'required|string|max:191',
            'area' => 'required|string|max:191',
            'street' => 'nullable|string|max:191|' . Rule::requiredIf($country_code != 'JO'),
            'building' => 'nullable|string|max:191|' . Rule::requiredIf($country_code != 'JO'),
        ]);

        $requestAlreadyExists = Order::query()
            ->whereRelation('orderType', 'key', 'g2p_card_request')
            ->where([
                'user_id' => $this->user->id,
                'application_id' => $this->user->application_id
            ])
            ->whereIn('status', ['1', '0'])
            ->exists();

        $paymentSlug = 'gate-to-pay';
        $user = $this->user;
        $data = $request->all();

        if ($requestAlreadyExists) {
            return redirect()->back()->with('status', __('content.you_already_have_an_ingot_card_request'));
        }

        $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig(
            slug: $paymentSlug,
            affiliateName: $user->application?->affiliateWebsite?->name
        );

        if (empty($paymentConfig) || !array_key_exists('BASE_CURRENCY', $paymentConfig)) {
            $request->session()->flash('fail', __('content.something_went_wrong'));

            return redirect()->route('deposit-fund', ['payment_gateway_name' => 'gate-to-pay']);
        }

        $gateToPay = new GateToPay();
        $gateToPay->setAppId($paymentConfig['APP_ID']);
        $gateToPay->setBaseUrl($paymentConfig['BASE_URL']);
        $gateToPay->setCustomerId($user->application_id);
        $gateToPay->setPublicKey($paymentConfig['PUBLIC_KEY']);
        $response = $gateToPay->createUserProfile($data, $country_code);

        if (!$response['success']) {
            $request->session()->flash('fail', __('content.something_went_wrong'));

            return redirect()->route('deposit-fund', ['payment_gateway_name' => 'gate-to-pay']);
        }

        $order = Order::query()->updateOrCreate([
            'order_type_id' => OrderType::query()->where('key', 'g2p_card_request')->value('id'),
            'user_id' => $user->id,
            'application_id' => $user->application_id,
            'status' => Order::STATUS_APPROVED,
        ], [
            'role_id' => auth()->user()->role_id,
            'extra_data' => $response['data'],
            'executed_by' => $user->id,
            'ip_address' => ip_address(),
            'comment' => $response['message'] ?? null,
        ]);

        if ($order->wasRecentlyCreated) {
            try {
                $accountManager = AppParentRelation::getDepartmentManagerEmails($user->application_id);

                $supportEmail = site_config('site_support_email');

                $bccRecipients = array_filter([
                    $supportEmail,
                    $accountManager,
                ]);

                $userLocale = $user->language->abbreviation ?? 'en';

                $mail = Mail::to($user->email)
                    ->locale($userLocale)
                    ->when(!blank($bccRecipients), fn ($mail, $bccRecipients) => $mail->bcc($bccRecipients))
                    ->send(new SuccessfullyRegisteredRequestCard($user, $userLocale));
            } catch (Exception $e) {
                report_error(['table_name' => 'orders'], $e);
            }
        }

        $request->session()->flash('success', __('content.request_placed_successfully'));

        return redirect()->route('deposit-fund', ['payment_gateway_name' => 'gate-to-pay']);
    }
}
