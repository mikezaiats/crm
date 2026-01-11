@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) f{{__('content.show_report_types') }} @else f{{__('content.edit_report_types') }} @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$makeRebortsType"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" enctype="multipart/form-data" action="{{ route('market-report-types.update', $makeRebortsType->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}
                    <input name="locale" type="hidden" value="{{ $makeRebortsType->locale }}">
                    <div class="form-body">

                        @if(in_array('type', $translatable_fields) || $makeRebortsType->locale == 'en')
                            <div class="form-group row {{ $errors->has('type') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="type">{{__('content.types')}}</label>
                                <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="type" name="type" value="{{ (old('type')) ?: $makeRebortsType->type }}" class="form-control">
                                    @if ($errors->has('type'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('type') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('display_name', $translatable_fields) || $makeRebortsType->locale == 'en')
                            <div class="form-group row {{ $errors->has('display_name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="type">{{__('content.display_name')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="display_name" name="display_name" value="{{ (old('display_name')) ?: $makeRebortsType->display_name }}" class="form-control">
                                    @if ($errors->has('display_name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('display_name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('thumbnail', $translatable_fields) || $makeRebortsType->locale == 'en')
                            <div class="form-group row {{ $errors->has('thumbnail') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="user_id">{{__('content.thumbnail')}}</label>
                                <div class="col-md-9">
                                    <div class="custom-file">
                                        <input {{ $readonly ?? '' }} type="file" id="thumbnail" name="thumbnail" value="{{ old('thumbnail')}}" class="custom-file-input">
                                        <label class="custom-file-label" for="thumbnail">{{ __('content.choose_file') }}</label>
                                    </div>
                                    @if ($errors->has('thumbnail'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('thumbnail') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('multi_section', $translatable_fields) || $makeRebortsType->locale == 'en')
                            <div class="form-group row {{ $errors->has('multi_section') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.multi_section')}}</label>
                                <div class="col-md-9">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} value="1" type="radio" class="custom-control-input" id="multi_section_yes" name="multi_section" @if(old('multi_section') && old('multi_section') =='1') checked @elseif ( $makeRebortsType->multi_section == '1') checked @endif>
                                        <label class="custom-control-label" for="multi_section_yes">{{__('content.yes')}}</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input  value="0" type="radio" class="custom-control-input" id="multi_section_no" name="multi_section" @if(old('multi_section') && old('multi_section') =='0') checked @elseif ( $makeRebortsType->multi_section == '0') checked @endif>
                                        <label class="custom-control-label" for="multi_section_no">{{__('content.no')}}</label>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if(in_array('mailable', $translatable_fields) || $makeRebortsType->locale == 'en')
                            <div class="form-group row {{ $errors->has('mailable') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.mailable')}}</label>
                                <div class="col-md-9">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} value="1" type="radio" class="custom-control-input" id="mailable_yes" name="mailable" @if(old('mailable') && old('mailable') =='1') checked @elseif ( $makeRebortsType->mailable == '1') checked @endif>
                                        <label class="custom-control-label" for="mailable_yes">{{__('content.yes')}}</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input  value="0" type="radio" class="custom-control-input" id="mailable_no" name="mailable" @if(old('mailable') && old('mailable') =='0') checked @elseif ( $makeRebortsType->mailable == '0') checked @endif>
                                        <label class="custom-control-label" for="mailable_no">{{__('content.no')}}</label>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if(in_array('status', $translatable_fields) || $makeRebortsType->locale == 'en')
                            <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="status">{{ __('content.status') }}</label>
                                <div class="col-md-9">
                                    @foreach($statuses as $status_id=>$status_name)
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }} id="{{ $status_name }}" class="custom-control-input" type="radio" name="status" value="{{$status_id}}" @if(old('status')=="$status_id" || empty(old('status')) && $makeRebortsType->status == $status_id) checked @endif>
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
