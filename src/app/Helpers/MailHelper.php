<?php

namespace App\Helpers;

use App\Jobs\MailingJob;
use App\Mail\NewComplaintCreated;
use App\Mail\NewCompleteApplication;
use App\Mail\NewTicketCreated;
use App\Mail\NotifyNewAppRegistered;
use App\Mail\NotifyNewJoinPartner;
use App\Mail\NotifyNewOrder;
use App\Mail\NotifyNewTransaction;
use App\Mail\NotifyTransferTransaction;
use App\Mail\NotifyUserJoinPartner;
use App\Models\Role;
use App\Models\User;
use Throwable;

class MailHelper
{
    private static $locale;

    public function __construct()
    {
        $this->locale = 'en';
    }

    // send an order notification
    public static function sendOrderNotification($order)
    {
        try {
            $destinations = Role::notificationListBasedWorkflow(
                category: 'order',
                type: $order->orderType->key,
                affiliate_website_id: $order->application->affiliate_website_id
            );

            static::addCountrySpecificEmails($order->user, $destinations);

            static::addAffiliateWebsiteEmails($order->user, $destinations);

            static::addAccountManagerEmails($order->user, $destinations);

            static::addAffiliateSupportEmails($order->user, $destinations);

            if (!empty($destinations)) {
                dispatch(
                    new MailingJob(
                        $destinations,
                        new NotifyNewOrder($order, self::$locale)
                    )
                )->onQueue(config('queue.connections.database.queue_notify'));
            }
        } catch (Throwable $e) {
            report_error([
                'request' => json_encode([
                    'order' => $order->toArray(),
                ]),
                'table_name' => 'MailHelper > ' . __FUNCTION__,
                'error' => json_encode($e->getMessage()),
                'application_id' => auth()?->user()?->application_id ?? null,
                'user_id' => auth()?->id() ?? null,
                'ip_address' => ip_address(),
            ]);
        }
    }

    // send a notification when somebody join partner program
    public static function sendJoinPartnerNotification($lead)
    {
        try {
            $destinations = [];

            static::addCountrySpecificEmails($lead->user, $destinations);

            static::addAffiliateWebsiteEmails($lead->user, $destinations);

            static::addAccountManagerEmails($lead->user, $destinations);

            static::addAffiliateSupportEmails($lead->user, $destinations);

            if (!empty($destinations)) {
                dispatch(
                    new MailingJob(
                        $destinations,
                        new NotifyNewJoinPartner($lead->user, self::$locale)
                    )
                )->onQueue(config('queue.connections.database.queue_notify'));
            }

            if ($lead->user->email) {
                $userLocale = $order->user->language->abbreviation ?? 'en';
                dispatch(
                    new MailingJob(
                        $destinations,
                        new NotifyUserJoinPartner($lead->user, $userLocale)
                    )
                )->onQueue(config('queue.connections.database.queue_notify'));
            }
        } catch (Throwable $e) {
            report_error([
                'request' => json_encode([
                    'lead' => $lead->toArray(),
                ]),
                'table_name' => 'MailHelper > ' . __FUNCTION__,
                'error' => json_encode($e->getMessage()),
                'application_id' => auth()?->user()?->application_id ?? null,
                'user_id' => auth()?->id() ?? null,
                'ip_address' => ip_address(),
            ]);
        }
    }

    // send a notification when somebody complete his application
    public static function sendApplicationCompletionNotification($order)
    {
        try {
            $destinations = Role::notificationListBasedWorkflow(
                category: 'order',
                type: $order->orderType->key,
                affiliate_website_id: $order->application->affiliate_website_id
            );

            static::addCountrySpecificEmails($order->user, $destinations);

            static::addAffiliateWebsiteEmails($order->user, $destinations);

            static::addAccountManagerEmails($order->user, $destinations);

            static::addAffiliateSupportEmails($order->user, $destinations);

            if ($destinations && $order->user) {
                dispatch(
                    new MailingJob(
                        $destinations,
                        new NewCompleteApplication($order->user)
                    )
                )->onQueue(config('queue.connections.database.queue_notify'));
            }
        } catch (Throwable $e) {
            report_error([
                'request' => json_encode([
                    'order' => $order->toArray(),
                ]),
                'table_name' => 'MailHelper > ' . __FUNCTION__,
                'error' => json_encode($e->getMessage()),
                'application_id' => auth()?->user()?->application_id ?? null,
                'user_id' => auth()?->id() ?? null,
                'ip_address' => ip_address(),
            ]);
        }
    }

