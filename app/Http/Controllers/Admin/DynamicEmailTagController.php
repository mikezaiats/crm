<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\DynamicEmailKey;
use App\Models\DynamicEmailTag;
use App\Http\Controllers\Controller;

class DynamicEmailTagController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $tags = DynamicEmailTag::query();

        if ($request->has('title')) {
            $tags->title($request->get('title'));
        }

        if ($request->has('tag')) {
            $tags->tag($request->get('tag'));
        }

        $tags = $tags->with([
            'mailKey',
        ])->latest('id')->paginate();

        return view('templates.crm.admin.dynamic_email_tag.index', compact('tags', 'request'));
    }

    public function create()
    {
        $mailKeys = DynamicEmailKey::query()->get();

        return view('templates.crm.admin.dynamic_email_tag.create', compact('mailKeys'));
    }

    public function store(Request $request)
    {
        $rules = [
            'mail_key_ids' => 'nullable|array',
            'description' => 'nullable|string|max:50000',
            'title' => 'required|string|max:50000',
            'tag' => 'required|string|max:50000|unique:dynamic_email_tags,tag,NULL,id,deleted_at,NULL',
        ];

        $this->validate(request(), $rules);

        $tag = DynamicEmailTag::query()->create([
            'description' => $request->get('description'),
            'title' => $request->get('title'),
            'tag' => $request->get('tag'),
        ]);

        if (!empty($request->get('mail_key_ids'))) {
            $tag->mailKey()->sync($request->get('mail_key_ids'));
        }

        return redirect(route('dynamic-email-tags.index'))->with('success', trans('content.created_successfully'));
    }

    public function update(Request $request, $id)
    {
        $tag = DynamicEmailTag::findOrFail($id);
        $rules = [
            'mail_key_ids' => 'nullable|array',
            'description' => 'nullable|string|max:50000',
            'title' => 'required|string|max:50000',
            'tag' => 'required|string|max:50000|unique:dynamic_email_tags,tag,' . $tag->id . ',id,deleted_at,NULL',
        ];

        $this->validate(request(), $rules);

        $tag->description = $request->get('description');
        $tag->title = $request->get('title');
        $tag->tag = $request->get('tag');

        $tag->save();

        if ($request->has('mail_key_ids')) {
            $tag->mailKey()->sync($request->get('mail_key_ids'));
        }

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect(route('dynamic-email-tags.index'));
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-dynamic_email_tags')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $tag = DynamicEmailTag::findOrFail($id);

        $mailKeys = [];

        if (!$readonly) {
            $mailKeys = DynamicEmailKey::query()->get();
        }

        return view('templates.crm.admin.dynamic_email_tag.edit', compact('tag', 'readonly', 'mailKeys'));
    }

    public function destroy($id)
    {
        $tag = DynamicEmailTag::findOrFail($id);
        $tag->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
