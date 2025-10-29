<?php

namespace App\Http\Components;

use App\Helpers\IngotHelper;
use App\Models\Application;
use App\Models\Country;
use App\Models\DocumentType;
use App\Models\ErrorLog;
use App\Models\MtAccount;
use App\Models\MtGroup;
use App\Models\MtGroupShared;
use App\Models\TradingPlatform;
use App\Models\User;
use App\Models\UserDocument;
use App\Rules\UniquePhone;
use App\Rules\UnsignedInteger;
use App\Traits\WithCustomFileUploads;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Component;
use App\Models\Cellxpert\Account as CellxpertAccount;

class TradingAccount extends Component
{
    use WithCustomFileUploads;

    public $first_name;

    public $last_name;

    public $email;

    public $post_code;

    public $phone;

    public $country;

    public $countries;

    public $taxApplied;

    public $taxCountries;

    public $iso_country_code = null;

    public $groups;

    public $show_user_docs = false;

    public $platforms = [];

    public $trading_platform;

    public $groupIds;

    public $group;

    public $confirm1;

    public $confirm2;

    public $parent_app_id;

    public $referral_value_id;

    public $app_type = 'individual';

    public $id_card_1;

    public $id_card_2;

    public $utility_bill;

    public $others;

    public $show_redirect_message = false;

    public $mt_account = [];

    public $referral_param;

    public $referral_value;

    public $referral_type;

    public $referral;

    public function rules()
    {
        $userPhone = $this->post_code . '-' . $this->phone;
        $userPhone = convert_to_e164_with_hyphen($this->phone, $this->post_code);

        $exists_user = User::query()->where('email', $this->email)->exists();

        return [
            'email' => 'required|max:191|email:rfc,spoof,filter',
            'first_name' => 'nullable|string|alpha_spaces|max:191|' . Rule::requiredIf(!$exists_user),
            'last_name' => 'nullable|string|alpha_spaces|max:191|' . Rule::requiredIf(!$exists_user),
            'country' => 'nullable|exists:countries,id,deleted_at,NULL|' . Rule::requiredIf(!$exists_user),
            'post_code' => 'nullable|string|max:5|' . Rule::requiredIf(!$exists_user),
            'phone' => [
                'nullable',
                'string',
                'between:8,11',
                new UnsignedInteger(),
                new UniquePhone($userPhone),
                Rule::requiredIf(!$exists_user),
            ],
            'confirm1' => 'required|accepted',
            'confirm2' => 'nullable|required_if:country,' . implode(',', (array) $this->taxCountries),
            'referral' => 'nullable|integer|exists:referrals,id,deleted_at,NULL',
            'referral_value' => 'nullable|string|max:191',
            'referral_value_id' => 'nullable|string|max:191',
            'group' => 'required|exists:mt_groups,id,deleted_at,NULL',
            'trading_platform' => 'required|exists:trading_platforms,id,deleted_at,NULL',
            'id_card_1' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:8192|' . Rule::requiredIf(!$exists_user),
            'id_card_2' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:8192|' . Rule::requiredIf(!$exists_user),
            'utility_bill' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:8192|' . Rule::requiredIf(!$exists_user),
            'others' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:8192',
        ];
    }

