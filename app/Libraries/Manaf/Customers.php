<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Customers
 *
 * @author l.alenooz
 */

namespace App\Libraries\Manaf;

use App\Models\Application;
use App\Models\ErrorLog;
use App\Models\ManafActivityLog;
use App\Models\ManafApplication;
use App\Models\MtAccount;
use Illuminate\Support\Fluent;
use Illuminate\Support\Str;

class Customers extends Manaf
{
    // application_id
    public function AddSpecificAccountTypesByCustomer($params)
    {
        return $this->execute('api/addSpecificAccountTypesByAccountNumber', 'POST', $params);
    }

    // manaf id
    public function mt_update($mt_account)
    {
        $exist = $this->getCustomerByTradeNumber($mt_account->login);

        if (!$exist['success']) {
        }
    }

    public function getCustomerByTradeNumber($trade_number)
    {
        return $this->execute('api/GetCustomerByTradeNumber', 'POST', urlItem: $trade_number);
    }

    public function getParametersFromObject($object, $method = null): array
    {
        if (!in_array($method, ['insert', 'update', 'addspecificaccounttypesbyaccountnumber'])) {
            return [];
        }

        return match (strtolower($method)) {
            'insert' => $this->prepareInsertParams($object),
            'update' => $this->prepareUpdateParams($object),
            'addspecificaccounttypesbyaccountnumber' => $this->prepareAccountTypesParams($object),
            default => [],
        };
    }

    protected function prepareInsertParams($object): array
    {
        $application = $object instanceof Application ? $object : $object->application;
        $user = $application->mainUser;

        if (!$user) {
            $this->logUserError($application);

            return [];
        }

        $kycData = $this->buildKYCData($user);

        $mainAccountNumber = null;

        $firstRealAccount = $application
            ->mtAccount()
            ->whereRelation('mtGroup', 'account_type', 'real')
            ->first();

        if ($firstRealAccount) {
            $manafLogAlreadyExists = ManafActivityLog::query()
                ->created()
                ->forModel($firstRealAccount)
                ->exists();

            if (!$manafLogAlreadyExists) {
                ManafActivityLog::logCreated($firstRealAccount);
            }

            $mainAccountNumber = $firstRealAccount?->login;
        }

        return [
            'accountType' => 3,
            'tradingPlatform' => 1,
            'forexTradeNumber' => $mainAccountNumber,
            'information' => $this->buildInformationData($application, $user),
            ...$kycData
        ];
    }

    private function prepareUpdateParams($object): array
    {
        $application = $object instanceof Application ? $object : $object->application;
        $user = $application->mainUser;

        if (!$user) {
            $this->logUserError($application);

            return [];
        }

        $manafApplicationId = $this->getManafApplicationId($application);
        $customerResponse = $this->getCustomerById($manafApplicationId);
        $customer = data_get($customerResponse, 'data.0', []);

        if (blank($customer) && (isset($customerResponse['success']) && !$customerResponse['success'])) {
            $params = $this->prepareInsertParams($application);
            $this->insert($params);

            return [];
        }

        $manafApplication = new Fluent($customer);

        $individualKyc = new IndividualKYC($manafApplication);
        $individualKycParams = $individualKyc->getParametersFromObject($application);
        $individualKycResponse = $individualKyc->update($individualKycParams);

        if (array_key_exists('success', $individualKycResponse) && !$individualKycResponse['success']) {
            $individualKyc->insert($individualKycParams);
        }

        $this->updateMtAccounts($application);

        $manafLogAlreadyExists = ManafActivityLog::query()
            ->updated()
            ->forModel($application)
            ->exists();

        if (!$manafLogAlreadyExists) {
            ManafActivityLog::logUpdated($application);
        }

        return [
            'id' => $manafApplication?->id,
            'accountNumber' => $manafApplication?->accountNumber,
            'birthDate' => $user->birthdate ?? null,
            'country' => $user->country_id,
            'city' => $user->userExtra?->province_id,
            'address' => $user->address,
            'email' => $user->email,
            'phone' => $user->phone,
            'title' => $user->userExtra?->user_title_id ?? 1,
            'nationality' => $user->citizenship_id,
            'gender' => (string) ($application->company()->exists() ? 3 : ($user->gender_id ?? 1)),
            'documentType' => ($user->userExtra?->passport_id) ? 3 : 1,
            'documentNo' => $user->userExtra->document_number ?? $user->userExtra?->passport_id,
            'documentIssuePlace' => $user->userExtra->place_of_issue ?? null,
            'documentIssueDate' => $user->userExtra->date_of_issue ?? null,
            'documentExpiryDate' => $user->userExtra->expiry_date ?? null,
            'LastUpdate' => now()->toDateTimeString(),
        ];
    }

