@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.create') }}   {{__('content.question')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('political-questions.store') }}" method="POST">
                                @csrf
                                <div class="form-body">

                                    <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                        <div class="col-md-8">
                                            <input type="text" id="name" name="name" value="{{ old('name')}}" class="form-control" placeholder="{{ __('content.political_question') }}">
                                            @if ($errors->has('name'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('name') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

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

                                    <div class="form-group row {{ $errors->has('type') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="type">{{__('content.type')}}</label>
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

                                    <div class="form-group row {{ $errors->has('is_required') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control">{{ __('content.status') }} </label>
                                        <div class="col-md-9">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="custom-control custom-checkbox custom-control-inline">
                                                        <input type="checkbox" class="custom-control-input" id="is_required"
                                                               name="is_required" value="1" @if (old('is_required')) checked @endif>
                                                        <label class="custom-control-label"
                                                               for="is_required">{{ __('content.required') }}</label>
                                                    </div>
                                                    @if ($errors->has('is_required'))
                                                        <span class="help-block">
                                                                <strong>{{ $errors->first('is_required') }}</strong>
                                                            </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div id='inputs' class="answers_section">
                                        <div class="form-group mt-3 row @error('answers.0') has-error @enderror">
                                            <label class="col-md-3 label-control">{{ __('content.answers') }}</label>
                                            <div class="col-md-8">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <input type="text" name="answers[]" value="{{ old('answers')[0] ?? '' }}"
                                                               class="form-control">
                                                        @error('answers.0')
                                                        <span class="help-block">
                                                    <strong>{{ $errors->first('answers.0') }}</strong>
                                                </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @if (old('answers') && count(old('answers')) > 1)
                                            @foreach (old('answers') as $answer)
                                                @if ($loop->index != 0)
                                                    <div class='form-group row'>
                                                        <div class='col-md-8 offset-3'>
                                                            <div class='row'>
                                                                <div class='col-12'>
                                                                    <input type='text' name='answers[]' value='{{ $answer }}'
                                                                           class='form-control'>
                                                                    <span class="help-block">
                                                            <strong>{{ $errors->first('answers.' . $loop->index) }}</strong>
                                                        </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <a class="remove_row">
                                                            <i
                                                                class='la la-3x  la-trash text-danger d-inline-flex align-items-center rounded-circle'></i>
                                                        </a>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @endif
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
                                                                <input type='text' name='answers[]' class='form-control'>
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
