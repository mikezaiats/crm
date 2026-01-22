<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderTypeController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $order_types = OrderType::query();

        if ($request->has('name')) {
            $order_types->name($request->get('name'));
        }

        if ($request->has('key')) {
            $order_types->key($request->get('key'));
        }

        $order_types = $order_types
        ->withCount('orders')
        ->latest('id')
        ->paginate();

        return view('templates.crm.admin.order_type.index', compact('order_types', 'request'));
    }

    public function create()
    {
        $cancelables = OrderType::$cancelables;

        return view('templates.crm.admin.order_type.create', compact('cancelables'));
    }

    public function store(Request $request)
    {
        $cancelables = OrderType::$cancelables;

        $order_type = $this->validate(request(), [
            'name' => 'required|max:191|unique:order_types,name,NULL,id,deleted_at,NULL',
            'cancelable' => 'required|integer|in:' . implode(',', array_keys($cancelables)),
        ]);

        $order_type['key'] = Str::slug($order_type['name'], '_');
        $order_type['cancelable'] = $order_type['cancelable'];

        OrderType::query()->create($order_type);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('order-types.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-order_type')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale, $readonly = null)
    {
        $order_type = OrderType::findOrFail($id);
        $order_type->translationObject($locale);

        $translatable_fields = $order_type->getTranslatable();

        $cancelables = OrderType::$cancelables;

        return view('templates.crm.admin.order_type.edit', compact(
            'order_type',
            'translatable_fields',
            'readonly',
            'cancelables'
        ));
    }

    public function update(Request $request, $id)
    {
        $cancelables = OrderType::$cancelables;

        $rules = [
            'name' => 'required|max:191|unique:order_types,name,' . $id . ',id,deleted_at,NULL',
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['key'] = 'required|max:191|unique:order_types,key,' . $id . ',id,deleted_at,NULL';
            $rules['cancelable'] = 'required|integer|in:' . implode(',', array_keys($cancelables));
        }

        $this->validate(request(), $rules);

        $order_type = OrderType::findOrFail($id);
        $order_type->key = $request->get('key');
        $order_type->name = $request->get('name');
        $order_type->cancelable = $request->get('cancelable');
        $order_type->locale = $request->get('locale');
        $order_type->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $order_type = OrderType::findOrFail($id);
        $order_type->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
