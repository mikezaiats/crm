@extends('templates.crm.layout')
@section('content')

<div class="card">
    <div class="card-header">
        <h4 class="card-title">{{__('content.create') }} {{__('content.dependency_question')}}</h4>
    </div>
    <div class="card-content">
        <div class="card-body">
            <form id="dependency-question" class="form-horizontal" action="{{ route('question-dependencies.store') }}" method="POST" enctype="multipart/form-data">
                <div class="form-body">
                    {{ csrf_field() }}

                    <input type="hidden" name="referrer" value="{{ $referrer ?? '' }}">

                    <div class="form-group row {{ $errors->has('asic_question_id') ? ' has-error' : '' }} asic_question">
                        <label class="col-md-3 label-control" for="asic_question_id">{{__('content.ASIC_questions_id')}}</label>
                        <div class="col-md-9">
                            <select id="asic_question_id" name="question_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.ASIC_questions_id')}}" title="{{__('content.ASIC_questions_id')}}">
                                <option value="">{{ __('content.ASIC_questions_id') }}</option>
                                @foreach($asic_questions as $asic_question)
                                <option value="{{$asic_question->id}}" @if(old('asic_question_id')==$asic_question->id)
                                    selected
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

                    <div class="form-group row {{ $errors->has('asic_answer') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="asic_answer">{{__('content.ASIC_answers_list')}}</label>
                        <div class="col-md-9">
                            <select name="answer_id" id="asic_answer" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.ASIC_answers_list') }}"
                                title="{{ __('content.ASIC_answers_list') }}">
                                <option value="">{{ __('content.ASIC_answers_list') }}</option>
                            </select>
                            @if ($errors->has('asic_answer'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('asic_answer') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('dependent_question_id') ? ' has-error' : '' }} dependent_question">
                        <label class="col-md-3 label-control" for="dependent_question_id">{{__('content.dependency_question')}}</label>
                        <div class="col-md-9">
                            <select id="dependent_question_id" name="dependent_question_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.dependency_question')}}" title="{{__('content.dependency_question')}}">
                                <option value="">{{ __('content.dependency_question') }}</option>
                                @foreach($asic_questions as $asic_question)
                                <option value="{{$asic_question->id}}" @if(old('dependent_question_id')==$asic_question->id)
                                    selected
                                    @endif>{{$asic_question->question}}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('dependent_question_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('dependent_question_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('dependent_answer_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="dependent_answer_id">{{__('content.dependency_answer')}}</label>
                        <div class="col-md-9">
                            <select name="dependent_answer_id" id="dependent_answer_id" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.dependency_answer') }}"
                                title="{{ __('content.dependency_answer') }}">
                                <option value="">{{ __('content.dependency_answer') }}</option>
                            </select>
                            @if ($errors->has('dependent_answer_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('dependent_answer_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('dependent_question_id_second') ? ' has-error' : '' }} dependent_question_second">
                        <label class="col-md-3 label-control" for="dependent_question_id_second">{{__('content.dependency_question_second')}}</label>
                        <div class="col-md-9">
                            <select id="dependent_question_id_second" name="dependent_question_id_second" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.dependency_question_second')}}" title="{{__('content.dependency_question_second')}}">
                                <option value="">{{ __('content.dependency_question') }}</option>
                                @foreach($asic_questions as $asic_question)
                                <option value="{{$asic_question->id}}" @if(old('dependent_question_id_second')==$asic_question->id)
                                    selected
                                    @endif>{{$asic_question->question}}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('dependent_question_id_second'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('dependent_question_id_second') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('dependent_answer_id_second') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="dependent_answer_id_second">{{__('content.dependency_answer')}}</label>
                        <div class="col-md-9">
                            <select name="dependent_answer_id_second" id="dependent_answer_id_second" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.dependency_answer_second') }}"
                                title="{{ __('content.dependency_answer_second') }}">
                                <option value="">{{ __('content.dependency_answer_second') }}</option>
                            </select>
                            @if ($errors->has('dependent_answer_id_second'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('dependent_answer_id_second') }}</strong>
                                </span>
                            @endif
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

@endsection
