@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset($readonly) {{__('content.show_seo') }} @else {{__('content.edit_seo') }}  @endisset</h4>
                        <div class="heading-elements">
                            <x-language-translatable-switcher :model="$seo"/>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('seos.update', $seo->id) }}"  method="POST" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                {{ method_field('PUT') }}
                                <input name="locale" type="hidden" value="{{ $seo->locale }}">
                                <div class="form-body">

                                    @if(in_array('title', $translatable_fields) || $seo->locale == 'en')
                                        <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="title">{{__('content.title')}}</label>
                                            <div class="col-md-9">
                                                <input {{ $readonly ?? '' }} type="text" name="title" value="{{ (old('title')) ?: $seo->title }}" class="form-control">
                                                @if ($errors->has('title'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('title') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('description', $translatable_fields) || $seo->locale == 'en')
                                        <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="description">{{__('content.description')}}</label>
                                            <div class="col-md-9">
                                                <textarea {{ $readonly ?? '' }} rows="4" name="description" class="form-control">{{ (old('description')) ?: $seo->description }}</textarea>
                                                @if ($errors->has('description'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('description') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('keywords', $translatable_fields) || $seo->locale == 'en')
                                        <div class="form-group row {{ $errors->has('keywords') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="keywords">{{__('content.keywords')}}</label>
                                            <div class="col-md-9">
                                                <input {{ $readonly ?? '' }} type="text" name="keywords" class="form-control" value="{{ (old('keywords')) ?: $seo->keywords }}" />
                                                @if ($errors->has('keywords'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('keywords') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('image', $translatable_fields) || $seo->locale == 'en')
                                        <div class="form-group row {{ $errors->has('image') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="image">{{__('content.image')}}</label>
                                            <div class="col-md-9">
                                                <div class="custom-file">
                                                    <input {{ $readonly ?? '' }} type="file" id="image" name="image" value="{{ old('image')}}" class="custom-file-input">
                                                    <label class="custom-file-label" for="image">{{ __('content.choose_file') }}</label>
                                                </div>
                                                @if ($errors->has('image'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('image') }}</strong>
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

