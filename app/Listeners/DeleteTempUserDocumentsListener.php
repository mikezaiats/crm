<?php

namespace App\Listeners;

use App\Events\User\UserApplicationApproved;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Storage;

class DeleteTempUserDocumentsListener implements ShouldQueueAfterCommit
{
    use InteractsWithQueue;

    public function viaQueue(): string
    {
        return config('queue.queues_names.web.long_run');
    }

    /**
     * Handle the event.
     */
    public function handle(UserApplicationApproved $event): void
    {
        $application = $event->application;
        $user = $application->mainUser;
        $tempDocuments = $user->temporaryDocuments;
        $company = $application->company;

        if ($company) {
            $companyManagers = $company->companyManagers;
            if ($companyManagers) {
                foreach ($companyManagers as $manager) {
                    $tempDocuments = $tempDocuments->merge($manager->temporaryDocuments);
                }
            }

            $companyHoldersOwners = $company->companyHoldersOwners;
            if ($companyHoldersOwners) {
                foreach ($companyHoldersOwners as $holderOwner) {
                    $tempDocuments = $tempDocuments->merge($holderOwner->temporaryDocuments);
                }
            }

            $companyAuthorizedIndividuals = $company->companyIndividuals;
            if ($companyAuthorizedIndividuals) {
                foreach ($companyAuthorizedIndividuals as $individual) {
                    $tempDocuments = $tempDocuments->merge($individual->temporaryDocuments);
                }
            }

            $companyAuthorizedSignatories = $company->companySignatories;
            if ($companyAuthorizedSignatories) {
                foreach ($companyAuthorizedSignatories as $signatory) {
                    $tempDocuments = $tempDocuments->merge($signatory->temporaryDocuments);
                }
            }
        }

        foreach ($tempDocuments as $tempDocument) {
            $tempDocument->delete();
            Storage::delete("storage/temp-user-documents/{$tempDocument->path}");
        }
    }
}
