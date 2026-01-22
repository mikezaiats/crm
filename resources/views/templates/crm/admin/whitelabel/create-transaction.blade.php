@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{request()->route()->getName() == 'whitelabel.show' ?__('content.show_transaction') : __('content.create_transactions')}}</h4>
        </div>

        <div class="card-content">
            <div class="card-body">
                <form id="create-transactions" class="form-horizontal"
                      @if($readonly)
                      onsubmit="return false;"
                      @else
                      action="{{ $readonly ? '': route('whitelabel.store') }}"
                      method="POST"
                      @endif
                      enctype="multipart/form-data">
                    @csrf

                    <div class="form-body">
                        <div class="form-group row @error('trading_platform_id') has-error @enderror"
                            id="transaction_type_id">
                            <label class="col-md-3 label-control"
                                    for="trading_platform_id">{{__('content.trading_platform')}}</label>
                            <div class="col-md-9">
                                <select id="trading_platform_id" name="trading_platform_id"
                                        class="form-control selectpicker"
                                        data-live-search="true" data-live-search-placeholder="{{__('content.trading_platform')}}"
                                        title="{{__('content.trading_platform')}}" {{ $readonly ?? '' }}>
                                    <option
                                        value="">{{ __('content.select') }} {{ __('content.trading_platform') }}</option>

                                    @foreach($trading_platforms as $platform)
                                        <option
                                            value="{{$platform->id}}" @selected(old('trading_platform_id' , $transaction?->trading_platform_id) == $platform->id)>{{ strtoupper($platform->name)}}</option>
                                    @endforeach
                                </select>

                                @error('trading_platform_id')
                                <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row @error('transaction_type_id') has-error @enderror"
                             id="transaction_type_id">
                            <label class="col-md-3 label-control"
                                   for="transaction_type_id">{{__('content.transaction_type')}}</label>
                            <div class="col-md-9">
                                <select id="transaction_type_id" name="transaction_type_id"
                                        class="form-control selectpicker"
                                        data-live-search="true" data-live-search-placeholder="{{__('content.transaction_type')}}"
                                        title="{{__('content.transaction_type')}}" {{ $readonly ?? '' }}>
                                    <option
                                        value="">{{ __('content.select') }} {{ __('content.transaction_type') }}</option>

                                    @foreach($transaction_types as $type)
                                        <option
                                            value="{{$type->id}}" @selected(old('transaction_type_id' , $transaction?->transaction_type_id) == $type->id)>
                                            {{ str_replace('Whitelabel' , '' , $type->name)}}
                                        </option>
                                    @endforeach
                                </select>

                                @error('transaction_type_id')
                                <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row @error('account_number') has-error @enderror"
                             id="account_number">
                            <label class="col-md-3 label-control"
                                   for="account_number">
                                @if($isInternalTransfer)
                                    {{__('content.from_account_number')}}
                                @else
                                    {{__('content.metatrader_accounts')}}
                                @endif
                            </label>
                            <div class="col-md-9">
                                <input type="number"
                                       id="account_number"
                                       name="account_number"
                                       value="{{old('account_number' , $transaction?->account_number)}}"
                                       class="form-control"
                                       placeholder="{{ $isInternalTransfer ? __('content.from_account_number') : __('content.metatrader_accounts') }}"
                                    {{ $readonly ?? '' }}>

                                @error('account_number')
                                <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        @if($isInternalTransfer)
                            <div class="form-group row @error('to_account_number') has-error @enderror"
                                 id="to_account_number">
                                <label class="col-md-3 label-control"
                                       for="to_account_number">{{__('content.to_account_number')}}
                                </label>
                                <div class="col-md-9">
                                    <input type="number"
                                           id="to_account_number"
                                           name="to_account_number"
                                           value="{{old('to_account_number' , $transaction?->to_account_number)}}"
                                           class="form-control"
                                           placeholder="{{  __('content.to_account_number')}}"
                                        {{ $readonly ?? '' }}>

                                    @error('to_account_number')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        @if(!$isInternalTransfer)
                            <div class="form-group row @error('account_name') has-error @enderror"
                                 id="account_name">
                                <label class="col-md-3 label-control"
                                       for="account_name">{{__('content.account_name')}}</label>
                                <div class="col-md-9">
                                    <input type="text"
                                           id="account_name"
                                           name="account_name"
                                           value="{{old('account_name' , $transaction?->account_name)}}"
                                           class="form-control"
                                           placeholder="{{ __('content.account_name') }}"
                                        {{ $readonly ?? '' }}>

                                    @error('account_name')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        <div class="form-group row @error('amount') has-error @enderror"
                             id="amount">
                            <label class="col-md-3 label-control"
                                   for="amount">{{__('content.amount_in_usd')}}</label>
                            <div class="col-md-9">
                                <input type="text"
                                       id="amount"
                                       name="amount"
                                       value="{{old('amount' , $transaction?->amount)}}"
                                       class="form-control"
                                       placeholder="{{ __('content.amount_in_usd') }}"
                                    {{ $readonly ?? '' }}>

                                @error('amount')
                                <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="offset-md-3 col-md-9">
                            @if(auth()->user()?->can('execute-whitelabel_transaction') && $readonly == 'disabled' && $transaction?->status == \App\Models\WhitelabelTransaction::NEED_CHECK_STATUS)
                                <a href="{{route('whitelabel.execute' , [
                                    'transaction_id' => $transaction->id,
                                    'status' => 1
                                ])}}"
                                   {{ $readonly ?? '' }}
                                   class="btn btn-md btn-dark btn-loading">
                                    {{ __('content.approve') }}
                                </a>

                                <a href="{{route('whitelabel.execute' , [
                                        'transaction_id' => $transaction->id,
                                        'status' => -1
                                    ])}}"
                                    {{ $readonly ?? '' }}
                                    class="btn btn-md btn-outline-danger btn-loading">
                                     {{ __('content.reject') }}
                                 </a>
                            @elseif($readonly != 'disabled')
                                <x-button disabled="{{ isset($readonly) && $readonly == 'disabled' }}" type="submit">{{ __('content.create') }}</x-button>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
