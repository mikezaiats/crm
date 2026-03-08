<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FailedJob;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Bus;
use Throwable;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $jobs = Job::query();

        $queue_selected = $request->get('queue');
        if (!empty($queue_selected)) {
            $jobs->where('queue', 'like', '%' . $queue_selected . '%');
        }

        if ($request->has('name')) {
            $jobs->where('payload', 'like', '%' . $request->get('name') . '%');
        }

        if ($request->has('reserved')) {
            $jobs->whereNotNull('reserved_at');
        }

        $jobs = $jobs->latest('id')->paginate();

        return view('templates.crm.admin.job.index', compact('jobs', 'request'));
    }

    public function show(Request $request, $id)
    {
        $job = Job::findOrFail($id);

        return view('templates.crm.admin.job.show', compact('job'));
    }

    public function destroy(Request $request, $id)
    {
        $jobs = Job::findOrFail($id);

        $jobs->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function forceRun(int $id)
    {
        try {
            $jobRow = Job::findOrFail($id);

            $payload = json_decode($jobRow->payload, true, 512, JSON_THROW_ON_ERROR);

            if (!isset($payload['data']['command'])) {
                session()->flash('fail', trans('content.error_running_job'));

                return;
            }

            $jobInstance = unserialize(
                $payload['data']['command'],
                ['allowed_classes' => true]
            );

            // Dispatch the job immediately
            Bus::dispatchSync($jobInstance);

            // Delete the job from the jobs table after successful execution
            $jobRow->forceDelete();

            session()->flash('success', trans('content.job_started_successfully'));
        } catch (Throwable $e) {
            session()->flash('fail', trans('content.error_running_job'));
        }
    }

    public function destroyAll(Request $request)
    {
        $jobs = Job::query();

        $queue_selected = $request->get('queue');
        if (!empty($queue_selected)) {
            $jobs->where('queue', 'like', '%' . $queue_selected . '%');
        }

        if ($request->has('name')) {
            $jobs->where('payload', 'like', '%' . $request->get('name') . '%');
        }

        $jobs->forceDelete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function failedJob(Request $request)
    {
        $failed_jobs = FailedJob::query();

        if ($request->has('name')) {
            $failed_jobs->where('payload', 'like', '%' . $request->get('name') . '%');
        }

        if ($request->has('exception')) {
            $failed_jobs->where('exception', 'like', '%' . $request->get('exception') . '%');
        }

        $failed_jobs = $failed_jobs->latest('id')->paginate();

        return view('templates.crm.admin.job.failed_jobs', compact(
            'failed_jobs',
            'request'
        ));
    }

    public function failedJobDetails(Request $request, $id)
    {
        $job = FailedJob::findOrFail($id);

        return view('templates.crm.admin.job.failed_job_details', compact('job'));
    }

    public function destroyFailed(Request $request, $id)
    {
        $jobs = FailedJob::findOrFail($id);
        $jobs->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function destroyFailedAll(Request $request)
    {
        $failed_jobs = FailedJob::query();

        if ($request->has('name')) {
            $failed_jobs->where('payload', 'like', '%' . $request->get('name') . '%');
        }

        $failed_jobs->forceDelete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function retryFailed(Request $request, $id)
    {
        try {
            // Find the failed job by its ID
            $failedJob = FailedJob::findOrFail($id);

            // Retry the specific failed job using the Artisan command
            $exitCode = Artisan::call('queue:retry', ['id' => $failedJob->uuid]);

            // Check if the command was successful
            if ($exitCode === 0) {
                session()->flash('success', trans('content.job_retried_successfully'));
            } else {
                session()->flash('fail', trans('content.error_retrying_job'));
            }
        } catch (Throwable $e) {
            session()->flash('fail', trans('content.error_retrying_job'));
        }
    }

    public function retryAllFailed(Request $request)
    {
        try {
            // Extract job IDs
            $failed_jobs = FailedJob::query();

            if ($request->has('name')) {
                $failed_jobs->where('payload', 'like', '%' . $request->get('name') . '%');
            }

            $jobIds = $failed_jobs->latest('id')->pluck('uuid')->toArray();

            if (!empty($jobIds)) {
                // Retry only the selected failed jobs
                Artisan::call('queue:retry', ['id' => $jobIds]);

                session()->flash('success', trans('content.job_retried_successfully'));
            } else {
                session()->flash('fail', trans('content.no_failed_jobs_to_retry'));
            }
        } catch (Throwable $e) {
            session()->flash('fail', trans('content.error_retrying_job'));
        }
    }
}