    // send a notification when a client open a new ticket
    public static function sendTicketNotification($ticket)
    {
        try {
            $destinations = Role::notificationListBasedWorkflow(
                category: 'ticket',
                affiliate_website_id: $ticket->user->application->affiliate_website_id
            );

            static::addCountrySpecificEmails($ticket->user, $destinations);

            static::addAffiliateWebsiteEmails($ticket->user, $destinations);

            static::addAccountManagerEmails($ticket->user, $destinations);

            static::addAffiliateSupportEmails($ticket->user, $destinations);

            if (!empty($destinations)) {
                dispatch(
                    new MailingJob(
                        $destinations,
                        new NewTicketCreated($ticket, self::$locale)
                    )
                )->onQueue(config('queue.connections.database.queue_notify'));
            }
        } catch (Throwable $e) {
            report_error([
                'request' => json_encode([
                    'ticket' => $ticket->toArray(),
                ]),
                'table_name' => 'MailHelper > ' . __FUNCTION__,
                'error' => json_encode($e->getMessage()),
                'application_id' => auth()?->user()?->application_id ?? null,
                'user_id' => auth()?->id() ?? null,
                'ip_address' => ip_address(),
            ]);
        }
    }

    // send a notification when a client open a new complaint
    public static function sendComplaintNotification($complaint)
    {
        try {
            $destinations = Role::notificationListBasedWorkflow(
                category: 'complaint',
                affiliate_website_id: $complaint->user->application->affiliate_website_id
            );

            static::addCountrySpecificEmails($complaint->user, $destinations);

            static::addAffiliateWebsiteEmails($complaint->user, $destinations);

            static::addAccountManagerEmails($complaint->user, $destinations);

            static::addAffiliateSupportEmails($complaint->user, $destinations);

            if (!empty($destinations)) {
                dispatch(
                    new MailingJob(
                        $destinations,
                        new NewComplaintCreated($complaint, self::$locale)
                    )
                )->onQueue(config('queue.connections.database.queue_notify'));
            }
        } catch (Throwable $e) {
            report_error([
                'request' => json_encode([
                    'ticket' => $complaint->toArray(),
                ]),
                'table_name' => 'MailHelper > ' . __FUNCTION__,
                'error' => json_encode($e->getMessage()),
                'application_id' => auth()?->user()?->application_id ?? null,
                'user_id' => auth()?->id() ?? null,
                'ip_address' => ip_address(),
            ]);
        }
    }

    // send a notification when somebody open a new application
    public static function sendAppRegistrationNotification($user)
    {
        try {
            $destinations = [];

            static::addCountrySpecificEmails($user, $destinations);

            static::addAffiliateWebsiteEmails($user, $destinations);

            static::addAccountManagerEmails($user, $destinations);

            static::addAffiliateSupportEmails($user, $destinations);

            if (!empty($destinations)) {
                dispatch(
                    new MailingJob(
                        $destinations,
                        new NotifyNewAppRegistered($user)
                    )
                )->onQueue(config('queue.connections.database.queue_notify'));
            }
        } catch (Throwable $e) {
            report_error([
                'request' => json_encode([
                    'ticket' => $user->toArray(),
                ]),
                'table_name' => 'MailHelper > ' . __FUNCTION__,
                'error' => json_encode($e->getMessage()),
                'application_id' => auth()?->user()?->application_id ?? null,
                'user_id' => auth()?->id() ?? null,
                'ip_address' => ip_address(),
            ]);
        }
    }

