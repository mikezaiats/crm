<?php

namespace App\Console\Commands;

use App\Models\Application;
use Illuminate\Console\Command;

class AdjustRelationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:adjust-relation-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Adjusts application relations and fixes wrong assignee data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting relation adjustment...');
        $this->fixWrongAssigneeData();
        $this->info('Relation adjustment completed.');

        $this->info('Starting relation logs fix...');
        $this->fixWrongRelationLogs();
        $this->info('Relation logs fix completed.');

        // $this->info('Starting app relation fix based on available groups...');
        // $this->fixWrongAppRelationBasedAvailableGroups();
        // $this->info('App relation fix based on available groups completed.');

        return self::SUCCESS;
    }

    private function fixWrongAssigneeData()
    {
        $targeted_sales = [
            132472,     // Danial Mousa
            157852,     // Joseph Hawawini
            50266,      // Leen Al Kurdi
            54733,      // Nada Hamed
            638970,     // Mohamad Shawki
            674234,     // Taj Sheikh El Ard
            674242,     // Hamze Aldweil
            114313,     // Zaid Al Ghzawi
            709556,     // Mechel Elias
            311417,     // ALI MAJIDZADEH
            533542,     // Doaa Al Shami
            547970,     // Mohammad Rajeh
            76116,      // Mohammed Hawi
            311413,     // LEILA NADALIPOOR
            2498,       // Abdullah Njada
            645258,     // Mohammad Al Sheikh
            646598,     // Ahmad Alsamman
            802045,     // Perpetual Mwangi
            50746,      // Oday Abu Al Ragheb
            52831,      // Yehya aqabani
            76559,      // Mohammed Hussain
            425421,     // Mostafa Mirzabeygi
        ];

        $re_assign = Application::query()
            ->whereHas('appRelation', function ($r) use ($targeted_sales) {
                $r->whereIn('parent_app_id', [3240, 2942]); // Kardo Abdaqadir or Kardo Kamal Abdaqadir
                $r->where(function ($relation) use ($targeted_sales) {
                    $relation->where(function ($query) use ($targeted_sales) {
                        $query->whereIn('closer_app_id', $targeted_sales);
                        $query->orWhereIn('follower_app_id', $targeted_sales);
                    })
                    ->orWhere(function ($no) {
                        $no->whereNull('closer_app_id')->whereNull('follower_app_id');
                    });
                });
            })
            ->with([
                'appRelation',
            ])
            ->get();

        $this->info("Total applications to re-assign: {$re_assign->count()}");

        foreach ($re_assign as $app) {
            $this->info("Re-assigning application ID: {$app->id} with current parent_app_id: {$app->appRelation->parent_app_id}");

            $appRelation = $app->appRelation;
            $appRelation->closer_app_id = 2495; // Reassign to Basyooni
            $appRelation->follower_app_id = null;

            if ($appRelation->isClean()) {
                $this->warn("No changes detected for application ID: {$app->id}. Skipping save.");

                continue;
            }

            $appRelation->comment = 'reassigned to Basyooni after relation adjustment';
            $appRelation->save();

            $this->info("Updated application ID: {$app->id} to closer_app_id: 2495");
        }
    }

    private function fixWrongRelationLogs()
    {
        $baseQuery = Application::query()->active()
            ->whereHas('latestAppRelationLog', function ($query) {
                $query->where('comment', 'auto assigned - sync-metatrader-accounts job');
            })
            ->has('appRelationLogs', '>', 1)
            ->with([
                'appRelationLogs' => fn ($q) => $q->latest(),
                'appRelation',
                'appAvailableGroups.mtGroup.mtAccount',
            ])
            ->latest();

        // Count for progress
        $total = (clone $baseQuery)->count();

        $this->info("Total applications to process: {$total}");

        if ($total === 0) {
            $this->info('Nothing to process.');

            return self::SUCCESS;
        }

        $apps = $baseQuery->get();

        $updated = 0;
        $deleted = 0;
        $skipped = 0;

        $bar = $this->output->createProgressBar($apps->count());
        $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% | updated:%updated% deleted:%deleted% skipped:%skipped% | %message%');

        $bar->setPlaceholderFormatterDefinition('updated', fn () => (string) $updated);
        $bar->setPlaceholderFormatterDefinition('deleted', fn () => (string) $deleted);
        $bar->setPlaceholderFormatterDefinition('skipped', fn () => (string) $skipped);

        $bar->setMessage('Starting...');
        $bar->start();

        foreach ($apps as $app) {
            $bar->setMessage("App {$app->id}");

            $this->info("Checking application ID: {$app->id}");

            $appId = $app->id;
            $appRelationLogs = $app->appRelationLogs;
            $appRelation = $app->appRelation;
            $appAvailableGroup = $app->appAvailableGroups?->first();

            // if relation missing, avoid fatal error (minimal safety)
            if (!$appRelation) {
                $this->error("Application ID: {$appId} has no appRelation. Skipping.");
                $skipped++;
                $bar->advance();
                $this->newLine();

                continue;
            }

            foreach ($appRelationLogs as $log) {
                $this->info("Log ID: {$log->id}, Comment: {$log->comment}");

                // delete extra logs
                if ($log->comment == 'auto assigned - sync-metatrader-accounts job') {
                    $this->error("Deleted log ID: {$log->id} with comment: {$log->comment}");

                    $log->delete();
                    $deleted++;

                    continue;
                }

                $this->info("Keeping log ID: {$log->id} with comment: {$log->comment}");

                // check and assign it back
                if ($log->parent_app_id == $appRelation->parent_app_id
                    && $log->closer_app_id == $appRelation->closer_app_id
                    && $log->follower_app_id == $appRelation->follower_app_id) {
                    $this->info("Log ID: {$log->id} matches the current relation. No update needed.");

                    $skipped++;

                    break;
                }

                $this->warn("Updating relation for application ID: {$appId} based on log ID: {$log->id}");
                $appRelation->parent_app_id = $log->parent_app_id;

                // check if there is no parent_app_id but the application has app available groups
                if (!$appRelation->parent_app_id && $appAvailableGroup) {
                    $this->warn("Application ID: {$appId} has no parent_app_id but has available groups.");

                    $appRelation->parent_app_id = $appAvailableGroup->mtGroup?->mtAccount?->application_id;
                    $appRelation->comment = $log->comment;
                } else {
                    $appRelation->comment = 'refresh';
                }

                $appRelation->closer_app_id = $log->closer_app_id;
                $appRelation->follower_app_id = $log->follower_app_id;
                $appRelation->save();

                $updated++;

                break;
            }

            $bar->advance();
            $this->newLine();
        }

        $bar->finish();
        $this->newLine(2);

        $this->info("Processing completed. Updated: {$updated}, Deleted logs: {$deleted}, Skipped: {$skipped}");
    }

    private function fixWrongAppRelationBasedAvailableGroups()
    {
        $applications = Application::query()->active()
            ->whereHas('appAvailableGroups.mtGroup.mtAccount')
            ->with([
                'appRelation',
                'appAvailableGroups.mtGroup.mtAccount',
            ])
            ->get();

        foreach ($applications as $application) {
            $latestGroup = $application->appAvailableGroups->first();

            if (!$latestGroup?->mtGroup?->mtAccount?->application_id) {
                continue;
            }

            // the owner of app available group
            $expectedParentId = $latestGroup->mtGroup->mtAccount->application_id;

            // the current assigned parent id in app relation
            $currentParentId = $application->appRelation?->parent_app_id;

            if ($currentParentId !== $expectedParentId && $application->appRelation && $application->id !== $expectedParentId) {
                // $application->appRelation->parent_app_id = $expectedParentId;
                // $application->appRelation->save();

                $this->info("Updated application ID: {$application->id} parent_app_id to: {$expectedParentId}");
            }
        }
    }
}
