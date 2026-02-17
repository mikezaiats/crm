<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use App\Mail\AnnouncementEmails;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Throwable;

class SendNotificationToUsersJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    protected $userIds;

    protected $mail_notifier;

    public function __construct($userIds, $mail_notifier)
    {
        $this->userIds = $userIds;
        $this->mail_notifier = $mail_notifier;
    }

    public function handle()
    {
        $users = User::query()
              ->whereIn('id', $this->userIds)
              ->with([
                  'application.affiliateWebsite:id,name',
                  'language:id,abbreviation',
              ])->get();

        foreach ($users as $user) {
            try {
                // Sanitize the email address by removing non-standard characters
                $email = filter_var($user->email, FILTER_SANITIZE_EMAIL);
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    continue; // Skip this iteration if the email is not valid
                }

                $language = $user->language->abbreviation ?? 'en';

                $mail_notifierCloned = clone $this->mail_notifier;
                $translation = $mail_notifierCloned->translationObject($language);
                $affiliate_website = $user->application->affiliateWebsite->name ?? null;

                if (!$affiliate_website) {
                    continue;
                }

                Mail::to($email)->locale($language)->send(
                    new AnnouncementEmails($translation->title, $translation->message, $affiliate_website, $language)
                );

                $this->mail_notifier->increment('sent');
            } catch (Throwable $e) {
                report_error(['table_name' => 'send_notification_to_users'], $e);

                continue;
            }
        }
    }
}
