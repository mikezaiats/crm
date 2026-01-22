<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AppOpportunityOption;
use App\Models\OpportunityOption;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppOpportunityOptionController extends Controller
{
    public function index()
    {
        abort(404);
    }

    public function create()
    {
        abort(404);
    }

    public function store(Request $request)
    {
        $application_id = $request->get('application_id');

        abort_if(!Application::isMyApplication($application_id), 403);

        $opportunityOption = OpportunityOption::find($request->get('opportunity_option_id'));

        $validated = $this->validate($request, [
            'opportunity_option_id' => 'required|exists:opportunity_options,id,deleted_at,NULL',
            'application_id' => 'required|exists:applications,id,deleted_at,NULL',
            'comment' => [
                'nullable',
                'string',
                'max:1000',
                Rule::when($opportunityOption?->comment_required, 'required'),
            ],
        ]);

        $comment = $validated['comment'] ?? null;

        if (!$opportunityOption?->comment_required) {
            $comment = null;
        }

        $doNotContactId = OpportunityOption::query()
            ->where('name', OpportunityOption::DO_NOT_CONTACT)
            ->value('id');

        $existingOption = AppOpportunityOption::query()
            ->where('application_id', $validated['application_id'])
            ->first();

        $oldValue = $existingOption?->opportunity_option_id;

        $createdOption = AppOpportunityOption::query()->updateOrCreate([
            'application_id' => $validated['application_id'],
        ], [
            'opportunity_option_id' => $validated['opportunity_option_id'],
            'comment' => $comment,
        ]);

        $newValue = $createdOption->opportunity_option_id;

        $request->session()->flash('success', trans('content.updated_successfully'));

        // Check if DNC was involved and value actually changed
        $dncInvolved = $newValue == $doNotContactId || $oldValue == $doNotContactId;
        $valueChanged = $oldValue != $newValue;

        if ($dncInvolved && $valueChanged) {
            Application::clearDoNotContactCache();
        }

        return redirect()->back();
    }

    public function show($id)
    {
        abort(404);
    }

    public function edit($id)
    {
        abort(404);
    }

    public function update(Request $request, $id)
    {
        abort(404);
    }

    public function destroy($id)
    {
        abort(404);
    }
}
