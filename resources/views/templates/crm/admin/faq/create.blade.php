@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.create_FAQ')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('faqs.store') }}" method="POST" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <div class="form-body">
                                    @if (count($faq_categories) > 0)
                                        <div class="form-group row {{ $errors->has('faq_category_id') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="faq_category_id">{{__('content.category')}}</label>
                                                <div class="col-md-9">
                                                <select id="faq_category_id" name="faq_category_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.category')}}" title="{{__('content.category')}}">
                                                    <option value="">{{ __('content.category') }}</option>
                                                    @foreach($faq_categories as $category)
                                                    <option value="{{$category->id}}" @if(old('faq_category_id')==$category->id)
                                                    selected
                                                    @endif>{{$category->name}}</option>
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

                                    <div class="form-group row {{ $errors->has('question') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="question">{{__('content.question')}}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="question" name="question" value="{{ old('question')}}" class="form-control">
                                            @if ($errors->has('question'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('question') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('answer') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="answer">{{__('content.answer')}}</label>
                                        <div class="col-md-9">
                                            <textarea rows="4" name="answer" class="wysiwyg form-control">{{ (old('answer')) }}</textarea>
                                            @if ($errors->has('answer'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('answer') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('featured') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="featured">{{__('content.featured')}}</label>
                                        <div class="col-md-9">
                                            <select id="featured" name="featured" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.featured')}}" title="{{__('content.featured')}}">
                                                <option value="">{{ __('content.featured') }}</option>
                                                <option @if (old('featured') == '1') selected @endif value="1">{{ __('content.yes') }}</option>
                                                <option @if (old('featured') == '0') selected @endif value="0">{{ __('content.no') }}</option>
                                            </select>
                                            @if ($errors->has('featured'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('featured') }}</strong>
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
            </div>
        </div>
    </section>

@endsection
