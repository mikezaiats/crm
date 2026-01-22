@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset($readonly) {{__('content.show_corporate_event') }} @else {{__('content.edit_corporate_event') }}  @endisset</h4>
                        <div class="heading-elements">
                            <x-language-translatable-switcher :model="$corporate_event"/>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form id="edit-app-type" class="form-horizontal market-instrument" action="{{ route('corporate-events.update', $corporate_event->id) }}" method="POST">
                                {{ csrf_field() }}
                                {{ method_field('PUT') }}
                                <input name="locale" type="hidden" value="{{ $corporate_event->locale }}">
                                <div class="form-body">

                                @if(in_array('product_category_id', $translatable_fields) || $corporate_event->locale == 'en')
									<div class="form-group row {{ $errors->has('product_category_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="product_category_id">{{__('content.market')}}</label>
                                        <div class="col-md-9">
                                            <select {{ $readonly ?? '' }} id="product_category_id" name="product_category_id" class="form-control selectpicker" data-laceholder="{{__('content.market')}}">
                                                <option value="">{{ __('content.market') }}</option>
                                                @foreach($categories as $category)
                                                    <option value="{{$category->id}}" @if(old('product_category_id')==$category->id || empty(old('product_category_id')) && $corporate_event->product_category_id == $category->id) selected @endif>{{$category->name}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('product_category_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('product_category_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                @if(in_array('instrument_id', $translatable_fields) || $corporate_event->locale == 'en')
                                    <div class="form-group row {{ $errors->has('instrument_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="instrument_id">{{__('content.company')}}</label>
                                        <div class="col-md-9">
                                            <select {{ $readonly ?? '' }} id="instrument_id" name="instrument_id" class="form-control selectpicker" selected_value="{{(old('instrument_id')??$corporate_event->instrument_id)}}" data-placeholer="{{__('content.company')}}">
                                                <option value="">{{ __('content.company') }}</option>
                                            </select>
                                            @if ($errors->has('instrument_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('instrument_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                @if(in_array('title', $translatable_fields) || $corporate_event->locale == 'en')
    								<div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control">{{__('content.title')}}</label>
    									<div class="col-md-9">
                                            <select {{ $readonly ?? '' }} id="title" name="title" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.title')}}" title="{{__('content.title')}}">
                                                <option value="">{{ __('content.title') }}</option>
                                                @foreach($titles as $title)
                                                    <option value="{{$title}}" @if(old('title')==$title || empty(old('title')) && $corporate_event->title == $title) selected @endif>{{$title}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('title'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('title') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                @if(in_array('event_type', $translatable_fields) || $corporate_event->locale == 'en')
                                    <div class="form-group row {{ $errors->has('distribution_date') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="distribution_date">{{__('content.distribution_date')}}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="date" id="distribution_date" name="distribution_date" value="{{ old('distribution_date')??$corporate_event->distribution_date}}" class="form-control datepicker">
                                            @if ($errors->has('distribution_date'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('distribution_date') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                @if(in_array('notes', $translatable_fields) || $corporate_event->locale == 'en')
                                    <div class="form-group row {{ $errors->has('notes') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="notes">{{__('content.notes')}}</label>
                                        <div class="col-md-9">
                                            <textarea {{ $readonly ?? '' }} name="notes" rows="8" class="form-control">{{old('notes')??$corporate_event->notes}}</textarea>
                                            @if ($errors->has('notes'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('notes') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                @if(in_array('status', $translatable_fields) || $corporate_event->locale == 'en')
									<div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control">{{__('content.status')}}</label>
                                        <div class="col-md-9">
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input {{ $readonly ?? '' }} value="1" type="radio" class="custom-control-input" id="status_open" name="status"
                                                @if(old('status')=='1' || empty(old('status')) && $corporate_event->status == '1') checked @endif>
                                                <label class="custom-control-label" for="status_open">{{__('content.open')}}</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input {{ $readonly ?? '' }} value="0" type="radio" class="custom-control-input" id="status_close" name="status"
                                                @if(old('status')=='0' || empty(old('status')) && $corporate_event->status == '0') checked @endif>
                                                <label class="custom-control-label" for="status_close">{{__('content.close')}}</label>
                                            </div>
                                            @if ($errors->has('status'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('status') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif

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
