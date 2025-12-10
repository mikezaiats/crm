@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_transactions')}}</h4>
        </div>

        <div class="card-content">
            <div class="card-body">
                <form id="create-transactions" class="transactions form-horizontal" action="{{ route('manage-transactions.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('user_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="user_id">{{__('content.username')}}</label>
                            <div class="col-md-9">
                                <select name="user_id"
                                    class="form-control ajax-selectpicker"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{__('content.username')}}"
                                    title="{{__('content.username')}}">
                                    @if(Session::has('user'))
                                        <option value="{{ Session::get('user')->id }}" selected>
                                            {{ Session::get('user')->email }}: {{ Session::get('user')->getUserHolderName()  }}
                                        </option>
                                    @elseif($user)
                                        <option value="{{ $user->id }}" selected>
                                            {{ $user->email ?? '' }} : {{ $user->getUserHolderName()  }}
                                        </option>
                                    @endif
                                </select>

                                @if ($errors->has('user_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('user_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('transaction_type') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="transaction_type">{{__('content.transaction_type')}}</label>
                            <div class="col-md-9">
                                <select id="transaction_type" name="transaction_type" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{__('content.transaction_type')}}"
                                    title="{{__('content.transaction_type')}}">
                                    <option value="">{{ __('content.transaction_type') }}</option>
                                </select>
                                @if ($errors->has('transaction_type'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('transaction_type') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('app_payment_id') ? ' has-error' : '' }}" id="payment_gateways" style="display: none">
                            <label class="col-md-3 label-control" for="payment_gateways">{{__('content.payment_gateway')}}</label>
                            <div class="col-md-9">
                                <select name="app_payment_id"
                                    class="form-control selectpicker"
                                    id="app_payment_id"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{__('content.payment_gateway')}}"
                                    title="{{__('content.payment_gateway')}}">
                                </select>
                                @if ($errors->has('app_payment_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('app_payment_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('account_number') ? ' has-error' : '' }}" id="accounts_number" style="display: none">
                            <label class="col-md-3 label-control"
                                   for="account_number">{{__('content.account_number')}}</label>
                            <div class="col-md-9">
                                <select name="account_number" class="form-control selectpicker" id="account_number"
                                        data-live-search="true" data-live-search-placeholder="{{__('content.account_number')}}"
                                        title="{{__('content.account_number')}}">
                                </select>
                                @if ($errors->has('account_number'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('account_number') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('req_amount') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control"
                                   for="req_amount">{{__('content.required_amount')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="req_amount" name="req_amount" class="form-control"
                                       placeholder="{{ __('content.required_amount') }}" value="{{ old('req_amount')}}">
                                @if ($errors->has('req_amount'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('req_amount') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('req_currency') ? ' has-error' : '' }}" id="req_currency_wrapper" style="display: none">
                            <label class="col-md-3 label-control" for="req_currency">{{__('content.currency')}}</label>
                            <div class="col-md-9">
                                <select name="req_currency"
                                    class="form-control selectpicker"
                                    id="req_currency"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{__('content.currency')}}"
                                    title="{{__('content.currency')}}"
                                >
                                </select>
                                @if ($errors->has('req_currency'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('req_currency') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('mt_account_id') ? ' has-error' : '' }}" id="rec_mt_account" style="display: none">
                            <label class="col-md-3 label-control"
                                   for="mt_account_id">{{__('content.mt_account')}}</label>
                            <div class="col-md-9">
                                <select id="mt_account_id" name="mt_account_id" class="form-control selectpicker"
                                        data-live-search="true" data-live-search-placeholder="{{__('content.mt_account')}}"
                                        title="{{__('content.mt_account')}}">
                                </select>
                                @if ($errors->has('mt_account_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('mt_account_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('receiver_account') ? ' has-error' : '' }}"  id="receiver_account" style="display: none">
                            <label class="col-md-3 label-control"
                                   for="receiver_account">{{__('content.receiver_account')}}</label>
                            <div class="col-md-9">
                                <select id="receiver_account" name="receiver_account" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{__('content.receiver_account')}}"
                                    title="{{__('content.receiver_account')}}">
                                </select>
                                @if ($errors->has('receiver_account'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('receiver_account') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('extra_transaction_id') ? ' has-error' : '' }}" id="tx_hash" style="display: none">
                            <label class="label-control col-md-3"
                                   for="extra_transaction_id">{{__('content.extra_transaction_id')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="extra_transaction_id"
                                       name="extra_transaction_id"
                                       value="{{ old('extra_transaction_id') }}"
                                       placeholder="{{__('content.extra_transaction_id')}}" class="form-control">
                                @error('extra_transaction_id')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('attachment') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="attachment">{{__('content.attachment')}}</label>
                            <div class="col-md-9">
                                <div class="custom-file">
                                    <input type="file" multiple data-actions-box="true" id="attachment" name="attachment" value="{{ old('attachment')}}" class="custom-file-input">
                                    <label class="custom-file-label" id="attachment-label" for="attachment">{{ __('content.choose_file') }}</label>
                                </div>
                                @if ($errors->has('attachment'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('attachment') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('trans_comment') ? ' has-error' : '' }}" id="trans_comment">
                            <label class="col-md-3 label-control" for="trans_comment">{{__('content.comment')}}</label>
                            <div class="col-md-9">
                                <textarea type="text" name="trans_comment" class="form-control" rows="4">{{ old('trans_comment')}}</textarea>
                                @if ($errors->has('trans_comment'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('trans_comment') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="form-actions" id="transaction_create">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
