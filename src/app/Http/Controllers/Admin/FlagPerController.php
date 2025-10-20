<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateWebsite;
use App\Models\Country;
use App\Models\FlagPer;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FlagPerController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index()
    {
        $flag_per = FlagPer::query()
        ->withAggregate('country', 'name')
        ->withAggregate('paymentGateway', 'name')
        ->withAggregate('entity', 'name')
        ->latest('id')
        ->paginate();

        return view('templates.crm.admin.flag-per.index', compact('flag_per'));
    }

    public function create()
    {
        $countries = Country::all();

        $paymentTypes = PaymentGateway::all();

        $entities = AffiliateWebsite::all();

        return view('templates.crm.admin.flag-per.store', compact('countries', 'paymentTypes', 'entities'));
    }

    public function store(Request $request)
    {
        $this->validate(request(), [
            'entity_id' => [
                'nullable',
                'exists:affiliate_websites,id,deleted_at,NULL',
                Rule::requiredif(function () use ($request) {
                    return $request->payment_gateway_id == null && $request->country_id == null;
                }),
            ],
            'payment_gateway_id' => ['nullable',
                'exists:payment_gateways,id,deleted_at,NULL',
                Rule::requiredif(function () use ($request) {
                    return $request->entity_id == null && $request->country_id == null;
                })],
            'country_id' => ['nullable',
                'exists:countries,id,deleted_at,NULL',
                Rule::requiredif(function () use ($request) {
                    return $request->entity_id == null && $request->payment_gateway_id == null;
                }),
            ],
            'title' => 'required|string|max:255',
            'comment' => 'required|string|max:1000',
            'attachment' => 'nullable|file|mimes:jpeg,bmp,png,pdf|max:8192',
            'executed_by' => 'nullable|exists:users,id',
        ]);

        if ($request->entity_id) {
            $this->validate(request(), [
                'entity_id' => [
                    Rule::unique(
                        'flag_pers',
                        'entity_id'
                    )->where(function ($query) use ($request) {
                        return $query->where('payment_gateway_id', $request->payment_gateway_id)
                            ->where('country_id', $request->country_id);
                    })->whereNull('deleted_at')
                ]
            ]);
        }

        if ($request->country_id) {
            $this->validate(request(), [
                'country_id' => [
                    Rule::unique(
                        'flag_pers',
                        'country_id'
                    )->where(function ($query) use ($request) {
                        return $query->where('payment_gateway_id', $request->payment_gateway_id)
                            ->where('entity_id', $request->entity_id);
                    })->whereNull('deleted_at')
                ]
            ]);
        }

        if ($request->payment_gateway_id) {
            $this->validate(request(), [
                'payment_gateway_id' => [
                    Rule::unique(
                        'flag_pers',
                        'payment_gateway_id'
                    )->where(function ($query) use ($request) {
                        return $query->where('country_id', $request->country_id)
                            ->where('entity_id', $request->entity_id);
                    })->whereNull('deleted_at')
                ]
            ]);
        }

        $flag_per['entity_id'] = $request->get('entity_id');
        $flag_per['payment_gateway_id'] = $request->get('payment_gateway_id');
        $flag_per['country_id'] = $request->get('country_id');
        $flag_per['title'] = $request->get('title');
        $flag_per['comment'] = $request->get('comment');
        $flag_per['executed_by'] = auth()->id();

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $file_name = file_upload('/storage/flag-type', $file);
            $flag_per['attachment'] = $file_name;
        }

        FlagPer::query()->create($flag_per);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('flag-per.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!auth()->user()?->can('edit-flag_per')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $flag_per = FlagPer::findOrFail($id);

        $countries = Country::all();

        $paymentTypes = PaymentGateway::all();

        $entities = AffiliateWebsite::all();

        return view('templates.crm.admin.flag-per.edit', compact('flag_per', 'readonly', 'countries', 'paymentTypes', 'entities'));
    }

    public function update(Request $request, $id)
    {
        $flag_per = FlagPer::findOrFail($id);

        $this->validate(request(), [
            'entity_id' => ['nullable',
                'exists:affiliate_websites,id',
                Rule::requiredif(function () use ($request) {
                    return $request->payment_gateway_id == null && $request->country_id == null;
                })],
            'payment_gateway_id' => ['nullable',
                'exists:transaction_types,id',
                Rule::requiredif(function () use ($request) {
                    return $request->entity_id == null && $request->country_id == null;
                })],
            'country_id' => ['nullable',
                'exists:countries,id',
                Rule::requiredif(function () use ($request) {
                    return $request->entity_id == null && $request->payment_gateway_id == null;
                }),
            ],
            'title' => 'required|string|max:255',
            'comment' => 'required|string|max:1000',
            'attachment' => 'nullable|file|mimes:jpeg,bmp,png,pdf|max:8192',
            'executed_by' => 'nullable|exists:users,id',
        ]);

        if ($request->entity_id) {
            $this->validate(request(), [
                'entity_id' => [
                    Rule::unique(
                        'flag_pers',
                        'entity_id'
                    )->where(function ($query) use ($request, $id) {
                        return $query
                            ->whereNull('deleted_at')
                            ->where('payment_gateway_id', $request->payment_gateway_id)
                            ->where('country_id', $request->country_id)
                            ->where('id', '!=', $id);
                    })
                ]
            ]);
        }

        if ($request->country_id) {
            $this->validate(request(), [
                'country_id' => [
                    Rule::unique('flag_pers', 'country_id')
                        ->where(function ($query) use ($request, $id) {
                            return $query
                                ->whereNull('deleted_at')
                                ->where('payment_gateway_id', $request->payment_gateway_id)
                                ->where('entity_id', $request->entity_id)
                                ->where('id', '!=', $id);
                        })
                ]
            ]);
        }
        if ($request->payment_gateway_id) {
            $this->validate(request(), [
                'payment_gateway_id' => [
                    Rule::unique(
                        'flag_pers',
                        'payment_gateway_id'
                    )->where(function ($query) use ($request, $id) {
                        return $query
                            ->whereNull('deleted_at')
                            ->where('country_id', $request->country_id)
                            ->where('entity_id', $request->entity_id)
                            ->where('id', '!=', $id);
                    })
                ]
            ]);
        }

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $file_name = file_upload('/storage/flag-type', $file);
            $flag_per->attachment = $file_name;
        }

        $flag_per->entity_id = $request->entity_id;
        $flag_per->payment_gateway_id = $request->payment_gateway_id;
        $flag_per->country_id = $request->country_id;
        $flag_per->title = $request->title;
        $flag_per->comment = $request->comment;
        $flag_per->executed_by = auth()->id();
        $flag_per->save();

        session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('flag-per.index');
    }

    public function destroy(Request $request, $id)
    {
        $flag_type = FlagPer::findOrFail($id);
        $flag_type->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
