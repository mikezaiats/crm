<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\Transaction;
use App\Models\TransactionInternalSystem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionInternalSystemController extends Controller
{
    private $user;

    private $can_record;

    private $can_post;

    public function __construct()
    {
        $this->user = auth()->user();
        $this->can_record = TransactionInternalSystem::canRecordedBy($this->user);
        $this->can_post = TransactionInternalSystem::canPostedBy($this->user);
    }

    public function index(Request $request, $type)
    {
        $transactions = Transaction::query()->whereHas('application', function ($a) {
            $a->userApplications();
        })->whereHas('transactionType', function ($t) use ($type) {
            $t->where('name', $type);
        })->status(1)->with([
            'user.application.appType',
            'recCurrency',
            'reqCurrency',
            'transactionInternalSystem',
            'transactionType',
            'transactionInternalSystem.recordedBy',
            'transactionInternalSystem.postedBy',
        ]);

        if ($request->has('application_id')) {
            $application_id = $request->get('application_id');
            $transactions->whereHas('application', function ($a) use ($application_id) {
                $a->identifierId($application_id);
            });
        }

        if ($request->has('transaction_id')) {
            $transactions->extraTransactionId($request->get('transaction_id'));
        }

        if ($request->has('reference_id')) {
            $transactions->referenceId($request->get('reference_id'));
        }

        if ($request->has('from_date') && is_valid_date($request->get('from_date'))) {
            $transactions->fromDate($request->get('from_date'));
        }

        if ($request->has('to_date') && is_valid_date($request->get('to_date'))) {
            $transactions->toDate($request->get('to_date'));
        }

        if ($request->has('name')) {
            $name_selected = $request->get('name');
            $transactions->where(function ($x) use ($name_selected) {
                $x->whereHas('user', function ($q) use ($name_selected) {
                    $q->name($name_selected);
                })->orWhereHas('application', function ($a) use ($name_selected) {
                    $a->whereHas('company', function ($c) use ($name_selected) {
                        $c->name($name_selected);
                    });
                });
            });
        }

        if ($request->has('payment_gateway')) {
            $transactions->source($request->get('payment_gateway'));
        }

        if ($request->has('recorded')) {
            if ($request->get('recorded') == '1') {
                $transactions->whereHas('transactionInternalSystem', function ($t) {
                    $t->whereHas('recordedBy');
                });
            } elseif ($request->get('recorded') == '0') {
                $transactions->whereDoesntHave('transactionInternalSystem', function ($t) {
                    $t->whereHas('recordedBy');
                });
            }
        }

        if ($request->has('posted')) {
            if ($request->get('posted') == '1') {
                $transactions->whereHas('transactionInternalSystem', function ($t) {
                    $t->whereHas('postedBy');
                });
            } elseif ($request->get('posted') == '0') {
                $transactions->whereDoesntHave('transactionInternalSystem', function ($t) {
                    $t->whereHas('postedBy');
                });
            }
        }

        if ($request->has('reference_number')) {
            $reference_number = $request->get('reference_number');
            $transactions->whereHas('transactionInternalSystem', function ($t) use ($reference_number) {
                $t->where('reference_number', $reference_number);
            });
        }

        $transactions = $transactions->latest('id')->paginate();

        $payment_gateways = PaymentGateway::query()->active()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.transaction_internal_system.index', compact(
            'transactions',
            'request',
            'payment_gateways',
            'type'
        ));
    }

    public function show($id, $type)
    {
        $transaction = Transaction::query()->whereHas('application', function ($a) {
            $a->userApplications();
        })->status(1)->whereHas('transactionType', function ($t) use ($type) {
            $t->where('name', $type);
        })
            ->with([
                'paymentGateway',
                'reqCurrency',
                'transactionAttachements',
                'transactionInternalSystem',
                'comments',
                'transactionType',
            ])->findOrFail($id);

        if (!$transaction->transactionInternalSystem) {
            $transaction_internal_system = $transaction->transactionInternalSystem()->create();
            $transaction->setRelation('transactionInternalSystem', $transaction_internal_system);
        }
        $readonly = 'disabled';
        $can_record = $this->can_record;
        $can_post = $this->can_post;

        $comments = $transaction->comments();
        if (auth()->user()->isAdmin()) {
            $comments = $comments->withTrashed();
        }

        return view('templates.crm.admin.transaction_internal_system.edit', compact(
            'transaction',
            'can_record',
            'can_post',
            'readonly',
            'comments'
        ));
    }

    public function update(Request $request, $id, $type)
    {
        $transaction = Transaction::query()->whereHas('application', function ($a) {
            $a->userApplications();
        })->status(1)
            ->whereHas('transactionType', function ($t) use ($type) {
                $t->name($type);
            })->findOrFail($id);

        $internal_transaction = $transaction->transactionInternalSystem;

        $this->validate($request, [
            'record' => 'nullable|'.Rule::requiredIf(!$internal_transaction->recorded_by),
            'reference_number' => 'nullable|string|max:191|'.Rule::requiredIf(function () use ($request) {
                return $request->post;
            }),
        ]);

        if ($this->can_record && $request->record && !$internal_transaction->recorded_by) {
            $internal_transaction->recorded_by = $this->user->id;
            $internal_transaction->recorded_at = now();
        }

        if ($this->can_post && $request->post && !$internal_transaction->posted_by) {
            $internal_transaction->posted_by = $this->user->id;
            $internal_transaction->posted_at = now();
            $internal_transaction->reference_number = $request->reference_number;
        }

        $internal_transaction->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return back();
    }
}
