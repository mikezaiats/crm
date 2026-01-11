@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.create') }} {{ __('content.mt_tags') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('mt-tags.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row {{ $errors->has('key') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="key">{{ __('content.key') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="key" name="key" value="{{ old('key')}}" class="form-control" placeholder="{{ __('content.key') }}">
                                </div>
                                @if ($errors->has('key'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('key') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('type') ? ' has-error' : '' }}" id="mt_tag_type">
                            <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.type') }}</label>
                            <div class="col-md-9">
                                <select id="type" name="type" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.type') }}" title="{{ __('content.type') }}">
                                    <option value="">{{ __('content.type') }}</option>
                                    @foreach ($types as $type)
                                        <option>{{ $type }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('type'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('type') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('comment') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="comment">{{ __('content.contents') }}</label>
                            <div class="col-md-9">
                                <textarea id="comment" name="comment" class="form-control" rows="5">{{ old('comment')}}</textarea>
                                @if ($errors->has('comment'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('comment') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
