@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.educational_articles')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('educational-articles.store') }}" method="POST" method="POST" enctype='multipart/form-data'>
                    {{ csrf_field() }}

                    <div class="form-body">

                        <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="title">{{__('content.title')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="title" name="title" value="{{ old('title')}}" class="form-control">
                                @if ($errors->has('title'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('title') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('overview') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="overview">{{__('content.overview')}}</label>
                            <div class="col-md-9">
                                <textarea id="overview" rows="10" name="overview" class="form-control">{{ old('overview')}}</textarea>
                                @if ($errors->has('overview'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('overview') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="description">{{__('content.description')}}</label>
                            <div class="col-md-9">
                                <textarea id="description" rows="10" name="description" class="form-control wysiwyg">{{ old('description')}}</textarea>
                                @if ($errors->has('description'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('description') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('experience_level') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="experience_level">{{ __('content.experience_level') }}</label>
                            <div class="col-md-9">
                                <select id="experience_level" name="experience_level" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.experience_level') }}" title="{{ __('content.experience_level') }}">
                                    <option value="">{{ __('content.experience_level') }}</option>
                                        @foreach($experience_level as $level)
                                    <option @if(old('experience_level') == $level) selected @endif >{{$level}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('experience_level'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('experience_level') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('reding_time') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="reding_time">{{__('content.reding_time')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="reding_time" name="reding_time" value="{{ old('reding_time')}}" class="form-control">
                                @if ($errors->has('reding_time'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('reding_time') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('outcome') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="outcome">{{__('content.outcome')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="outcome" name="outcome" value="{{ old('outcome')}}" class="form-control">
                                @if ($errors->has('outcome'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('outcome') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                            <div class="col-md-9">
                                @foreach($all_websites as $website)
                                    <div class="custom-control custom-checkbox">
                                        <input name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}"
                                        @if (old('websites'))
                                            @if (in_array($website->id, old('websites')))
                                                checked
                                            @endif
                                        @else
                                            checked
                                        @endif
                                        >
                                        <label class="custom-control-label" for="websites_{{$website->id}}">{{$website->site_name}}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('websites'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('websites') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-2">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
