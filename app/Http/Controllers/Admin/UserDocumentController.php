<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Role;
use App\Models\User;
use App\Models\UserDocument;
use Illuminate\Http\Request;

class UserDocumentController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $user = $this->user;

        $user_documents = UserDocument::query();

        if ($request->has('name')) {
            $name = $request->get('name');
            $user_documents->whereHas('user', function ($u) use ($name) {
                $u->name($name);
            });
        }

        if ($request->has('type')) {
            $user_documents->type($request->get('type'));
        }

        $user_documents->whereHas('user', function ($c) {
            $c->whereHas('application', function ($a) {
                $a->userApplications();
            });
        });

        $user_documents = $user_documents->latest('id')->with([
            'user.application',
        ])->paginate();

        $types = UserDocument::$document_types;

        return view('templates.crm.admin.user_document.index', compact('user_documents', 'types', 'request'));
    }

    public function create()
    {
        $document_types = UserDocument::$document_types;

        $users = User::query()->whereHas('application', function ($a) {
            $a->userApplications()->active();
        })->whereHas('role', function ($r) {
            $r->whereIn('name', Role::$client_roles);
        })->get(['id', 'first_name', 'last_name']);

        return view('templates.crm.admin.user_document.create', compact('document_types', 'users'));
    }

    public function store(Request $request)
    {
        $user_ids = User::userRoleSettings()->whereHas('role', function ($r) {
            $r->whereIn('name', Role::$client_roles);
        })->pluck('id')->toArray();

        $user_document = $this->validate(request(), [
            'type' => 'required|string|max:191',
            'path' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'user_id' => 'required|in:' . implode(',', (array) $user_ids),
        ]);

        if ($request->hasFile('path')) {
            $file = $request->file('path');
            $file_name = file_upload('/storage/user-documents/', $file);

            $user_document['path'] = $file_name;
        }
        UserDocument::query()->create($user_document);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('user-documents.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-user_document')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $user_document = UserDocument::findOrFail($id);

        abort_if(!Application::isMyApplication($user_document->user->application_id), 403);

        $users = User::query()->where('id', $user_document->user_id)->get();

        $document_types = UserDocument::$document_types;

        return view('templates.crm.admin.user_document.edit', compact('user_document', 'document_types', 'users', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $user_document = UserDocument::findOrFail($id);

        abort_if(!Application::isMyApplication($user_document->user->application_id), 403);

        $this->validate(request(), [
            'type' => 'required|string|max:191',
            'path' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
        ]);

        if ($request->hasFile('path')) {
            $file = $request->file('path');
            $user_document->path = file_upload('/storage/user-documents/', $file);
        }

        $user_document->type = $request->get('type');
        $user_document->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('user-documents.index');
    }

    public function destroy(Request $request, $path)
    {
        $user_document = UserDocument::query()->where('path', $path)->firstOrFail();

        abort_if(!Application::isMyApplication($user_document->user->application_id), 403);

        $user_document->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
