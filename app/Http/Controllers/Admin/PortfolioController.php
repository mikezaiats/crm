<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $portfolios = Portfolio::query()
            ->when($request->filled('name'), function ($query) use ($request) {
                $query->name($request->input('name'));
            })
            ->paginate();

        return view('templates.crm.admin.portfolio.index', compact('portfolios', 'request'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $contact_types = Portfolio::$contactTypes;

        return view('templates.crm.admin.portfolio.create', compact('contact_types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'avatar_path' => 'required|image|max:2048',
            'slug' => 'required|string|max:255|unique:portfolios,slug,NULL,id,deleted_at,NULL',
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'contact_info' => ['nullable', 'array'],
            'contact_info.*' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('avatar_path')) {
            $file = $request->file('avatar_path');
            $uploaded = file_upload('/storage/uploads', $file);
            $validated['avatar_path'] = $uploaded;
        }

        $validated['contact_info'] = array_filter($validated['contact_info'], fn ($v) => $v !== null && trim((string) $v) !== '');

        Portfolio::query()->create($validated);

        session()->flash('success', trans('content.created_successfully'));

        return redirect()->route('portfolios.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $portfolio = Portfolio::findOrFail($id);

        $readonly = auth()->user()->cannot('edit-portfolio');

        return $this->edit($portfolio, $readonly);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Portfolio $portfolio, $readonly = false)
    {
        $contact_types = Portfolio::$contactTypes;

        return view('templates.crm.admin.portfolio.edit', compact('portfolio', 'contact_types', 'readonly'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $portfolio = Portfolio::findOrFail($id);

        $validated = $request->validate([
            'avatar_path' => 'nullable|image|max:2048',
            'slug' => 'required|string|max:255|unique:portfolios,slug,' . $portfolio->id . ',id,deleted_at,NULL',
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'contact_info' => ['nullable', 'array'],
            'contact_info.*' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('avatar_path')) {
            $file = $request->file('avatar_path');
            $uploaded = file_upload('/storage/uploads', $file);
            $validated['avatar_path'] = $uploaded;
        }

        $validated['contact_info'] = array_filter($validated['contact_info'], fn ($v) => $v !== null && trim((string) $v) !== '');

        $portfolio->update($validated);

        session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('portfolios.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $portfolio = Portfolio::findOrFail($id);

        $portfolio->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
