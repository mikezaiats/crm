<?php

namespace App\Http\Components\UserRequests;

use App\Models\Gender;
use App\Models\Role;
use App\Models\TradingPlatform;
use App\Models\User;
use App\Models\Order;
use App\Models\Country;
use App\Repositories\Interfaces\TradingPlatformRepositoryInterface;
use Livewire\Component;
use App\Models\Currency;
use App\Models\UserExtra;
use App\Rules\ValidEmail;
use Illuminate\View\View;
use App\Helpers\MailHelper;
use App\Models\Application;
use Illuminate\Support\Arr;
use App\Rules\ValidBirthdate;
use App\Rules\UnsignedInteger;
use App\Rules\ValidAgentNumber;
use Illuminate\Validation\Rule;
use App\Models\AffiliateWebsite;
use Illuminate\Support\Collection;
use App\Models\SourceOfFundQuestion;
use App\Models\TemporaryUserDocument;
use App\Traits\WithCustomFileUploads;
use Illuminate\Support\Facades\Cache;
use App\Rules\AcceptedRegulationCountry;
use App\Models\PoliticallyPersonQuestion;
use App\Jobs\IdwiseUploadTemporaryUserDocumentJob;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Repositories\Interfaces\OrderTypeRepositoryInterface;
use Throwable;

class RegisterNewAccountForm extends Component
{
    use WithCustomFileUploads;

    public array $data = [];

    public bool $is_user_exists = false;

    public bool $user_exists_by_email = false;

    public bool $user_exists_by_phone = false;

    public bool $data_validated = false;

    public ?AffiliateWebsite $affiliateWebsite = null;

    public ?User $user = null;

    public ?array $countries = null;

    public ?array $genders = null;

    public ?array $tradingPlatforms = null;

    public ?array $citizenships = null;

    public ?Collection $sourceOfFundQuestions = null;

    public ?Collection $politicallyPersonQuestions = null;

    public string $first_name = '';

    public string $last_name = '';

