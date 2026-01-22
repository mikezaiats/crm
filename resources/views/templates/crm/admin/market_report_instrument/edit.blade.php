@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_report_instruments') }} @else {{__('content.edit_report_instruments') }} @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$report_instrument"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="edit-report-instrument" class="market-instrument form-horizontal" action="{{ route('market-report-instruments.update', $report_instrument->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}

                        <input name="locale" type="hidden" value="{{ $report_instrument->locale }}">
                        <input type="hidden" name="report_type" value="{{ $report_type }}">

                        @if(in_array('market_report_id', $translatable_fields) || $report_instrument->locale == 'en')
                            <div class="form-group row {{ $errors->has('market_report_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="market_report_id">{{__('content.report')}}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="market_report_id" name="market_report_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.report')}}" title="{{__('content.report')}}">
                                        <option value="">{{ __('content.report') }}</option>
                                        @foreach($reports as $report)
                                            <option value="{{$report->id}}" @if(old('market_report_id') == $report->id || empty(old('market_report_id')) && $report_instrument->market_report_id == $report->id)  selected @endif>
                                            {{$report->title}}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('market_report_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('market_report_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(!$technical_extra_sections)
                            @if(in_array('title', $translatable_fields) || $report_instrument->locale == 'en')
                                <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="title">{{__('content.title')}}</label>
                                    <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="title" name="title" value="{{ (old('title') ?? $report_instrument->title)}}" class="form-control">
                                        @if ($errors->has('title'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('title') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        @endif

                        @if($technical_extra_sections)
                            @if(in_array('product_category_id', $translatable_fields) || $report_instrument->locale == 'en')
                                <div class="form-group row {{ $errors->has('product_category_id') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="product_category_id">{{__('content.group')}}</label>
                                    <div class="col-md-9">
                                        <select {{ $readonly ?? '' }} id="product_category_id" name="product_category_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.group')}}" title="{{__('content.group')}}">
                                            <option value="">{{ __('content.group') }}</option>
                                            @foreach($product_categories as $category)
                                                <option value="{{$category->id}}" @if(old('product_category_id')==$category->id || $group==$category->id) selected @endif>{{$category->name}} @if($category->parent_category_id) ({{$category->parent->name}}) @endif </option>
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

                            @if(in_array('instrument_id', $translatable_fields) || $report_instrument->locale == 'en')
                                <div class="form-group row {{ $errors->has('instrument_id') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="instrument_id">{{__('content.symbol')}}</label>
                                    <div class="col-md-9">
                                        <select {{ $readonly ?? '' }} id="instrument_id" name="instrument_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.symbol') }}" title="{{ __('content.symbol') }}"
                                            selected_value="{{(old('instrument_id') ?? $report_instrument->instrument_id)}}">
                                        </select>
                                        @if ($errors->has('instrument_id'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('instrument_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if(in_array('fundamental', $translatable_fields) || $report_instrument->locale == 'en')
                                <div class="form-group row {{ $errors->has('fundamental') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="fundamental">{{__('content.fundamental')}}</label>
                                    <div class="col-md-9">
                                        <textarea {{ $readonly ?? '' }} id="fundamental" rows="10" name="fundamental" class="wysiwyg form-control">{{ (old('fundamental')??$report_instrument->fundamental)}}</textarea>
                                        @if ($errors->has('fundamental'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('fundamental') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        @endif

                        @if(in_array('image', $translatable_fields) || $report_instrument->locale == 'en')
                            <div class="form-group row {{ $errors->has('image') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="image">{{__('content.image')}}</label>
                                <div class="col-md-9">
                                    <div class="custom-file">
                                        <input {{ $readonly ?? '' }} type="file" id="image" name="image" value="{{ old('image')}}" class="custom-file-input">
                                        <label class="custom-file-label" for="image">{{ __('content.choose_file') }}</label>
                                    </div>
                                    @if ($errors->has('image'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('image') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('description', $translatable_fields) || $report_instrument->locale == 'en')
                            <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="description">
                                    @if($technical_extra_sections) {{__('content.technical') }} @else {{__('content.description') }} @endif
                                </label>
                                <div class="col-md-9">
                                    <textarea {{ $readonly ?? '' }} id="description" rows="10" name="description" class="wysiwyg form-control">{{ (old('description')??$report_instrument->description)}}</textarea>
                                    @if ($errors->has('description'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('description') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if($technical_extra_sections)
                            @if(in_array('technical_analysis', $translatable_fields) || $report_instrument->locale == 'en')
                                @php
                                    $technical_analysis_data =  old('technical_analysis') ?? $report_instrument->technical_analysis;
                                    $technical_analysis_data_r_group = $report_instrument->technical_analysis['r_group'];
                                    $technical_analysis_data_s_group = $report_instrument->technical_analysis['s_group'];
                                @endphp

                                <div class="form-group row {{ $errors->has('technical_analysis.r_group.0')
                                    || $errors->has('technical_analysis.r_group.1')
                                    || $errors->has('technical_analysis.r_group.2') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="technical_analysis">{{__('content.resistance')}}</label>
                                    <div class="col-md-3 col-4">
                                        <input type="text" id="r_0" name="technical_analysis[r_group][]" value="{{ $technical_analysis_data_r_group[0] ?? old('technical_analysis.r_group.0') }}" class="form-control"
                                            placeholder="{{ __('content.r1') }}"/>
                                        @if ($errors->has('technical_analysis.r_group.0'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('technical_analysis.r_group.0') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="col-md-3 col-4">
                                        <input type="text" id="r_1" name="technical_analysis[r_group][]" value="{{ $technical_analysis_data_r_group[1] ?? old('technical_analysis.r_group.1') }}" class="form-control"
                                            placeholder="{{ __('content.r2') }}"/>
                                        @if ($errors->has('technical_analysis.r_group.1'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('technical_analysis.r_group.1') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="col-md-3 col-4">
                                        <input type="text" id="r_2" name="technical_analysis[r_group][]" value="{{ $technical_analysis_data_r_group[2] ?? old('technical_analysis.r_group.2') }}" class="form-control"
                                            placeholder="{{ __('content.r3') }}"/>
                                        @if ($errors->has('technical_analysis.r_group.2'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('technical_analysis.r_group.2') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('technical_analysis.s_group.0')
                                    || $errors->has('technical_analysis.s_group.1')
                                    || $errors->has('technical_analysis.s_group.2') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="technical_analysis">{{__('content.support')}}</label>

                                    <div class="col-md-3 col-4">
                                        <input type="text" id="s1" name="technical_analysis[s_group][]" value="{{ $technical_analysis_data_s_group[0] ?? old('technical_analysis.s_group.0') }}" class="form-control"
                                            placeholder="{{ __('content.s1') }}"/>
                                        @if ($errors->has('technical_analysis.s_group.0'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('technical_analysis.s_group.0') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="col-md-3 col-4">
                                        <input type="text" id="s2" name="technical_analysis[s_group][]" value="{{ $technical_analysis_data_s_group[1] ?? old('technical_analysis.s_group.1') }}" class="form-control"
                                            placeholder="{{ __('content.s2') }}"/>
                                        @if ($errors->has('technical_analysis.s_group.1'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('technical_analysis.s_group.1') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="col-md-3 col-4">
                                        <input type="text" id="s3" name="technical_analysis[s_group][]" value="{{ $technical_analysis_data_s_group[2] ?? old('technical_analysis.s_group.2') }}" class="form-control"
                                            placeholder="{{ __('content.s3') }}"/>
                                        @if ($errors->has('technical_analysis.s_group.2'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('technical_analysis.s_group.2') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if(in_array('outlook', $translatable_fields) || $report_instrument->locale == 'en')
                                <div class="form-group row {{ $errors->has('outlook') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="outlook">{{__('content.outlook')}}</label>
                                    <div class="col-md-9">
                                        <textarea {{ $readonly ?? '' }} id="outlook" rows="10" name="outlook" class="wysiwyg form-control">{{ (old('outlook')??$report_instrument->outlook)}}</textarea>
                                        @if ($errors->has('outlook'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('outlook') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if(in_array('outlook_analysis', $translatable_fields) || $report_instrument->locale == 'en')
                                <div class="list_wrapper">
                                    @php $outlook_analysis_data = old('outlook_analysis') ??  $report_instrument->outlook_analysis; @endphp
                                    @forelse((array) $outlook_analysis_data as $key => $outlook_analysis)
                                        <div class="outlook_analysis">
                                            @php
                                                $err_t_code = "outlook_analysis.$key.title";
                                                $err_v_code = "outlook_analysis.$key.value";
                                            @endphp
                                            <div class="form-group row {{ $errors->has($err_t_code) || $errors->has($err_v_code) ? ' has-error' : '' }}">
                                                @if ($loop->first)
                                                    <label class="col-md-3 label-control" for="outlook_analysis">{{__('content.technical_tools')}}</label>
                                                @endif
                                                <div class="@if ($loop->first) col-md-5 col-6 @else offset-md-3 col-md-4 col-5 @endif">
                                                    <input type="text" id="outlook_analysis" name="outlook_analysis[{{$key}}][title]" value="{{$outlook_analysis['title']}}" class="form-control" placeholder="{{__('content.name')}}"/>
                                                    @if ($errors->has($err_t_code))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first($err_t_code) }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="@if ($loop->first) col-md-4 col-6 @else col-md-4 col-5 @endif">
                                                    <input type="text" id="outlook_analysis" name="outlook_analysis[{{$key}}][value]" value="{{$outlook_analysis['value']}}" class="form-control" placeholder="{{__('content.timeframe')}}"/>
                                                    @if ($errors->has($err_v_code))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first($err_v_code) }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                                @if (!$loop->first)
                                                    <div class="col-md-1 col-2">
                                                        <button class="btn btn-danger btn-block list_remove_button" type="button">-</button>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <div class="outlook_analysis">
                                            <div class="form-group row {{ $errors->has('outlook_analysis') ? ' has-error' : '' }}">
                                                <label class="col-md-3 label-control" for="outlook_analysis">{{__('content.technical_tools')}}</label>
                                                <div class="col-md-4 col-6">
                                                    <input  type="text" id="outlook_analysis" name="outlook_analysis[0][title]" class="form-control" placeholder="{{__('content.name')}}"/>
                                                    @if ($errors->has('outlook_analysis'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('outlook_analysis') }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="col-md-5 col-6">
                                                    <input  type="text" id="outlook_analysis" name="outlook_analysis[0][value]" class="form-control" placeholder="{{__('content.timeframe')}}"/>
                                                    @if ($errors->has('outlook_analysis'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('outlook_analysis') }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforelse
                                </div>

                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <button class="btn btn-success list_add_button" type="button" data-name-translate="{{__('content.name')}}" data-value-translate="{{__('content.timeframe')}}">
                                            {{ __('content.add_more') }}
                                        </button>
                                    </div>
                                </div>
                            @endif
                        @endif

                        @if(!$technical_extra_sections)
                            @if(in_array('columns', $translatable_fields) || $report_instrument->locale == 'en')
                                <div class="form-group row {{ $errors->has('columns') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="columns">{{ __('content.display_mode') }}</label>
                                    <div class="col-md-9">
                                        @foreach($no_columns as $columns_id=>$columns_name)
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input {{ $readonly ?? '' }} id="{{ $columns_name }}" class="custom-control-input" type="radio" name="columns" value="{{$columns_id}}" @if(old('columns')=="$columns_id" || empty(old('columns')) && $report_instrument->columns == $columns_id) checked @endif>
                                                <label class="custom-control-label" for="{{ $columns_name }}"> {{$columns_name}}</label>
                                            </div>
                                        @endforeach
                                        @if ($errors->has('columns'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('columns') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif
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

@endsection
