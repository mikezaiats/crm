@extends('templates.crm.layout')
@section('content')

    @if(!$editable)
        <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible" role="alert">
            <span class="alert-icon"><i class="las la-exclamation text-white"></i></span>
            <p class="mb-0">{{ __('content.unable_to_edit_scenario_offers') }}</p>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.offer_scenario')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('offer-scenarios.update', $offer_scenario->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">

                        @csrf
                        @method('PUT')

                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input @if(!$editable) disabled @endif type="text" id="name" name="name" value="{{ old('name') ?? ($offer_scenario->name) }}" class="form-control" placeholder="{{ __('content.name') }}">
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
                                <select @if(!$editable) disabled @endif name="offer_scenario_group_id" class="form-control selectpicker"
                                        data-live-search="true" data-live-search-placeholder="{{__('content.offer_scenario_group')}}"
                                        title="{{__('content.offer_scenario_group')}}">
                                    @foreach($offer_scenario_groups as $value => $label)
                                        <option value="{{ $value }}" {{ $offer_scenario->offer_scenario_group_id  == $value ? "selected" : "" }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('offer_account_type_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('offer_account_type_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('currency_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="currency_id">{{ __('content.currency') }}</label>
                            <div class="col-md-9">
                                <select @if(!$editable) disabled @endif name="currency_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.currency')}}" title="{{__('content.currency')}}">
                                    @foreach($currencies as $value => $label)
                                        <option value="{{$value}}"
                                            @if(old('currency_id') == $value || $offer_scenario->currency_id == $value)
                                                selected
                                            @endif>{{ $label }}
                                        </option>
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
                                <select @if(!$editable) disabled @endif name="mt_group_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.mt_group')}}" title="{{__('content.mt_group')}}">
                                    @foreach($mt_groups as $value => $label)
                                        <option value="{{$value}}"
                                            @if(old('mt_group_id') == $value || $offer_scenario->mt_group_id == $value)
                                                selected
                                            @endif>{{ $label }}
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
                                        <input @if(!$editable) disabled @endif  id="calculation_model_{{ $type_id }}" class="custom-control-input" @if(old('calculation_models') == $type_id || empty(old('calculation_models')) && $offer_scenario->calculation_model == $type_id) checked @endif type="radio" name="calculation_model" value="{{ $type_id }}">
                                        <label class="custom-control-label text-capitalize" for="calculation_model_{{ $type_id }}"> {{$type}} </label>
                                    </div>
                                @endforeach
                                @if ($errors->has('calculation_model'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('calculation_model') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                       @if($editable)
                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
