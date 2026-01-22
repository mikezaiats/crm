@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.show_manaf_bank_account_lookups')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('manaf-bank-accounts.update', $manaf_bank_accounts->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-group row {{ $errors->has('manaf_bank_account_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="manaf_bank_account_id">{{__('content.manaf_bank_account_id')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="manaf_bank_account_id" name="manaf_bank_account_id" value="{{ (old('manaf_bank_account_id')) ?: $manaf_bank_accounts->manaf_bank_account_id }}" class="form-control">
                            @if ($errors->has('manaf_bank_account_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('manaf_bank_account_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('manaf_bank_lookup_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="manaf_bank_lookup_id">{{__('content.manaf_bank_lookups')}}</label>
                        <div class="col-md-9">
                            <select name="manaf_bank_lookup_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.manaf_bank_lookups')}}" title="{{__('content.manaf_bank_lookups')}}">
                                <option value="">{{ __('content.manaf_bank_lookups') }}</option>
                                @foreach ($manaf_bank_lookups as $manaf_bank_lookup)
                                    @if($locale == 'ar')
                                    <option value="{{ $manaf_bank_lookup->id }}"{{ $manaf_bank_accounts->manaf_bank_lookup_id == $manaf_bank_lookup->id ? 'selected' : '' }}>
                                        {{ $manaf_bank_lookup->bank_name_ar }}
                                    </option>
                                    @else
                                    <option value="{{ $manaf_bank_lookup->id }}"{{ $manaf_bank_accounts->manaf_bank_lookup_id == $manaf_bank_lookup->id ? 'selected' : '' }}>
                                        {{ $manaf_bank_lookup->bank_name_en }}
                                    </option>
                                    @endif
                                @endforeach
                            </select>
                            @if ($errors->has('manaf_bank_lookup_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('manaf_bank_lookup_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('account_number') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="account_number">{{__('content.account_number')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="account_number" name="account_number" value="{{ (old('account_number')) ?: $manaf_bank_accounts->account_number }}" class="form-control">
                            @if ($errors->has('account_number'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('account_number') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('iban') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="iban">{{ __('content.iban') }}</label>
                        <div class="col-md-9">
                            <input type="text" id="iban" name="iban" value="{{ (old('iban')) ?: $manaf_bank_accounts->iban }}" class="form-control">
                            @if ($errors->has('iban'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('iban') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('currency') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="account_number">{{__('content.currency')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="currency" name="currency" value="{{ (old('currency')) ?: $manaf_bank_accounts->currency }}" class="form-control">
                            @if ($errors->has('currency'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('currency') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.submit') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
