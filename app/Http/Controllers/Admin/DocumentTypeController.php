<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Libraries\Manaf\LookupDocumentTypes;
use App\Models\DocumentType;
use Illuminate\Http\Request;

class DocumentTypeController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $document_types = DocumentType::query();

        if ($name = $request->get('name')) {
            $document_types->name($name);
        }

        if ($key = $request->get('key')) {
            $document_types->key(trim($key));
        }

        $document_types = $document_types->latest('id')->paginate();

        return view('templates.crm.admin.document_type.index', compact('document_types', 'request'));
    }

    public function create()
    {
        return view('templates.crm.admin.document_type.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
        ]);

        $type = DocumentType::query()->create($data);

        $this->integrationWithManaf(class: LookupDocumentTypes::class, object: $type, method: 'insert');

        session()->flash('success', trans('content.added_successfully'));

        return redirect(route('document-types.index'));
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;

        $document_type = DocumentType::findOrFail($id);

        if (!$this->user->can('edit-document_type')) {
            $readonly = 'disabled';
        }

        return $this->edit($document_type, $readonly, $locale);
    }

    public function edit($document_type, $readonly, $locale = 'en')
    {
        $translatable_fields = $document_type->getTranslatable();

        $document_type->translationObject($locale);

        return view('templates.crm.admin.document_type.edit', compact('document_type', 'readonly', 'translatable_fields'));
    }

    public function update(Request $request, $id)
    {
        $document_type = DocumentType::findOrFail($id);

        $request->validate([
            'name' => 'required|string',
        ]);

        $document_type->name = $request->name;
        $document_type->locale = $request->get('locale');
        $document_type->save();

        $this->integrationWithManaf(class: LookupDocumentTypes::class, object: $document_type, method: 'update');

        return back()->with('success', trans('content.updated_successfully'));
    }

    public function destroy($id)
    {
        $document_type = DocumentType::findOrFail($id);
        $document_type->delete();

        $this->integrationWithManaf(class: LookupDocumentTypes::class, object: $document_type, method: 'delete');

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
