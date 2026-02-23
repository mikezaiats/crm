<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Events\User\UserEmailVerified;
use App\Events\User\UserOTPSent;
use App\Events\User\UserPhoneVerified;
use App\Models\UserPhone;
use Exception;
use Throwable;
use App\Models\Role;
use App\Models\User;
use App\Models\Order;
use App\Models\AppType;
use App\Models\MtGroup;
use App\Models\AppWallet;
use App\Models\MtAccount;
use App\Models\OrderType;
use App\Helpers\MailHelper;
use App\Models\Application;
use App\Models\Transaction;
use App\Services\OtpService;
use Illuminate\Http\Request;
use App\Mail\MTPasswordReset;
use App\Rules\StrongPassword;
use App\Models\PaymentGateway;
use App\Rules\UnsignedInteger;
use App\MetaTrader\MetaTrader4;
use App\MetaTrader\MetaTrader5;
use App\Services\TwilioService;
use Illuminate\Validation\Rule;
use App\Models\UserVerification;
use App\Models\AppAvailableOffer;
use Illuminate\Http\JsonResponse;
use App\Libraries\Manaf\Customers;
use App\Mail\VerificationCodeMail;
use App\Helpers\ExchangeRateHelper;
use App\Mail\MembersChangeLeverage;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\MembersStoreDemoAccount;
use App\Mail\MembersStoreRealAccount;
use App\Mail\NotifyOpenMtAccountIssue;
use App\Mail\ChangePasswordNotifyClient;
use Illuminate\Support\Facades\Validator;
use App\Enums\MtGroupAllowLeverageOptions;
use App\Mail\ApproveUpdateAccountLeverage;
use App\Helpers\PlatformConfigurationsHelper;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Cellxpert\Account as CellxpertAccount;

