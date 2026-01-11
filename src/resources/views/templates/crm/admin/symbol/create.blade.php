@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.create') }} {{ __('content.symbols') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('symbols.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="name" name="name" value="{{ old('name')}}" class="form-control" placeholder="{{ __('content.name') }}">
                                </div>
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('contract_size') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="contract_size">{{ __('content.contract_size') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="contract_size" name="contract_size" value="{{ old('contract_size')}}" class="form-control" placeholder="{{ __('content.contract_size') }}">
                                </div>
                                @if ($errors->has('contract_size'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('contract_size') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('base_currency') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="base_currency">{{ __('content.base_currency') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="base_currency" name="base_currency" value="{{ old('base_currency')}}" class="form-control" placeholder="{{ __('content.base_currency') }}">
                                </div>
                                @if ($errors->has('base_currency'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('base_currency') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('profit_currency') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="profit_currency">{{ __('content.profit_currency') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="profit_currency" name="profit_currency" value="{{ old('profit_currency')}}" class="form-control" placeholder="{{ __('content.profit_currency') }}">
                                </div>
                                @if ($errors->has('profit_currency'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('profit_currency') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('digits') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="digits">{{ __('content.digits') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="digits" name="digits" value="{{ old('digits')}}" class="form-control" placeholder="{{ __('content.digits') }}">
                                </div>
                                @if ($errors->has('digits'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('digits') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('symbol_group_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="symbol_group_id">{{__('content.symbol_group')}}</label>
                            <div class="col-md-9">
                                <select id="symbol_group_id" name="symbol_group_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.symbol_group')}}"
                                        title="{{__('content.symbol_group')}}" data-actions-box="true">
                                    <option value="">{{ __('content.symbol_group') }}</option>
                                    @foreach($symbol_groups as $value => $label)
                                        <option @if (old('symbol_group_id') == $value) selected @endif value="{{$value}}">
                                            {{$label}}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('symbol_group_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('symbol_group_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