    // send a deposit, withdrawal notifications
    public static function sendTransactionNotification($transaction)
    {
        try {
            if ($transaction) {
                $destinations = Role::notificationListBasedWorkflow(
                    category: 'transaction',
                    type: $transaction->transactionType->key,
                    affiliate_website_id: $transaction->application->affiliate_website_id
                );

                static::addCountrySpecificEmails($transaction->user, $destinations);

                static::addAffiliateWebsiteEmails($transaction->user, $destinations);

                static::addAccountManagerEmails($transaction->user, $destinations);

                if (!empty($destinations)) {
                    dispatch(
                        new MailingJob(
                            $destinations,
                            new NotifyNewTransaction($transaction, self::$locale, auth()->user())
                        )
                    )->onQueue(config('queue.connections.database.queue_notify'));
                }
            }
        } catch (Throwable $e) {
            report_error([
                'request' => json_encode([
                    'transaction' => $transaction->toArray(),
                ]),
                'table_name' => 'MailHelper > ' . __FUNCTION__,
                'error' => json_encode($e->getMessage()),
                'application_id' => auth()?->user()?->application_id ?? null,
                'user_id' => auth()?->id() ?? null,
                'ip_address' => ip_address(),
            ]);
        }
    }

    // send an internal transfer notifications
    public static function sendTransferNotification($transaction, $login, $amount, $currency, $user, $withdrawal_percentage = null)
    {
        try {
            $destinations = Role::notificationListBasedWorkflow(
                category: 'transaction',
                type: $transaction->transactionType->key,
                affiliate_website_id: $transaction->application->affiliate_website_id
            );

            static::addCountrySpecificEmails($user, $destinations);

            static::addAffiliateWebsiteEmails($user, $destinations);

            static::addAccountManagerEmails($user, $destinations);

            if (!empty($destinations)) {
                dispatch(
                    new MailingJob(
                        $destinations,
                        new NotifyTransferTransaction(
                            $transaction->transactionType->name,
                            $login,
                            $amount,
                            $currency,
                            $user,
                            self::$locale,
                            $withdrawal_percentage,
                            $user->application_id
                        )
                    )
                )->onQueue(config('queue.connections.database.queue_notify'));
            }
        } catch (Throwable $e) {
            report_error([
                'request' => json_encode([
                    'transaction' => $transaction->toArray(),
                ]),
                'table_name' => 'MailHelper > ' . __FUNCTION__,
                'error' => json_encode($e->getMessage()),
                'application_id' => auth()?->user()?->application_id ?? null,
                'user_id' => auth()?->id() ?? null,
                'ip_address' => ip_address(),
            ]);
        }
    }

    // add lead account managers, first and second level to destinations emails by user
    private static function addAccountManagerEmails(User $user, array &$destinations, int $levels = 2): void
    {
        // Start with the account manager assigned to the user's application
        $currentManager = User::getAccountManager($user?->application_id);
        if (! $currentManager) {
            return;
        }

        // Always add the immediate account manager’s email
        $destinations[] = $currentManager->email;

        // Traverse up the hierarchy (up to the defined levels)
        for ($level = 1; $level < $levels; $level++) {
            $currentManager = User::getAccountManager($currentManager?->application_id);
            if (! $currentManager) {
                break;
            }

            // Only add higher-level manager if they have the right permission
            if ($currentManager->can('access-receive-team-notifications')) {
                $destinations[] = $currentManager->email;
            }
        }
    }

    // add support email to destinations emails by affiliate website
    private static function addAffiliateSupportEmails(User $user, &$destinations)
    {
        $support_email = site_config('site_support_email', $user?->application?->affiliateWebsite?->name);
        if ($support_email) {
            $destinations[] = $support_email;
        }
    }

    // add custom email to destinations emails by user
    private static function addCountrySpecificEmails($user, &$destinations)
    {
        $extra_destinations = match ($user->country->country_code) {
            'IR' => ['customerservice.fa@ingotbrokers.com'],
            default => [],
        };

        array_push($destinations, ...$extra_destinations);
    }

    // add custom email to destinations emails by affiliate website
    private static function addAffiliateWebsiteEmails($user, &$destinations)
    {
        $host_name = $user->application->affiliateWebsite->name ?? host_name();

        $host_name = str_ireplace([
            '.local',
            'portal.',
            'crm.',
            'www.',
        ], '', $host_name);

        $ccEmails = match ($host_name) {
            'ingotbrokers.com.au' => ['t.kajiwara@ingotbrokers.com.au'],
            'ingotbrokersafrica.com' => ['customerservice@ingotbrokersafrica.com'],
            default => [],
        };

        foreach ($ccEmails as $email) {
            $destinations[] = $email;
        }
    }
}
