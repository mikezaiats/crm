<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TransactionType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use function config;
use function redirect;
use function request;
use function trans;

class TransactionTypeController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $transaction_types = TransactionType::query();

        if ($request->has('name')) {
            $transaction_types->name($request->get('name'));
        }

        if ($request->has('key')) {
            $transaction_types->key($request->get('key'));
        }

        $transaction_types = $transaction_types
        ->withCount('transactions')
        ->latest('id')
        ->paginate();

        return view('templates.crm.admin.transaction_type.index', compact('transaction_types', 'request'));
    }

    public function create()
    {
        $cancelable = TransactionType::$cancelable;

        $directions = TransactionType::$direction;

        return view('templates.crm.admin.transaction_type.create', compact('cancelable', 'directions'));
    }

    public function store(Request $request)
    {
        $cancelable = TransactionType::$cancelable;
        $directions = TransactionType::$direction;

        $transaction_type = $this->validate(request(), [
            'name' => 'required|max:191|unique:transaction_types,name,NULL,id,deleted_at,NULL',
            'description' => 'required|string|max:1000',
            'cancelable' => 'required|integer|in:'.implode(',', array_keys($cancelable)),
            'direction' => 'required|in:'.implode(',', (array) $directions),
        ]);

        $transaction_type['direction'] = $transaction_type['direction'] == 'no_effect' ? null : $transaction_type['direction'];
        $transaction_type['key'] = Str::slug($transaction_type['name'], '_');

        TransactionType::query()->create($transaction_type);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('transaction-types.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-transaction_type')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $transaction_type = TransactionType::findOrFail($id);
        $transaction_type->translationObject($locale);

        $translatable_fields = $transaction_type->getTranslatable();

        $cancelable = TransactionType::$cancelable;

        $directions = TransactionType::$direction;

        return view('templates.crm.admin.transaction_type.edit', compact(
            'transaction_type',
            'translatable_fields',
            'readonly',
            'cancelable',
            'directions',
        ));
    }

    public function update(Request $request, $id)
    {
        $transaction_type = TransactionType::findOrFail($id);

        $cancelable = TransactionType::$cancelable;
        $directions = TransactionType::$direction;

        $rules = [
            'name' => 'required|max:191|unique:transaction_types,name,'.$id.',id,deleted_at,NULL',
            'description' => 'required|string|max:1000',
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['key'] = 'required|max:191|unique:transaction_types,key,'.$id.',id,deleted_at,NULL';
            $rules['cancelable'] = 'required|integer|in:'.implode(',', array_keys($cancelable));
            $rules['direction'] = 'required|in:'.implode(',', (array) $directions);
        }

        $this->validate(request(), $rules);

        $transaction_type->key = $request->get('key');
        $transaction_type->name = $request->get('name');
        $transaction_type->cancelable = $request->get('cancelable');
        $transaction_type->description = $request->get('description');
        $transaction_type->direction = $request->get('direction') == 'no_effect' ? null : $request->get('direction');
        $transaction_type->locale = $request->get('locale');
        $transaction_type->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $transaction_type = TransactionType::findOrFail($id);

        $transaction_type->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
