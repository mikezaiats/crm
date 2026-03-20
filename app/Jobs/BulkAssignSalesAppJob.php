<?php

namespace App\Jobs;

use App\Mail\BulkAssignFinished;
use App\Mail\NewAssignedUser;
use App\Mail\NotifyJobFailed;
use App\Models\Application;
use App\Models\AppRelation;
use App\Models\Role;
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

class BulkAssignSalesAppJob implements ShouldQueue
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

    public function handle()
    {
        $this->startMemoryTracking();
        $request = $this->request;

        $auth_user = $this->user;

        $reassign = Application::query()->where(function ($t) use ($request) {
            $t->whereHas('user', function ($user) use ($request) {
                $user->where(function ($country) use ($request) {
                    $country->where(function ($c) use ($request) {
                        $c->whereIn('country_id', $request->countries);
                        if ($request->has('include_null_countries')) {
                            $c->orWhereNull('country_id');
                        }
                    });

                    $country->where(function ($c) use ($request) {
                        $c->whereIn('citizenship_id', $request->countries);
                        if ($request->has('include_null_citizen')) {
                            $c->orWhereNull('citizenship_id');
                        }
                    });
                })->whereHas('role', function ($role) {
                    $role->whereIn('name', Role::$client_roles);
                });
            })->whereHas('affiliateWebsite.regulationEntity', function ($entity) use ($request) {
                $entity->whereIn('id', $request->entities);
            })->where(function ($opp) use ($request) {
                $opp->whereHas('appOpportunityOption', function ($option) use ($request) {
                    $option->whereIn('opportunity_option_id', $request->opportunity_options);
                })->when(in_array('no_opportunity_options', $request->opportunity_options), function ($option) {
                    $option->orWhereDoesntHave('appOpportunityOption');
                });
            })->whereIn('app_type_id', $request->app_types)->whereBetween('created_at', [$request->from_date, $request->to_date]);

            if ($request->has('has_deposited')) {
                $t->hasDeposit();
            }

            if ($request->has('has_not_deposited')) {
                $t->hasNotDeposit();
            }

            if ($request->has('has_withdrawal')) {
                $t->hasWithdrawn();
            }

            if ($request->has('has_trading_account')) {
                $t->hasReal();
            }

            if ($request->has('has_not_real')) {
                $t->hasNotReal();
            }

            if ($request->has('never_logged_in_for_thirty_days')) {
                $t->neverLoggedInForDays(30);
            }

            if ($request->has('never_logged_in_for_ninety_days')) {
                $t->neverLoggedInForDays(90);
            }
        });

        if ($request->parent_app_id || $request->closer_app_id || $request->follower_app_id) {
            $data = [
                'parent_app_id' => $request->parent_app_id,
                'closer_app_id' => $request->closer_app_id,
                'follower_app_id' => $request->follower_app_id,
            ];

            $data = array_filter($data);

            $reassign->whereHas('appRelation', function ($relation) use ($request, $data) {
                if ($request->where_type == 'any') {
                    $i = 0;
                    foreach ($data as $key => $value) {
                        if ($i == 0) {
                            $relation->where($key, $value);
                        } else {
                            $relation->orWhere($key, $value);
                        }
                        $i++;
                    }
                } else {
                    $relation->where($data);
                }
            });
        } else {
            $reassign->doesntHave('appRelation');
        }

        if ($request->has('active_only')) {
            $reassign->active();
        }

        $reassign = $reassign->with([
            'appRelation.childApplication.mainUser.role:roles.id,name',
            'appRelation.parentApplication.mainUser.role:roles.id,name',
        ])->get();
        $this->logMemoryCheckpoint('after loading applications', $reassign->count());

        $map_data = [];
        foreach ($reassign as $app) {
            $childRole = $app->appRelation?->childApplication?->mainUser?->role?->name;
            $parentRole = $app->appRelation?->parentApplication?->mainUser?->role?->name;
            // if the lead is an agent, add it to list
            if ($childRole && in_array($childRole, Role::$agent_roles)) {
                $map_data[$app->id][] = $app;
                // if the lead has partner parent, add it to list agent
            } elseif (!empty($app->appRelation->parent_app_id) && $parentRole && in_array($parentRole, Role::$agent_roles)) {
                $map_data[$app->appRelation->parent_app_id][] = $app;
            } else {
                // others to list
                $map_data['other'][] = $app;
            }
        }

        $acquisition_counter = 0;
        $to_acquisitions = $request->to_acq ?? [];
        $acquisitions_count = count($to_acquisitions);

        $retention_counter = 0;
        $to_retentions = $request->to_ret ?? [];
        $retentions_count = count($to_retentions);

        $managers = [];

        foreach ($map_data as $chunk_type => $chunk) {
            CauserResolver::setCauser($auth_user);

            $loop = 0;
            foreach ($chunk as $relation) {
                $loop++;

                // get or create relation if not exist
                $relation = $relation->appRelation;
                if (!$relation) {
                    $relation = new AppRelation();
                    $relation->child_app_id = $relation->id;
                }

                $mainUser = $relation->childApplication?->mainUser;

                // get a new acquisition and retention
                $new_acquisition = $to_acquisitions[$acquisition_counter];

                // ret retention if is set
                if ($to_retentions) {
                    $new_retention = $to_retentions[$retention_counter];
                }

                // remove the parent if the parent is the same selected parent
                // keep it if the parent not same user like agents
                if ($relation->parent_app_id == $request->parent_app_id) {
                    $relation->parent_app_id = null;
                }

                // if the closer of this lead is the same selected closer, move it to the new acquisition
                if ($relation->closer_app_id == $request->closer_app_id) {
                    $relation->closer_app_id = $new_acquisition;

                    $managers[$new_acquisition][] = $mainUser;
                }

                // if the follower of this lead is the same selected follower, move it to the new retention
                if ($relation->follower_app_id == $request->follower_app_id || empty($relation->follower_app_id)) {
                    $relation->follower_app_id = $to_retentions ? $new_retention : $new_acquisition;

                    $managers[$new_acquisition][] = $mainUser;
                }

                // fallback to closer if parent and follower is empty
                if (blank($relation->parent_app_id) && blank($relation->closer_app_id) && blank($relation->follower_app_id)) {
                    $relation->closer_app_id = $new_acquisition;
                }

                if ($request->has('comment')) {
                    $relation->comment = $request->comment;
                }

                $relation->save();

                if (($chunk_type == 'other' && $loop != count($chunk)) || ($chunk_type != 'other' && $loop == count($chunk))) {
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
        }

        if ($reassign) {
            # Notify managers with newly assigned users
            foreach ($managers as $manager_id => $assigned_users) {
                try {
                    $manager_email = User::query()->where('application_id', $manager_id)->value('email');
                    if ($manager_email) {
                        Mail::to($manager_email)->locale('en')->send(new NewAssignedUser($assigned_users));
                    }
                } catch (Throwable $e) {
                    $this->stopMemoryTracking();
                    return;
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
