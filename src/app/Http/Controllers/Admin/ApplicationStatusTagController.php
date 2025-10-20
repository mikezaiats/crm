<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApplicationStatusTag;
use App\Models\ArchivedApplication;
use App\Models\DisabledApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class ApplicationStatusTagController extends Controller
{
    private $user;

    private $statuses;

    public function __construct()
    {
        $this->user = auth()->user();
        $this->statuses = ApplicationStatusTag::$statuses;
    }

    public function index(Request $request)
    {
        $statuses = $this->statuses;
        $app_status_tags = ApplicationStatusTag::query();

        if ($request->has('type')) {
            $selected_status = $request->get('type');
            $app_status_tags->type($selected_status);
        }
        $app_status_tags = $app_status_tags->latest('id')->paginate();

        return view('templates.crm.admin.application_status_tag.index', compact(
            'request',
            'app_status_tags',
            'statuses'
        ));
    }

    public function create()
    {
        $statuses = $this->statuses;

        return view('templates.crm.admin.application_status_tag.create', compact('statuses'));
    }

    public function store(Request $request)
    {
        $this->validate(request(), [
            'type' => 'required|in:'.implode(',', ApplicationStatusTag::$statuses),
            'comment' => 'nullable|string|max:1000',
        ]);

        ApplicationStatusTag::query()->create([
            'type' => $request->type,
            'comment' => $request->type == 'other' ? 'other' : $request->comment,
        ]);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('application-status-tags.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-application_status_tag')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $status_tag = ApplicationStatusTag::findOrFail($id);

        $statuses = $this->statuses;

        return view('templates.crm.admin.application_status_tag.edit', compact('readonly', 'statuses', 'status_tag'));
    }

    public function update(Request $request, $id)
    {
        $status_tag = ApplicationStatusTag::findOrFail($id);

        $this->validate(request(), [
            'type' => 'required|in:'.implode(',', ApplicationStatusTag::$statuses),
            'comment' => 'nullable|string|max:1000',
        ]);

        $status_tag->type = $request->type;
        $status_tag->comment = $request->type == 'other' ? 'other' : $request->comment;
        $status_tag->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('application-status-tags.index');
    }

    public function destroy(Request $request, $id)
    {
        $status_tag = ApplicationStatusTag::findOrFail($id);
        $status_tag->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function archiveTags()
    {
        $tags = ApplicationStatusTag::whereIn('type', ['archived', 'other'])->pluck('comment', 'id')->toArray();

        return response()->json([
            'tags' => $tags,
        ]);
    }

    public function storeArchiveTags(Request $request)
    {
        $rules = [
            'by_request' => 'required',
            'retainable' => 'required',
            'application_status_tag_id' => 'nullable|required_if:retainable,0',
            'comment' => 'nullable|max:191',
        ];

        $application_status_tag_id = $request->application_status_tag_id;
        $comment = $request->comment;

        if ($request->application_status_tag_id == 'other') {
            $rules['comment'] .= '|required';
            $application_status_tag_id = null;
        } else {
            $rules['application_status_tag_id'] .= '|exists:application_status_tags,id,deleted_at,NULL';
            $comment = null;
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->passes()) {
            ArchivedApplication::query()->create([
                'application_id' => $request->app_id,
                'application_status_tag_id' => $application_status_tag_id,
                'by_request' => $request->by_request,
                'retainable' => $request->retainable,
                'comment' => $comment,
            ]);

            return response()->json(['success' => true, 'message' => trans('content.archived_app_saved')]);
        }

        return response(['success' => false, 'validation_errors' => $validator->errors()->toArray()]);
    }

    public function storeDisableTags(Request $request)
    {
        $rules = [
            'application_status_tag_id' => 'required',
            'comment' => 'nullable|max:191',
        ];

        if ($request->application_status_tag_id == 'other') {
            $rules['comment'] .= '|required';
            $application_status_tag_id = null;
        } else {
            $application_status_tag_id = $request->application_status_tag_id;
            $comment = null;
        }

        $validator = Validator::make($request->all(), $rules);

        $user = User::query()->where('application_id', $request->app_id)->first();
        $sessionId = DB::table('sessions')->where('user_id', $user->id)->value('id');
        Session::getHandler()->destroy($sessionId);

        if ($validator->passes()) {
            DisabledApplication::query()->create([
                'application_id' => $request->app_id,
                'application_status_tag_id' => $application_status_tag_id,
                'comment' => $request->comment,
            ]);

            return response()->json(['success' => true, 'message' => trans('content.disabled_app_saved')]);
        }

        return response(['success' => false, 'validation_errors' => $validator->errors()->toArray()]);
    }
}
