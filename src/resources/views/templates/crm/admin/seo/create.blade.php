@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.create_seo')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('seos.store')}}" method="POST" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <div class="form-body">
                                    <div class="form-group row {{ $errors->has('key') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="key">{{__('content.key')}}</label>
                                        <div class="col-md-9">
                                            @php $characters = ['-', '_', '.']; @endphp
                                            <select name="key" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.key') }}" title="{{ __('content.key') }}">
                                                <option value="">{{ __('content.key') }}</option>
                                                @foreach($route_names as $route_name)
                                                    <option value="{{ $route_name }}" @if($route_name == old('key')) selected @endif >{{ str_replace($characters, " ", $route_name) }} {{ __('content.page') }}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('key'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('key') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="title">{{__('content.title')}}</label>
                                        <div class="col-md-9">
                                            <input type="text" name="title" value="{{ (old('title')) }}" class="form-control">
                                            @if ($errors->has('title'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('title') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="description">{{__('content.description')}}</label>
                                        <div class="col-md-9">
                                            <textarea rows="4" name="description" class="form-control">{{ (old('description')) }}</textarea>
                                            @if ($errors->has('description'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('description') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('keywords') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="keywords">{{__('content.keywords')}}</label>
                                        <div class="col-md-9">
                                            <input data-role="tagsinput" type="text" name="keywords" class="form-control" value="{{ (old('keywords')) }}" />
                                            @if ($errors->has('keywords'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('keywords') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('image') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="image">{{__('content.image')}}</label>
                                        <div class="col-md-9">
                                            <div class="custom-file">
                                                <input type="file" id="image" name="image" value="{{ old('image')}}" class="custom-file-input">
                                                <label class="custom-file-label" for="image">{{ __('content.choose_file') }}</label>
                                            </div>
                                            @if ($errors->has('image'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('image') }}</strong>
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
