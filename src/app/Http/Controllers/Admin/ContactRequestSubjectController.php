<?php

namespace App\Http\Controllers\Admin;

use App\Models\ErrorLog;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ContactRequestSubject;
use Exception;

class ContactRequestSubjectController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $contactRequests = ContactRequestSubject::query();

        if ($request->has('subject')) {
            $contactRequests->subject($request->get('subject'));
        }

        if ($export) {
            return $contactRequests;
        }

        $contactRequests = $contactRequests->latest('id')->paginate();

        return view('templates.crm.admin.contact_request_subject.index', compact('contactRequests', 'request'));
    }

    public function create()
    {
        $types = ContactRequestSubject::$types;

        return view('templates.crm.admin.contact_request_subject.create', compact('types'));
    }

    public function store(Request $request)
    {
        $this->validate(request(), [
            'subject' => 'required|string|max:191|unique:contact_request_subjects,subject,NULL,id,deleted_at,NULL',
            'types' => 'required|array',
        ]);

        ContactRequestSubject::create([
            'subject' => $request->get('subject'),
            'types' => $request->get('types'),
        ]);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('contact-request-subjects.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-contact_request_subject')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $contactRequest = ContactRequestSubject::findOrFail($id);

        $types = ContactRequestSubject::$types;

        $contactRequest->translationObject($locale);
        $translatable_fields = $contactRequest->getTranslatable();

        return view('templates.crm.admin.contact_request_subject.edit', compact('contactRequest', 'translatable_fields', 'types', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $contactRequest = ContactRequestSubject::findOrFail($id);

        $this->validate(request(), [
            'subject' => 'required|string|max:191|unique:contact_request_subjects,subject,'.$id.',id,deleted_at,NULL',
        ]);

        if ($request->get('locale') == config('app.fallback_locale')) {
            $this->validate(request(), [
                'subject' => 'required|string|max:191',
                'types' => 'required|array',
            ]);
        }

        $contactRequest->subject = $request->get('subject');
        $contactRequest->types = $request->get('types');
        $contactRequest->locale = $request->get('locale');
        $contactRequest->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $contactRequest = ContactRequestSubject::findOrFail($id);
        $contactRequest->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'contact_request_subjects',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Contact Request Subjects',
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Exception $e) {
            session()->flash('info', __('content.request_failed'));

            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'export',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return redirect()->back();
    }
}
