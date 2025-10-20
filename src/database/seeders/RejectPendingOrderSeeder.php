<?php

namespace Database\Seeders;

use App\Mail\RejectAccountApplication;
use App\Models\EmailTag;
use App\Models\Order;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Mail;
use Throwable;

class RejectPendingOrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $orders = Order::query()
            ->whereHas('application', function ($query) {
                $query->whereHas('affiliateWebsite', function ($q) {
                    $q->where('iso', 'global');
                });
                $query->whereHas('user.country', function ($q) {
                    $q->whereIn('name', ['Indonesia', 'Philippines', 'Bangladesh', 'Nigeria', 'Pakistan', 'Vietnam', 'Singapore', 'Malaysia']);
                });
            })
            ->whereHas('orderType', function ($query) {
                $query->where('key', 'application_verification');
            })
            ->status(Order::STATUS_PENDING)
            ->with([
                'user.language:id,abbreviation',
                'application'
            ])
            ->get();

        if (!$orders->count()) {
            $this->command->info('No pending orders found for rejection based on the specified criteria.');

            return;
        }

        $emailTag = EmailTag::query()->where('key', 'Unsupported/Restricted Country')->first();

        if (!$emailTag) {
            $this->command->error('EmailTag with key "Unsupported/Restricted Country" not found. Seeder aborted.');

            return;
        }

        foreach ($orders as $order) {
            try {
                $order->status = Order::STATUS_REJECTED;
                $order->email_tag_id = $emailTag->id;
                $order->comment = rip_tags($emailTag->comment);
                $order->save();

                $this->command->info("Order ID {$order->id} has been rejected due to country-related restrictions.");

                $application = $order->application;
                $application->approved = '-1';
                $application->completed = '0';
                $application->save();

                $user_locale = $order->user->language?->abbreviation ?? 'en';

                Mail::to($order->user->email)
                    ->locale($user_locale)
                    ->send(new RejectAccountApplication($order->user, $emailTag->text, $user_locale));

                $this->command->info("Application ID {$order->application_id} associated with Order ID {$order->id} has been updated to rejected status.");
            } catch (Throwable $e) {
                $this->command->error("Failed to send rejection email to {$order->user->email}: " . $e->getMessage());
            }
        }
    }
}
