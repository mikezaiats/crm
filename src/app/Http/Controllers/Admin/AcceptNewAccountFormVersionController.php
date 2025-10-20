<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AccountFormVersionStatus;
use App\Http\Controllers\Controller;
use App\Jobs\SendTheNewLegalDocumentWhenAcceptChangesJob;
use App\Models\AccountFormVersion;
use Illuminate\Http\Request;

class AcceptNewAccountFormVersionController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $accountFormVersion = AccountFormVersion::query()
            ->find($request->account_form_version_id);

        if (!$accountFormVersion) {
            return response([
                'success' => false,
                'error' => 'Account form version not found'
            ], 404);
        }

        $accountForm = $accountFormVersion->accountForm;

        $accountFormVersions = $accountForm->versions()
            ->where('status', AccountFormVersionStatus::Released)
            ->whereHas('affectedUsers', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->pluck('id');

        $user->acceptedAccountFormVersions()
            ->wherePivotIn('account_form_version_id', $accountFormVersions)
            ->update([
                'accepted_at' => now(),
            ]);

        SendTheNewLegalDocumentWhenAcceptChangesJob::dispatch($user, $accountFormVersion)->onQueue(config('queue.connections.database.queue_notify'));

        return response(['success' => true]);
    }
}
