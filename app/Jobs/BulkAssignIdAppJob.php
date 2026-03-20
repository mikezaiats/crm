<?php

namespace App\Jobs;

use App\Mail\BulkAssignFinished;
use App\Mail\NewAssignedUser;
use App\Mail\NotifyJobFailed;
use App\Models\Application;
use App\Models\AppRelation;
use App\Models\User;
use App\Traits\TracksJobMemory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Request;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Spatie\Activitylog\Facades\CauserResolver;
use Throwable;

class BulkAssignIdAppJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    public $request;

    public $user;

    public function __construct($request, $user)
    {
        $this->request = new Request($request);

        $this->user = $user;

        $this->onQueue((string) config('queue.queues_names.web.long_run'));
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $this->startMemoryTracking();
        $request = $this->request;

        $auth_user = $this->user;

        $app_ids = str_replace([
            'INGOT-',' '
        ], '', $request->app_ids);
        $app_ids = array_unique(explode(',', $app_ids));

        $reassign = Application::query()
        ->userApplications($auth_user)
        ->whereIn('id', $app_ids)
        ->with([
            'appRelation.childApplication.mainUser',
        ])->get()->chunk(100);
        $this->logMemoryCheckpoint('after loading applications', $reassign->flatten()->count());

        $acquisition_counter = 0;
        $to_acquisitions = $request->to_acq ?? [];
        $acquisitions_count = count($to_acquisitions);

        $retention_counter = 0;
        $to_retentions = $request->to_ret ?? [];
        $retentions_count = count($to_retentions);

        $managers = [];

        foreach ($reassign as $chunk) {
            foreach ($chunk as $relation) {
                CauserResolver::setCauser($auth_user);

                // get or create relation if not exist
                $assign = $relation->appRelation;
                if (!$assign) {
                    $assign = new AppRelation();
                    $assign->child_app_id = $relation->id;
                    $assign->parent_app_id = null;
                }

                $mainUser = $assign->childApplication?->mainUser;

                $new_acquisition = $to_acquisitions[$acquisition_counter];
                $managers[$new_acquisition][] = $mainUser;
                $assign->closer_app_id = $new_acquisition;

                if ($to_retentions) {
                    $new_retention = $to_retentions[$retention_counter];
                    $managers[$new_retention][] = $mainUser;
                    $assign->follower_app_id = $new_retention;
                }

                if ($request->has('comment')) {
                    $assign->comment = $request->comment;
                }

                // fallback to closer if parent and follower is empty
                if (blank($assign->parent_app_id) && blank($assign->closer_app_id) && blank($assign->follower_app_id)) {
                    $assign->closer_app_id = $new_acquisition;
                }

                $assign->save();

                $acquisition_counter++;
                if ($acquisition_counter == $acquisitions_count) {
                    $acquisition_counter = 0;
                }

                if ($to_retentions && $retentions_count > 0) {
                    $retention_counter++;
                    if ($retention_counter == $retentions_count) {
                        $retention_counter = 0;
                    }
                }
            }
        }

        if ($reassign) {
            # Notify managers with newly assigned users
            foreach ($managers as $manager_id => $assigned_users) {
                try {
                    $manager_email = User::query()->where('application_id', $manager_id)->value('email') ?? null;
                    if ($manager_email) {
                        Mail::to($manager_email)->locale('en')->send(new NewAssignedUser($assigned_users));
                    }
                } catch (Throwable $e) {
                    continue;
                }
            }

            try {
                # Notify finished assign for assigner
                Mail::to($auth_user->email)->locale('en')->send(new BulkAssignFinished($auth_user));
            } catch (Throwable $e) {
                $this->stopMemoryTracking();
                return;
            }
        }
        $this->stopMemoryTracking();
    }

    public function failed(Throwable $exception): void
    {
        dispatch(
            new MailingJob(
                $this->user->email,
                new NotifyJobFailed(
                    exception: $exception,
                    jobName: 'Bulk Assign Applications',
                )
            )
        );
    }
}
