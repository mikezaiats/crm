@extends('templates.crm.layout')
@section('content')

    <div class="row">
        <div class="col-xl-9 col-lg-8 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        @isset($readonly)
                            {{ __('content.show_transaction') }}
                        @else
                            {{ __('content.update_transaction') }}
                        @endisset
                    </h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <form id="edit-transactions" class="transactions form-horizontal"
                            action="
                            @if(auth()->user()?->can('edit-transaction'))
                            {{ route('transactions.update', $transaction->id) }}
                            @elseif(auth()->user()?->can('edit-after-execute-transaction'))
                            {{ route('transactions.edit-after-execute', $transaction->id) }}
                            @endif"
                            method="POST" enctype="multipart/form-data">

                            <div class="form-body">
                                {{ csrf_field() }}
                                {{ method_field('PUT') }}

                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <span
                                            class="font-weight-bold text-uppercase">{{ __('content.user_details') }}</span>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 label-control"
                                        for="user_id">{{ __('content.user_name') }}</label>
                                    <div class="col-md-9">
                                        <input type="text" id="user_id" name="user_id"
                                            value="{{ $transaction->user->getUserHolderName() }}" class="form-control"
                                            disabled>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <span class="font-weight-bold text-uppercase">{{ __('content.transaction_details') }}</span>
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('transaction_type') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control"
                                        for="transaction_type">{{ __('content.transaction_type') }}</label>
                                    <div class="col-md-9">
                                        <select {{ $readonly ?? '' }} id="transaction_type" name="transaction_type"
                                            class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.transaction_type') }}"
                                            title="{{ __('content.transaction_type') }}">
                                            <option value="">{{ __('content.transaction_type') }}</option>
                                            @foreach ($transaction_types as $transaction_id => $transaction_type)
                                                <option @if ($transaction->transaction_type_id == $transaction_id) selected @endif>
                                                    {{ $transaction_type }}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('transaction_type'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('transaction_type') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('source') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control"
                                        for="source">{{ __('content.payment_method') }}</label>
                                    <div class="col-md-9">
                                        <select {{ $readonly ?? '' }} id="source" name="source"
                                            class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.payment_method') }}"
                                            title="{{ __('content.payment_method') }}">
                                            <option value="">{{ __('content.payment_method') }}</option>
                                            @foreach ($sources as $source_id => $source)
                                                <option value="{{ $source_id }}"
                                                    @if (old('source') == $source_id || (empty(old('source')) && $transaction->source == $source_id)) selected @endif>{{ $source }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('source'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('source') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('app_payment_id') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control"
                                        for="app_payment_id">{{ __('content.account_number') }}</label>
                                    <div class="col-md-9">
                                        <select {{ $readonly ?? '' }} id="app_payment_id" name="app_payment_id"
                                            class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.account_number') }}"
                                            title="{{ __('content.account_number') }}">
                                            <option value=''>{{ __('content.account_number') }}</option>
                                                @foreach ($user_app_payments as $app_payment_id => $app_payment)
                                                    <option value="{{ $app_payment_id }}"
                                                        @if ($transaction->app_payment_id == $app_payment_id) selected @endif>
                                                        {{ $app_payment }}
                                                    </option>
                                                @endforeach
                                        </select>
                                        @if ($errors->has('app_payment_id'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('app_payment_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                @if ($transaction->site_bank_id)
                                    <div class="form-group row @error('site_bank_id') has-error @enderror">
                                        <label class="col-md-3 label-control"
                                               for="site_bank_id">{{ __('content.websites_banking_details') }}</label>
                                        <div class="col-md-9 col-9 @error('site_bank_id') has-error @enderror">
                                            <select disabled name="site_bank_id"
                                                    class="form-control selectpicker"
                                                    data-live-search="true"
                                                    title="{{ __('content.websites_banking_details') }}">
                                                <option value="">{{ __('content.websites_banking_details') }}</option>
                                                @foreach ($site_banking_accounts as $bank)
                                                    <option @selected($transaction->site_bank_id == $bank->id)
                                                            value="{{ $bank->id }}">
                                                        {{ $bank->getFormattedLabelForPayment() }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('site_bank_id')
                                            <span class="help-block">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                @endif

                                <div class="form-group row {{ $errors->has('req_amount') || $errors->has('req_currency') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control"
                                        for="req_amount">{{ __('content.required_amount') }}</label>
                                    <div class="col-md-6 col-6">
                                        <input {{ $readonly ?? '' }} type="text" id="req_amount" name="req_amount"
                                            value="{{ old('req_amount') ?: $transaction->req_amount }}"
                                            class="form-control">
                                        @if ($errors->has('req_amount'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('req_amount') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <select {{ $readonly ?? '' }} id="req_currency" name="req_currency"
                                            class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.required_currency') }}"
                                            title="{{ __('content.required_currency') }}">
                                            <option value=''>{{ __('content.required_currency') }}</option>
                                            @foreach ($currencies as $reqCurrencyId => $reqCurrencyCode)
                                                <option value="{{ $reqCurrencyId }}"
                                                    @if ($transaction->req_currency == $reqCurrencyId) selected @endif>
                                                    {{ $reqCurrencyCode }}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('req_currency'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('req_currency') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('rec_amount') || $errors->has('rec_currency') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control"
                                        for="rec_amount">{{ __('content.received_amount') }}</label>
                                    <div class="col-md-6 col-6">
                                        <input {{ $readonly ?? '' }} type="text" id="rec_amount" name="rec_amount"
                                            value="{{ old('rec_amount') ?: $transaction->rec_amount }}"
                                            class="form-control">
                                        @if ($errors->has('rec_amount'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('rec_amount') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <select {{ $readonly ?? '' }} id="rec_currency" name="rec_currency"
                                            class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.received_currency') }}"
                                            title="{{ __('content.received_currency') }}">
                                            <option value=''>{{ __('content.received_currency') }}</option>
                                            @foreach ($currencies as $recCurrencyId => $recCurrencyCode)
                                                <option value="{{ $recCurrencyId }}"
                                                    @if ($transaction->rec_currency == $recCurrencyId) selected @endif>
                                                    {{ $recCurrencyCode }}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('rec_currency'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('rec_currency') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('exchange_rate') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control"
                                        for="exchange_rate">{{ __('content.exchange_rate') }}</label>
                                    <div class="col-md-9">
                                        <input {{ $readonly ?? '' }} type="text" id="exchange_rate" name="exchange_rate"
                                            value="{{ old('exchange_rate') ?: $transaction->exchange_rate }}"
                                            class="form-control">
                                        @if ($errors->has('exchange_rate'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('exchange_rate') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('sender_mt_account_id') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control"
                                        for="sender_mt_account_id">{{ __('content.mt_sender') }}</label>
                                    <div class="col-md-9">
                                        <select {{ $readonly ?? '' }} id="sender_mt_account_id"
                                            name="sender_mt_account_id" class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.mt_sender') }}"
                                            title="{{ __('content.mt_sender') }}">
                                            <option value=''>{{ __('content.mt_sender') }}</option>
                                            @foreach ($mt_accounts as $id => $login)
                                                <option value="{{ $id }}"
                                                    @if (old('sender_mt_account_id') == $id || (old('sender_mt_account_id') === null && $transaction->sender_mt_account_id == $id)) selected @endif>{{ $login }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('sender_mt_account_id'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('sender_mt_account_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('rec_mt_account_id') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control"
                                        for="rec_mt_account_id">{{ __('content.mt_receiver') }}</label>
                                    <div class="col-md-9">
                                        <select {{ $readonly ?? '' }} id="rec_mt_account_id" name="rec_mt_account_id"
                                            class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.mt_receiver') }}"
                                            title="{{ __('content.mt_receiver') }}">
                                            <option value=''>{{ __('content.mt_receiver') }}</option>
                                            @foreach ($mt_accounts as $id => $login)
                                                <option value="{{ $id }}"
                                                    @if (old('rec_mt_account_id') == $id || (old('rec_mt_account_id') === null && $transaction->rec_mt_account_id == $id)) selected @endif>{{ $login }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('rec_mt_account_id'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('rec_mt_account_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                @php $edit_tx_hash = false @endphp
                                @canany(['edit-after-execute-transaction', 'edit-transaction'])
                                    @php $edit_tx_hash = true @endphp
                                @endcanany

                                <div class="form-group row {{ $errors->has('extra_transaction_id') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control"
                                           for="extra_transaction_id">{{ __('content.transaction_id') }}</label>
                                    <div class="col-md-9">
                                        <input {{ !$edit_tx_hash ? 'readonly' : '' }} type="text" id="extra_transaction_id"
                                               name="extra_transaction_id"
                                               value="{{ old('extra_transaction_id') ?: $transaction->extra_transaction_id }}"
                                               class="form-control">
                                        @if ($errors->has('extra_transaction_id'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('extra_transaction_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('attachment') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control"
                                        for="attachment">{{ __('content.attachment') }}</label>
                                    <div class="@if ($transaction->attachement) col-md-8 @else col-md-9 @endif">
                                        <div class="custom-file">
                                            <input {{ $readonly ?? '' }} {{ $disable_update_comment ?? ''}} type="file" multiple data-actions-box="true"
                                                id="attachment" name="attachment[]" value="{{ old('attachment') }}"
                                                class="custom-file-input">
                                            <label class="custom-file-label"
                                                for="attachment">{{ __('content.choose_file') }}</label>
                                        </div>
                                        @if ($errors->has('attachment'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('attachment') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                @if (!$transaction->transactionAttachements->isEmpty())
                                    <div class="form-group row">
                                        <label class="label-control col-md-3"
                                            for="attachement">
                                            @if($transaction->status !== '-3')
                                             {{ __('content.receipt') }}
                                            @endif
                                        </label>
                                        <div class="col-md-9">
                                            <div class="row">
                                                @foreach ($transaction->transactionAttachements as $attachement)
                                                    <div class="col-md-3">
                                                        @php
                                                            $path = $attachement->attachement;
                                                            $path_extention = substr($path, -3);

                                                            if ($transaction->status == '-3') {
                                                                $path_src = asset('/storage/attachments/' . $path);
                                                            }else{
                                                                $path_src = asset('/storage/receipts/' . $path);
                                                            }
                                                        @endphp
                                                        @if (strtolower($path_extention) == 'pdf')
                                                            <a class='pdf-viewer-modal thumbnail mb-lg-0 mb-1'
                                                                href='#pdf-viewer-modal' data-toggle='modal'
                                                                data-asset-url="{{ $path_src }}">
                                                                <span class="bg-image"
                                                                    style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                                            </a>
                                                        @else
                                                            <a class='img-viewer-modal thumbnail mb-1'
                                                                href='#img-viewer-modal' data-toggle='modal'
                                                                data-asset-url="{{ $path_src }}">
                                                                <span class="bg-image"
                                                                    style="background-image:url({{ $path_src }})"></span>
                                                            </a>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="form-group row {{ $errors->has('created_at') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control"
                                        for="created_at">{{ __('content.created_at') }}</label>
                                    <div class="col-md-9">
                                        <input {{ $readonly ?? '' }} class="form-control datefulltimepicker" type="text"
                                            name="created_at" id="created_at"
                                            value="{{ old('created_at') ?? $transaction->created_at }}" />
                                        @if ($errors->has('created_at'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('created_at') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('comment') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control"
                                        for="comment">{{ __('content.comment') }}</label>
                                    <div class="col-md-9">
                                        <textarea {{ $readonly ?? '' }} {{ $disable_update_comment ?? ''}} rows="4" cols="50" id="comment" name="comment" class="form-control">{{ old('comment') ?? $transaction->comment }}</textarea>
                                        @if ($errors->has('comment'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('comment') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('role_id') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control"
                                        for="role_id">{{ __('content.transfer_to') }}</label>
                                    <div class="col-md-9">
                                        <select {{ $readonly ?? '' }} id="role_id" name="role_id"
                                            class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.transfer_to') }}"
                                            title="{{ __('content.transfer_to') }}">
                                            <option value="">{{ __('content.transfer_to') }}</option>
                                            @foreach ($roles as $roleId => $roleName)
                                                <option value="{{ $roleId }}"
                                                    @if (old('role_id') == $roleId || (empty(old('role_id')) && $transaction->role_id == $roleId)) selected @endif>{{ $roleName }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('role_id'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('role_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                @if (!$readonly)
                                    <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control"
                                            for="status">{{ __('content.status') }}</label>
                                        <div class="col-md-9">
                                            @foreach ($statuses as $status_id => $status)
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input {{ $readonly ?? '' }} id="status_{{ $status_id }}"
                                                        class="custom-control-input" type="radio" name="status"
                                                        value="{{ $status_id }}"
                                                        @if (old('status') == $status_id || (empty(old('status')) && $transaction->status == $status_id)) checked @endif>
                                                    <label class="custom-control-label" for="status_{{ $status_id }}">
                                                        {{ $status }}</label>
                                                </div>
                                            @endforeach
                                            @if ($errors->has('status'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('status') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>

                            @if (!$readonly || auth()->user()?->can('edit-after-execute-transaction'))
                                <div class="form-actions">
                                    <div class="row">
                                        <div class="offset-md-3 col-md-9">
                                            <button type="submit"
                                                class="btn btn-md btn-outline-dark confirmation_dialog_form">{{ __('content.update') }}</button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ __('content.transaction_log') }}</h4>
                </div>
                <div class="card-content collapse show">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('content.payment_gateway') }}</th>
                                        <th>{{ __('content.requested_amount') }}</th>
                                        <th>{{ __('content.received_amount') }}</th>
                                        <th>{{ __('content.mt_sender') }}</th>
                                        <th>{{ __('content.mt_receiver') }}</th>
                                        <th>{{ __('content.exchange_rate') }}</th>
                                        <th>{{ __('content.transfer_to') }}</th>
                                        <th>{{ __('content.executed_by') }}</th>
                                        <th>{{ __('content.status') }}</th>
                                        <th>{{ __('content.created_at') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (count($transaction_logs) > 0)
                                        @php $counter = 1; @endphp
                                        @foreach ($transaction_logs as $log)
                                            <tr>
                                                <td>{{ $counter++ }}</td>
                                                <td>{{ $log->paymentGateway->name ?? '-' }}</td>
                                                <td>
                                                    @if ($log->req_amount && $log->req_currency)
                                                        {{ round($log->req_amount, 3) }}
                                                        {{ $log->reqCurrency->code }}
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($log->rec_amount && $log->rec_currency)
                                                        {{ round($log->rec_amount, 3) }}
                                                        {{ $log->recCurrency->code }}
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>{{ $log->trashedSenderMtAccount->login ?? '-' }}</td>
                                                <td>{{ $log->trashedRecMtAccount->login ?? '-' }}</td>
                                                <td>{{ $log->exchange_rate ?? '-' }}</td>
                                                <td>{{ $log->role?->display_name ?? '-' }}</td>
                                                <td>{{ $log->executedBy->first_name ?? '' }} {{ $log->executedBy->last_name ?? '' }}</td>
                                                <td>
                                                    <div class="status badge
                                                    @if ($log::$statuses[$log->status] == 'pending')
                                                        badge-outline-warning
                                                    @elseif($log::$statuses[$log->status] == 'approved')
                                                        badge-outline-success
                                                    @elseif($log::$statuses[$log->status] == 'rejected')
                                                        badge-outline-danger
                                                    @elseif($log::$statuses[$log->status] == 'canceled')
                                                        badge-outline-secondary
                                                    @elseif($log::$statuses[$log->status] == 'processing')
                                                        badge-outline-dark
                                                    @endif">
                                                    {{ __('content.' . $log::$statuses[$log->status]) }}
                                                    @if (!empty($log->comment))
                                                        <i class="las la-question" data-title="tooltip" data-placement="top" title="{{ rip_tags($log->comment) }}"></i>
                                                    @endif
                                                </div>

                                                </td>
                                                <td>{{ $log->updated_at }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="11">{{ __('content.there_are_no_transactions') }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4 col-12">
            <div class="card statistics-card">
                <div class="card-content">
                    <div class="card-body pb-1">
                        <h4 class="mb-2">
                            @if (!empty($wallet_details))
                                <b>{{ __('content.wallet_balance') }}</b>
                                <span
                                    class="small">{{ number_format($wallet_details['balance'], 4) }}{{ $wallet_details['currency'] }}</span>
                            @else
                                <b>{{ __('content.quick_actions') }}</b>
                            @endif
                        </h4>
                        <div>
                            <ul class="list-inline mb-0">
                                @can('view-manage_application')
                                    <li class="action-icon-3 bg-info rounded text-center">
                                        <a target="_blank"
                                            href="{{ route('manage-applications.show', $transaction->application_id) }}"
                                            class="h-100 d-flex" data-placement="top" data-title="tooltip"
                                            title="{{ __('content.user_profile') }}">
                                            <i class="las la-user-alt la-2x align-self-center w-100 text-white"></i>
                                        </a>
                                    </li>
                                    <li class="action-icon-3 bg-success rounded text-center">
                                        <a target="_blank"
                                            href="{{ route('manage-applications.show', [$transaction->application_id, 'trading-accounts']) }}"
                                            class="h-100 d-flex" data-placement="top" data-title="tooltip"
                                            title="{{ __('content.metatrader_accounts') }}">
                                            <span class="las la-desktop la-2x  align-self-center w-100 text-white"></span>
                                        </a>
                                    </li>
                                    <li class="action-icon-3 bg-secondary rounded text-center">
                                        <a target="_blank"
                                            href="{{ route('manage-applications.show', [$transaction->application_id, 'financial']) }}"
                                            class="h-100 d-flex" data-placement="top" data-title="tooltip"
                                            title="{{ __('content.financial_information') }}">
                                            <span
                                                class="las la-comment-dollar la-2x align-self-center w-100 text-white"></span>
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

            @include('templates.crm.partials.comments', ['is_approved_trans' => $is_approved_trans])

            @if(in_array($transaction::$statuses[$transaction->status], ['rejected','approved']))
                @if (isset($flag_types) && auth()->user()?->can('view-flag_type'))
                   @include('templates.crm.partials.flag-type')
                @endif
            @endif
        </div>
    </div>

@endsection
