<?php

/**
 * Description of IndividualKYC
 */

namespace App\Libraries\Manaf;

use App\Models\ManafApplication;

class IndividualKYC extends Manaf
{
    public function __construct(public $manafApp)
    {
        parent::__construct();
    }

    public function getAll(): array
    {
        return $this->execute('api/GetIndividualKYC', 'POST');
    }

    public function insert(array $params): array
    {
        $response = $this->execute('api/InsertIndividualKYC', 'POST', $params);

        if ($response['success'] == 'true') {
            ManafApplication::query()->where('manaf_application_id', $this->manafApp->id)->update([
                'individual_kyc_id' => $response['data'],
            ]);
        }

        return $response;
    }

    public function update(array $params): array
    {
        return $this->execute('api/UpdateIndividualKYC', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/DeleteIndividualKYC', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        $user = $object->mainUser;

        $individual_kyc_id = $this->getManafIndividualKycId($object);

        if (!$individual_kyc_id) {
            $response = $this->insert([
                'id' => $this->manafApp->id,
                'customer' => $this->manafApp->id,
                'hasAuthority' => $user->userExtra?->politically_person == 1,
                'notAccountBeneficiary' => false,
                'relativeToCustomer' => 0,
                'resedent' => ($user?->country_id == $user?->citizenship_id) ? 1 : 0,
                'riskLevel' => 1,
                'lastUpdateDate' => $object->updated_at->toDateTimeString(),
                'customerType' => 1,
                'relativeToEmployee' => 0,
                'sector' => $user->userExtra?->business_sector_id,
                'job' => $user->userExtra?->professionalism?->id,
                'workCountry' => $user->userExtra?->business_country_id,
                'workCity' => $user->userExtra?->business_province_id,
                'jobTitle' => $user->userExtra?->job_title,
                'WorkPlace' => $user->userExtra?->business_facility_name,
                'Job' => $user->userExtra?->business_facility_name,
                'WorkAddress' => $user->userExtra?->business_address,
                'residentCountry' => $user->country_id,
                'residentCity' => $user->userExtra->province_id,
            ]);
        }

        return [
            'id' => $response['data'] ?? $individual_kyc_id,
            'sourcesOfIncome' => $user->getUserAnnualIncome(1),
            'customer' => $this->manafApp->id,
            'hasAuthority' => $user->userExtra?->politically_person == 1,
            'notAccountBeneficiary' => false,
            'relativeToCustomer' => 0,
            'resedent' => ($user?->country_id == $user?->citizenship_id) ? 1 : 0,
            'riskLevel' => 1,
            'lastUpdateDate' => $object->updated_at->toDateTimeString(),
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
            'residentCity' => $user->userExtra->province_id,
        ];
    }
}
