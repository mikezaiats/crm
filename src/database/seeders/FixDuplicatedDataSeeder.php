<?php

namespace Database\Seeders;

use App\Models\AppAvailableGroup;
use App\Models\Complaint;
use App\Models\Ticket;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FixDuplicatedDataSeeder extends Seeder
{
    public function run(): void
    {
        // tickets
        $tickets = Ticket::select(
            'user_id',
            'subject_id',
            'description',
            'status',
            DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') as created_minute"),
            DB::raw('COUNT(*) as duplicate_count')
        )->groupBy(
            'user_id',
            'subject_id',
            'description',
            'status',
            DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')")
        )->having('duplicate_count', '>', 1)
        ->get();

        if ($tickets->isEmpty()) {
            $this->command->warn('No duplicated tickets found.');
        }

        foreach ($tickets as $ticket) {
            $ticketsInGroup = Ticket::where('user_id', $ticket->user_id)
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

        // complaints
        $complaints = Complaint::select(
            'user_id',
            'subject_id',
            'description',
            'status',
            DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') as created_minute"),
            DB::raw('COUNT(*) as duplicate_count')
        )->groupBy(
            'user_id',
            'subject_id',
            'description',
            'status',
            DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')")
        )->having('duplicate_count', '>', 1)
        ->get();

        if ($complaints->isEmpty()) {
            $this->command->warn('No duplicated complaints found.');
        }

        foreach ($complaints as $complaint) {
            $complaintsInGroup = Complaint::where('user_id', $complaint->user_id)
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

        // app available groups
        $app_available_groups = AppAvailableGroup::select(
            'application_id',
            'mt_group_id',
            DB::raw('COUNT(*) as duplicate_count')
        )->groupBy(
            'application_id',
            'mt_group_id'
        )->having('duplicate_count', '>', 1)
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
    }
}
