<?php

namespace Database\Seeders;

use App\Models\Application;
use Carbon\Carbon;
use App\Models\User;
use App\Models\UserExtra;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class MigrateSignedDocsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $notSignedAppIds = Application::query()->doesntSignLegalDocs()->pluck('id')->toArray();

        if (empty($notSignedAppIds)) {
            $this->command->alert('No applications found that do not sign legal docs.');

            return;
        }

        foreach ($notSignedAppIds as $appId) {
            $this->processApplication($appId);
        }
    }

    /**
     * Process a single application ID by updating its user's legal doc date.
     */
    protected function processApplication(string $appId): void
    {
        $files = Storage::disk('s3')->files("storage/signed-legal-forms/{$appId}");

        if (empty($files)) {
            $this->command->warn("No signed files found for application ID: {$appId}");

            return;
        }

        // Get the latest modified file timestamp
        $latestModified = collect($files)->map(function ($file) {
            return Storage::disk('s3')->lastModified($file);
        })->max();

        if (!$latestModified) {
            $this->command->warn("Unable to get modified timestamp for application ID: {$appId}");

            return;
        }

        $signedAt = Carbon::createFromTimestamp($latestModified)->format('Y-m-d H:i:s');

        $user = User::with('userExtra')->where('application_id', $appId)->first();

        if (!$user) {
            $this->command->warn("User not found for application ID: {$appId}");

            return;
        }

        $userExtra = $user->userExtra ?? new UserExtra(['user_id' => $user->id]);

        $userExtra->legal_docs_signed_at = $signedAt;
        $userExtra->save();

        $this->command->info("Updated user ID: {$user->id} with legal_docs_signed_at: {$signedAt}");
    }
}
