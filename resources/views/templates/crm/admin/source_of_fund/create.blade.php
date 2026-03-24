@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.create') }} {{ __('content.questions') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form name='questions' class="form-horizontal" action="{{ route('source-of-funds.store') }}" method="POST"
                    enctype="multipart/form-data">
                    <div class="form-body">
                        @csrf

                        <div class="form-group row {{ $errors->has('affiliate_website_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="affiliate_website_id">{{__('content.affiliate_website')}}</label>
                            <div class="col-md-8">
                                <select id="affiliate_website_id" name="affiliate_website_id[]" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.select_affiliate') }}" title="{{ __('content.select_affiliate') }}" multiple>
                                    <option value="">{{ __('content.select_affiliate') }}</option>
                                    @foreach($affiliate_websites as $aff)
                                        <option value="{{$aff->id}}" @if(old('affiliate_website_id') == $aff->id) selected @endif>{{$aff->name}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('affiliate_website_id'))
                                    <span class="help-block">
                                                <strong>{{ $errors->first('affiliate_website_id') }}</strong>
                                            </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row @error('name') has-error @enderror">
                            <label class="col-md-3 label-control" for="content">{{ __('content.name') }}</label>
                            <div class="col-md-8">
                                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control">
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
                                                    name="type" value="{{ $type }}" @if (old('type') == $type) checked @endif>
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
                                            <input type="checkbox" class="custom-control-input" id="is_required"
                                                name="is_required" value="1" @if (old('is_required')) checked @endif>
                                            <label class="custom-control-label"
                                                for="is_required">{{ __('content.required') }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="inputs" class="answers_section">
                            <div class="form-group mt-3 row">
                                <label class="col-md-3 label-control">{{ __('content.answers') }}</label>
                                <div class="col-md-9">
                                    <div class="row">
                                        <div class="col-md-3 mb-2 mb-md-0">
                                            <input type="text" name="answers[0]" value="{{ old('answers.0') ?? '' }}" class="form-control">
                                            @error('answers.0')
                                                <span class="help-block"><strong>{{ $message }}</strong></span>
                                            @enderror
                                        </div>
                                        <div class="col-md-3 mb-2 mb-md-0">
                                            <input type="text" name="placeholders[0]" value="{{ old('placeholders.0') ?? 'Please specify' }}" class="form-control">
                                            @error('placeholders.0')
                                                <span class="help-block"><strong>{{ $message }}</strong></span>
                                            @enderror
                                        </div>
                                        <div class="col-md-2 mb-2 mb-md-0">
                                            <input type="number" name="scores[0]" value="{{ old('scores.0') ?? 0 }}" class="form-control" min="0">
                                            @error('scores.0')
                                                <span class="help-block"><strong>{{ $message }}</strong></span>
                                            @enderror
                                        </div>
                                        <div class="col-12 col-md-3 d-flex align-items-center">
                                            <div class="custom-control custom-checkbox custom-control-inline">
                                                <input type="checkbox" class="custom-control-input" id="is_text_0"
                                                    name="is_text[0]" value="1" @checked(old('is_text.0'))>
                                                <label class="custom-control-label" for="is_text_0">{{ __('content.required_extra_input') }}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if (old('answers') && count(old('answers')) > 1)
                                @foreach (old('answers') as $index => $answer)
                                    @if ($index != 0)
                                        <div class="form-group row answer-row" data-index="{{ $index }}">
                                            <div class="col-md-9 offset-md-3">
                                                <div class="row align-items-center">
                                                    <div class="col-md-3 mb-2 mb-md-0">
                                                        <input type="text" name="answers[{{ $index }}]" value="{{ $answer }}" class="form-control">
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('answers.' . $index) }}</strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-md-3 mb-2 mb-md-0">
                                                        <input type="text" name="placeholders[{{ $index }}]" value="{{ old('placeholders.' . $index, 'Please specify') }}" class="form-control">
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('placeholders.' . $index) }}</strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-md-2 mb-2 mb-md-0">
                                                        <input type="number" name="scores[{{ $index }}]" value="{{ old('scores.' . $index, 0) }}" class="form-control" min="0">
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('scores.' . $index) }}</strong>
                                                        </span>
                                                    </div>
                                                    <div class="col-12 col-md-3 d-flex align-items-center">
                                                        <div class="custom-control custom-checkbox custom-control-inline">
                                                            <input type="checkbox" class="custom-control-input"
                                                                id="is_text_{{ $index }}" name="is_text[{{ $index }}]"
                                                                value="1" @checked(old("is_text.$index"))>
                                                            <label class="custom-control-label" for="is_text_{{ $index }}">{{ __('content.required_extra_input') }}</label>
                                                        </div>
                                                        <a class="source_of_fund_add_remove_row ml-2 text-danger">
                                                            <i class="la la-3x la-trash"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>

                    <div class="form-group row answers_section mt-1">
                        <div class="col-md-9 offset-md-3">
                            <a href="javascript:void(0)" class="btn btn-success text-white source_of_fund_add_new_input" id="addRow">
                                <i class="la la-plus"></i>
                                <span class="d-lg-inline-block d-none">{{ __('content.add') }}</span>
                            </a>
                        </div>
                    </div>

                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit"
                                    class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
