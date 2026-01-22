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
                      action="{{ route('political-questions.update', $question->id) }}" method="POST"
                      enctype="multipart/form-data">
                    <input name="locale" type="hidden" value="{{ $question->locale }}">
                    <div class="form-body">
                        @csrf
                        {{ method_field('PUT') }}

                        @if(in_array('name', $translatable_fields) || $question->locale == 'en')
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
                        @endif

                        @if(in_array('types', $translatable_fields) || $question->locale == 'en')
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
                        @endif

                        @if(in_array('status', $translatable_fields) || $question->locale == 'en')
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
                        @endif


                        <div id='inputs' class="answers_section">
                            @if (!old('answers') && count($answers) == 0)
                                <div class="form-group mt-3 row ">
                                    <label class="col-md-3 label-control">{{ __('content.answers') }}</label>
                                    <div class="col-md-8">
                                        <div class="row">
                                            <div class="col-12">
                                                <input {{ $readonly ?? '' }} type="text" name="answers[]"
                                                       class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @foreach (old('answers') ?? $answers as $k => $answer)
                                <div class='form-group row'>
                                    <label
                                        class="col-md-3 label-control">{{ $loop->first ? __('content.answers') : null }}</label>
                                    <div class='col-10 col-md-8 '>
                                        <div class='row'>
                                            <div class=' col-12'>
                                                <input {{ $readonly ?? '' }} type='text'
                                                       value="{{ $answer->name ?? $answer }}"
                                                       name='answers[{{ $answer->id ?? $k }}]' class='form-control'>
                                                @error('answers.' . $k)
                                                <span class="help-block">
                                                        <strong>{{ $errors->first('answers.' . $k) }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    @if (!$loop->first)
                                        <a class='d-inline-flex align-items-center remove_row'>
                                            <i class='la la-3x  la-trash text-danger '></i>
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="form-group row answers_section">
                        <div class="col-md-8 offset-3 d-flex justify-content-end">
                            <div class="row">
                                <div class="col-12">
                                    <a target="#inputs" data-child="
                                                    <div class='form-group row'>
                                                        <div class='col-10 col-md-8 offset-md-3'>
                                                            <div class='row'>
                                                                <div class=' col-12'>
                                                                    <input {{ $readonly ?? '' }} type='text' name='answers[]' class='form-control'>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <a  class='d-inline-flex align-items-center remove_row'>
                                                        <i class='la la-3x  la-trash text-danger '></i>
                                                        </a>
                                                    </div>" class="btn btn-success text-white add_new_input ">
                                        <i class="la la-plus"></i>
                                        <span class="d-lg-inline-block d-none">{{ __('content.add') }}</span>
                                    </a>
                                </div>
                            </div>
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
    </div>

@endsection
