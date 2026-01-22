<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstitutionalService;
use Illuminate\Http\Request;

class InstitutionalServiceController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $institutional_services = InstitutionalService::query();

        if ($request->has('type')) {
            $institutional_services->type($request->get('type'));
        }

        $institutional_services = $institutional_services->latest('id')->paginate();

        return view('templates.crm.admin.institutional_services.index', compact('institutional_services', 'request'));
    }

    public function create()
    {
        return view('templates.crm.admin.institutional_services.create');
    }

    public function store(Request $request)
    {
        $service = $this->validate(request(), [
            'type' => 'required|string|max:191',
        ]);

        InstitutionalService::query()->create($service);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('institutional-services.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-institutional_service')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $service = InstitutionalService::findOrFail($id);
        $service->translationObject($locale);

        $obj = new InstitutionalService();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.institutional_services.edit', compact('service', 'readonly', 'translatable_fields'));
    }

    public function update(Request $request, $id)
    {
        $service = InstitutionalService::findOrFail($id);

        $this->validate(request(), [
            'type' => 'required|string|max:1914',
        ]);

        $service->type = $request->type;
        $service->locale = $request->get('locale');
        $service->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $contactRequest = InstitutionalService::findOrFail($id);
        $contactRequest->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
