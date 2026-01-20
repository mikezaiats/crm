<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\IngotAe\Registration;

class IngotAeClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $clients = Registration::query()
            ->when($request->name, function ($n) use ($request) {
                $n->where('name', 'like', '%' . $request->name . '%');
            })
            ->when($request->email, function ($e) use ($request) {
                $e->where('email', 'like', '%' . $request->email . '%');
            })
            ->when($request->country, function ($c) use ($request) {
                $c->where('country', 'like', '%' . $request->country . '%');
            })
            ->latest('created_at')
            ->paginate();

        return view('templates.crm.admin.ingot_ae.index', compact('request', 'clients'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $registration = Registration::findOrFail($id);

        $registration->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
