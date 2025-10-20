<?php

namespace Database\Seeders;

use App\Jobs\IdwiseUploadTemporaryUserDocumentJob;
use App\Models\User;
use Illuminate\Database\Seeder;

class UploadMissingIDWiseDocuments extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()
            ->whereHas('application', function ($q) {
                $q->referralSource('5'); // Expo Dubai 2025
            })
            ->whereHas('temporaryUserDocument')
            ->whereDoesntHave('userDocument')
            ->each(function ($user) {
                dispatch(new IdwiseUploadTemporaryUserDocumentJob($user));
            });
    }
}
