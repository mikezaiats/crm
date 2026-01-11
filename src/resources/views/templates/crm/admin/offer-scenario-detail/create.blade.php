@extends('templates.crm.layout')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.create') }} {{ __('content.configurations') }}{{$offer_scenario?->name}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('offer-scenario-details.store') }}" method="POST" id="offer-scenario-details">
                    <div class="form-body">

                        {{ csrf_field() }}

                        <input type="hidden" name="offer_scenario_id" value="{{$offer_scenario->id}}">

                        <div class="form-group row {{ $errors->has($item_name) ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="{{$item_name}}">{{ __("content.$item_name") }}</label>
                            <div class="col-md-9">
                                <select name="{{$item_name}}" class="form-control selectpicker"
                                        data-live-search="true" data-live-search-placeholder="{{__("content.$item_name")}}"
                                        title="{{__("content.$item_name")}}">
                                    @forelse($items as $value => $label)
                                        <option value="{{$value}}"
                                                @if(old("$item_name") == $value) selected @endif>{{ $label }}</option>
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
                            <label class="col-md-3 label-control"
                                   for="values_type">{{ __('content.values_type') }}</label>
                            <div class="col-md-9">
                                @foreach($values_types as $value => $label)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input value="{{$value}}" type="radio" class="custom-control-input"
                                               id="values_type_{{$value}}" name="values_type"
                                               @if (old('values_type') == $value) checked @endif>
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
                            <label class="col-md-3 label-control" for="markup">{{ __('content.markup') }}
                                <strong class="percentage-sign"></strong> </label>
                            <div class="col-md-9">
                                <input id="markup" name="markup" type="text" class="form-control"
                                       value="{{ old('markup') ?? 0 }}" placeholder="{{__('content.markup')}}"/>
                                @if ($errors->has('markup'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('markup') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row {{ $errors->has('lp') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="lp">{{ __('content.lp') }} <strong
                                    class="percentage-sign"></strong> </label>
                            <div class="col-md-9">
                                <input id="lp" name="lp" type="text" class="form-control" value="{{ old('lp') ?? 0 }}"
                                       placeholder="{{__('content.lp')}}"/>
                                @if ($errors->has('lp'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('lp') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div
                            class="form-group row {{ $errors->has('max_commission') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control"
                                   for="max_commission">{{ __('content.max_commission') }}
                                <strong class="percentage-sign"></strong></label>
                            <div class="col-md-9">
                                <input id="max_commission" name="max_commission"
                                       type="text" class="form-control"
                                       value="{{ old('max_commission') ?? 0 }}"
                                       placeholder="{{__('content.max_commission')}}"/>
                                @if ($errors->has('max_commission'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('max_commission') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3 label-control"
                                   for="profit_margin">{{ __('content.profit_margin') }}</label>
                            <div class="col-md-9">
                                <input id="profit_margin" name="profit_margin" type="text" class="form-control"
                                       value=" " disabled placeholder="{{__('content.profit_margin')}}"/>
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

    <script>
        $(window).on('load', function () {
            $('input[name="values_type"]').on('change', function () {
                if (this.value === 'percentage') {
                    $('.percentage-sign').each(function () {
                        $(this).text('( % )');
                    });
                } else {
                    $('.percentage-sign').each(function () {
                        $(this).text('');
                    });
                }
            });
            $("#max_commission, #lp, #markup").keyup(function () {
                calculate();
            });
        })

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
    </script>
@endsection
