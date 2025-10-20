<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SeoController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $seos = Seo::query();

        if ($request->has('title')) {
            $seos->title($request->get('title'));
        }

        if ($request->has('key')) {
            $seos->key($request->get('key'));
        }

        $seos = $seos->latest('id')->paginate();

        return view('templates.crm.admin.seo.index', compact('seos', 'request'));
    }

    public function create()
    {
        $seos = Seo::all();
        $routes = (array) app('router')->getRoutes();

        $routes = array_values($routes)[0];
        $get_routes = array_values($routes['GET']);
        $uris = array_column($get_routes, 'uri');
        $actions = array_column($get_routes, 'action');
        $route_names = array_column($actions, 'as');

        return view('templates.crm.admin.seo.create', compact('seos', 'route_names'));
    }

    public function store(Request $request)
    {
        $seo = $this->validate(request(), [
            'key' => 'required|string|max:191|unique:seos,key,NULL,id,deleted_at,NULL',
            'title' => 'required|string|max:191',
            'description' => 'nullable|string',
            'keywords' => 'nullable|string',
            'image' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:500',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $file_name = str_replace('/', '', Hash::make('image-'.microtime())).'.'.$file->getClientOriginalExtension();
            file_upload('/storage/seos', $file);
            $seo['image'] = $file_name;
        }
        Seo::query()->create($seo);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('seos.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-seos')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $seo = Seo::findOrFail($id);

        $seo->translationObject($locale);
        $obj = new Seo();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.seo.edit', compact('seo', 'translatable_fields', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $seo = Seo::findOrFail($id);

        $this->validate(request(), [
            'title' => 'required|string|max:191',
            'description' => 'nullable|string',
            'keywords' => 'nullable|string',
            'image' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:3072',
        ]);

        $seo->title = $request->get('title');
        $seo->description = $request->get('description');
        $seo->keywords = $request->get('keywords');
        $seo->locale = $request->get('locale');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $file_name = str_replace('/', '', Hash::make('image-'.microtime())).'.'.$file->getClientOriginalExtension();
            file_upload('/storage/seos', $request->file('image'));
            $seo['image'] = $file_name;
        }
        $seo->save();
        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $seo = Seo::findOrFail($id);
        $seo->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
