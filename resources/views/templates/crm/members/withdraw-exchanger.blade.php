@extends('templates.crm.members.withdraw-layout')
@section('form-content')

    <form id="transfer-fund" class="form-horizontal" enctype="multipart/form-data" action="{{ route('exchange') }}" method="POST">
        <div class="form-body">
            {{ csrf_field() }}

            <div class="form-group row {{ !$errors->has('application_id') ?: ' has-error' }}">
                <label class="col-md-3 label-control" for="application_id">{{__('content.exchanger')}}</label>
                <div class="col-md-9">
                    <select id="application_id" name="application_id" class="form-control selectpicker"  title="{{__('content.exchanger')}}">
                        <option value="">{{ __('content.exchanger') }}</option>
                        @foreach($exchangers as $application_id => $name)
                            <option value="{{$application_id}}" {{ old('application_id') == $application_id ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                    @if ($errors->has('application_id'))
                        <span class="help-block">
                            <strong>{{ $errors->first('application_id') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('transfer_amount') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="transfer_amount">{{ __('content.amount_usd') }}</label>
                <div class="col-md-9">
                    <input type="text" name="transfer_amount" class="form-control mb-1 mb-md-0"
                            placeholder="{{ __('content.amount_usd') }}" value="{{ old('transfer_amount') }}" />
                    @if ($errors->has('transfer_amount'))
                        <span class="help-block">
                            <strong>{{ $errors->first('transfer_amount') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            @if ($mt_real_accounts)
                <div class="form-group row {{ $errors->has('mt_account') ? ' has-error' : '' }}">
                    <label for="mt_account"  class="col-md-3 label-control">{{ __('content.funds_account') }}</label>
                    <div class="col-md-9">
                        <select {{ $readonly ?? '' }} name="mt_account" class="form-control selectpicker" data-live-search="true"
                            data-live-search-placeholder="{{ __('content.funds_account') }}"
                            title="{{ __('content.funds_account') }}">
                            @foreach ($mt_real_accounts as $accountId => $accountLogin)
                                <option @if (old('mt_account') == $accountId) selected @endif value="{{ $accountId }}">
                                    {{ $accountLogin}}
                                </option>
                            @endforeach
                        </select>
                        @if ($errors->has('mt_account'))
                            <span class="help-block">
                                <strong>{{ $errors->first('mt_account') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            @endif

        </div>
        <div class="form-actions">
            <div class="row">
                <div class="offset-md-3 col-md-3">
                    <x-button type="submit" class="btn btn-md btn-outline-dark btn-loading submit exchange">{{ __('content.submit') }}</x-button>
                </div>
            </div>
        </div>
    </form>

@endsection
