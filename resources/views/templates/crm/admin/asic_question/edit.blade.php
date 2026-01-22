@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_eligibility_question_details') }} @else {{__('content.edit_eligibility_question') }} @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$asicQuestions"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form  class="form-horizontal" action="{{ route('asic-questions.update', $asicQuestions->id) }}" method="POST">
                    <div class="form-body">
                        @csrf
                        {{ method_field('PUT') }}
                        <input name="locale" type="hidden" value="{{ $asicQuestions->locale }}">

                        @if(in_array('question', $translatable_fields) || $asicQuestions->locale == 'en')
                            <div class="form-group row {{ $errors->has('question') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="question">{{__('content.question')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="question" name="question" value="{{ (old('question')) ?: $asicQuestions->question }}" class="form-control">
                                    @if ($errors->has('question'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('question') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                         @if(in_array('question', $translatable_fields) || $asicQuestions->locale == 'en')
                            <div class="form-group row {{ $errors->has('note') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="note">{{__('content.note')}}</label>
                                <div class="col-md-9">
                                    <textarea {{ $readonly ?? '' }} id="note" name="note" class="form-control" rows="4" placeholder="{{ __('content.note') }}">{{ (old('note')) ?: $asicQuestions->note }}</textarea>
                                    @if ($errors->has('note'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('note') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('type', $translatable_fields) || $asicQuestions->locale == 'en')
                            <div class="form-group row {{ $errors->has('type') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="type">{{__('content.type')}}</label>
                                <div class="col-md-9">
                                    @foreach($types as $type_id=>$type)
                                        <div class="custom-control custom-radio custom-control">
                                            <input {{ $readonly ?? '' }} id="type_{{ $type_id }}" class="custom-control-input" type="radio" name="type" value="{{ $type_id }}"
                                                    @if ((old('type') && old('type') == $type_id) || $asicQuestions->type == $type_id ) checked @endif
                                            />
                                            <label class="custom-control-label" for="type_{{ $type_id }}"> {{ $type }}</label>
                                        </div>
                                    @endforeach
                                    @if ($errors->has('type'))
                                            <span class="help-block">
                                    <strong>{{ $errors->first('type') }}</strong>
                                </span>
                                        @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('is_numeric', $translatable_fields) || $asicQuestions->locale == 'en')
                            <div class="form-group row {{ $errors->has('is_numeric') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="is_numeric">{{__('content.is_numeric')}}</label>
                                <div class="col-md-9">
                                    <div class="custom-control custom-checkbox custom-control-inline">
                                        <input {{ $readonly ?? '' }} type="checkbox" value="1" class="custom-control-input" id="is_numeric" name="is_numeric"
                                                @if ((old('is_numeric') && old('is_numeric') == '1') || $asicQuestions->is_numeric) checked @endif>
                                        <label class="custom-control-label" for="is_numeric">{{__('content.numeric')}}</label>
                                    </div>
                                    @if ($errors->has('is_numeric'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('is_numeric') }}</strong>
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
