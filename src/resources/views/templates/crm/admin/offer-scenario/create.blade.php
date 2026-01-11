@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.create') }} {{ __('content.offer_scenario') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('offer-scenarios.store') }}" method="POST" enctype="multipart/form-data">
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

                        <div class="form-group row {{ $errors->has('offer_scenario_group_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control"
                                   for="offer_scenario_group_id">{{ __('content.offer_scenario_group') }}</label>
                            <div class="col-md-9">
                                <select name="offer_scenario_group_id" class="form-control selectpicker"
                                        data-live-search="true" data-live-search-placeholder="{{__('content.offer_scenario_group')}}"
                                        title="{{__('content.offer_scenario_group')}}">
                                    @foreach($offer_scenario_groups as $value => $label)
                                        <option value="{{ $value }}" @if(old('offer_scenario_group_id') && $value == old('offer_scenario_group_id')) selected @endif>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('offer_scenario_group_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('offer_scenario_group_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('currency_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="currency_id">{{ __('content.currency') }}</label>
                            <div class="col-md-9">
                                <select name="currency_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.currency')}}" title="{{__('content.currency')}}">
                                    @foreach($currencies as $value => $label)
                                        <option value="{{$value}}" @if(old('currency_id') && $value == old('currency_id')) selected @endif>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('currency_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('currency_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('mt_group_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="mt_group_id">{{ __('content.mt_group') }}</label>
                            <div class="col-md-9">
                                <select id="mt_group_id" name="mt_group_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.mt_group') }}" title="{{ __('content.mt_group') }}">
                                    <option value="">{{ __('content.mt_group') }}</option>
                                    @foreach($mt_groups as $id => $label)
                                        <option value="{{ $id }}" @if(old('mt_group_id') == $id) selected @endif>
                                            {{$label}}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('mt_group_id'))
                                    <span class="help-block">
                                    <strong>{{ $errors->first('mt_group_id') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('calculation_model') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="calculation_model">{{__('content.calculation_models')}}</label>
                            <div class="col-md-9">
                                @foreach($calculation_models as $type_id=>$type)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input  id="calculation_model_{{ $type_id }}" class="custom-control-input" @if(old('calculation_models') == $type_id) checked @endif type="radio" name="calculation_model" value="{{ $type_id }}">
                                        <label class="custom-control-label text-capitalize" for="calculation_model_{{ $type_id }}"> {{$type}}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('calculation_model'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('calculation_model') }}</strong>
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