    public function mount()
    {
        $request = request();

        $this->referral_param = Route::current()->parameter('referral');

        $referral_data = IngotHelper::detectReferralSource($request->referral);

        if ($referral_data && array_key_exists('referral_value', $referral_data)) {
            $this->referral_value = $referral_data['referral_value'];
        }

        if ($referral_data && array_key_exists('referral_value_id', $referral_data)) {
            $this->referral_value_id = $referral_data['referral_value_id'];
        }

        if ($referral_data && array_key_exists('referral', $referral_data)) {
            $this->referral = $referral_data['referral'];
        }

        if ($referral_data && array_key_exists('referral_type', $referral_data)) {
            $this->referral_type = $referral_data['referral_type'];
        }

        if (is_array($referral_data) && in_array('group_ids', array_keys($referral_data))) {
            $this->groupIds = $referral_data['group_ids'];

            $this->platforms = TradingPlatform::query()->whereHas('mtGroups', function ($t) {
                $t->whereIn('id', $this->groupIds);
            })->pluck('name', 'id')->toArray();
        } elseif (is_array($referral_data) && in_array('app_id', array_keys($referral_data))) {
            $app_id = $referral_data['app_id'];

            $this->platforms = TradingPlatform::query()->whereHas('mtGroups', function ($g) use ($app_id) {
                $g->whereNotNull('mt_account_id')->where('account_type', 'real')
                    ->whereHas('mtAccount', function ($m) use ($app_id) {
                        $m->where('application_id', $app_id);
                    });
            })->pluck('name', 'id')->toArray();

            $this->groupIds = MtGroup::query()->whereNotNull('mt_account_id')->where('account_type', 'real')
                ->whereHas('mtAccount', function ($m) use ($app_id) {
                    $m->where('application_id', $app_id);
                })->pluck('id')->toArray();
        } elseif (is_array($referral_data) && in_array('mt_group_shared_id', array_keys($referral_data))) {
            $this->groupIds = MtGroupShared::query()->where('id', $referral_data['mt_group_shared_id'])->pluck('mt_group_id')->toArray();
            $groupIds = $this->groupIds;

            $this->platforms = TradingPlatform::query()->whereHas('mtGroups', function ($t) use ($groupIds) {
                $t->whereIn('id', $groupIds);
            })->pluck('name', 'id')->toArray();
        }

        // abort if there is no available platforms
        abort_if(!$this->platforms, 404);

        $this->taxCountries = Country::query()->whereIn('country_code', Country::$tax_countries)->pluck('id')->toArray();

        $this->countries = Country::getCountries()->pluck('name', 'id')->toArray();

        $location = geo_location();
        if ($location && isset($location->id)) {
            $countryId = $location->id;

            if (isset($this->countries[$countryId])) {
                $this->country = $countryId;
                $this->post_code = $location->calling_code ?? null;
                $this->iso_country_code = $location->country_code ?? null;
            }

            $this->taxApplied = in_array($countryId, $this->taxCountries ?? [], true);
        }
    }

    public function render()
    {
        return view('components.trading-account');
    }

    public function submit()
    {
        $validatedData = $this->validate();

        $mt_account = null;

        $user = User::query()->where('email', $this->email)->first();
        if (!$user) {
            // if application doesnt exist create application with mt account
            $user = Application::createUserApplication($validatedData, $this->app_type);

            $docs = [
                'id_card_1',
                'id_card_2',
                'utility_bill',
                'others',
            ];

            $doc_type_ids = DocumentType::whereIn('key', $docs)->pluck('id', 'key')->toArray();

            foreach ($docs as $doc) {
                if ($this->$doc) {
                    $path = $this->storeFile($this->$doc, 'storage/user-documents');
                    UserDocument::query()->create([
                        'user_id' => $user->id,
                        'document_type_id' => $doc_type_ids[$doc],
                        'type' => $doc,
                        'path' => $path,
                    ]);
                }
            }
        }

        // if application exists create mt account and connect it to app id
        $group_obj = MtGroup::query()->where('id', $this->group)
            ->withAggregate('tradingPlatform', 'name')
            ->withAggregate('mtAccount', 'login')
            ->first();

        if ($group_obj) {
            $mt_account = MtAccount::createUserMtAccount($user, $group_obj, restrict_agent_group:true);
            $mt_account = json_decode((string) $mt_account, true);

            if ($mt_account && $mt_account['status'] == 'success') {
                $mt_account_no = $mt_account['data']['login'];

                // add a new account
                $new_account = MtAccount::insertNewMtAccount($group_obj->account_type, [
                    'login' => $mt_account_no,
                    'application_id' => $user->application_id,
                    'mt_group_id' => $this->group,
                    'send_reports' => 1,
                ]);

                CellxpertAccount::createMtAccount($new_account);

                if ($mt_account['data']) {
                    Session::put('mt_account', $mt_account['data']);
                    $this->show_redirect_message = true;
                }
            } else {
                ErrorLog::query()->create([
                    'user_id' => $user->id ?? null,
                    'application_id' => $user->application_id ?? null,
                    'table_name' => 'mt_accounts',
                    'error' => $mt_account['message'] ?? 'MT wallet not created!',
                    'ip_address' => ip_address(),
                    'request' => json_encode(request()->all()),
                ]);

                session()->flash('status', trans('content.please_contact_your_account_manager') . '<br>' . $mt_account['message']);
            }
        }

        $this->clearTemp();

        return back();
    }

    public function updatedEmail()
    {
        $user_exists = User::query()->where('email', $this->email)->exists();
        if (!$user_exists) {
            $this->show_user_docs = true;
        } else {
            $this->show_user_docs = false;

            $this->reset(['first_name', 'last_name', 'post_code', 'phone', 'country', 'id_card_1', 'id_card_2', 'utility_bill', 'others']);
        }
    }

    public function updatedTradingPlatform($selectedPlatform)
    {
        $this->groups = MtGroup::query()
            ->where('trading_platform_id', $this->trading_platform)
            ->whereIn('id', $this->groupIds)
            ->pluck('display_name', 'id')->toArray();
    }
}
