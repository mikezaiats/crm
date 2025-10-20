@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_reports')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('market-reports.store') }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}

                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('report_date') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="report_date">{{__('content.report_date')}}</label>
                            <div class="col-md-9">
                                <input type="date" id="report_date" name="report_date" value="{{(old('report_date') ?? date('Y-m-d'))}}" class="form-control"/>
                                @if ($errors->has('report_date'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('report_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('market_report_type_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="market_report_type_id">{{__('content.market_report_type')}}</label>
                            <div class="col-md-9">
                                <select id="market_report_type_id" name="market_report_type_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.market_report_type')}}" title="{{__('content.market_report_type')}}">
                                    <option value="">{{ __('content.market_report_type') }}</option>
                                    @foreach($market_report_types as $report_type)
                                        <option value="{{$report_type->id}}" type-name={{$report_type->type}} @if(old('market_report_type_id')==$report_type->id) selected @endif>
                                            {{ $report_type->display_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="title">{{__('content.title')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="title" name="title" value="{{ (old('title')??'')}}" class="form-control"/>
                                @if ($errors->has('title'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('title') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('sub_contents') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="sub_contents">{{__('content.description')}}</label>
                            <div class="col-md-9">
                                <textarea rows=3 id="sub_contents" name="sub_contents" class="form-control" placeholder="{{__('content.report_sub_content_note')}}">{{ old('sub_contents')}}</textarea>
                                @if ($errors->has('sub_contents'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('sub_contents') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('contents') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="contents">{{__('content.contents')}}</label>
                            <div class="col-md-9">
                                <textarea rows=10 id="contents" name="contents" class="wysiwyg  form-control">{{ old('contents')}}</textarea>
                                @if ($errors->has('contents'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('contents') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('image') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="image">{{__('content.image')}}</label>
                            <div class="col-md-9">
                                <div class="custom-file">
                                    <input type="file" id="image" name="image" value="{{ old('image')}}" class="custom-file-input">
                                    <label class="custom-file-label" for="image">{{ __('content.choose_file') }}</label>
                                </div>
                                @if ($errors->has('image'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('image') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                            <div class="col-md-9">
                                @foreach($all_websites as $website)
                                    <div class="custom-control custom-checkbox">
                                        <input name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}"
                                        @if (old('websites'))
                                            @if (in_array($website->id, old('websites')))
                                                checked
                                            @endif
                                        @else
                                            checked
                                        @endif
                                        >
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

                        <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="status">{{ __('content.status') }}</label>
                            <div class="col-md-9">
                                @foreach($statuses as $status_id => $status_name)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input id="{{ $status_name }}" class="custom-control-input" type="radio" name="status" value="{{$status_id}}" @if(old('status')=="$status_id" || empty(old('status')) && $status_id==1) checked @endif>
                                        <label class="custom-control-label" for="{{ $status_name }}"> {{$status_name}}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('status'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('status') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
