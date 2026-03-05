@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.update') }} {{ __('content.questions') }}</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$question" />
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form name="questions" class="form-horizontal"
                    action="{{ route('source-of-funds.update', $question->id) }}" method="POST"
                    enctype="multipart/form-data">
                    <input name="locale" type="hidden" value="{{ $question->locale }}">
                    <div class="form-body">
                        @csrf
                        @method('PUT')

                        <div class="form-group row @error('name') has-error @enderror">
                            <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
                            <div class="col-md-8">
                                <input {{ $readonly ?? '' }} type="text" id="name" name="name"
                                    value="{{ old('name') ?? $question->name }}" class="form-control">
                                @error('name')
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 label-control">{{ __('content.types') }} </label>
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-12">
                                        @foreach ($types as $type)
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" class="custom-control-input" id="{{ $type }}"
                                                    name="type" value="{{ $type }}" @if (old('type') == $type || (!old('type') && $question->type == $type)) checked @endif>
                                                <label class="custom-control-label"
                                                    for="{{ $type }}">{{ __("content.$type") }}</label>
                                            </div>
                                        @endforeach
                                        @error('type')
                                            <span class="help-block">
                                                <strong>{{ $errors->first('type') }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 label-control">{{ __('content.status') }} </label>
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="custom-control custom-checkbox custom-control-inline">
                                            <input {{ $readonly ?? '' }} type="checkbox" class="custom-control-input"
                                                id="is_required" name="is_required" value="1" @if (old('is_required') || $question->is_required == '1') checked @endif>
                                            <label {{ $readonly ?? '' }} class="custom-control-label"
                                                for="is_required">{{ __('content.required') }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="inputs" class="answers_section">
                            @if (!old('answers') && count($answers) == 0)
                                <div class="form-group mt-3 row answer-row" data-index="0">
                                    <label class="col-12 col-md-3 label-control">{{ __('content.answers') }}</label>
                                    <div class="col-12 col-md-9">
                                        <div class="row align-items-center">
                                            <div class="col-12 col-md-3 mb-2 mb-md-0">
                                                <input type="text" name="answers[0]" class="form-control">
                                            </div>
                                            <div class="col-12 col-md-3 mb-2 mb-md-0">
                                                <input type="text" name="placeholders[0]" class="form-control">
                                            </div>
                                            <div class="col-12 col-md-2 mb-2 mb-md-0">
                                                <input type="text" name="scores[0]" value="0" class="form-control">
                                            </div>
                                            <div class="col-12 col-md-3 mb-2 mb-md-0">
                                                <div class="custom-control custom-checkbox custom-control-inline">
                                                    <input type="hidden" name="is_text[0]" value="0">
                                                    <input type="checkbox" class="custom-control-input" id="is_text_0" name="is_text[0]" value="1">
                                                    <label class="custom-control-label" for="is_text_0">{{ __('content.required_extra_input') }}</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @foreach (old('answers') ?? $answers as $k => $answer)
                                @php
                                    $answerName = is_object($answer) ? $answer->name : $answer;
                                    $answerId = is_object($answer) ? $answer->id : $k;
                                    $isTextChecked = old("is_text.$answerId") ?? (is_object($answer) ? $answer->is_text : false);
                                    $placeholder = old("placeholders.$answerId") ?? (is_object($answer) ? $answer->placeholder : null) ?? 'Please specify';
                                @endphp

                                <div class="form-group row answer-row" data-index="{{ $answerId }}">
                                    <label class="col-12 col-md-3 label-control">{{ $loop->first ? __('content.answers') : null }}</label>
                                    <div class="col-12 col-md-9">
                                        <div class="row align-items-center">
                                            <div class="col-12 col-md-3 mb-2 mb-md-0">
                                                <input type="text" name="answers[{{ $answerId }}]" value="{{ $answerName }}" class="form-control">
                                                @error("answers.$answerId")
                                                    <span class="help-block"><strong>{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                            <div class="col-12 col-md-3 mb-2 mb-md-0">
                                                <input type="text" name="placeholders[{{ $answerId }}]" value="{{ $placeholder }}" class="form-control">
                                                @error("placeholders.$answerId")
                                                    <span class="help-block"><strong>{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                            <div class="col-12 col-md-2 mb-2 mb-md-0">
                                                <input type="text" name="scores[{{ $answerId }}]" value="{{ old("scores.$answerId") ?? (is_object($answer) ? $answer->score : 0) }}" class="form-control">
                                                @error("scores.$answerId")
                                                    <span class="help-block"><strong>{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                            <div class="col-12 col-md-3 d-flex align-items-center">
                                                <div class="custom-control custom-checkbox custom-control-inline">
                                                    <input type="hidden" name="is_text[{{ $answerId }}]" value="0">
                                                    <input type="checkbox" class="custom-control-input" id="is_text_{{ $answerId }}" name="is_text[{{ $answerId }}]" value="1" @checked($isTextChecked)>
                                                    <label class="custom-control-label" for="is_text_{{ $answerId }}">{{ __('content.required_extra_input') }}</label>
                                                </div>
                                                @if(!$loop->first)
                                                    <a class="source_of_fund_add_remove_row ml-2 text-danger small">
                                                        <i class="la la-3x la-trash"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="form-group row answers_section mt-1">
                        <div class="col-md-8 offset-md-3">
                            <a href="javascript:void(0)" class="btn btn-success text-white source_of_fund_add_new_input" id="addRow">
                                <i class="la la-plus"></i>
                                <span class="d-lg-inline-block d-none">{{ __('content.add') }}</span>
                            </a>
                        </div>
                    </div>

                    @if (!$readonly)
                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit"
                                        class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

@endsection
