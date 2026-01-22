<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InternalRequest;
use App\Models\OrderType;
use App\Models\Role;
use Illuminate\Http\Request;

class InternalRequestController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $internal_requests = InternalRequest::query()->with(['role:id,name','orderType:id,name']);

        $internal_requests = $internal_requests->latest('id')->paginate();

        return view('templates.crm.admin.internal_request.index', compact('internal_requests', 'request'));
    }

    public function create()
    {
        $order_types = OrderType::query()->pluck('name', 'id')->toArray();
        $roles = Role::pluck('display_name', 'id', )->toArray();

        return view('templates.crm.admin.internal_request.create', compact('order_types', 'roles'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'order_type_id' => 'required',
            'role_ids' => 'required|array',
            'role_ids.*' => 'required|numeric||exists:roles,id,deleted_at,NULL',
            'status' => 'required',
        ]);

        foreach ($request->role_ids as $role_id) {
            InternalRequest::updateOrCreate([
                'order_type_id' => $request->order_type_id,
                'role_id' => $role_id,
                'status' => $request->status,
            ]);
        }

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('internal-requests.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-internal_requests')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $int_request = InternalRequest::findOrFail($id);
        $order_types = OrderType::query()->pluck('name', 'id')->toArray();
        $roles = Role::query()->pluck('display_name', 'id', )->toArray();

        return view('templates.crm.admin.internal_request.edit', compact('int_request', 'order_types', 'roles', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $int_request = InternalRequest::findOrFail($id);

        $this->validate($request, [
            'order_type_id' => 'required',
            'role_id' => 'required',
            'status' => 'required',
        ]);

        $int_request->update(['status' => $request->status]);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $int_request = InternalRequest::findOrFail($id);
        $int_request->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
