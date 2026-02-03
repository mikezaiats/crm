@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.portfolio')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form enctype='multipart/form-data' id="portfolio" class="form-horizontal" action="{{ route('portfolios.update', $portfolio->id) }}" method="POST">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}

                        <div class="form-group row {{ $errors->has('avatar_path') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="avatar_path">
                                {{ __('content.avatar') }}
                            </label>

                            <div class="col-md-9">
                                <div class="custom-file">
                                    <input type="file" id="avatar_path" name="avatar_path" class="custom-file-input" accept="image/*">
                                    <label class="custom-file-label" for="avatar_path"> {{ __('content.choose_file') }}</label>
                                </div>

                                @if (!empty($portfolio->avatar_path))
                                    <div class="mt-1 d-flex align-items-center">
                                        <img src="{{ asset('storage/uploads/' . $portfolio->avatar_path) }}"
                                            alt="Avatar"
                                            class="img-thumbnail"
                                            style="height: 80px; width: auto;"
                                        >
                                    </div>
                                @endif

                                @if ($errors->has('avatar_path'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('avatar_path') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('slug') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="slug">{{__('content.slug')}}</label>
                            <div class="col-md-9">
                                <input id="slug" type="text" name="slug" class="form-control" value="{{ old('slug', $portfolio->slug) }}">
                                @if ($errors->has('slug'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('slug') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input type="text" name="name" class="form-control" value="{{ old('name', $portfolio->name) }}">
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="title">{{__('content.title')}}</label>
                            <div class="col-md-9">
                                <input type="text" name="title" class="form-control" value="{{ old('title', $portfolio->title) }}">
                                @if ($errors->has('title'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('title') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('location') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="location">{{__('content.location')}}</label>
                            <div class="col-md-9">
                                <input type="text" name="location" class="form-control" value="{{ old('location', $portfolio->location) }}">
                                @if ($errors->has('location'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('location') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        @foreach ($contact_types as $contact_type)
                        @php $field = "contact_info.$contact_type"; @endphp
                            <div class="form-group row {{ $errors->has($field) ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="contact_type">{{__('content.' . $contact_type)}}</label>
                                <div class="col-md-9">
                                    <input type="text" name="contact_info[{{ $contact_type }}]" class="form-control" 
                                        value="{{ old('contact_info.' . $contact_type, $portfolio->contact_info[$contact_type] ?? '') }}">
                                    @if ($errors->has($field))
                                        <span class="help-block">
                                            <strong>{{ $errors->first($field) }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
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
