@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset($readonly) {{__('content.show_index_dividend') }} @else {{__('content.update_index_dividend') }}  @endisset</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form id="edit-index-dividend" class="form-horizontal" action="{{ route('index-dividends.update', $index_dividend->id) }}" method="POST">
                                {{ csrf_field() }}
                                {{ method_field('PUT') }}
                                <div class="form-body">
                                    <div class="form-group row {{ $errors->has('instrument_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="instrument_id">{{__('content.category')}}</label>
                                        <div class="col-md-9">
                                            <select {{ $readonly ?? '' }} id="instrument_id" name="instrument_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.category')}}" title="{{__('content.category')}}">
                                                <option value="">{{ __('content.category') }}</option>
                                                @foreach($instruments as $instrument)
                                                <option value="{{$instrument->id}}" @if(old('instrument_id')==$instrument->id
                                                    || empty(old('instrument_id')) && $index_dividend->instrument_id ==
                                                    $instrument->id) selected
                                                    @endif>{{$instrument->symbol}}({{$instrument->name}})</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('instrument_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('instrument_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="form-group row {{ $errors->has('amount') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="amount">{{__('content.amount')}}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="text" id="amount" name="amount" value="{{ (old('amount')) ?: $index_dividend->amount }}" class="form-control">
                                            @if ($errors->has('amount'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('amount') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="form-group row {{ $errors->has('distribution_date') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="distribution_date">{{__('content.distribution_date')}}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="date" id="distribution_date" name="distribution_date" value="{{ (old('distribution_date'))?: $index_dividend->distribution_date}}" class="form-control datepicker">
                                            @if ($errors->has('distribution_date'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('distribution_date') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                                        <div class="col-md-9">
                                            @foreach($all_websites as $website)
                                                <div class="custom-control custom-checkbox">
                                                    <input {{ $readonly ?? '' }} @if(is_array($enabled_websites) && in_array($website->id, $enabled_websites)) checked @endif name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}">
                                                    <label class="custom-control-label" for="websites_{{$website->id}}">{{$website->site_name}}</label>
                                                </div>
                                            @endforeach
                                            @if ($errors->has('websites'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('websites') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @if (!$readonly)
                                    <div class="form-actions">
                                        <div class="row">
                                            <div class="offset-md-3 col-md-9">
                                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