    private function prepareAccountTypesParams($object): array
    {
        if (!$object instanceof MtAccount) {
            $object = $object->mtAccount;
        }

        $customerId = $object->manafApplication?->manaf_application_id;
        $customer = $this->getCustomerById($customerId);
        $customerAccountNumber = data_get($customer, 'data.0.accountNumber');
        $mtAccountType = $object->mtGroup?->cashback ? 'cashback' : $object->mtGroup?->account_type;

        return [
            'tradingPlatform' => 1,
            'customer' => $customerId,
            'accountNumber' => $customerAccountNumber,
            'accountTypesNumbers' => $this->getMatchedAccountTypeNumber($mtAccountType, $customerId),
            'isIBCustomer' => 0,
            'forexTradeNumbers' => trim($object->login),
        ];
    }

    private function logUserError($object): void
    {
        ErrorLog::query()->create([
            'error' => 'manaf user not found',
            'request' => json_encode($object->toArray()),
        ]);
    }

    private function buildKYCData($user): array
    {
        if ($user->application?->company) {
            return [
                'entityKYC' => [
                    'id' => $user->application->id,
                    'customerType' => 1,
                    'companyType' => $user->application->company->company_type_id,
                    'sector' => $user->application->company?->company_type_id,
                    'notAccountBeneficiary' => false,
                    'hasAuthority' => true,
                    'riskLevel' => 1,
                    'identifierPhone' => $user->phone,
                    'lastUpdateDate' => $user->application->updated_at->toDateTimeString(),
                    'taxCountry' => 1,
                    'establishmentCountry' => $user->application->company->country_id ?: $user->country_id,
                ],
            ];
        }

        return [
            'IndividualKYC' => [
                'id' => $user->application->id,
                'customer' => $user->application->id,
                'hasAuthority' => $user->userExtra?->politically_person == 1,
                'notAccountBeneficiary' => $user->userExtra?->trading_on_behalf == 1,
                'sourcesOfIncome' => $user->getUserAnnualIncome(1),
                'relativeToCustomer' => 0,
                'resedent' => ($user->country_id == $user->citizenship_id) ? 1 : 0,
                'riskLevel' => 1,
                'lastUpdateDate' => $user->updated_at->toDateTimeString(),
                'customerType' => 1,
                'relativeToEmployee' => 0,
                'sector' => $user->userExtra?->business_sector_id,
                'job' => $user->userExtra?->professionalism?->id,
                'workCountry' => $user->userExtra?->business_country_id,
                'workCity' => $user->userExtra?->business_province_id,
                'jobTitle' => $user->userExtra?->job_title,
                'WorkPlace' => $user->userExtra?->business_facility_name,
                'WorkAddress' => $user->userExtra?->business_address,
                'residentCountry' => $user->country_id,
                'residentCity' => $user->userExtra?->province_id,
            ],
        ];
    }

    private function buildInformationData($object, $user): array
    {
        $user->refresh();

        $getValueOrDefault = function ($value, $default) {
            $value = str($value)->squish()->trim()->toString();
            $default = str($default)->squish()->trim()->toString();

            return !blank($value) ? $value : $default;
        };

        return [
            'accountNumber' => $object->id,
            'customerNameAr' => $getValueOrDefault($user->userExtra?->arabic_full_name, $user->full_name),
            'shortNameAr' => $getValueOrDefault($user->userExtra?->arabic_full_name, $user->full_name),
            'customerNameEn' => $getValueOrDefault($user->userExtra?->english_full_name, $user->full_name),
            'shortNameEn' => $getValueOrDefault($user->userExtra?->english_full_name, $user->full_name),
            'nationalNumber' => $user->userExtra?->id_number ?? null,
            'title' => $user->userExtra?->user_title_id ?? 1,
            'nationality' => $user->citizenship_id,
            'gender' => (string) ($object->company()->exists() ? 3 : ($user->gender_id ?? 1)),
            'birthDate' => $user->birthdate ?? null,
            'documentType' => ($user->userExtra?->passport_id) ? 3 : 1,
            'documentNo' => $user->userExtra->document_number ?? $user->userExtra?->passport_id,
            'documentIssuePlace' => $user->userExtra->place_of_issue ?? null,
            'documentIssueDate' => $user->userExtra->date_of_issue ?? null,
            'documentExpiryDate' => $user->userExtra->expiry_date ?? null,
            'country' => $user->country_id,
            'city' => $user->userExtra?->province_id,
            'address' => $user->address,
            'email' => $user->email,
            'phone' => $user->phone,
            'fax' => null,
            'cellular' => null,
            'notes' => null,
            'sendEmail' => false,
            'sendFax' => false,
            'sendSMS' => false,
            'classification' => 3,
            'deliverByHand' => 0,
            'deliveredByHands' => 0,
            'transactionValueDays' => 0,
            'printInEnglish' => 1,
            'documentsChecked' => 1,
            'costType' => 0,
            'branch' => 1,
            'bankBranch' => null,
            'isIBCustomer' => false,
            'isInteractiveBroker' => false,
            'relationshipManager' => null,
            'isCompanyPortfolio' => false,
            'managedPortfolio' => false,
            'marginable' => false,
        ];
    }

