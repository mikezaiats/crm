<?php

namespace App\Listeners;

use App\Events\AppWallet\BalanceUpdated;
use App\Events\KYC\FullKYCCompleted;
use App\Events\KYC\KYCVerified;
use App\Events\Transaction\DepositApproved;
use App\Events\Transaction\TransactionCreated;
use App\Events\Transaction\TransactionUpdated;
use App\Events\Transaction\WithdrawalApproved;
use App\Events\User\UserLoggedIn;
use App\Events\User\UserProfileInformationUpdated;
use App\Events\User\UserRegistered;
use App\Models\MtAccount;
use App\Services\CustomerIoService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Events\Dispatcher;
use Illuminate\Queue\InteractsWithQueue;

class CustomerIOSubscriber implements ShouldQueue
{
    use InteractsWithQueue;

    public function viaQueue(): string
    {
        return config('queue.connections.database.queue_third_party');
    }

    public function __construct(protected CustomerIoService $customerIoService)
    {
    }

    protected array $eventAttributeMap = [
        UserRegistered::class => [
            'entity',
            'client_first_name',
            'client_last_name',
            'email',
            'client_phone_number',
            'client_country',
            'client_nationality',
            'client_date_of_birth',
            'client_preferred_language',
            'client_gender',
            'account_type',
            'account_opening_date',
            'client_kyc_status',
            'eng_last_login_date',
            'created_at',
            'utm_campaign',
            'source',
        ],
        UserProfileInformationUpdated::class => [
            'client_first_name',
            'client_last_name',
            'email',
            'client_phone_number',
            'client_country',
            'client_nationality',
            'client_date_of_birth',
            'client_preferred_language',
            'client_gender',
        ],
        BalanceUpdated::class => [
            'wallet_balance',
        ],
        FullKYCCompleted::class => [
            'client_kyc_status',
        ],
        KYCVerified::class => [
            'client_kyc_status',
        ],
        DepositApproved::class => [
            'first_time_deposit',
            'last_deposit_date',
            'deposit_frequency',
            'deposit_amount',
            'deposit_status',
        ],
        WithdrawalApproved::class => [
            'withdrawal_last_date',
            'withdrawal_frequency',
            'withdrawal_last_amount',
            'withdrawal_last_status',
        ],
        MtAccount::class => [
            'account_type',
        ],
        UserLoggedIn::class => [
            'eng_last_login_date',
            'eng_login_frequency',
        ],
        TransactionCreated::class => [
            'deposit_status',
            'deposit_amount',
            'withdrawal_last_status',
            'withdrawal_last_amount',
        ],
        TransactionUpdated::class => [
            'deposit_status',
            'deposit_amount',
            'withdrawal_last_status',
            'withdrawal_last_amount',
        ],
    ];

    public function subscribe(Dispatcher $events): array
    {
        if (!config('services.customer-io.enabled')) {
            return [];
        }

        return [
            'eloquent.created: App\Models\MtAccount' => 'handleGeneric',
            UserRegistered::class => 'handleGeneric',
            UserProfileInformationUpdated::class => 'handleGeneric',
            BalanceUpdated::class => 'handleGeneric',
            FullKYCCompleted::class => 'handleGeneric',
            KYCVerified::class => 'handleGeneric',
            DepositApproved::class => 'handleGeneric',
            WithdrawalApproved::class => 'handleGeneric',
            UserLoggedIn::class => 'handleGeneric',
            TransactionCreated::class => 'handleGeneric',
            TransactionUpdated::class => 'handleGeneric',
        ];
    }

    public function handleGeneric(object $event): void
    {
        $eventClass = get_class($event);
        $application = $event->application ?? null;
        if (!$application) {
            foreach (get_object_vars($event) as $prop) {
                if (is_object($prop) && method_exists($prop, 'application')) {
                    $application = $prop->application;

                    break;
                }
            }
        }

        if ($application) {
            $attributes = $this->eventAttributeMap[$eventClass] ?? [];

            $this->customerIoService->identifyWithAttributes($application->id, $attributes);
        }
    }
}
