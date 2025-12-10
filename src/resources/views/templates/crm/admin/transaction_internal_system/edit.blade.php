@extends('templates.crm.layout')
@section('content')

    <div class="row">
        <div class="col-xl-9 col-lg-8 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">@isset($readonly) {{__('content.show_transaction') }} @else {{__('content.update_transaction') }} @endisset</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <form id="internal_transactions" class="transactions form-horizontal"
                              action="{{ route(strtolower($transaction->transactionType->key) .'-transaction-internal-systems.update', $transaction->id) }}" method="POST" enctype="multipart/form-data">
                            <div class="form-body">
                                {{ csrf_field() }}
                                {{ method_field('PUT') }}

                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <span class="font-weight-bold text-uppercase">{{__('content.user_details')}}</span>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control" for="user_id">{{__('content.user_name')}}</label>
                                    <div class="col-md-9">
                                        <input type="text" id="user_id" name="user_id" value="{{ $transaction->user->getUserHolderName() }}" readonly class="form-control" disabled>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <span
                                            class="font-weight-bold text-uppercase">{{__('content.transaction_details')}}</span>
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('created_at') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="created_at">{{__('content.created_at')}}</label>
                                    <div class="col-md-9">
                                        <input {{ $readonly ?? '' }} class="form-control datefulltimepicker" type="text" name="created_at" id="created_at" value="{{ old('created_at') ?? $transaction->created_at }}"/>
                                        @if ($errors->has('created_at'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('created_at') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control" for="transaction_type">{{ __('content.type') }}</label>
                                    <div class="col-md-9">
                                        <input type="text" id="transaction_type" name="transaction_type" value="{{ $transaction->transactionType->name }}" readonly class="form-control" disabled>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control" for="source">{{ __('content.payment_type') }}</label>
                                    <div class="col-md-9">
                                        <input type="text" id="transaction_source" name="transaction_source" value="{{ $transaction->paymentGateway->name }}" readonly class="form-control" disabled>
                                    </div>
                                </div>

                                @if (!empty($transaction->app_payment_id))
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control" for="app_payment_id">{{ __('content.account_number') }}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} id="app_payment_id" name="app_payment_id" class="form-control"
                                                    value="{{(  $transaction->appPayment->account_number )}}">
                                        </div>
                                    </div>
                                @endif

                                <div class="form-group row">
                                    <label class="col-md-3 label-control" for="req_amount">{{__('content.required_amount')}}</label>
                                    <div class="col-md-6 col-6">
                                        <input readonly type="text" id="req_amount" name="req_amount" value="{{ $transaction->req_amount }}" class="form-control">
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <input type="text" id="req_currency" name="req_currency" value="{{ $transaction->reqCurrency->code }}" readonly class="form-control" disabled>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control" for="rec_amount">{{__('content.received_amount')}}</label>
                                    <div class="col-md-6 col-6">
                                        <input readonly type="text" id="rec_amount" name="rec_amount" value="{{ $transaction->rec_amount }}" class="form-control">
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <input type="text" id="rec_currency" name="rec_currency" value="{{ $transaction->recCurrency->code }}" readonly class="form-control" disabled>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control" for="exchange_rate">{{__('content.exchange_rate')}}</label>
                                    <div class="col-md-9">
                                        <input readonly type="text" id="exchange_rate" name="exchange_rate" value="{{ $transaction->exchange_rate }}" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control" for="sender_mt_account_id">{{__('content.mt_sender')}}</label>
                                    <div class="col-md-9">
                                        <input readonly type="text" id="sender_mt_account_id" name="sender_mt_account_id" value="{{ $transaction->senderMtAccount?->login ?? '-' }}" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('rec_mt_account_id') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="rec_mt_account_id">{{__('content.mt_receiver')}}</label>
                                    <div class="col-md-9">
                                        <input readonly type="text" id="rec_mt_account_id" name="rec_mt_account_id" value="{{ $transaction->recMtAccount?->login ?? '-' }}" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('extra_transaction_id') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="extra_transaction_id">{{__('content.extra_transaction_id')}}</label>
                                    <div class="col-md-9">
                                        <input readonly type="text" id="rec_mt_account_id" name="rec_mt_account_id" value="{{ $transaction->extra_transaction_id ?? '-' }}" class="form-control">
                                    </div>
                                </div>

                                @if (!$transaction->transactionAttachements->isEmpty())
                                    <div class="form-group row">
                                        <label class="label-control col-md-3" for="attachement">{{__('content.receipt')}}</label>
                                        <div class="col-md-9">
                                            <div class="row">
                                                @foreach($transaction->transactionAttachements as $attachement)
                                                    <div class="col-md-3">
                                                        @php
                                                            $path = $attachement->attachement;
                                                            $path_extention = substr($path, -3);
                                                            $path_src = asset('/storage/receipts/'. $path);
                                                        @endphp
                                                        @if ($path_extention == "pdf" || $path_extention == "PDF")
                                                            <a class='pdf-viewer-modal thumbnail mb-lg-0 mb-1' href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                                <span class="bg-image" style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                                            </a>
                                                        @else
                                                            <a class='img-viewer-modal thumbnail mb-1' href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                                <span  class="bg-image"style="background-image:url({{ $path_src }})"></span>
                                                            </a>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <div class="custom-control custom-checkbox custom-control @error('record') has-error @endif">
                                            <input {{ !$can_record || $transaction->transactionInternalSystem->recorded_by ? 'disabled' : ''  }} type="checkbox" class="custom-control-input" id="record" name="record" value="1"
                                                   @if($transaction->transactionInternalSystem->recorded_by || old('record')) checked @endif
                                            >
                                            <label class="custom-control-label" for="record">
                                                {{ __('content.recorded') }}
                                                @if($transaction->transactionInternalSystem->recordedBy)
                                                    <span>{{ __('content.by') . ' ' . $transaction->transactionInternalSystem->recordedBy->getUserHolderName()  }}</span>
                                                    <span>{{ __('content.at') . ' ' .$transaction->transactionInternalSystem->recorded_at  }}</span>
                                                @endif
                                            </label>
                                            @if ($errors->has('record'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('record') }}</strong>
                                                </span>
                                            @endif
                                        </div>

                                        <div class="custom-control custom-checkbox custom-control">
                                            <input {{ !$can_post || $transaction->transactionInternalSystem->posted_by ? 'disabled' : ''  }} type="checkbox"
                                                   id="post_transaction" class="custom-control-input" name="post" value="1"
                                                   @if($transaction->transactionInternalSystem->posted_by || old('post')) checked @endif
                                            >
                                            <label class="custom-control-label" for="post_transaction">
                                                {{ __('content.posted') }}
                                                @if($transaction->transactionInternalSystem->postedBy)
                                                    <span>{{ __('content.by') . ' ' . $transaction->transactionInternalSystem->postedBy->getUserHolderName()  }}</span>
                                                    <span>{{ __('content.at') . ' ' .$transaction->transactionInternalSystem->posted_at  }}</span>
                                                @endif
                                            </label>
                                        </div>

                                    </div>
                                </div>

                                <div class="form-group row @error('reference_number') has-error @endif" id="reference_number"
                                     @if(!$errors->has('reference_number') && !old('reference_number') && !$transaction->transactionInternalSystem->reference_number) style="display: none" @endif
                                >
                                    <label class="col-md-3 label-control" for="reference_number">{{__('content.reference_number')}}</label>
                                    <div class="col-md-9">
                                        <input type="text" id="reference_number" name="reference_number" value="{{ old('reference_number') ?? $transaction->transactionInternalSystem->reference_number }}"
                                               @if($transaction->transactionInternalSystem->reference_number) disabled readonly @endif class="form-control">

                                        @if ($errors->has('reference_number'))
                                            <span class="help-block">
                                            <strong>{{ $errors->first('reference_number') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if(($can_record || $can_post)
                                && (!$transaction->transactionInternalSystem->recordedBy || !$transaction->transactionInternalSystem->postedBy))
                                <div class="form-actions">
                                    <div class="row">
                                        <div class="offset-md-3 col-md-9">
                                            <button type="submit" class="btn btn-md btn-outline-dark">{{ __('content.update') }}</button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4 col-12">
            <div class="card statistics-card">
                <div class="card-content">
                    <div class="card-body pb-1">
                        <h3 class="mb-2">
                            @if(!empty($wallet_details))
                                <b>{{__('content.wallet_balance')}}</b>
                                <span
                                    class="small">{{ number_format($wallet_details['balance'], 4) }}{{ $wallet_details['currency'] }}</span>
                            @else
                                <b>{{__('content.quick_actions')}}</b>
                            @endif
                        </h3>
                        <div>
                            <ul class="list-inline mb-0">
                                @can('view-manage_application')
                                    <li class="action-icon-3 bg-info rounded text-center">
                                        <a target="_blank" href="{{ route('manage-applications.show', $transaction->application_id) }}"
                                           class="h-100 d-flex" data-placement="top" data-title="tooltip"
                                           title="{{ __('content.user_profile') }}">
                                            <i class="las la-user-alt la-2x align-self-center w-100 text-white"></i>
                                        </a>
                                    </li>
                                    <li class="action-icon-3 bg-success rounded text-center">
                                        <a target="_blank" href="{{ route('manage-applications.show', [$transaction->application_id, 'trading-accounts']) }}"
                                           class="h-100 d-flex" data-placement="top" data-title="tooltip"
                                           title="{{ __('content.metatrader_accounts') }}">
                                            <span class="las la-desktop la-2x  align-self-center w-100 text-white"></span>
                                        </a>
                                    </li>
                                    <li class="action-icon-3 bg-secondary rounded text-center">
                                        <a target="_blank" href="{{ route('manage-applications.show', [$transaction->application_id, 'financial']) }}"
                                           class="h-100 d-flex" data-placement="top" data-title="tooltip"
                                           title="{{ __('content.financial_information') }}">
                                            <span class="las la-comment-dollar la-2x align-self-center w-100 text-white"></span>
                                        </a>
                                    </li>
                                    <li class="action-icon-3 bg-dark rounded text-center">
                                        <a href="{{ route('wallet-summary', $transaction->application_id) }}"
                                           class="h-100 d-flex" data-placement="top" data-title="tooltip"
                                           title="{{ __('content.transactions_summary') }}">
                                            <i class="las la-file-invoice-dollar la-2x align-self-center w-100 text-white"></i>
                                        </a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </div>
                </div>
            </div>


            @include('templates.crm.partials.comments')
        </div>
    </div>

@endsection