    protected function rules(): array
    {
        $rules = [
            'first_name' => [
                'nullable',
                'string',
                'alpha_spaces',
                'max:50',
                Rule::requiredIf(!$this->is_user_exists),
            ],
            'last_name' => [
                'nullable',
                'string',
                'alpha_spaces',
                'max:50',
                Rule::requiredIf(!$this->is_user_exists),
            ],
            'email' => [
                'required',
                'max:100',
                'email:rfc,spoof,filter',
                new ValidEmail(),
            ],
            'post_code' => [
                'required',
                'string',
                'max:50',
            ],
            'phone_number' => [
                'required',
                'string',
                'between:8,11',
                new UnsignedInteger(),
            ],
            'country_id' => [
                'nullable',
                'numeric',
                Rule::exists(Country::class, 'id')->withoutTrashed(),
                new AcceptedRegulationCountry(),
                Rule::requiredIf(!$this->is_user_exists),
            ],
            'citizenship_id' => [
                'nullable',
                'numeric',
                Rule::exists(Country::class, 'id')->withoutTrashed(),
                Rule::requiredIf(!$this->is_user_exists),
            ],
            'trading_platform_id' => [
                'required',
                'numeric',
                Rule::exists(TradingPlatform::class, 'id')->withoutTrashed(),
            ],
            'birthdate' => [
                'nullable',
                'date',
                'date_format:Y-m-d',
                new ValidBirthdate(),
                Rule::requiredIf(!$this->is_user_exists),
            ],
            'gender_id' => [
                'nullable',
                'numeric',
                Rule::exists(Gender::class, 'id')->withoutTrashed(),
                Rule::requiredIf(!$this->is_user_exists),
            ],
            'is_us_citizen' => [
                'nullable',
                'boolean',
                Rule::requiredIf(!$this->is_user_exists),
            ],
            'city' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(!$this->is_user_exists),
            ],
            'address' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(!$this->is_user_exists),
            ],
            'source_of_fund' => [
                'nullable',
                'array',
                Rule::requiredIf(!$this->is_user_exists && $this->sourceOfFundQuestions?->isNotEmpty()),
            ],
            'source_of_fund.*' => [
                'nullable',
                Rule::requiredIf(!$this->is_user_exists && $this->sourceOfFundQuestions?->isNotEmpty()),
            ],
            'politically_person' => [
                'nullable',
                'array',
                Rule::requiredIf(!$this->is_user_exists && $this->politicallyPersonQuestions?->isNotEmpty()),
            ],
            'politically_person.*' => [
                'nullable',
                'min:1',
                Rule::requiredIf(!$this->is_user_exists && $this->politicallyPersonQuestions?->isNotEmpty()),
            ],
            'agent_number' => [
                'required',
                'numeric',
                new ValidAgentNumber()
            ],
            'front_id' => [
                'nullable',
                'file',
                'mimes:jpeg,png,jpg,gif,pdf',
                'max:12288',
                Rule::requiredIf(!$this->is_user_exists),
            ],
            'back_id' => [
                'nullable',
                'file',
                'mimes:jpeg,png,jpg,gif,pdf',
                'max:12288',
            ],
            'utility_bill' => [
                'nullable',
                'file',
                'mimes:jpeg,png,jpg,gif,pdf',
                'max:12288',
                Rule::requiredIf(!$this->is_user_exists),
            ],
            'additional_document_one' => [
                'nullable',
                'file',
                'mimes:jpeg,png,jpg,gif,pdf',
                'max:12288',
            ],
            'additional_document_two' => [
                'nullable',
                'file',
                'mimes:jpeg,png,jpg,gif,pdf',
                'max:12288',
            ],
            'register_new_account_agreement' => array_filter([
                Rule::requiredIf(!$this->is_user_exists),
                !$this->is_user_exists ? 'accepted' : null,
            ]),
        ];

        $rules = Arr::prependKeysWith($rules, 'data.');

        foreach ($this->sourceOfFundQuestions as $question) {
            $questionId = $question['id'];
            $questionKey = "data.source_of_fund.$questionId";

            if (isset($this->data['source_of_fund'][$questionId]) && is_array($this->data['source_of_fund'][$questionId])) {
                $this->data['source_of_fund'][$questionId] = array_filter(
                    $this->data['source_of_fund'][$questionId],
                    fn ($value) => $value !== false && $value !== null
                );
                if (empty($this->data['source_of_fund'][$questionId])) {
                    unset($this->data['source_of_fund'][$questionId]);
                }
            }

            $rules[$questionKey] = !$this->is_user_exists
                ? ['required', 'min:1']
                : ['nullable'];
        }

        foreach ($this->politicallyPersonQuestions as $question) {
            $questionId = $question['id'];
            $questionKey = "data.politically_person.$questionId";

            if (isset($this->data['politically_person'][$questionId]) && is_array($this->data['politically_person'][$questionId])) {
                $this->data['politically_person'][$questionId] = array_filter(
                    $this->data['politically_person'][$questionId],
                    fn ($value) => $value !== false && $value !== null
                );
                if (empty($this->data['politically_person'][$questionId])) {
                    unset($this->data['politically_person'][$questionId]);
                }
            }

            $rules[$questionKey] = !$this->is_user_exists
                ? ['required', 'min:1']
                : ['nullable'];
        }

        return $rules;
    }

    public function mount(): void
    {
        $this->affiliateWebsite = auth()->user()?->application?->affiliateWebsite;

        $this->countries = resolve(CountryRepositoryInterface::class)->getAllActiveCountriesPluckNameAndId();

        $this->tradingPlatforms = resolve(TradingPlatformRepositoryInterface::class)->getAllPluckNameAndId();

        $this->genders = Gender::query()->pluck('name', 'id')->toArray();

        $this->citizenships = resolve(CountryRepositoryInterface::class)->getAllActiveCitizenshipsPluckNameAndId(all:  true);

        $this->sourceOfFundQuestions = SourceOfFundQuestion::query()
            ->with(['answers' => fn ($query) => $query->translated()])
            ->translated()
            ->where('affiliate_website_id', $this->affiliateWebsite?->id)
            ->get();

        $this->politicallyPersonQuestions = PoliticallyPersonQuestion::query()
            ->with(['answers' => fn ($query) => $query->translated()])
            ->translated()
            ->where('affiliate_website_id', $this->affiliateWebsite?->id)
            ->get();
    }

    public function render(): View
    {
        return view('components.user-requests.register-new-account-form');
    }

    public function check(): void
    {
        $rules = $this->getRules();

        $this->validate([
            'data.email' => $rules['data.email'],
            'data.post_code' => $rules['data.post_code'],
            'data.phone_number' => $rules['data.phone_number'],
            'data.agent_number' => $rules['data.agent_number'],
        ]);

        $this->resetValidation();

        $this->checkUserExists();

        if ($this->is_user_exists) {
            session()->flash('request_info', trans('content.account_is_exists_create_sub'));
        } else {
            $this->data_validated = true;
            session()->flash('request_status', trans('content.account_not_found'));
        }
    }

    private function checkUserExists(): void
    {
        $phone = convert_to_e164_with_hyphen($this->data['phone_number'], $this->data['post_code']);
        $email = $this->data['email'];

        $userByEmail = User::query()
            ->where('email', $email)
            ->first();

        $userByPhone = User::query()
            ->where(function ($e) use ($phone) {
                $e->where('phone', $phone)
                    ->orWhere('phone', str_replace('+', '', $phone))
                    ->orWhere('phone', str_replace('-', '', $phone));
            })
            ->first();

        if ($userByEmail && $userByPhone) {
            $user = $userByEmail->id === $userByPhone->id ? $userByEmail : null;
        } else {
            $user = $userByEmail ?? $userByPhone;
        }

        if ($user) {
            $this->user = $user;

            if ($userByEmail) {
                $this->user_exists_by_email = true;
            }

            if ($userByPhone) {
                $this->user_exists_by_phone = true;
            }

            $this->is_user_exists = true;
            $this->data['first_name'] = $user->first_name;
            $this->data['last_name'] = $user->last_name;
        }
    }

    public function submit()
    {
        $rules = $this->getRules();

        $this->validate($rules);

        $authId = auth()->id();

        $lock = Cache::lock("register-new-account-{$authId}", 120);

        if (!$lock->get()) {
            session()->flash('fail', trans('content.please_retry'));

            return redirect()->route('user-requests.register-new-account');
        }

        try {
            if (!$this->is_user_exists) {
                $this->storeUserApplication();

                $this->storeSourceOfFundAnswers();

                $this->storePoliticallyPersonAnswers();

                $this->storeExtraData();

                $this->storeDocuments();

                $this->updateTheApplicationVerificationOrder();

                session()->flash('request_status', trans('content.new_application_request_successfully'));
            } else {
                $this->storeNewTradingAccountOrder();

                session()->flash('request_status', trans('content.new_trading_account_request_successfully'));
            }
        } catch (Throwable $e) {
            session()->flash('fail', trans('content.500_error_page'));
        } finally {
            $lock->release();
        }

        return redirect()->route('user-requests.register-new-account');
    }

    private function storeUserApplication(): void
    {
        $this->user = Application::createUserApplication(
            appData: [
                'first_name' => $this->data['first_name'],
                'last_name' => $this->data['last_name'],
                'email' => $this->data['email'],
                'country' => $this->data['country_id'],
                'citizenship' => $this->data['citizenship_id'],
                'post_code' => $this->data['post_code'],
                'phone' => $this->data['phone_number'],
                'birthdate' => $this->data['birthdate'],
                'referral_value' => base64_encode(json_encode([
                    'agent_number' => $this->data['agent_number'],
                ])),
                'wallet_currency' => Currency::query()->where('code', 'USD')->value('id'),
            ],
            appType: 'individual',
        );

        $this->user->city = $this->data['city'];
        $this->user->address = $this->data['address'];
        $this->user->gender_id = $this->data['gender_id'];
        $this->user->save();
    }

    private function storeSourceOfFundAnswers(): void
    {
        if ($this->sourceOfFundQuestions->isEmpty()) {
            return;
        }

        foreach ($this->sourceOfFundQuestions as $question) {
            if ($question->has_answer) {
                if ($question->type == 'checkbox') {
                    $answers = $this->data['source_of_fund'][$question->id];
                    foreach ($answers as $answer) {
                        $this->user->userSourceOfFundAnswers()->create([
                            'source_of_fund_question_id' => $question->id,
                            'source_of_fund_answer_id' => $answer,
                        ]);
                    }
                } else {
                    $answer = $this->data['source_of_fund'][$question->id];

                    $this->user->userSourceOfFundAnswers()->create([
                        'source_of_fund_question_id' => $question->id,
                        'source_of_fund_answer_id' => $answer,
                    ]);
                }
            } else {
                $answer = $this->data['source_of_fund'][$question->id];

                $this->user->userSourceOfFundAnswers()->create([
                    'source_of_fund_question_id' => $question->id,
                    'answer_text' => $answer,
                ]);
            }
        }

        Application::updateApplicationStrength('source_of_income', $this->user);
    }

    private function storePoliticallyPersonAnswers(): void
    {
        if ($this->politicallyPersonQuestions->isEmpty()) {
            return;
        }

        foreach ($this->politicallyPersonQuestions as $question) {
            if ($question->has_answer) {
                if ($question->type == 'checkbox') {
                    $answers = $this->data['politically_person'][$question->id];
                    foreach ($answers as $answer) {
                        $this->user->userPoliticallyPersonAnswers()->create([
                            'kyc_questionnaire_id' => $question->id,
                            'kyc_questionnaire_answer_id' => $answer,
                        ]);
                    }
                } else {
                    $answer = $this->data['politically_person'][$question->id];

                    $this->user->userPoliticallyPersonAnswers()->create([
                        'kyc_questionnaire_id' => $question->id,
                        'kyc_questionnaire_answer_id' => $answer,
                    ]);
                }
            } else {
                $answer = $this->data['politically_person'][$question->id];

                $this->user->userPoliticallyPersonAnswers()->create([
                    'kyc_questionnaire_id' => $question->id,
                    'answer_text' => $answer,
                ]);
            }
        }

        Application::updateApplicationStrength('politically_person', $this->user);
    }

    private function storeDocuments(): void
    {
        $frontIdPath = $this->storeFile($this->data['front_id'], 'storage/temp-user-documents');
        $name_front_id = $this->data['front_id']->getClientOriginalName() ?? 'front_id';

        TemporaryUserDocument::query()->updateOrCreate([
            'documentable_id' => $this->user->id,
            'documentable_type' => get_class($this->user),
            'type' => 'id_card_1',
        ], [
            'path' => $frontIdPath,
            'name' => $name_front_id,
        ]);

        if (isset($this->data['back_id'])) {
            $backIdPath = $this->storeFile($this->data['back_id'], 'storage/temp-user-documents');
            $name_back_id = $this->data['back_id']->getClientOriginalName() ?? 'back_id';

            TemporaryUserDocument::query()->updateOrCreate([
                'documentable_id' => $this->user->id,
                'documentable_type' => get_class($this->user),
                'type' => 'id_card_2',
            ], [
                'path' => $backIdPath,
                'name' => $name_back_id,
            ]);
        }

        $utilityBillPath = $this->storeFile($this->data['utility_bill'], 'storage/temp-user-documents');
        $name_utility_bill = $this->data['utility_bill']->getClientOriginalName() ?? 'utility_bill';

        TemporaryUserDocument::query()->updateOrCreate([
            'documentable_id' => $this->user->id,
            'documentable_type' => get_class($this->user),
            'type' => 'utility_bill',
        ], [
            'path' => $utilityBillPath,
            'name' => $name_utility_bill,
        ]);

        if (isset($this->data['additional_document_one'])) {
            $additionalDocPath = $this->storeFile($this->data['additional_document_one'], 'storage/temp-user-documents');
            $name_additional_doc = $this->data['additional_document_one']->getClientOriginalName() ?? 'additional_document_one';

            TemporaryUserDocument::query()->updateOrCreate([
                'documentable_id' => $this->user->id,
                'documentable_type' => get_class($this->user),
                'type' => 'others',
            ], [
                'path' => $additionalDocPath,
                'name' => $name_additional_doc,
            ]);
        }

        if (isset($this->data['additional_document_two'])) {
            $additionalDocPath = $this->storeFile($this->data['additional_document_two'], 'storage/temp-user-documents');
            $name_additional_doc = $this->data['additional_document_two']->getClientOriginalName() ?? 'additional_document_two';

            TemporaryUserDocument::query()->updateOrCreate([
                'documentable_id' => $this->user->id,
                'documentable_type' => get_class($this->user),
                'type' => 'others',
                'path' => $additionalDocPath,
            ], [
                'name' => $name_additional_doc,
            ]);
        }

        dispatch(new IdwiseUploadTemporaryUserDocumentJob($this->user));
    }

    private function storeExtraData(): void
    {
        $userExtra = UserExtra::firstOrNew(['user_id' => $this->user->id]);
        $userExtra->citizenship_confirmed_at = $this->data['is_us_citizen'] ? now() : null;
        $userExtra->save();

        Application::updateApplicationStrength('terms_and_conditions', $this->user);
    }

    private function storeNewTradingAccountOrder(): void
    {
        $orderType = resolve(OrderTypeRepositoryInterface::class)->findBy(
            column: 'key',
            value: 'open_a_real_account'
        );

        $role = Role::assigneeBasedWorkflow('order', 'open_a_real_account', $this->user->application->affiliate_website_id);

        $order = Order::query()->updateOrCreate([
            'user_id' => $this->user->id,
            'application_id' => $this->user->application_id,
            'order_type_id' => $orderType->id,
            'status' => Order::STATUS_PENDING,
            'created_at' => now(),
        ], [
            'role_id' => $role->id,
            'ip_address' => ip_address(),
            'executed_by' => auth()->user()?->id,
            'extra_data' => [
                'password' => random_password(),
                'is_requested_from_agent' => true,
                'agent_number' => $this->data['agent_number'],
                'trading_platform_id' => $this->data['trading_platform_id'],
            ],
        ]);

        if (!$this->is_user_exists) {
            MailHelper::sendOrderNotification($order);
        }
    }

    private function updateTheApplicationVerificationOrder(): void
    {
        $orderType = resolve(OrderTypeRepositoryInterface::class)->findBy(
            column: 'key',
            value: 'application_verification'
        );

        $assignRole = Role::assigneeBasedWorkflow('order', 'application_verification', $this->user->application->affiliate_website_id);

        Order::query()->updateOrCreate([
            'user_id' => $this->user->id,
            'application_id' => $this->user->application_id,
            'order_type_id' => $orderType->id,
            'status' => Order::STATUS_PENDING,
        ], [
            'role_id' => $assignRole->id,
            'ip_address' => ip_address(),
            'executed_by' => auth()->user()?->id ?? $this->user->id,
            'extra_data' => [
                'agent_number' => $this->data['agent_number'],
                'password' => random_password(),
                'is_requested_from_agent' => true,
                'trading_platform_id' => $this->data['trading_platform_id'],
            ],
        ]);
    }
}