    public function getCustomerById($id = null): array
    {
        return $this->execute('api/GetCustomers', 'POST', urlItem: $id);
    }

    public function insert($params): array
    {
        $applicationId = data_get($params, 'information.accountNumber');
        $application = Application::query()->find($applicationId);

        $response = $this->execute('api/InsertCustomer', 'POST', $params);

        if (!$response || !isset($response['success']) || !$response['success']) {
            return $response;
        }

        if (Str::contains(data_get($response, 'message'), 'Define Success with Error')) {
            return $response;
        }

        if (Str::contains(data_get($response, 'data.0'), 'AccountNumber is already exist')) {
            $customer = $this->getByAccountNumber($applicationId);
            $id = data_get($customer, 'data.0.id');
            $kycId = $this->getManafIndividualKycIdWithNoApplication($id);
        } else {
            $id = data_get($response, 'data.resultList.0');
            $id = str_replace(' ', '', explode(':', $id)[1]);
            $kycId = data_get($response, 'data.resultList.1');
            $kycId = str_replace(' ', '', explode(':', $kycId)[1]);
        }

        if (!$id) {
            return [];
        }

        ManafApplication::query()
            ->updateOrCreate(
                [
                    'manaf_application_id' => $id,
                    'application_id' => $application->id,
                ],
                [
                    'individual_kyc_id' => $kycId,
                ]
            );

        $manafLogAlreadyExists = ManafActivityLog::query()
            ->created()
            ->forModel($application)
            ->exists();

        if (!$manafLogAlreadyExists) {
            ManafActivityLog::logCreated($application);
        }

        $this->updateMtAccounts($application, $params);

        return $response;
    }

    public function getByAccountNumber($accountNumber): array
    {
        return $this->execute('api/GetCustomerByAccountNumber', 'POST', [], $accountNumber);
    }

    private function updateMtAccounts(Application $application, array $params = []): void
    {
        $mtAccounts = MtAccount::query()
            ->with(['mtGroup', 'manafActivityLogs'])
            ->whereDoesntHave('manafActivityLogs')
            ->where('application_id', $application->id)
            ->when(array_key_exists('forexTradeNumber', $params) && $params['forexTradeNumber'], function ($query) use ($params) {
                $query->whereNot('login', $params['forexTradeNumber']);
            })
            ->whereHas('mtGroup', function ($g) {
                $g->whereIn('account_type', ['real', 'wallet']);
            })
            ->orderBy('id')
            ->get();

        if ($mtAccounts->isEmpty()) {
            return;
        }

        $manafApplicationId = $application->manafApplication?->manaf_application_id;
        $customerResponse = $this->getCustomerById($manafApplicationId);
        $customerAccountNumber = data_get($customerResponse, 'data.0.accountNumber');

        foreach ($mtAccounts as $mtAccount) {
            $mtAccountType = $mtAccount?->mtGroup?->cashback ? 'cashback' : $mtAccount?->mtGroup?->account_type;

            $accountTypesNumbers = $this->getMatchedAccountTypeNumber($mtAccountType, $manafApplicationId);

            $this->addspecificaccounttypesbyaccountnumber([
                'tradingPlatform' => 1,
                'customer' => $manafApplicationId,
                'accountNumber' => $customerAccountNumber,
                'accountTypesNumbers' => $accountTypesNumbers,
                'isIBCustomer' => 0,
                'forexTradeNumbers' => trim($mtAccount->login),
            ]);

            ManafActivityLog::logCreated($mtAccount);
        }
    }

    private function getMatchedAccountTypeNumber($mt_account_type = null, $customerId = null): ?string
    {
        $accountTypes = resolve(CustomerAccountsTypes::class)->getDetailsByCustomerID($customerId);
        $accountTypes = collect(data_get($accountTypes, 'data', []));

        $existingTradingAccountsCount = $accountTypes
            ->whereNotIn('accountTypeNumber', [111, 112, 113, 114, 115, 199])
            ->count();

        $existingNonTradingAccountsCount = $accountTypes
            ->whereIn('accountTypeNumber', [111, 112, 113, 114, 115])
            ->count();

        return match ($mt_account_type) {
            'wallet' => '199',
            'cashback' => match ($existingNonTradingAccountsCount) {
                0 => '111',
                1 => '112',
                2 => '113',
                3 => '114',
                default => '115',
            },
            default => match ($existingTradingAccountsCount) {
                0 => '5000',
                1 => '5001',
                2 => '5002',
                3 => '5003',
                default => '5004',
            },
        };
    }

    public function addspecificaccounttypesbyaccountnumber($params): array
    {
        return $this->execute('api/addSpecificAccountTypesByAccountNumber', 'POST', $params);
    }

    public function update($params): array
    {
        return $this->execute('api/UpdateCustomer', 'POST', $params);
    }
}