class AccountController extends Controller
{
    // get profile information for the authenticated user's application
    public function getProfileInformation(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'succeeded' => false,
                'message' => 'User not found.',
                'errors' => [],
            ], Response::HTTP_NOT_FOUND);
        }

        $accountManager = $user?->getAccountManager();

        $accountManagerPhone = UserPhone::query()
            ->where('user_id', $accountManager?->id)
            ->where('regulation_entity_id', $user->application?->affiliateWebsite?->regulation_entity_id)
            ->pluck('phone')
            ->first();

        if (!$accountManagerPhone) {
            $accountManagerPhone = UserPhone::query()
                ->where('user_id', $accountManager?->id)
                ->where('default', 1)
                ->pluck('phone')
                ->first();
        }

        if (!$accountManagerPhone) {
            $accountManagerPhone = $accountManager?->phone;
        }

        $profileInformation = [
            'firstName' => $user->first_name,
            'lastName' => $user->last_name,
            'email' => $user->email,
            'genderId' => $user->gender?->id,
            'genderName' => $user->gender?->name,
            'birthdate' => $user->birthdate,
            'phone' => $user->phone,
            'address' => $user->address,
            'city' => $user->city,
            'country' => $user->country?->name,
            'countryId' => $user->country?->id,
            'citizenship' => $user->userCitizenship?->name,
            'citizenshipId' => $user->userCitizenship?->id,
            'entity' => $user->application->affiliateWebsite?->regulationEntity?->name,
            'entityId' => $user->application->affiliateWebsite?->regulationEntity?->id,
            'language' => $user->language?->name,
            'languageCode' => $user->language?->abbreviation,
            'accountManager' => [
                'name' => $accountManager?->full_name,
                'email' => $accountManager?->email,
                'phone' => $accountManagerPhone,
            ],
        ];

        return response()->json([
            'data' => $profileInformation,
            'succeeded' => true,
            'message' => 'Profile Information retrieved successfully.',
            'errors' => [],
        ], Response::HTTP_OK);
    }

    // update profile information for the authenticated user's application
    public function changeProfileInformation(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'succeeded' => false,
                'message' => 'User not found.',
                'errors' => [],
            ], Response::HTTP_NOT_FOUND);
        }

        $rules = [
            'firstName' => ['required', 'string', 'alpha_spaces', 'max:50'],
            'lastName' => ['required', 'string', 'alpha_spaces', 'max:50'],
            'email' => ['required', 'email', "unique:users,email,{$user->id},id,deleted_at,NULL"],
            'phone' => ['required', 'string', "unique:users,phone,{$user->id},id,deleted_at,NULL", new UnsignedInteger()],
            'city' => ['required', 'string', 'max:191'],
            'address' => ['required', 'string', 'max:191'],
            'countryId' => ['required', 'integer', 'exists:countries,id,deleted_at,NULL'],
            'citizenshipId' => ['required', 'integer', 'exists:countries,id,deleted_at,NULL'],
            'genderId' => ['required', 'integer', 'exists:genders,id,deleted_at,NULL'],
            'birthdate' => ['required', 'date', 'date_format:Y-m-d', 'before:-18 years'],
        ];

        $messages = [
            'firstName.required' => 'First name is required.',
            'firstName.alpha_spaces' => 'First name may only contain letters and spaces.',
            'lastName.required' => 'Last name is required.',
            'lastName.alpha_spaces' => 'Last name may only contain letters and spaces.',
            'email.required' => 'Email address is required.',
            'phone.required' => 'Phone number is required.',
            'phone.between' => 'Phone number must be between 8 and 11 characters.',
            'city.required' => 'City is required.',
            'address.required' => 'Address is required.',
            'countryId.required' => 'Country ID is required.',
            'citizenshipId.required' => 'Citizenship ID is required.',
            'genderId.required' => 'Gender ID is required.',
            'birthdate.required' => 'Birthdate is required.',
            'birthdate.date' => 'Birthdate must be a valid date and at least 18 years ago.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()->all(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $validatedData = $validator->validated();

            $user->update([
                'first_name' => $validatedData['firstName'],
                'last_name' => $validatedData['lastName'],
                'email' => $validatedData['email'],
                'phone' => $validatedData['phone'],
                'city' => $validatedData['city'],
                'address' => $validatedData['address'],
                'country_id' => $validatedData['countryId'],
                'citizenship_id' => $validatedData['citizenshipId'],
                'gender_id' => $validatedData['genderId'],
                'birthdate' => $validatedData['birthdate'],
            ]);

            return response()->json([
                'data' => [],
                'succeeded' => true,
                'message' => 'Profile information updated successfully.',
                'errors' => [],
            ], Response::HTTP_OK);
        } catch (Exception $e) {
            report_error(['table_name' => 'mobile_update_profile'], $e);

            return response()->json([
                'succeeded' => false,
                'message' => 'An error occurred while updating the profile information.',
                'errors' => [$e->getMessage()],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // get the profile completion our of 100 for the authenticated user's application
    public function getKycStatus(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'succeeded' => false,
                'message' => 'User not found.',
                'errors' => [],
            ], Response::HTTP_NOT_FOUND);
        }

        $appStrength = Application::getApplicationStrength($user);

        if (!is_array($appStrength) || !array_key_exists('strength_value', $appStrength)) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Failed to retrieve KYC status.',
                'errors' => [
                    'Cannot retrieve KYC status right now.',
                ],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        $progress = $appStrength['strength_value'];

        return response()->json([
            'data' => [
                'progress' => $progress,
            ],
            'succeeded' => true,
            'message' => 'KYC status retrieved successfully.',
            'errors' => [],
        ], Response::HTTP_OK);
    }

    // get the list of MetaTrader accounts for the authenticated user's application
    public function getMetaTraderAccounts(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'succeeded' => false,
                'message' => 'User not found.',
                'errors' => [],
            ], Response::HTTP_NOT_FOUND);
        }

        $metaTraderAccounts = MtAccount::query()
            ->whereHas('mtGroup', function ($q) {
                $q->whereNotIn('account_type', MtGroup::WALLET_ACCOUNT_TYPES);
                $q->whereHas('tradingPlatform', function ($q) {
                    $q->where('name', '!=', 'mt4');
                });
            })
            ->activeAccount()
            ->where('application_id', $user->application_id)
            ->when($request->has('accountType'), function ($q) use ($request) {
                $q->whereHas('mtGroup', function ($q) use ($request) {
                    $q->where('account_type', $request->get('accountType'));
                });
            })
            ->when($request->has('login'), function ($q) use ($request) {
                $q->where('login', $request->get('login'));
            })
            ->with([
                'mtGroup.tradingServer.tradingPlatform',
                'mtGroup.tradingPlatform:id,name',
                'metaTraderRealAccount',
                'metaTraderDemoAccount',
            ])
        ->get()->map(function ($account) {
            $platform = $account->mtGroup->tradingPlatform->name;
            $accountType = $account->mtGroup->account_type;

            $accountDetails = in_array($accountType, MtGroup::LIVE_ACCOUNT_TYPES) ? $account->metaTraderRealAccount : $account->metaTraderDemoAccount;

            if ($accountDetails) {
                $can_change_leverage =
                    !in_array($account->mtGroup->account_type, $account->mtGroup::NON_LEVERAGE_ACCOUNT_TYPES) &&
                    $accountDetails->leverage && $account->mtGroup->allow_change_leverage;

                if (strtoupper($platform) == 'MT5') {
                    $can_change_leverage = $can_change_leverage && $accountDetails->margin == 0;
                } else {
                    $can_change_leverage = $can_change_leverage && $accountDetails->equity != 0;
                }
            }

            return [
                'metatraderId' => $account->id,
                'login' => $account->login,
                'tradingPlatform' => strtoupper(optional($account->mtGroup->tradingPlatform)->name),
                'tradeServerName' => optional($account->mtGroup->tradingServer?->tradingPlatform)->name,
                'tradeServerId' => optional($account->mtGroup->tradingServer)->id,
                'isActive' => !$account->hidden && !$account->disabled_at,
                'accountType' => $accountType,
                'mtGroup' => $account->mtGroup->name,
                'mtGroupId' => $account->mtGroup->id,
                'label' => $account->label,
                'equity' => $accountDetails?->equity ?? 0,
                'leverage' => $accountDetails?->leverage ?? 0,
                'balance' => $accountDetails?->balance ?? 0,
                'lastMtAccess' => $accountDetails?->last_mt_access ?? null,
                'canChangeLeverage' => $can_change_leverage ?? false,
                'canDeposit' => $accountType == 'real',
                'canTransferFunds' => $accountType == 'real',
            ];
        });

        return response()->json([
            'data' => $metaTraderAccounts,
            'succeeded' => true,
            'message' => 'MetaTrader accounts retrieved successfully.',
            'errors' => [],
        ], Response::HTTP_OK);
    }

    // retrieve the status of the ingot card process
    public function ingotCardStatus(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'succeeded' => false,
                'message' => 'User account not found.',
                'errors' => [],
            ], Response::HTTP_NOT_FOUND);
        }

        $entity = $user->application->affiliate_website_id;
        $country = $user->country_id;

        $lookupMessages = PaymentGateway::INGOT_CARD_STATUS;

        // Check eligibility based on payment method availability
        $isGatewayAvailable = PaymentGateway::query()
            ->where('slug', 'gate-to-pay')
            ->country($country)
            ->website($entity)
            ->exists();

        if (!$isGatewayAvailable) {
            return response()->json([
                'data' => [
                    'status' => -1,
                ],
                'succeeded' => true,
                'message' => $lookupMessages[-1],
                'errors' => [],
            ], Response::HTTP_OK);
        }

        // Check if the user's application is approved
        if ($user->application->approved !== Application::APPROVED) {
            return response()->json([
                'data' => [
                    'status' => -2,
                ],
                'succeeded' => true,
                'message' => $lookupMessages[-2],
                'errors' => [],
            ], Response::HTTP_OK);
        }

        // Check if a card request exists
        $order = Order::query()
            ->whereHas('orderType', fn ($query) => $query->where('key', 'g2p_card_request'))
            ->where('user_id', $user->id)
            ->first();

        $status = $order ? ($order->status == '0' ? 1 : 2) : 0;

        return response()->json([
            'data' => [
                'status' => $status,
            ],
            'succeeded' => true,
            'message' => $lookupMessages[$status],
            'errors' => [],
        ], Response::HTTP_OK);
    }

    public function getBalance(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'succeeded' => false,
                'message' => 'User not found.',
                'errors' => [],
            ], Response::HTTP_NOT_FOUND);
        }

        try {
            $walletCurrency = null;
            $walletBalance = 0.0;
            $metatraderBalance = 0.0;

            if ($user->can('access-app-wallet')) {
                $app_wallet = AppWallet::query()
                    ->where('application_id', $user->application_id)
                    ->withAggregate('currency', 'code')
                    ->first();

                if ($app_wallet) {
                    $walletBalance = (float) $app_wallet->balance;
                    $walletCurrency = $app_wallet->currency_code;
                }
            } elseif (Application::query()->with('appMtWallet')->where('id', $user->application)->whereHas('appMtWallet')) {
                $mt_wallet = MtAccount::query()
                    ->activeAccount()
                    ->where('application_id', $user->application_id)
                    ->whereHas('mtGroup', function ($g) {
                        $g->where('account_type', 'wallet');
                    })
                    ->with(['mtGroup.currency:id,code'])
                    ->first();

                if ($mt_wallet) {
                    $mt_wallet_balance = null;

                    try {
                        $mt5 = new MetaTrader5();
                        $mt_account_information = $mt5->getAccountInformation($mt_wallet->login, $mt_wallet?->mtGroup);
                        $result = json_decode((string) $mt_account_information, true);
                        if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                            $mt_wallet_balance = $result['data']['Balance'];
                        }

                        if ($mt_account_information) {
                            $walletBalance = (float) $mt_wallet_balance ?? 0;
                            $walletCurrency = $mt_wallet->mtGroup?->currency?->code;
                        }
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'mobile_get_wallet_balance'], $e);
                    }
                }
            }

            $totalBalance = 0;
            if ($walletBalance && $walletCurrency) {
                $metatraderBalance = 0;

                $mt_accounts = MtAccount::query()
                    ->activeAccount()
                    ->where('application_id', $user->application_id)
                    ->whereHas('mtGroup', function ($query) {
                        $query->where('account_type', '!=', 'demo')
                            ->where('account_type', '!=', 'wallet');
                    })
                    ->with([
                        'mtGroup.currency:id,code',
                        'mtGroup.tradingPlatform:id,name',
                    ])
                    ->get();

                if ($mt_accounts->count()) {
                    foreach ($mt_accounts as $account) {
                        $trading_platform = $account->mtGroup->tradingPlatform->name;
                        $account_currency = $account->mtGroup->currency->code;

                        if ($trading_platform == 'mt4') {
                            $mt4 = new MetaTrader4();
                            $info = $mt4->getAccountInformation($account->login, $account->mtGroup);
                        } elseif ($trading_platform == 'mt5') {
                            $mt5 = new MetaTrader5();
                            $info = $mt5->getAccountInformation($account->login, $account->mtGroup);
                        }

                        $result = json_decode((string) $info, true);
                        if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                            $account_balance = $result['data'][$trading_platform == 'mt5' ? 'Balance' : 'balance'] ?? 0;

                            if ($account_balance && $account_currency) {
                                $exchange_details = ExchangeRateHelper::getExchangeRate([
                                    'transfer_amount' => $account_balance,
                                    'from_currency' => $account_currency,
                                    'to_currency' => $walletCurrency,
                                ]);

                                if ($exchange_details['status'] == 'success') {
                                    $metatraderBalance += $exchange_details['data']['net_amount'];
                                }
                            }
                        }
                    }
                }

                $totalBalance = (float) ($metatraderBalance + ($walletBalance ?? 0));
            }

            return response()->json([
                'data' => compact('walletCurrency', 'walletBalance', 'metatraderBalance', 'totalBalance'),
                'succeeded' => true,
                'message' => 'Balance retrieved successfully.',
                'errors' => [],
            ], Response::HTTP_OK);
        } catch (Throwable $e) {
            report_error(['table_name' => 'mobile_get_kyc_status'], $e);

            return response()->json([
                'succeeded' => false,
                'message' => 'An error occurred while retrieving KYC status.',
                'errors' => [$e->getMessage()],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function createDemoAccount(Request $request): JsonResponse
    {
        $rules = [
            'platformId' => 'required|exists:trading_platforms,id,deleted_at,NULL',
            'mtGroupId' => 'required|exists:mt_groups,id,deleted_at,NULL',
            'balance' => 'required|numeric|min:0',
            'password' => 'required|string|min:8',
            'isConfirmationReport' => 'nullable|boolean',
        ];

        $messages = [
            'platformId.required' => 'The platformId is required.',
            'platformId.exists' => 'The selected platformId is invalid or has been deleted.',
            'mtGroupId.required' => 'The mtGroupId is required.',
            'mtGroupId.exists' => 'The selected mtGroupId is invalid or has been deleted.',
            'balance.required' => 'The balance field is required.',
            'balance.numeric' => 'The balance must be a valid number.',
            'balance.min' => 'The balance must be at least 0.',
            'password.required' => 'The password is required.',
            'password.string' => 'The password must be a valid string.',
            'password.min' => 'The password must be at least 8 characters.',
            'isConfirmationReport.boolean' => 'The isConfirmationReport must be a boolean value (true or false).',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()->all(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        // Extract validated data
        $validatedData = $validator->validated();

        $account_type = 'demo';

        $user = $request->user();

        if (!$user) {
            return response()->json([
                'succeeded' => false,
                'message' => 'User not found.',
                'errors' => [],
            ], Response::HTTP_NOT_FOUND);
        }

        // get group id
        $groupDetails = MtGroup::query()
            ->where('id', $validatedData['mtGroupId'])
            ->where('trading_platform_id', $validatedData['platformId'])
            ->where('account_type', $account_type)
            ->with(['tradingPlatform', 'affiliateWebsite', 'tradingServer.configs'])
            ->first();

        if (!$groupDetails) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Invalid MT Group',
                'errors' => $validator->errors()->all(),
            ], Response::HTTP_BAD_REQUEST);
        }

        $leverage = $groupDetails->default_leverage;

        $inv_password = random_password();
        $phone_password = random_password();

        $platform_name = $groupDetails->tradingPlatform->name;
        switch (strtoupper($platform_name)) {
            case 'MT4':
                $meta_trader = new MetaTrader4();

                break;
            case 'MT5':
                $meta_trader = new MetaTrader5();

                break;
        }

        $demo_acc = $meta_trader->createDemoAccount([
            'application_id' => $user->application_id,
            'name' => $user->getEnglishUserName(),
            'phone' => $user->getUserPhone(),
            'address' => $user->getUserAddress() ?? '',
            'city' => $user->getUserCity() ?? '',
            'country' => $user->getUserCountry(),
            'email' => $user->email,
            'agent' => '',
            'group' => $groupDetails->name,
            'metatrader_password' => $validatedData['password'],
            'phone_password' => $phone_password,
            'investor_password' => $inv_password,
            'leverage' => $leverage,
            'ip_address' => ip_address() ?? '',
            'remote_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            'send_reports' => $validatedData['isConfirmationReport'] ?? 0,
            'deposit_amount' => $validatedData['balance'],
            'state' => '',
            'zip' => '',
            'status' => '',
            'comment' => '',
            'language' => '',
            'company' => '',
            'lead_source' => $user->application->getLeadSource(),
        ], $groupDetails);

        $demo_acc = json_decode((string) $demo_acc, true);

        if ($demo_acc['status'] == 'success') {
            $login = $demo_acc['data']['Login'];

            // add a new account
            $new_account = MtAccount::insertNewMtAccount($account_type, [
                'login' => $login,
                'application_id' => $user->application_id,
                'mt_group_id' => $groupDetails->id,
                'send_reports' => $validatedData['isConfirmationReport'] ?? 0,
            ]);

            try {
                // create new order
                $order = Order::query()->create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'role_id' => $user->role_id,
                    'ip_address' => ip_address(),
                    'order_type_id' => OrderType::query()->where('key', 'open_a_demo_account')->value('id'),
                    'status' => Order::STATUS_APPROVED,
                    'mt_account_id' => $new_account->id,
                    'executed_by' => auth()->user()?->id,
                ]);

                // get server name
                $server_name = null;
                $trading_platform_config = PlatformConfigurationsHelper::getConfigByMtGroup($groupDetails, $groupDetails->affiliateWebsite->name ?? null);
                if (array_key_exists('SERVER_NAME', $trading_platform_config)) {
                    $server_name = $trading_platform_config['SERVER_NAME'];
                }

                // send email to client
                Mail::to($user->email)->locale(locale())->bcc('info@ingotbrokers.com')->send(new MembersStoreDemoAccount([
                    'user' => $user,
                    'login' => $login,
                    'password' => $validatedData['password'],
                    'inv_password' => $inv_password,
                    'server_name' => $server_name,
                    'mt_group_name' => $groupDetails->display_name,
                    'platform_name' => $platform_name,
                ]));

                MailHelper::sendOrderNotification($order);
            } catch (Exception $e) {
                report_error(['table_name' => 'mobile_create_demo_account'], $e);
            }

            // Return success response
            return response()->json([
                'data' => [
                    'accountId' => $new_account->id,
                    'platformId' => $validatedData['platformId'],
                    'balance' => $validatedData['balance'],
                    'isConfirmationReport' => $validatedData['isConfirmationReport'] ?? 0,
                    'login' => $login,
                ],
                'succeeded' => true,
                'message' => 'Demo account created successfully.',
                'errors' => [],
            ], Response::HTTP_OK);
        } else {
            $error_msg = $demo_acc['message'] ?? null;
            $debug = $demo_acc['errors'] ?? [];

            // send an email to CS
            $cs_role = Role::roleAffiliateBased('jr-customer-service');
            if ($cs_role->department_email) {
                Mail::to($cs_role->department_email)
                    ->locale('en')
                    ->send(new NotifyOpenMtAccountIssue(
                        userObj: $user,
                        lang: 'en',
                        error_msg: $error_msg,
                        debug: $debug,
                        group_obj: $groupDetails
                    ));
            }
        }

        // Return failed response
        return response()->json([
            'data' => [
                'accountId' => null,
                'platformId' => $validatedData['platformId'],
                'balance' => $validatedData['balance'],
                'isConfirmationReport' => $validatedData['isConfirmationReport'] ?? 0,
            ],
            'succeeded' => false,
            'message' => 'Demo account creation failed.',
            'errors' => [],
        ], Response::HTTP_INTERNAL_SERVER_ERROR);
    }

    public function createRealAccount(Request $request): JsonResponse
    {
        $rules = [
            'platformId' => 'required|exists:trading_platforms,id,deleted_at,NULL',
            'mtGroupId' => 'required|exists:mt_groups,id,deleted_at,NULL',
            'password' => 'required|string|min:8',
            'isConfirmationReport' => 'nullable|boolean',
        ];

        $messages = [
            'platformId.required' => 'The platformId is required.',
            'platformId.exists' => 'The selected platformId is invalid or has been deleted.',
            'mtGroupId.required' => 'The mtGroupId is required.',
            'mtGroupId.exists' => 'The selected mtGroupId is invalid or has been deleted.',
            'password.required' => 'The password is required.',
            'password.string' => 'The password must be a valid string.',
            'password.min' => 'The password must be at least 8 characters.',
            'isConfirmationReport.boolean' => 'The isConfirmationReport must be a boolean value (true or false).',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()->all(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $user = $request->user();

        if (!$user) {
            return response()->json([
                'succeeded' => false,
                'message' => 'User not found.',
                'errors' => [],
            ], Response::HTTP_NOT_FOUND);
        }

        // Extract validated data
        $validatedData = $validator->validated();
        $account_type = 'real';

        $groupDetails = MtGroup::query()
            ->where('id', $validatedData['mtGroupId'])
            ->where('trading_platform_id', $validatedData['platformId'])
            ->where('account_type', $account_type)
            ->with(['tradingPlatform', 'affiliateWebsite', 'tradingServer.configs'])
            ->first();

        if (!$groupDetails) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Invalid MT Group',
                'errors' => $validator->errors()->all(),
            ], Response::HTTP_BAD_REQUEST);
        }

        $leverage = $groupDetails->default_leverage;

        $inv_password = random_password();
        $phone_password = random_password();
        $platformName = $groupDetails->tradingPlatform->name;

        $platform_name = $groupDetails->tradingPlatform->name;
        switch (strtoupper($platform_name)) {
            case 'MT4':
                $meta_trader = new MetaTrader4();

                break;
            case 'MT5':
                $meta_trader = new MetaTrader5();

                break;
        }

        $num_code = $agent = $ibCode = $agent = null;

        if ($groupDetails->mt_account_id && $groupDetails->mtAccount) {
            $agent = $groupDetails->mtAccount?->login;
            $num_code = $groupDetails?->ib_code ?? null;
        } elseif ($parent_app_id = $user->application->isBelongsToAgentApp()) {
            // we retrieve the first point of the agent event they have multiple
            $agent = MtAccount::activeAccount()
                ->where('application_id', $parent_app_id)
                ->whereHas('mtGroupShareds', function ($s) use ($groupDetails) {
                    $s->where('mt_group_id', $groupDetails->id);
                })->pluck('login')->first();
        }

        $platform = $validatedData['platformId'];

        if (!$agent) {
            $app_available_offer = AppAvailableOffer::query()->where('application_id', $user->application_id)->with([
                'appOffer.application',
                'appOfferScenarioGroup.appOffer.application',
            ])->first();

            if ($app_available_offer) {
                // single link
                if ($app_available_offer->appOffer) {
                    $ibCode = $app_available_offer->appOffer->application?->activeIbCode($platform)?->first()?->code;
                }

                // multiple link
                if ($app_available_offer->appOfferScenarioGroup?->appOffer) {
                    $ibCode = $app_available_offer->appOfferScenarioGroup->appOffer->application?->activeIbCode($platform)?->first()?->code;
                }
            }
        }

        // generate a login
        $login = MtAccount::generateNewMetatraderLogin(
            [
                'platform' => $platformName,
                'agent' => $agent ?? $ibCode,
                'num_code' => $num_code,
            ],
            prefix: $groupDetails->trading_server_prefix,
            trading_serve_name: $groupDetails->trading_server_name,
        );
        $inv_password = random_password();
        $phone_password = random_password();

        switch (strtoupper($platformName)) {
            case 'MT4':
                $meta_trader = new MetaTrader4();

                break;
            case 'MT5':
                $meta_trader = new MetaTrader5();

                break;
        }

        $groupCashback = $groupDetails->cashback;

        $real_acc = $meta_trader->createRealAccount([
            'application_id' => $user->application_id,
            'name' => $user->getEnglishUserName(),
            'phone' => $user->getUserPhone(),
            'address' => $user->getUserAddress() ?? '',
            'city' => $user->getUserCity() ?? '',
            'country' => $user->getUserCountry(),
            'email' => $user->email,
            'agent' => $groupCashback ? $login : $agent,
            'group' => $groupDetails->name,
            'metatrader_password' => $validatedData['password'],
            'phone_password' => $phone_password,
            'investor_password' => $inv_password,
            'leverage' => $leverage,
            'ip_address' => ip_address() ?? '',
            'remote_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            'send_reports' => $validatedData['isConfirmationReport'] ?? 0,
            'deposit_amount' => 0,
            'state' => '',
            'zip' => '',
            'status' => '',
            'company' => $user->application->company?->lei_number ?? '',
            'comment' => !$agent ? ($ibCode ? ('Referred By IB Code: '.$ibCode) : '') : '',
            'language' => '',
            'lead_source' => $user->application->getLeadSource() ?? null,
            'login' => $login,
        ], $groupDetails);

        $real_acc = json_decode((string) $real_acc, true);

        if ($real_acc['status'] == 'success') {
            $login = $real_acc['data']['Login'];

            if ($user->can('access-jsc-regulation') && !$user->application->appMtWallet) {
                $walletGroup = MtGroup::query()
                    ->where('account_type', 'wallet')
                    ->where('trading_server_id', $groupDetails->trading_server_id)
                    ->with(['tradingPlatform'])->first();

                if ($walletGroup) {
                    $wallet_account = MtAccount::createUserMtAccount($user, $walletGroup, mt_login: $login);
                    $wallet_account = json_decode((string) $wallet_account, true);
                    if ($wallet_account['status'] == 'success') {
                        $wallet_no = $wallet_account['data']['login'];

                        // add a new account
                        $mt_wallet = MtAccount::insertNewMtAccount('wallet', [
                            'login' => $wallet_no,
                            'application_id' => $user->application_id,
                            'mt_group_id' => $walletGroup->id,
                            'send_reports' => 1,
                        ]);

                        if ($mt_wallet->application->isEligibleForManaf()) {
                            $this->integrationWithManaf(
                                class: Customers::class,
                                object: $mt_wallet,
                                method: 'addspecificaccounttypesbyaccountnumber',
                                determine_by_method: true
                            );
                        }
                    } else {
                        $comment = "The client is trying to open a new wallet account #{$login} but it fails";
                    }
                }
            }

            // add a new account
            $new_account = MtAccount::insertNewMtAccount($account_type, [
                'login' => $login,
                'application_id' => $user->application_id,
                'mt_group_id' => $groupDetails->id,
                'send_reports' => $validatedData['isConfirmationReport'] ?: 0,
            ]);

            CellxpertAccount::createMtAccount($new_account);

            // create new order
            $order = Order::query()->create([
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'role_id' => $user->role_id,
                'ip_address' => ip_address(),
                'order_type_id' => OrderType::query()->where('key', 'open_a_real_account')->value('id'),
                'status' => Order::STATUS_APPROVED,
                'mt_account_id' => $new_account->id,
                'executed_by' => auth()->user()?->id,
            ]);

            // update to individual account if demo
            if (Application::isAppType('demo', $user)) {
                $app_types = AppType::query()->where('name', 'individual')->first();
                if ($app_types) {
                    Application::query()->where('id', $user->application_id)->update(['app_type_id' => $app_types->id]);
                }
            }

            try {
                // get server name
                $server_name = null;
                $trading_platform_config = PlatformConfigurationsHelper::getConfigByMtGroup($groupDetails, $groupDetails->affiliateWebsite->name ?? null);
                if (array_key_exists('SERVER_NAME', $trading_platform_config)) {
                    $server_name = $trading_platform_config['SERVER_NAME'];
                }

                // send email to client
                Mail::to($user->email)->locale(locale())->bcc('info@ingotbrokers.com')->send(new MembersStoreRealAccount([
                    'login' => $login,
                    'password' => $validatedData['password'],
                    'inv_password' => $inv_password,
                    'mt_group_name' => $groupDetails->display_name,
                    'platform_name' => $platformName,
                    'server_name' => $server_name,

                ], $user));

                MailHelper::sendOrderNotification($order);
            } catch (Exception $e) {
                report_error(['table_name' => 'mobile_create_real_account_mail'], $e);
            }

            return response()->json([
                'data' => [
                    'accountId' => $new_account->id,
                    'platformId' => $validatedData['platformId'],
                    'balance' => $validatedData['balance'],
                    'isConfirmationReport' => $validatedData['isConfirmationReport'] ?? 0,
                    'login' => $login,
                ],
                'succeeded' => true,
                'message' => 'Real account created successfully.',
                'errors' => [],
            ], Response::HTTP_OK);
        } else {
            $comment = "The client is trying to open a new trading account with #{$login}, but it fails";

            $error_msg = $real_acc['message'] ?? null;
            $debug = $real_acc['errors'] ?? [];

            try {
                // send an email to CS
                $cs_role = Role::roleAffiliateBased('jr-customer-service');
                if ($cs_role->department_email) {
                    Mail::to($cs_role->department_email)
                        ->locale('en')
                        ->send(new NotifyOpenMtAccountIssue(
                            userObj: $user,
                            lang: 'en',
                            error_msg: $error_msg,
                            debug: $debug,
                            group_obj: $groupDetails,
                            comment: $comment
                        ));
                }
            } catch (Exception $e) {
                report_error(['table_name' => 'mobile_create_real_account_job'], $e);
            }

            return response()->json([
                'succeeded' => false,
                'message' => 'Real account creation failed.',
                'errors' => [],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // change mt password
    public function changeMtAccountPassword(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'succeeded' => false,
                'message' => 'User not found.',
                'errors' => [],
            ], Response::HTTP_NOT_FOUND);
        }

        if (in_array($user->role->name, Role::$client_roles)) {
            $user_mt_group_ids = $user->application->mtAccount()->activeAccount()->pluck('id', 'mt_group_id')->toArray();
            $mt_group_ids = MtGroup::query()->whereIn('id', array_keys($user_mt_group_ids))->pluck('id')->toArray();
            $user_mt_account_ids = $user->application->mtAccount()->activeAccount()->whereIn('mt_group_id', $mt_group_ids)->pluck('id')->toArray();
        }

        $rules = [
            'metatraderPassword' => [
                'required',
                'string',
                'min:8',
                'max:15',
                new StrongPassword(),
            ],
            'passwordType' => ['required', 'integer', 'in:0,1'],
            'metatraderId' => ['required', 'in:'.implode(',', (array) $user_mt_account_ids)],
        ];

        $messages = [
            'metatraderPassword.required' => 'The metatraderPassword is required.',
            'metatraderPassword.string' => 'The metatraderPassword must be a valid string.',
            'metatraderPassword.min' => 'The metatraderPassword must be at least 8 characters.',
            'metatraderPassword.max' => 'The metatraderPassword must not exceed 15 characters.',
            'passwordType.required' => 'The passwordType is required.',
            'passwordType.in' => 'The password type must be either 0 (Investor) or 1 (Master).',
            'metatraderId.required' => 'The metatraderId is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()->all(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $metatrader_password = $request->get('metatraderPassword');
        $password_type = $request->get('passwordType');
        $metatrader_id = $request->get('metatraderId');

        // get platform type
        $mt_account_details = MtAccount::query()
        ->where('id', $metatrader_id)
        ->with([
            'mtGroup.tradingPlatform:id,name',
            'application.mainUser.language',
            'application.affiliateWebsite:id,name',
        ])
        ->first();

        $login = $mt_account_details->login;
        $platform = $mt_account_details->mtGroup->tradingPlatform->name;
        $mtGroup = $mt_account_details->mtGroup;
        $affiliate_website_id = $mt_account_details->application->affiliate_website_id;
        $affiliate_website_name = $mt_account_details->application->affiliateWebsite->name;

        $application = $mt_account_details->application;
        $client_user = $application->mainUser;
        $client_name = $client_user->full_name;
        $userLocale = $user->language->abbreviation ?? 'en';

        switch (strtoupper($platform)) {
            case 'MT4':
                $meta_trader = new MetaTrader4();

                break;
            case 'MT5':
                $meta_trader = new MetaTrader5();

                break;
        }

        $update_password = $meta_trader->updateAccountPassword([
            'login' => $login,
            'password' => $metatrader_password,
            'type' => $password_type,
        ], $mtGroup);

        $update_password = json_decode($update_password, true);

        if ($update_password['status'] == 'success') {
            $role = Role::assigneeBasedWorkflow('order', 'update_mt_password', $affiliate_website_id);

            Order::query()->create([
                'user_id' => $client_user->id,
                'application_id' => $client_user->application_id,
                'role_id' => $role->id,
                'ip_address' => ip_address(),
                'order_type_id' => OrderType::query()->where('key', 'update_mt_password')->value('id'),
                'status' => Order::STATUS_APPROVED,
                'mt_account_id' => $mt_account_details->id,
                'executed_by' => auth()->user()?->id,
            ]);

            try {
                $notify_roles = Role::notificationListBasedWorkflow(
                    category: 'order',
                    type: 'update_mt_password',
                    affiliate_website_id: $affiliate_website_id
                );

                Mail::to($client_user->email)
                    ->bcc($notify_roles)
                    ->locale($userLocale)
                    ->send(new MTPasswordReset(
                        true,
                        $client_name,
                        $metatrader_password,
                        $login,
                        $client_user,
                        $userLocale,
                        $password_type,
                        $affiliate_website_name
                    ));
            } catch (Exception $e) {
                report_error(['table_name' => 'mobile_change_mt_password_mail'], $e);
            }

            return response()->json([
                'data' => [],
                'succeeded' => true,
                'message' => 'Metatrader account password changed successfully.',
                'errors' => [],
            ], Response::HTTP_OK);
        } else {
            return response()->json([
                'succeeded' => false,
                'message' => 'Failed to change metatrader account password.',
                'errors' => [],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // change mt leverage
    public function changeMtAccountLeverage(Request $request): JsonResponse
    {
        $user = $request->user();

        $leverage = $request->get('leverage');
        $account_id = $request->get('metatraderId');

        $maxLeverageAllowed = MtAccount::MAX_LIMIT_DYNAMIC_LEVERAGE;

        $userLocale = $user->language->abbreviation ?? 'en';

        $orderStatus = Order::STATUS_PENDING;

        $mt_account = MtAccount::query()
            ->where('id', $account_id)
            ->where('application_id', $user->application_id)
            ->activeAccount()
            ->with([
                'mtGroup.tradingPlatform:id,name',
            ])
            ->first();

        if (!$mt_account) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Mt Account not exists.',
                'errors' => [],
            ], Response::HTTP_NOT_FOUND);
        }

        $mtGroup = $mt_account->mtGroup;

        $shouldChangeInstantly = $mtGroup->allow_change_leverage == MtGroupAllowLeverageOptions::YES_INSTANT->value;

        $platformName = strtoupper($mtGroup->tradingPlatform->name);

        // check if the account type is not allowed to change leverage
        if (in_array($mtGroup?->account_type, $mtGroup::NON_LEVERAGE_ACCOUNT_TYPES) || !$mtGroup->allow_change_leverage) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Not allowed change leverage.',
                'errors' => [],
            ], Response::HTTP_FORBIDDEN);
        }

        // the dynamic leverage change is only allowed for mt5 accounts
        $leverageChangedAccounts = $user->application->mtAccount()
            ->activeAccount()
            ->get()
            ->filter(function (MtAccount $account) {
                return $account->isLeverageChangedToMax();
            });

        // check if one of the accounts his leverage is already changed to max leverage
        if ($leverageChangedAccounts->where('mt_group_id', $mt_account->mt_group_id)->count() >= 1
            && $leverage > $maxLeverageAllowed
            && $leverageChangedAccounts->where('mt_group_id', $mt_account->mt_group_id)->doesntContain('id', $mt_account->id)) {
            return response()->json([
                'succeeded' => false,
                'message' => __('content.limit_to_change_leverage', ['max' => $maxLeverageAllowed]),
                'errors' => [],
            ], Response::HTTP_FORBIDDEN);
        }

        $user_mt_account_ids = $user->application->mtAccount()->activeAccount()->pluck('id')->toArray();

        $rules = [
            'leverage' => ['required', 'numeric', Rule::in($mt_account->mtGroup->leverages ?? [])],
            'metatraderId' => ['required', 'in:'.implode(',', (array) $user_mt_account_ids)],
            'terms' => 'required|accepted',
            'terms2' => [
                'nullable',
                Rule::requiredIf(function () use ($user) {
                    return $user->can('access-jsc-regulation');
                }),
            ],
        ];

        $messages = [
            'leverage.required' => 'The leverage is required.',
            'leverage.numeric' => 'The leverage is required.',
            'leverage.in' => 'The leverage value in not valid.',
            'metatraderId.required' => 'The metatraderId is required.',
            'terms.required' => 'The terms is required.',
            'terms2.required' => 'The terms2 is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()->all(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $metaTrader = match ($platformName) {
            'MT4' => new MetaTrader4(),
            'MT5' => new MetaTrader5(),
            default => null,
        };

        try {
            if (!$shouldChangeInstantly) {
                $response = $metaTrader->updateAccountLeverage([
                    'login' => $mt_account->login,
                    'leverage' => $leverage,
                ], $mtGroup);

                $response = json_decode($response, true);

                if ($response['status'] !== 'success') {
                    throw new Exception($response['message']);
                }

                $orderStatus = Order::STATUS_APPROVED;
            }
        } catch (Exception $exception) {
            report_error([
                'user_id' => $user?->id,
                'application_id' => $user?->application_id,
                'table_name' => 'Change Leverage Request Failed',
                'request' => json_encode($request->all()),
                'error' => $exception->getMessage(),
                'line' => __LINE__,
                'url' => request()->url() ?? null,
                'ip_address' => ip_address() ?? null,
            ]);

            return response()->json([
                'succeeded' => false,
                'message' => 'failed to change account leverage',
                'errors' => [],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        $riskRole = Role::assigneeBasedWorkflow('order', 'update_account_leverage', $user->application->affiliate_website_id);

        $orderTypeId = OrderType::query()->where('key', 'update_account_leverage')->value('id');

        $orderAttributes = [
            'application_id' => $user->application_id,
            'order_type_id' => $orderTypeId,
            'status' => (string) $orderStatus,
            'mt_account_id' => $mt_account->id,
        ];

        $orderData = [
            'user_id' => $user->id,
            'extra_data' => [
                'leverage' => $leverage,
            ],
            'role_id' => $orderStatus === Order::STATUS_APPROVED ? $user->role_id : $riskRole?->id,
            'ip_address' => ip_address(),
            'executed_by' => $user->id,
        ];

        try {
            if ($orderStatus === Order::STATUS_PENDING) {
                $order = Order::query()->updateOrCreate($orderAttributes, $orderData);
            } else {
                $order = Order::query()->create(array_merge($orderAttributes, $orderData));
            }

            if ($order->wasRecentlyCreated) {
                if ($shouldChangeInstantly) {
                    Mail::to($user->email)
                        ->locale($userLocale)
                        ->send(new ApproveUpdateAccountLeverage($order, $userLocale));
                } elseif ($riskRole?->department_email) {
                    Mail::to($riskRole?->department_email)->send(new MembersChangeLeverage());
                }
            }

            return response()->json([
                'succeeded' => true,
                'message' => 'Account Leverage changed successfully',
                'errors' => [],
            ], Response::HTTP_OK);
        } catch (Exception $e) {
            report_error(['table_name' => 'mobile_change_leverage'], $e);

            return response()->json([
                'succeeded' => false,
                'message' => 'failed to change account leverage',
                'errors' => [],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // change mt label
    public function changeMtAccountLabel(Request $request): JsonResponse
    {
        $user = $request->user();

        $user_mt_account_ids = $user->application->mtAccount()->activeAccount()->pluck('id')->toArray();

        $rules = [
            'metatraderId' => ['required', 'in:'.implode(',', (array) $user_mt_account_ids)],
            'label' => 'required|string|max:50',
        ];

        $messages = [
            'metatraderId.required' => 'The metatraderId is required.',
            'metatraderId.in' => 'The selected metatraderId ID is invalid.',
            'label.required' => 'The label is required',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()->all(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $id = $request->get('metatraderId');
        $label = $request->get('label');

        try {
            MtAccount::query()->where(['application_id' => $user->application_id, 'id' => $id])->update(['label' => $label]);

            return response()->json([
                'succeeded' => true,
                'message' => trans('content.updated_successfully'),
                'errors' => [],
            ], Response::HTTP_OK);
        } catch (Exception $e) {
            report_error(['table_name' => 'mobile_change_mt_label'], $e);

            return response()->json([
                'succeeded' => false,
                'message' => trans('content.request_failed'),
                'errors' => [],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // get transactions for the authenticated user's application
    public function getTransactions(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'succeeded' => false,
                'message' => 'User not found.',
                'errors' => [],
            ], Response::HTTP_NOT_FOUND);
        }

        $application = $user->application;

        $validated = $request->validate([
            'startDate' => 'nullable|date',
            'endDate' => 'nullable|date',
            'skip' => 'nullable|integer|min:0',
            'take' => 'nullable|integer|min:1|max:100',
            'sort' => 'nullable|string|in:date,amount,currency,status',
            'order' => 'nullable|string|in:asc,desc',
        ]);

        // Extract query parameters
        $startDate = $validated['startDate'] ?? null;
        $endDate = $validated['endDate'] ?? null;
        $skip = $validated['skip'] ?? 0;
        $take = $validated['take'] ?? 10;
        $sort = $validated['sort'] ?? 'created_at';
        $order = strtolower($validated['order'] ?? 'desc');

        // Map user-friendly sort fields to database columns
        $sortFields = [
            'date' => 'created_at',
            'amount' => 'req_amount',
            'currency' => 'req_currency',
            'status' => 'status',
        ];
        $sort = $sortFields[$sort] ?? 'created_at';

        $transactions = $application->transaction()
            ->with([
                'reqCurrency:id,code',
                'recCurrency:id,code',
                'transactionType:id,name,direction',
            ])
            ->when($startDate, fn ($query) => $query->whereDate('created_at', '>=', $startDate))
            ->when($endDate, fn ($query) => $query->whereDate('created_at', '<=', $endDate))
            ->orderBy($sort, $order)
            ->skip($skip)
            ->take($take)
            ->get()
            ->map(function ($transaction) {
                $type = $transaction->transactionType->name;
                $direction = $transaction->transactionType->direction;
                $status = $transaction->status;

                $currency = $transaction->reqCurrency?->code;
                $amount = $transaction->req_amount;

                if ($direction === 'in' && in_array($status, [Transaction::STATUS_APPROVED])) {
                    $currency = $transaction->recCurrency?->code;
                    $amount = $transaction->rec_amount;
                }

                return [
                    'type' => $type,
                    'amount' => $amount,
                    'currency' => $currency,
                    'direction' => $direction,
                    'date' => $transaction->created_at?->format('Y-m-d H:i:s'),
                    'status' => Transaction::$statuses[$status] ?? 'Unknown',
                ];
            });

        return response()->json([
            'data' => $transactions,
            'succeeded' => true,
            'message' => 'Transactions retrieved successfully.',
            'errors' => [],
        ], Response::HTTP_OK);
    }

    // change account password
    public function changeProfilePassword(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'succeeded' => false,
                'message' => 'User not found.',
                'errors' => [],
            ], Response::HTTP_NOT_FOUND);
        }

        $rules = [
            'currentPassword' => 'required|string',
            'newPassword' => [
                'required',
                'string',
                'min:8',
                'different:currentPassword',
                'confirmed',
                new StrongPassword($user),
            ],
        ];

        $messages = [
            'currentPassword.required' => 'currentPassword is required.',
            'newPassword.required' => 'newPassword is required.',
            'newPassword.min' => 'newPassword must be at least 8 characters long.',
            'newPassword.different' => 'newPassword must be different from the currentPassword.',
            'newPassword.confirmed' => 'newPassword confirmation does not match.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()->all(),
            ], Response::HTTP_BAD_REQUEST);
        }

        // Verify if the current password is correct
        if (!Hash::check($request->currentPassword, $user->password)) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Current password is incorrect.',
                'errors' => ['The provided current password does not match our records.'],
            ], Response::HTTP_UNAUTHORIZED);
        }

        try {
            // Update the password
            $user->password = Hash::make($request->newPassword);
            $user->passwords()->create(['password' => $user->password]);
            $user->save();

            // Send password change notification email
            Mail::to($user->email)->send(new ChangePasswordNotifyClient($user));

            return response()->json([
                'succeeded' => true,
                'message' => 'Password changed successfully.',
                'errors' => [],
            ], Response::HTTP_OK);
        } catch (Exception $e) {
            report_error(['table_name' => 'mobile_change_password'], $e);

            return response()->json([
                'succeeded' => false,
                'message' => 'An error occurred while changing the password.',
                'errors' => [$e->getMessage()],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // get mt account details
    public function getGraph(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'succeeded' => false,
                'message' => 'User not found.',
                'errors' => [],
            ], Response::HTTP_NOT_FOUND);
        }

        $entity = $user->application->affiliate_website_id;
        $entityIso = $user->application->affiliateWebsite->iso ?? null;
        $country = $user->country_id;

        // Check eligibility based on payment method availability
        $ingotCardPaymentEnabled = PaymentGateway::query()
            ->where('slug', 'gate-to-pay')
            ->country($country)
            ->website($entity)
            ->exists();

        // ingot card payment method enabled and user has an approved account
        $canRequestIngotCard = $ingotCardPaymentEnabled && $user->can('approved-account');

        $shouldDisplayIdWise = true;
        $approvedStatus = $user->application->approved;
        $completedStatus = $user->application->completed;
        $userVerification = $user->userVerification;

        $hasPendingDocumentsOrder = Order::query()
            ->where('user_id', $user->id)
            ->where('application_id', $user->application_id)
            ->where('order_type_id', OrderType::query()->where('key', 'documents_verification')->value('id'))
            ->where('status', '0')
            ->exists();

        if (in_array($completedStatus, ['1', '2']) && in_array($approvedStatus, ['0', '1', '2'])) {
            $shouldDisplayIdWise = false;
        }

        if ($approvedStatus == '0' && $completedStatus == '1' && !$hasPendingDocumentsOrder) {
            $shouldDisplayIdWise = true;
        }

        return response()->json([
            'data' => [
                'canDeposit' => $user->can('auth-deposit') ? true : false,
                'canWithdraw' => $user->can('access-withdraw-account') ? true : false,
                'canOpenDemoAccount' => $user->can('auth-open-demo-account') ? true : false,
                'canOpenRealAccount' => $user->can('auth-open-trading-account') ? true : false,
                'canRequestIngotCard' => $canRequestIngotCard ? true : false,
                'isAppApproved' => $user->application->approved == Application::APPROVED,
                'isAppCompleted' => $user->application->completed == Application::COMPLETED,
                'isEmailVerified' => $userVerification?->isEmailVerified() ? true : false,
                'isPhoneVerified' => $userVerification?->isPhoneVerified() ? true : false,
                'entityIso' => $entityIso,
                'idWise' => [
                    'shouldDisplay' => $shouldDisplayIdWise,
                    'referenceId' => $user->application->id,
                    'clientKey' => $entityIso ? affiliate_config_key('idwise_client_key', $entityIso) : null,
                    'journeyId' => $entityIso ? affiliate_config_key('idwise_journey_id', $entityIso) : null,
                ],
            ],
            'succeeded' => true,
            'message' => 'Data retrieved successfully.',
            'errors' => [],
        ], Response::HTTP_OK);
    }

    // send phone OTP via Twilio
    public function sendPhoneOtp(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'succeeded' => false,
                'message' => 'User not found.',
                'errors' => [],
            ], Response::HTTP_NOT_FOUND);
        }

        $validator = Validator::make($request->all(), [
            'phone' => [
                'required',
                'string',
                'regex:/^\+?[1-9][0-9]{7,14}$/',
                new UnsignedInteger(),
            ],
        ], [
            'phone.required' => 'The phone number is required.',
            'phone.string' => 'The phone number must be a string.',
            'phone.regex' => 'The phone number format is invalid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()->all(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $validatedData = $validator->validated();

        try {
            $phone = convert_to_e164($validatedData['phone']);

            $twilioService = new TwilioService();
            $otpResponse = $twilioService->sendVerificationCode($phone);

            if (!$otpResponse['status'] && blank($otpResponse['data'])) {
                return response()->json([
                    'succeeded' => false,
                    'message' => 'Failed to send OTP.',
                    'errors' => [$otpResponse['message']],
                ], Response::HTTP_BAD_REQUEST);
            }

            UserOTPSent::dispatch($user);

            return response()->json([
                'succeeded' => true,
                'message' => 'OTP sent successfully.',
                'data' => [],
                'errors' => [],
            ], Response::HTTP_OK);
        } catch (Exception $e) {
            report_error(['table_name' => 'mobile_send_phone_otp'], $e);

            return response()->json([
                'succeeded' => false,
                'message' => 'An unexpected error occurred while sending the OTP.',
                'errors' => [$e->getMessage()],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // verify phone OTP via Twilio
    public function verifyPhoneOtp(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'succeeded' => false,
                'message' => 'User not found.',
                'errors' => [],
            ], Response::HTTP_NOT_FOUND);
        }

        $validator = Validator::make($request->all(), [
            'code' => [
                'required',
                'numeric',
                'regex:/^\d{6}$/',
            ],
            'phone' => [
                'required',
                'string',
                'regex:/^\+?[1-9][0-9]{7,14}$/',
                new UnsignedInteger(),
            ],
        ], [
            'phone.required' => 'The phone number is required.',
            'phone.string' => 'The phone number must be a string.',
            'phone.regex' => 'The phone number format is invalid.',
            'code.required' => 'The OTP code is required.',
            'code.numeric' => 'The OTP code must be numeric.',
            'code.regex' => 'The OTP code must be 6 digits.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()->all(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $validatedData = $validator->validated();

        try {
            $code = $validatedData['code'];
            $phone = convert_to_e164($validatedData['phone']);

            $twilioService = new TwilioService();
            $otpResponse = $twilioService->verifyVerificationCode($code, $phone);

            if (!$otpResponse) {
                return response()->json([
                    'succeeded' => false,
                    'message' => 'Failed to verify OTP.',
                    'errors' => ['Invalid OTP code.'],
                ], Response::HTTP_BAD_REQUEST);
            }

            UserVerification::query()->updateOrCreate([
                'user_id' => $user->id,
            ], [
                'phone_verified_at' => now(),
            ]);

            UserPhoneVerified::dispatch($user);
        } catch (Exception $e) {
            report_error(['table_name' => 'mobile_verify_phone_otp'], $e);

            return response()->json([
                'succeeded' => false,
                'message' => 'An unexpected error occurred while verifying the OTP.',
                'errors' => [$e->getMessage()],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return response()->json([
            'succeeded' => true,
            'message' => 'OTP verified successfully.',
            'data' => [],
            'errors' => [],
        ], Response::HTTP_OK);
    }

    // send email OTP
    public function sendEmailOtp(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'succeeded' => false,
                'message' => 'User not found.',
                'errors' => [],
            ], Response::HTTP_NOT_FOUND);
        }

        $validator = Validator::make($request->all(), [
            'email' => [
                'required',
                'string',
                'email:rfc,spoof,filter',
            ],
            'lang' => [
                'nullable',
                'string',
                'in:' . implode(',', [
                    'en',
                    'ar',
                    'fa',
                ]),
            ],
            'entityId' => [
                'required',
                'exists:regulation_entities,id,deleted_at,NULL'
            ],
        ], [
            'email.required' => 'The email address is required.',
            'email.string' => 'The email address must be a string.',
            'email.email' => 'The email address must be a valid email address.',
            'lang.string' => 'The language must be a string.',
            'lang.in' => 'The selected language is invalid.',
            'entityId.required' => 'The entity ID is required.',
            'entityId.exists' => 'The selected entity ID is invalid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()->all(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $validatedData = $validator->validated();

        try {
            $email = $validatedData['email'];

            $code = resolve(OtpService::class)->generateOtp(
                $validatedData['email'],
            );

            $lang = $validatedData['lang'] ?? 'en';

            $entityId = $validatedData['entityId'];

            Mail::to($email)
                ->locale(locale())->send(new VerificationCodeMail(
                    code: $code,
                    lang: $lang,
                    entityId: $entityId,
                ));
        } catch (Exception $e) {
            report_error(['table_name' => 'mobile_send_email_verification_code'], $e);

            return response()->json([
                'succeeded' => false,
                'message' => 'An unexpected error occurred while sending the OTP.',
                'errors' => [$e->getMessage()],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return response()->json([
            'succeeded' => true,
            'message' => 'OTP sent successfully.',
            'data' => [],
            'errors' => [],
        ], Response::HTTP_OK);
    }

    // verify email OTP
    public function verifyEmailOtp(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'succeeded' => false,
                'message' => 'User not found.',
                'errors' => [],
            ], Response::HTTP_NOT_FOUND);
        }

        $validator = Validator::make($request->all(), [
            'email' => [
                'required',
                'string',
                'email:rfc,spoof,filter',
            ],
            'otp' => [
                'required',
                'string',
                'regex:/^\d{6}$/',
            ]
        ], [
            'email.required' => 'The email address is required.',
            'email.string' => 'The email address must be a string.',
            'email.email' => 'The email address must be a valid email address.',
            'otp.required' => 'The OTP code is required.',
            'otp.string' => 'The OTP code must be a string.',
            'otp.regex' => 'The OTP code must be 6 digits.',
            'entityId.required' => 'The entity ID is required.',
            'entityId.exists' => 'The selected entity ID is invalid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()->all(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $email = $request->input('email');
            $otp = $request->input('otp');

            $isValid = resolve(OtpService::class)->validateOtp($email, $otp);

            if (!$isValid) {
                return response()->json([
                    'succeeded' => false,
                    'message' => 'Invalid OTP code.',
                    'errors' => [],
                ], Response::HTTP_BAD_REQUEST);
            }

            UserVerification::query()->updateOrCreate([
                'user_id' => $user->id,
            ], [
                'email_verified_at' => now(),
            ]);

            UserEmailVerified::dispatch($user);
        } catch (Exception $e) {
            report_error(['table_name' => 'mobile_verify_email_otp'], $e);

            return response()->json([
                'succeeded' => false,
                'message' => 'An unexpected error occurred while sending the OTP.',
                'errors' => [$e->getMessage()],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return response()->json([
            'succeeded' => true,
            'message' => 'OTP verified successfully.',
            'data' => [],
            'errors' => [],
        ], Response::HTTP_OK);
    }
}
