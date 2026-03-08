@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset($readonly) {{__('content.show_answer_details') }} @else {{__('content.edit_asic_answers') }}  @endisset</h4>
                        <div class="heading-elements">
                            <x-language-translatable-switcher :model="$asicAnswers"/>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('asic-answers.update', $asicAnswers->id) }}" method="POST" id="asic-answer-form">
                                @csrf
                                <div class="form-body">
                                   @method('PUT')
                                    <input name="locale" type="hidden" value="{{ $asicAnswers->locale }}">

                                    @if(in_array('asic_question_id', $translatable_fields) || $asicAnswers->locale == 'en')
                                        <div class="form-group row {{ $errors->has('asic_question_id') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="asic_question_id">{{__('content.asic_questions_id') }} </label>
                                            <div class="col-md-9">
                                                <select {{ $readonly ?? '' }} id="asic_question_id" name="asic_question_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.asic_questions_id')}}" title="{{__('content.asic_questions_id')}}">
                                                    <option value="">{{__('content.asic_questions_id')}}</option>
                                                    @foreach($asic_questions as $asic_question)
                                                    <option value="{{$asic_question->id}}"
                                                        @if(old('asic_question_id')==$asic_question->id
                                                        || empty(old('asic_question_id')) && $asicAnswers->asic_question_id ==
                                                        $asic_question->id)selected
                                                        @endif>{{$asic_question->question}}</option>
                                                    @endforeach
                                                </select>
                                                @if ($errors->has('asic_question_id'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('asic_question_id') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('question_answer', $translatable_fields) || $asicAnswers->locale == 'en')
                                        <div class="form-group row {{ $errors->has('question_answer') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="question_answer">{{__('content.question_answer')}}</label>
                                                <div class="col-md-9">
                                                <input {{ $readonly ?? '' }} type="text" id="question_answer" name="question_answer" value="{{ (old('question_answer')) ?: $asicAnswers->question_answer }}" class="form-control">
                                                @if ($errors->has('question_answer'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('question_answer') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('correct', $translatable_fields) || $asicAnswers->locale == 'en')
                                        <div class="form-group row {{ $errors->has('correct') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="correct">{{ __('content.correct') }}</label>
                                            <div class="col-md-9">
                                                <select {{ $readonly ?? '' }} id="correct" name="correct" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.correct') }}" title="{{ __('content.correct') }}">
                                                    <option value="">{{ __('content.correct') }}</option>
                                                    <option value="1" {{ $asicAnswers->correct  == '1' ? "selected" : "" }}> {{__('content.yes')}}</option>
                                                    <option value="0" {{ $asicAnswers->correct  == '0' ? "selected" : "" }}> {{__('content.no')}}</option>
                                                </select>
                                                @if ($errors->has('correct'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('correct') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('correct', $translatable_fields) || $asicAnswers->locale == 'en')
                                        <div class="form-group row {{ $errors->has('score') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="score">{{__('content.score')}}</label>
                                                <div class="col-md-9">
                                                <input type="text" id="score" name="score" value="{{ (old('score')) ?: $asicAnswers->score }}" class="form-control">
                                                @if ($errors->has('score'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('score') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif 

                                    <div class="form-group row {{ $errors->has('is_text') ? ' has-error' : '' }}">
                                        <div class="offset-md-3 col-md-9">
                                            <div class="custom-control custom-checkbox custom-control-inline">
                                                <input {{ $readonly ?? '' }} type="checkbox" value="1" class="custom-control-input" id="is_text" name="is_text"
                                                       @if ((old('is_text') && old('is_text') == '1') || $asicAnswers->is_text) checked @endif>
                                                <label class="custom-control-label" for="is_text">{{__('content.is_text')}}</label>
                                            </div>
                                            @if ($errors->has('is_text'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('is_text') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    @if(in_array('is_selected', $translatable_fields) || $asicAnswers->locale == 'en')
                                        <div class="form-group row {{ $errors->has('is_selected') ? ' has-error' : '' }}">
                                            <div class="offset-md-3 col-md-9">
                                                <div class="custom-control custom-checkbox custom-control-inline">
                                                    <input {{ $readonly ?? '' }} type="checkbox" value="1" class="custom-control-input" id="is_selected" name="is_selected" 
                                                           @if ((old('is_selected') && old('is_selected') == '1') || $asicAnswers->is_selected) checked @endif >
                                                    <label class="custom-control-label" for="is_selected">{{__('content.is_selected')}}</label>
                                                </div>
                                                @if ($errors->has('is_selected'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('is_selected') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('select_question_id', $translatable_fields) || $asicAnswers->locale == 'en')
                                        <div class="form-group row select_question_id {{ $errors->has('select_question_id') ? ' has-error' : '' }}" style="display: none">
                                            <label class="col-md-3 label-control" for="select_question_id">{{__('content.asic_questions_id')}}</label>
                                                <div class="col-md-9">
                                                <select {{ $readonly ?? '' }} id="select_question_id" name="select_question_id" 
                                                        class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.asic_questions_id')}}" 
                                                        title="{{__('content.asic_questions_id')}}"
                                                        data-answer-id="{{ $asicAnswers->asic_answer ?? null }}"
                                                        >
                                                    <option value="">{{ __('content.asic_questions_id') }}</option>
                                                    @foreach($asic_questions as $asic_question)
                                                        <option value="{{$asic_question->id}}" @if(old('select_question_id')==$asic_question->id
                                                        || empty(old('select_question_id')) && $asicAnswers->select_question_id ==
                                                        $asic_question->id) selected @endif>{{$asic_question->question}}</option>
                                                    @endforeach
                                                </select>
                                                @if ($errors->has('select_question_id'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('select_question_id') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('asic_answer', $translatable_fields) || $asicAnswers->locale == 'en')
                                        <div class="form-group row select_answer_id {{ $errors->has('asic_answer') ? ' has-error' : '' }}" style="display: none">
                                            <label class="col-md-3 label-control" for="asic_answer">{{__('content.question_answer')}}</label>
                                                <div class="col-md-9">
                                                <select id="asic_answer" name="asic_answer" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.question_answer')}}" title="{{__('content.question_answer')}}">
                                                    <option value="">{{ __('content.question_answer') }}</option>
                                                </select>
                                                @if ($errors->has('asic_answer'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('asic_answer') }}</strong>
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
