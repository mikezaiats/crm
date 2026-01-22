@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_faqs') }} @else {{__('content.update_faqs') }}  @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$faq"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('faqs.update', $faq->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}
                        <input name="locale" type="hidden" value="{{ $faq->locale }}">

                        @if (count($faq_categories) > 0)
                            @if(in_array('faq_category_id', $translatable_fields) || $faq->locale == 'en')
                                <div class="form-group row {{ $errors->has('faq_category_id') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="faq_category_id">{{__('content.category') }} </label>
                                    <div class="col-md-9">
                                        <select {{ $readonly ?? '' }} id="faq_category_id" name="faq_category_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.category')}}" title="{{__('content.category')}}">
                                            <option value="">{{ __('content.category') }}</option>
                                            @foreach($faq_categories as $category)
                                            <option value="{{$category->id}}"
                                                @if(old('faq_category_id')==$category->id|| empty(old('faq_category_id')) && $faq->faq_category_id ==$category->id)selected
                                                @endif>{{$category->name}}
                                            </option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('faq_category_id'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('faq_category_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        @endif

                        @if(in_array('question', $translatable_fields) || $faq->locale == 'en')
                            <div class="form-group row {{ $errors->has('question') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="question">{{__('content.question')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="question" name="question" value="{{ (old('question')??$faq->question)}}" class=" form-control">
                                    @if ($errors->has('question'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('question') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('answer', $translatable_fields) || $faq->locale == 'en')
                            <div class="form-group row {{ $errors->has('answer') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="answer">{{__('content.answer')}}</label>
                                <div class="col-md-9">
                                    <textarea {{ $readonly ?? '' }} rows="4" name="answer" class="wysiwyg form-control">{{ (old('answer')) ?: $faq->answer }}</textarea>
                                    @if ($errors->has('answer'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('answer') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('featured', $translatable_fields) || $faq->locale == 'en')
                            <div class="form-group row {{ $errors->has('featured') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="featured">{{ __('content.featured') }}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="featured" name="featured" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.featured') }}" title="{{ __('content.featured') }}">
                                        <option value="">{{ __('content.featured') }}</option>
                                        <option value="1" {{ $faq->featured  == '1' ? "selected" : "" }}> {{__('content.yes')}}</option>
                                        <option value="0" {{ $faq->featured  == '0' ? "selected" : "" }}> {{__('content.no')}}</option>
                                    </select>
                                    @if ($errors->has('featured'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('featured') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('websites', $translatable_fields) || $faq->locale == 'en')
                            <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                                <div class="col-md-9">
                                    @foreach($all_websites as $website)
                                        <div class="custom-control custom-checkbox">
                                            <input {{ $readonly ?? '' }} @if($faq->websites && in_array($website->id, $faq->websites)) checked @endif name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}">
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
