@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.transfer_fund') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="internal-transfer-request" class="form-horizontal" enctype="multipart/form-data" action="{{ route('whitelabel.send-internal-transfer-request') }}" method="POST">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row @error('trading_platform_id') has-error @enderror" id="transaction_type_id">
                            <label class="col-md-3 label-control" for="trading_platform_id">{{__('content.trading_platform')}}</label>
                            <div class="col-md-9">
                                <select id="trading_platform_id" name="trading_platform_id"
                                        class="form-control selectpicker"
                                        data-live-search="true" data-live-search-placeholder="{{__('content.trading_platform')}}"
                                        title="{{__('content.trading_platform')}}" {{ $readonly ?? '' }}>
                                    @foreach($trading_platforms as $platform)
                                        <option value="{{$platform->id}}" @selected(old('trading_platform_id') == $platform->id)>{{ strtoupper($platform->name)}}</option>
                                    @endforeach
                                </select>

                                @error('trading_platform_id')
                                <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row  {{ $errors->has('transfer_from') ? ' has-error' : '' }}">
                            <label for="transfer_from" class="col-md-3 label-control">{{ __('content.from') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="transfer_from" class="form-control" placeholder="{{ __('content.mt_account')}}" value="{{old('transfer_from')}}"/>
                                @if ($errors->has('transfer_from'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('transfer_from') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row  {{ $errors->has('transfer_to') ? ' has-error' : '' }}">
                            <label for="transfer_to" class="col-md-3 label-control">{{ __('content.to') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="transfer_to" class="form-control" placeholder="{{ __('content.mt_account')}}" value="{{old('transfer_to')}}"/>
                                @if ($errors->has('transfer_to'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('transfer_to') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row  {{ $errors->has('transfer_amount') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="transfer_amount">{{ __('content.amount') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="transfer_amount" class="form-control" placeholder="{{ __('content.amount') }}" value="{{old('transfer_amount')}}"/>
                                @if ($errors->has('transfer_amount'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('transfer_amount') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <x-button type="submit">{{ __('content.request') }}</x-button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
