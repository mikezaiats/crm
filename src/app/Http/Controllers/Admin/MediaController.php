<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Application|Factory|View
     */
    public function index(): View|Factory|Application
    {
        $files = Media::query()->latest('id')->paginate();

        return view('templates.crm.admin.media.index', compact('files'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Application|Factory|View
     */
    public function create(): View|Factory|Application
    {
        return view('templates.crm.admin.media.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $attribute = $this->validate($request, [
            'name' => 'required|string|max:191',
            'path' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:8192',
        ]);

        $attribute['name'] = $request->get('name');
        $file = $request->file('path');
        $attribute['path'] = file_upload('/storage/media', $file);

        Media::create($attribute);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('media.index');
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return Application|Factory|View
     */
    public function show($id): View|Factory|Application
    {
        return $this->edit($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Application|Factory|View
     */
    public function edit(int $id): View|Factory|Application
    {
        $file = Media::findOrFail($id);

        return view('templates.crm.admin.media.edit', compact('file'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $media = Media::findOrFail($id);
        $attribute = $this->validate($request, [
            'name' => 'required|string|max:191',
            'path' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:8192',
        ]);
        $attribute['name'] = $request->get('name');

        if ($request->hasFile('path')) {
            $file = $request->file('path');
            $media->path = file_upload('/storage/media', $file);
        }

        $media->name = $attribute['name'];
        $media->save();

        session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     */
    public function destroy($id)
    {
        $media = Media::findOrFail($id);
        $media->delete();
        session()->flash('success', trans('content.deleted_successfully'));
    }
}
