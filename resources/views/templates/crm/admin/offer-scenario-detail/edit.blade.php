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
            <h4 class="card-title">{{__('content.edit')}}</h4>
            <div class="heading-elements"></div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('offer-scenario-details.update', $detail->id) }}" id="offer-scenario-details" method="POST">
                    <div class="form-body">

                        @csrf
                        @method('PUT')

                        <input type="hidden" name="offer_scenario_id" value="{{$detail->offer_scenario_id}}">

                        <div class="form-group row {{ $errors->has($item_name) ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="{{$item_name}}">{{ __("content.$item_name") }}</label>
                            <div class="col-md-9">
                                <select name="{{$item_name}}" class="form-control selectpicker"
                                        data-live-search="true" data-live-search-placeholder="{{__("content.$item_name")}}"
                                        title="{{__("content.$item_name")}}">
                                    @forelse($items as $value => $label)
                                        <option value="{{$value}}" {{ $detail->$item_name == $value ? "selected" : "" }}>{{ $label }}</option>
                                    @empty
                                        <option value="">{{ __('content.no_data_available') }}</option>
                                    @endforelse
                                </select>
                                @if ($errors->has("$item_name"))
                                    <span class="help-block">
                                        <strong>{{ $errors->first("$item_name") }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row {{ $errors->has('values_type') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="values_type">{{ __('content.values_type') }}</label>
                            <div class="col-md-9">
                                @foreach($values_types as $value => $label)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input @if(!$editable) disabled @endif value="{{$value}}" type="radio" class="custom-control-input"
                                               id="values_type_{{$value}}" name="values_type"
                                               @if ($detail->values_type == $value) checked @endif>
                                        <label class="custom-control-label text-capitalize"
                                               for="values_type_{{$value}}">{{ $label }}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('values_type'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('values_type') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('markup') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="markup">{{ __('content.markup') }}</label>
                            <div class="col-md-9">
                                <input @if(!$editable) disabled @endif id="markup" name="markup" type="text" class="form-control" value="{{ $detail->markup ?? 0 }}"
                                       placeholder="{{__('content.markup')}}"/>
                                @if ($errors->has('markup'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('markup') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row {{ $errors->has('lp') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="lp">{{ __('content.lp') }}</label>
                            <div class="col-md-9">
                                <input @if(!$editable) disabled @endif  id="lp" name="lp" type="text" class="form-control" value="{{ $detail->lp ?? 0 }}"
                                       placeholder="{{__('content.lp')}}"/>
                                @if ($errors->has('lp'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('lp') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('max_commission') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control"
                                   for="max_commission">{{ __('content.max_commission') }}</label>
                            <div class="col-md-9">
                                <input @if(!$editable) disabled @endif id="max_commission" name="max_commission" type="text" class="form-control"
                                       value="{{ $detail->max_commission ?? 0}}"
                                       placeholder="{{__('content.max_commission')}}"/>
                                @if ($errors->has('max_commission'))
                                    <span class="help-block">
                                    <strong>{{ $errors->first('max_commission') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="profit_margin">{{ __('content.profit_margin') }}</label>
                            <div class="col-md-9">
                                <input id ="profit_margin" name="profit_margin" type="text" class="form-control" value=" " disabled placeholder="{{__('content.profit_margin')}}"/>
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

    <script>
        $(window).on('load', function () {
            calculate();

            $("#max_commission, #lp, #markup").keyup(function () {
                calculate();
            });

            function calculate() {
                let markup = parseFloat($("#markup").val());
                let lp = parseFloat($("#lp").val());
                let commission = parseFloat($("#max_commission").val());

                let result =  commission + lp;
                result = markup - result;
                result = parseFloat(result).toFixed(2);

                if (isNaN(result)){
                    $("#profit_margin").val('Wrong Value');
                }else {
                    $("#profit_margin").val(result);
                }
            }
        })
    </script>
@endsection





