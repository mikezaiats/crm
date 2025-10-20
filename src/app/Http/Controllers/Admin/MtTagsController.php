<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MtTag;
use Illuminate\Http\Request;

use function auth;
use function redirect;
use function session;
use function trans;

class MtTagsController extends Controller
{
    public function index()
    {
        $mt_tags = MtTag::latest('id')->paginate();

        return view('templates.crm.admin.mt_tags.index', compact('mt_tags'));
    }

    public function create()
    {
        $types = MtTag::$types;

        return view('templates.crm.admin.mt_tags.create', compact('types'));
    }

    public function store(Request $request)
    {
        $rules = $this->validate($request, [
            'key' => ['required'],
            'type' => ['required'],
            'comment' => ['required', 'string', 'max:500000'],
        ]);

        $mt_tags = MtTag::query()->create($rules);

        return redirect()->route('mt-tags.index')->with('success', trans('content.added_successfully'));
    }

    public function show($id)
    {
        $readonly = null;
        if (!auth()->user()?->can('edit-mt_tags')) {
            $readonly = 'disabled';
        }

        $mtTag = MtTag::findOrFail($id);

        return $this->edit($mtTag, $readonly);
    }

    public function edit(MtTag $mtTag, $readonly)
    {
        $types = MtTag::$types;

        return view('templates.crm.admin.mt_tags.edit', compact('mtTag', 'readonly', 'types'));
    }

    public function update(Request $request, $id)
    {
        $rules = $this->validate($request, [
            'key' => ['required'],
            'type' => ['required'],
            'comment' => ['required', 'string', 'max:500000'],
        ]);

        $mtTags = MtTag::findOrFail($id);

        $mtTags->update($rules);

        return redirect()->route('mt-tags.index')->with('success', trans('content.updated_successfully'));
    }

    public function destroy($id)
    {
        $mtTag = MtTag::findOrFail($id);
        $mtTag->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
