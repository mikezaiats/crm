<?php

namespace Database\Seeders;

use App\Models\AppAvailableGroup;
use App\Models\Application;
use App\Models\AppRelation;
use App\Models\AppType;
use App\Models\AppWallet;
use App\Models\Comment;
use App\Models\Complaint;
use App\Models\InternalEvent;
use App\Models\MtAccount;
use App\Models\Referral;
use App\Models\Ticket;
use App\Models\Transaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Throwable;

class FixDataSeeder extends Seeder
{
    public function run(): void
    {
        // duplicated comments
        try {
            $comments = Comment::query()
                ->select(
                    'comment',
                    'model_type',
                    'model_id',
                    'admin_user_id',
                    DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') as created_minute"),
                    DB::raw('COUNT(*) as duplicate_count')
                )
                ->groupBy(
                    'comment',
                    'model_type',
                    'model_id',
                    'admin_user_id',
                    DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')")
                )
                ->having('duplicate_count', '>', 1)
                ->get();

            if ($comments->isEmpty()) {
                $this->command->warn('No duplicated comments found.');
            }

            foreach ($comments as $comment) {
                $commentsInGroup = Comment::query()
                    ->where('comment', $comment->comment)
                    ->where('model_type', $comment->model_type)
                    ->where('model_id', $comment->model_id)
                    ->where('admin_user_id', $comment->admin_user_id)
                    ->whereRaw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') = ?", [$comment->created_minute])
                    ->orderBy('created_at')
                    ->get();

                if ($commentsInGroup->count() <= 1) {
                    $this->command->info("No duplicates found for Comment ID: {$comment->id} on Model Type: {$comment->model_type} with Model ID: {$comment->model_id}");

                    continue;
                }

                $commentsToDelete = $commentsInGroup->slice(1);

                foreach ($commentsToDelete as $comment) {
                    $comment->forceDelete();
                    $this->command->info("Force deleted duplicated Comment ID: {$comment->id} on Model Type: {$comment->model_type} with Model ID: {$comment->model_id}");
                }
            }
        } catch (Throwable $e) {
            $this->command->error('Error occurred: ' . $e->getMessage());
        }

        $this->command->newLine();

        // duplicated tickets
        try {
            $tickets = Ticket::query()
            ->select(
                'user_id',
                'subject_id',
                'description',
                'status',
                DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') as created_minute"),
                DB::raw('COUNT(*) as duplicate_count')
            )
            ->groupBy(
                'user_id',
                'subject_id',
                'description',
                'status',
                DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')")
            )
            ->having('duplicate_count', '>', 1)
            ->get();

            if ($tickets->isEmpty()) {
                $this->command->warn('No duplicated tickets found.');
            }

            foreach ($tickets as $ticket) {
                $ticketsInGroup = Ticket::query()->where('user_id', $ticket->user_id)
                    ->where('subject_id', $ticket->subject_id)
                    ->where('description', $ticket->description)
                    ->where('status', $ticket->status)
                    ->whereRaw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') = ?", [$ticket->created_minute])
                    ->orderBy('created_at')
                    ->get();

                if ($ticketsInGroup->count() <= 1) {
                    $this->command->info("No duplicates found for User ID: {$ticket->user_id} with Ticket Number ID: {$ticket->number}");

                    continue;
                }

                $ticketsToDelete = $ticketsInGroup->slice(1);

                foreach ($ticketsToDelete as $ticket) {
                    $ticket->forceDelete();
                    $this->command->info("Force deleted duplicated Ticket Number: {$ticket->number} for User ID: {$ticket->user_id}");
                }
            }
        } catch (Throwable $e) {
            $this->command->error('Error occurred: ' . $e->getMessage());
        }

        $this->command->newLine();

        // duplicated complaints
        try {
            $complaints = Complaint::query()
            ->select(
                'user_id',
                'subject_id',
                'description',
                'status',
                DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') as created_minute"),
                DB::raw('COUNT(*) as duplicate_count')
            )
            ->groupBy(
                'user_id',
                'subject_id',
                'description',
                'status',
                DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')")
            )
            ->having('duplicate_count', '>', 1)
            ->get();

            if ($complaints->isEmpty()) {
                $this->command->warn('No duplicated complaints found.');
            }

            foreach ($complaints as $complaint) {
                $complaintsInGroup = Complaint::query()->where('user_id', $complaint->user_id)
                    ->where('subject_id', $complaint->subject_id)
                    ->where('description', $complaint->description)
                    ->where('status', $complaint->status)
                    ->whereRaw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') = ?", [$complaint->created_minute])
                    ->orderBy('created_at')
                    ->get();

                if ($complaintsInGroup->count() <= 1) {
                    $this->command->info("No duplicates found for User ID: {$complaint->user_id} with complaint Number ID: {$complaint->number}");

                    continue;
                }

                $complaintsToDelete = $complaintsInGroup->slice(1);

                foreach ($complaintsToDelete as $complaint) {
                    $complaint->forceDelete();

                    $this->command->info("Force deleted duplicated complaint Number: {$complaint->number} for User ID: {$complaint->user_id}");
                }
            }
        } catch (Throwable $e) {
            $this->command->error('Error occurred: ' . $e->getMessage());
        }

        $this->command->newLine();

        // duplicated app available groups
        try {
            $app_available_groups = AppAvailableGroup::query()
            ->select(
                'application_id',
                'mt_group_id',
                DB::raw('COUNT(*) as duplicate_count')
            )
            ->groupBy(
                'application_id',
                'mt_group_id'
            )
            ->having('duplicate_count', '>', 1)
            ->get();

            if ($app_available_groups->isEmpty()) {
                $this->command->warn('No duplicated app available groups found.');
            }

            foreach ($app_available_groups as $group) {
                $groupsInGroup = AppAvailableGroup::where('application_id', $group->application_id)
                    ->where('mt_group_id', $group->mt_group_id)
                    ->orderBy('created_at')
                    ->get();

                if ($groupsInGroup->count() <= 1) {
                    $this->command->info("No duplicates found for Application ID: {$group->application_id} with MT Group ID: {$group->mt_group_id}");

                    continue;
                }

                $groupsToDelete = $groupsInGroup->slice(1);

                foreach ($groupsToDelete as $group) {
                    $group->forceDelete();

                    $this->command->info("Force deleted duplicated App Available Group with Application ID: {$group->application_id} and MT Group ID: {$group->mt_group_id}");
                }
            }
        } catch (Throwable $e) {
            $this->command->error('Error occurred: ' . $e->getMessage());
        }

        $this->command->newLine();

        // duplicated app wallets
        try {
            $app_wallets = AppWallet::query()
            ->select(
                'application_id',
                DB::raw('COUNT(*) as duplicate_count')
            )
            ->whereDoesntHave('transactions')
            ->groupBy(
                'application_id',
            )
            ->having('duplicate_count', '>', 1)
            ->get();

            if (!$app_wallets->count()) {
                $this->command->warn('No duplicated app wallets found.');
            }

            foreach ($app_wallets as $wallet) {
                $walletsInGroup = AppWallet::query()->where('application_id', $wallet->application_id)
                    ->whereDoesntHave('transactions')
                    ->orderBy('created_at')
                    ->get();

                $walletsToDelete = $walletsInGroup->slice(1);

                foreach ($walletsToDelete as $wallet) {
                    $wallet->delete();
                    $this->command->info("deleted duplicated App Wallet with Application ID: {$wallet->application_id} and Wallet ID: {$wallet->id}");
                }
            }
        } catch (Throwable $e) {
            $this->command->error('Error occurred: ' . $e->getMessage());
        }

        $this->command->newLine();

        // fix internal events
        try {
            $duplicate_internal_events = InternalEvent::query()
            ->select(
                'application_id',
                'event_name',
                DB::raw('COUNT(*) as duplicate_count')
            )
            ->groupBy(
                'application_id',
                'event_name'
            )
            ->having('duplicate_count', '>', 1)
            ->get();

            if ($duplicate_internal_events->isEmpty()) {
                $this->command->warn('No duplicated internal events found.');
            }

            foreach ($duplicate_internal_events as $event) {
                $eventsInGroup = InternalEvent::query()
                    ->where('application_id', $event->application_id)
                    ->where('event_name', $event->event_name)
                    ->orderBy('created_at')
                    ->get();

                if ($eventsInGroup->count() <= 1) {
                    $this->command->info("No duplicates found for Application ID: {$event->application_id} with Event Name: {$event->event_name}");

                    continue;
                }

                $eventsToDelete = $eventsInGroup->slice(1);

                foreach ($eventsToDelete as $event) {
                    $event->delete();

                    $this->command->info("Deleted duplicated Internal Event with Application ID: {$event->application_id} and Event Name: {$event->event_name}");
                }
            }
        } catch (Throwable $e) {
            $this->command->error('Error occurred: ' . $e->getMessage());
        }

        $this->command->newLine();

        // fix usd amount for transactions
        try {
            $usd_tx_refund = Transaction::query()
            ->whereHas('transactionType', function ($query) {
                $query->where('key', 'mt_re_fund');
            })
            ->status(Transaction::STATUS_APPROVED)
            ->where('rec_currency', 1) // only usd
            ->whereColumn('usd_amount', '!=', 'rec_amount')
            ->get();

            if (!$usd_tx_refund->count()) {
                $this->command->warn('No USD refund transactions found for refund.');
            }

            foreach ($usd_tx_refund as $tx) {
                DB::table('transactions')
                    ->where('id', $tx->id)
                    ->update(['usd_amount' => $tx->rec_amount]);

                $this->command->info("Updated Transaction ID: {$tx->id} with USD Amount: {$tx->usd_amount}");
            }
        } catch (Throwable $e) {
            $this->command->error('Error occurred: ' . $e->getMessage());
        }

        $this->command->newLine();

        // fix the registration under partners but not parent not assigned
        try {
            $under_parent = Application::query()
                ->where('created_at', '>=', '2026-01-01 00:00:00')
                ->whereHas('referral', function ($q) {
                    $q->whereIn('ref_code', Referral::$partnership_referrals);
                })
                ->whereHas('appAvailableGroups.mtGroup.mtAccount')
                ->where(function ($q) {
                    $q->whereDoesntHave('appRelation')
                        ->orWhereHas('appRelation', function ($q2) {
                            $q2->whereNull('parent_app_id');
                        });
                })
                ->with([
                    'appAvailableGroups.mtGroup.mtAccount.application.appType:id,name',
                    'appRelation',
                ])
                ->get();

            if (!$under_parent->count()) {
                $this->command->warn('No issues with parent assignments found.');
            }

            foreach ($under_parent as $app) {
                $parent_app = $app->appAvailableGroups?->first()->mtGroup?->mtAccount->application ?? null;

                if (!$parent_app) {
                    $this->command->warn("Cannot find parent for Application ID: {$app->id}");

                    continue;
                }

                $parent_app_type = $parent_app?->appType?->name ?? null;

                if (!in_array($parent_app_type, AppType::$partnerAppTypes)) {
                    $this->command->warn("Parent Application ID: {$parent_app->id} is not partnership type for Application ID: {$app->id}");

                    continue;
                }

                $assign = $app->appRelation;
                if (!$assign) {
                    $assign = new AppRelation();
                    $assign->child_app_id = $app->id;
                }
                $assign->parent_app_id = $parent_app->id;
                $assign->save();

                $this->command->info("Assigned parent Application ID: {$parent_app->id} to Application ID: {$app->id}");
            }
        } catch (Throwable $e) {
            $this->command->error('Error occurred: ' . $e->getMessage());
        }

        $this->command->newLine();

        // if the user has app available groups no parent relation
        try {
        } catch (Throwable $e) {
            $this->command->error('Error occurred: ' . $e->getMessage());
        }

        $this->command->newLine();

        // mt accounts
        try {
            $duplicate_mt_accounts = MtAccount::query()
                ->select(
                    'login',
                    'application_id',
                    'mt_group_id',
                    DB::raw('COUNT(*) as duplicate_count')
                )
                ->groupBy(
                    'login',
                    'application_id',
                    'mt_group_id'
                )
                ->where('created_at', '>=', '2026-01-01 00:00:00')
                ->having('duplicate_count', '>', 1)
                ->withTrashed()
                ->get();

            if (!$duplicate_mt_accounts->count()) {
                $this->command->warn('No duplicated MT accounts found.');
            }

            foreach ($duplicate_mt_accounts as $account) {
                $accountsInGroup = MtAccount::query()
                    ->where('login', $account->login)
                    ->where('application_id', $account->application_id)
                    ->where('mt_group_id', $account->mt_group_id)
                    ->orderBy('created_at')
                    ->get();

                // TO DO: take the account connected
                // migrate transactions if needed before deleting the duplicates
                // migrate groups if needed
                // migrate the ib offers if needed
            }
        } catch (Throwable $e) {
            $this->command->error('Error occurred: ' . $e->getMessage());
        }
    }
}
