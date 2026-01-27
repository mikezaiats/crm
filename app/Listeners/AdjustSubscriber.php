<?php

namespace App\Listeners;

use App\Events\IDWise\IDWiseJourneyCompleted;
use App\Events\KYC\FullKYCCompleted;
use App\Events\KYC\KYCVerified;
use App\Events\PaymentGateway\UserPaymentGatewaySelected;
use App\Events\Transaction\DepositApproved;
use App\Events\Transaction\DepositRejected;
use App\Events\Transaction\WithdrawalApproved;
use App\Events\Transaction\WithdrawalRejected;
use App\Events\User\UserEmailVerified;
use App\Events\User\UserOTPSent;
use App\Events\User\UserPhoneVerified;
use App\Events\User\UserRegistered;
use App\Models\AdjustEvent;
use App\Models\User;
use App\Models\UserMobileDevice;
use App\Services\AdjustService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Events\Dispatcher;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Fluent;
use Illuminate\Support\Str;

class AdjustSubscriber implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 2;

    private ?string $deviceToken = null;

    protected ?Fluent $eventTokenMap = null;

    public function viaQueue(): string
    {
        return config('queue.queues_names.web.third_party');
    }

    /**
     * Lazy load the event token map from the database.
     * This prevents database queries during application bootstrap.
     */
    private function getEventTokenMap(): ?Fluent
    {
        if ($this->eventTokenMap !== null) {
            return $this->eventTokenMap;
        }

        if (!Schema::hasTable('adjust_events')) {
            return null;
        }

        $eventTokenMap = AdjustEvent::query()
            ->pluck('event_token', 'event_name')
            ->toArray();

        $this->eventTokenMap = new Fluent($eventTokenMap);

        return $this->eventTokenMap;
    }

    public function subscribe(Dispatcher $events): array
    {
        if (!config('services.adjust.enabled')) {
            return [];
        }

        return [
            DepositApproved::class => 'handleDepositApproved',
            DepositRejected::class => 'handleDepositRejected',
            WithdrawalApproved::class => 'handleWithdrawalApproved',
            WithdrawalRejected::class => 'handleWithdrawalRejected',
            UserRegistered::class => 'handleUserRegistered',
            KYCVerified::class => 'handleKYCVerified',
            FullKYCCompleted::class => 'handleFullKYCCompleted',
            UserEmailVerified::class => 'handleUserEmailVerified',
            UserPhoneVerified::class => 'handleUserPhoneVerified',
            UserPaymentGatewaySelected::class => 'handleUserPaymentGatewaySelected',
            UserOTPSent::class => 'handleUserOTPSent',
            IDWiseJourneyCompleted::class => 'handleIDWiseJourneyCompleted',
        ];
    }

    private function markAsFailed(array $response, string $event): void
    {
        $error = data_get($response, 'error', 'Unknown error');

        if (Str::contains($error, 'Ignoring event')) {
            $this->job->delete();

            return;
        }

        if (str($error)->contains(['Device not found', 'contain device identifiers'])) {
            if ($this->attempts() >= $this->tries) {
                $this->job->delete();

                return;
            }

            $this->release(now()->addMinutes(5));

            return;
        }

        if ($this->deviceToken) {
            $this->fail("Adjust event failed (Device ID: {$this->deviceToken} / Event: $event / Error:{$error})");
        } else {
            $this->fail("Adjust event failed (Event: $event / Error:{$error})");
        }
    }

    private function getMobileDevice(User $user): UserMobileDevice|null
    {
        $mobileDevice = $user->mobileDevices()->latest()->first();

        if ($mobileDevice) {
            $this->deviceToken = $mobileDevice->device_token;
        }

        return $mobileDevice;
    }

    ### Event Handlers ###
    public function handleDepositApproved(DepositApproved $event): void
    {
        $transaction = $event->transaction;

        if ($transaction->status !== '1') {
            return;
        }

        $adjustDevice = $this->getMobileDevice($transaction->user);

        if (!$adjustDevice) {
            return;
        }

        $eventTokenMap = $this->getEventTokenMap();

        if (!$eventTokenMap) {
            return;
        }

        $adjustService = resolve(AdjustService::class, [
            'deviceToken' => $adjustDevice->device_token,
            'deviceType' => $adjustDevice->device_type,
        ]);

        if ($transaction->isFirstDeposit()) {
            $response = $adjustService->sendEvent(
                eventToken: $eventTokenMap['first_deposit_completed'],
                params: [
                    'currency' => $transaction->recCurrency?->code,
                    'amount' => $transaction->amount,
                    'application_id' => $transaction->application_id,
                    'transaction_id' => $transaction->id,
                ]
            );

            if (!$response['success']) {
                $this->markAsFailed($response, 'first_deposit_completed');
            }

            $eventName = match (true) {
                $transaction->amount >= 10 && $transaction->amount < 50 => 'ftd_10_up_to_50',
                $transaction->amount >= 50 && $transaction->amount < 100 => 'ftd_50_up_to_100',
                $transaction->amount >= 100 => 'ftd_100_and_above',
                default => null,
            };

            if (isset($eventName)) {
                $response = $adjustService->sendEvent(
                    eventToken: $eventTokenMap[$eventName],
                    params: [
                        'currency' => $transaction->recCurrency?->code,
                        'amount' => $transaction->amount,
                        'application_id' => $transaction->application_id,
                        'transaction_id' => $transaction->id,
                    ]
                );

                if (!$response['success']) {
                    $this->markAsFailed($response, $eventName);
                }
            }
        }

        $response = $adjustService->sendEvent(
            eventToken: $eventTokenMap['deposit_approved'],
            params: [
                'currency' => $transaction->recCurrency?->code,
                'amount' => $transaction->amount,
                'application_id' => $transaction->application_id,
                'transaction_id' => $transaction->id,
            ]
        );

        if (!$response['success']) {
            $this->markAsFailed($response, 'deposit_approved');
        }
    }

    public function handleDepositRejected(DepositRejected $event): void
    {
        $transaction = $event->transaction;

        if ($transaction->status !== '-1') {
            return;
        }

        $adjustDevice = $this->getMobileDevice($transaction->user);

        if (!$adjustDevice) {
            return;
        }

        $eventTokenMap = $this->getEventTokenMap();

        if (!$eventTokenMap) {
            return;
        }

        $adjustService = resolve(AdjustService::class, [
            'deviceToken' => $adjustDevice->device_token,
            'deviceType' => $adjustDevice->device_type,
        ]);

        $response = $adjustService->sendEvent(
            eventToken: $eventTokenMap['deposit_rejected'],
            params: [
                'currency' => $transaction->recCurrency?->code,
                'amount' => $transaction->amount,
                'application_id' => $transaction->application_id,
                'transaction_id' => $transaction->id,
            ]
        );

        if (!$response['success']) {
            $this->markAsFailed($response, 'deposit_rejected');
        }
    }

    public function handleUserRegistered(UserRegistered $event): void
    {
        $user = $event->user;

        $adjustDevice = $this->getMobileDevice($user);

        if (!$adjustDevice) {
            return;
        }

        $eventTokenMap = $this->getEventTokenMap();

        if (!$eventTokenMap) {
            return;
        }

        $adjustService = resolve(AdjustService::class, [
            'deviceToken' => $adjustDevice->device_token,
            'deviceType' => $adjustDevice->device_type,
        ]);

        $response = $adjustService->sendEvent(
            eventToken: $eventTokenMap['account_registered']
        );

        if (!$response['success']) {
            $this->markAsFailed($response, 'account_registered');
        }
    }

    public function handleKYCVerified(KYCVerified $event): void
    {
        $application = $event->application;

        $adjustDevice = $this->getMobileDevice($application->mainUser);

        if (!$adjustDevice) {
            return;
        }

        $eventTokenMap = $this->getEventTokenMap();

        if (!$eventTokenMap) {
            return;
        }

        $adjustService = resolve(AdjustService::class, [
            'deviceToken' => $adjustDevice->device_token,
            'deviceType' => $adjustDevice->device_type,
        ]);

        $response = $adjustService->sendEvent(
            eventToken: $eventTokenMap['kyc_verified']
        );

        if (!$response['success']) {
            $this->markAsFailed($response, 'kyc_verified');
        }
    }

    public function handleFullKYCCompleted(FullKYCCompleted $event): void
    {
        $application = $event->application;

        $adjustDevice = $this->getMobileDevice($application->mainUser);

        if (!$adjustDevice) {
            return;
        }

        $eventTokenMap = $this->getEventTokenMap();

        if (!$eventTokenMap) {
            return;
        }

        $adjustService = resolve(AdjustService::class, [
            'deviceToken' => $adjustDevice->device_token,
            'deviceType' => $adjustDevice->device_type,
        ]);

        $response = $adjustService->sendEvent(
            eventToken: $eventTokenMap['full_kyc_completed']
        );

        if (!$response['success']) {
            $this->markAsFailed($response, 'full_kyc_completed');
        }
    }

    public function handleWithdrawalApproved(WithdrawalApproved $event): void
    {
        $transaction = $event->transaction;

        if ($transaction->status !== '1') {
            return;
        }

        $adjustDevice = $this->getMobileDevice($transaction->user);

        if (!$adjustDevice) {
            return;
        }

        $eventTokenMap = $this->getEventTokenMap();

        if (!$eventTokenMap) {
            return;
        }

        $adjustService = resolve(AdjustService::class, [
            'deviceToken' => $adjustDevice->device_token,
            'deviceType' => $adjustDevice->device_type,
        ]);

        $response = $adjustService->sendEvent(
            eventToken: $eventTokenMap['withdrawal_approved'],
            params: [
                'currency' => $transaction->recCurrency?->code,
                'amount' => $transaction->amount,
                'application_id' => $transaction->application_id,
                'transaction_id' => $transaction->id,
            ]
        );

        if (!$response['success']) {
            $this->markAsFailed($response, 'withdrawal_approved');
        }
    }

    public function handleWithdrawalRejected(WithdrawalRejected $event): void
    {
        $transaction = $event->transaction;

        if ($transaction->status !== '-1') {
            return;
        }

        $adjustDevice = $this->getMobileDevice($transaction->user);

        if (!$adjustDevice) {
            return;
        }

        $eventTokenMap = $this->getEventTokenMap();

        if (!$eventTokenMap) {
            return;
        }

        $adjustService = resolve(AdjustService::class, [
            'deviceToken' => $adjustDevice->device_token,
            'deviceType' => $adjustDevice->device_type,
        ]);

        $response = $adjustService->sendEvent(
            eventToken: $eventTokenMap['withdrawal_rejected'],
            params: [
                'currency' => $transaction->recCurrency?->code,
                'amount' => $transaction->amount,
                'application_id' => $transaction->application_id,
                'transaction_id' => $transaction->id,
            ]
        );

        if (!$response['success']) {
            $this->markAsFailed($response, 'withdrawal_rejected');
        }
    }

    public function handleUserEmailVerified(UserEmailVerified $event): void
    {
        $user = $event->user;

        $adjustDevice = $this->getMobileDevice($user);

        if (!$adjustDevice) {
            return;
        }

        $eventTokenMap = $this->getEventTokenMap();

        if (!$eventTokenMap) {
            return;
        }

        $adjustService = resolve(AdjustService::class, [
            'deviceToken' => $adjustDevice->device_token,
            'deviceType' => $adjustDevice->device_type,
        ]);

        $response = $adjustService->sendEvent(
            eventToken: $eventTokenMap['email_verified']
        );

        if (!$response['success']) {
            $this->markAsFailed($response, 'email_verified');
        }
    }

    public function handleUserPhoneVerified(UserPhoneVerified $event): void
    {
        $user = $event->user;

        $adjustDevice = $this->getMobileDevice($user);

        if (!$adjustDevice) {
            return;
        }

        $eventTokenMap = $this->getEventTokenMap();

        if (!$eventTokenMap) {
            return;
        }

        $adjustService = resolve(AdjustService::class, [
            'deviceToken' => $adjustDevice->device_token,
            'deviceType' => $adjustDevice->device_type,
        ]);

        $response = $adjustService->sendEvent(
            eventToken: $eventTokenMap['phone_verified']
        );

        if (!$response['success']) {
            $this->markAsFailed($response, 'phone_verified');
        }
    }

    public function handleUserPaymentGatewaySelected(UserPaymentGatewaySelected $event): void
    {
        $user = $event->user;
        $paymentGateway = $event->paymentGateway;

        $adjustDevice = $this->getMobileDevice($user);

        if (!$adjustDevice) {
            return;
        }

        $eventTokenMap = $this->getEventTokenMap();

        if (!$eventTokenMap) {
            return;
        }

        $adjustService = resolve(AdjustService::class, [
            'deviceToken' => $adjustDevice->device_token,
            'deviceType' => $adjustDevice->device_type,
        ]);

        $response = $adjustService->sendEvent(
            eventToken: $eventTokenMap['payment_method_selected'],
            params: [
                'gateway_name' => $paymentGateway->name,
            ]
        );

        if (!$response['success']) {
            $this->markAsFailed($response, 'payment_method_selected');
        }
    }

    public function handleUserOTPSent(UserOTPSent $event): void
    {
        $user = $event->user;

        $adjustDevice = $this->getMobileDevice($user);

        if (!$adjustDevice) {
            return;
        }

        $eventTokenMap = $this->getEventTokenMap();

        if (!$eventTokenMap) {
            return;
        }

        $adjustService = resolve(AdjustService::class, [
            'deviceToken' => $adjustDevice->device_token,
            'deviceType' => $adjustDevice->device_type,
        ]);

        $response = $adjustService->sendEvent(
            eventToken: $eventTokenMap['s2s_otp_sent']
        );

        if (!$response['success']) {
            $this->markAsFailed($response, 's2s_otp_sent');
        }
    }

    public function handleIDWiseJourneyCompleted(IDWiseJourneyCompleted $event): void
    {
        $user = $event->user;
        $journeyData = $event->journeyData;

        $adjustDevice = $this->getMobileDevice($user);

        if (!$adjustDevice) {
            return;
        }

        $eventTokenMap = $this->getEventTokenMap();

        if (!$eventTokenMap) {
            return;
        }

        $adjustService = resolve(AdjustService::class, [
            'deviceToken' => $adjustDevice->device_token,
            'deviceType' => $adjustDevice->device_type,
        ]);

        $verificationResult = data_get($journeyData, 'final_decision', data_get($journeyData, 'system_decision'));

        $finalStatus = match ($verificationResult) {
            'Complete', 'Approved' => 'approved',
            'Rejected' => 'rejected',
            'Incomplete' => 'incomplete',
            default => 'pending',
        };

        $finalResponse = null;
        $eventName = null;

        if ($finalStatus == 'approved') {
            $response = $adjustService->sendEvent(
                eventToken: $eventTokenMap['id_scan_completed']
            );

            if (!$response['success']) {
                $finalResponse = $response;
                $eventName = 'id_scan_completed';
            }
        }

        if (!blank(data_get($journeyData, 'selfie'))) {
            $response = $adjustService->sendEvent(
                eventToken: $eventTokenMap['selfie_scan_completed']
            );

            if (!$response['success']) {
                $finalResponse = $response;
                $eventName = 'selfie_scan_completed';
            }
        }

        if ($finalResponse) {
            $this->markAsFailed($finalResponse, $eventName);
        }
    }
}
