<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GroupTag;
use Illuminate\Http\Request;

class GroupTagController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index()
    {
        $group_tags = GroupTag::query();

        $group_tags = $group_tags->latest('id')->paginate();

        return view('templates.crm.admin.group_tags.index', compact('group_tags'));
    }

    public function create()
    {
        return view('templates.crm.admin.group_tags.create');
    }

    public function store(Request $request)
    {
        $tag = $this->validate($request, [
            'name' => 'required|string|max:191|unique:group_tags,name,NULL,id,deleted_at,NULL',
        ]);

        GroupTag::query()->create($tag);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect(route('group-tags.index'));
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $tag = GroupTag::findOrFail($id);
        $readonly = false;

        if (!$this->user->can('edit-group_tag')) {
            $readonly = true;
        }

        return $this->edit($tag, $readonly, $locale);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($tag, $readonly, $locale)
    {
        $tag->translationObject($locale);
        $translatable_fields = $tag->getTranslatable();

        return view('templates.crm.admin.group_tags.edit', compact('tag', 'readonly', 'locale', 'translatable_fields'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $tag = GroupTag::findOrFail($id);
        $this->validate($request, [
            'name' => 'required|string|max:191',
        ]);

        $tag->name = $request->name;
        $tag->locale = $request->get('locale');

        if ($tag->isDirty('name')) {
            $request->session()->flash('success', trans('content.updated_successfully'));
        } else {
            $request->session()->flash('info', trans('content.no_changes'));
        }
        $tag->save();

        return back();
    }

    public function destroy($id)
    {
        $tag = GroupTag::findOrFail($id);
        $tag->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
