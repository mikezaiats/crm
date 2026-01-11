<?php

namespace App\Traits;

use App\Jobs\ManafIntegrationJob;
use App\Libraries\Manaf\Customers;
use App\Libraries\Manaf\IndividualKYC;
use App\Models\Application;

trait ManafIntegration
{
    public function integrationWithManaf($class, $object, $method, $determine_by_method = false)
    {
        if (!config('services.manaf.enabled')) {
            return;
        }

        ManafIntegrationJob::dispatch($class, $object, $method, $determine_by_method);
    }

    public function getManafApplicationId(Application $application)
    {
        return $application->manafApplication()->exists() ? $application->manafApplication->manaf_application_id : false;
    }

    public function getManafIndividualKycId(Application $application)
    {
        return $application->manafApplication()->exists() ? $application->manafApplication->individual_kyc_id : false;
    }

    public function getManafIndividualKycIdWithNoApplication($manaf_id)
    {
        $individual_kyc = new IndividualKYC(null);
        $individual_kyc->getAll();

        # search for the individual kyc id
        $data = collect($individual_kyc->getAll()['data'])->where('customer', $manaf_id)->first();

        return $data['id'];
    }

    public function insertApplicationToManaf(Application $application)
    {
        $this->integrationWithManaf(
            class :Customers::class,
            object:$application,
            method:'insert',
            determine_by_method:true
        );
    }

    public function getNationalNumber($object)
    {
        return $object instanceof Application ? $object->mainUser?->userExtra?->id_number : $object->userExtra?->id_number;
    }
}
