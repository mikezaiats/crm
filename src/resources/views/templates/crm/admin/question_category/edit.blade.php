@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show') }} @else {{__('content.edit') }} @endisset {{__('content.question_category')}}</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$category"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('question-categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}
                        <input name="locale" type="hidden" value="{{ $category->locale }}">

                        @if(in_array('name', $translatable_fields) || $category->locale == 'en')
                            <div class="form-group row @error('name') has-error @enderror">
                                <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
                                <div class="col-md-9">
                                    <div class="input-group">
                                        <input type="text" id="name" name="name" value="{{ old('name') ?? ($category->name) }}" class="form-control" placeholder="{{ __('content.name') }}">
                                    </div>
                                    @error('name')
                                        <span class="help-block">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        @if(in_array('key', $translatable_fields) || $category->locale == 'en')
                            <div class="form-group row @error('key') has-error @enderror">
                                <label class="col-md-3 label-control" for="key">{{ __('content.key') }}</label>
                                <div class="col-md-9">
                                    <div class="input-group">
                                        <input type="text" id="key" name="key" value="{{ old('key') ?? ($category->key) }}" class="form-control" placeholder="{{ __('content.key') }}">
                                    </div>
                                    @error('key')
                                    <span class="help-block">
                                            <strong>{{ $errors->first('key') }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        @if(in_array('status', $translatable_fields) || $category->locale == 'en')
                            <div class="form-group row @error('status') has-error @enderror">
                                <label class="col-md-3 label-control" for="status">{{ __('content.status') }}</label>
                                <div class="col-md-9">
                                        @foreach($statuses as $status_id=>$status)
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input {{ $readonly ?? '' }} id="status_{{ $status_id }}" class="custom-control-input" type="radio" name="status" value="{{ $status_id }}"
                                                       @if(old('status') == $status_id)
                                                       checked
                                                       @elseif(empty(old('status')) && $category->status == $status_id)
                                                       checked
                                                    @endif>
                                                <label class="custom-control-label" for="status_{{ $status_id }}"> {{$status}}</label>
                                            </div>
                                        @endforeach
                                    @error('status')
                                    <span class="help-block">
                                            <strong>{{ $errors->first('status') }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        @if (!$readonly)
                            <div class="form-actions">
                                <div class="row">
                                    <div class="offset-md-3 col-md-9">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection


