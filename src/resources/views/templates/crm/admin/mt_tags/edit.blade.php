@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show') }} @else {{__('content.edit') }} @endisset {{__('content.mt_tags')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('mt-tags.update', $mtTag->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}
                        <input name="locale" type="hidden" value="{{ $mtTag->locale }}">
                        <input id="email_id" name="email_id" type="hidden" value="{{ $mtTag->id }}">

                        <div class="form-group row {{ $errors->has('key') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="key">{{ __('content.key') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="key" name="key" value="{{ old('key') ?? ($mtTag->key) }}" class="form-control" placeholder="{{ __('content.key') }}">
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
                                            <option @if (old('type') == $type || $mtTag->type == $type) selected @endif>{{ $type }}</option>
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
                            <label class="col-md-3 label-control" for="text">{{ __('content.contents') }}</label>
                            <div class="col-md-9">
                                <textarea id="comment" name="comment" class="form-control" rows="5">{{ old('comment') ?? ($mtTag->comment) }}</textarea>
                                @if ($errors->has('comment'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('comment') }}</strong>
                                    </span>
                                @endif
                            </div>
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
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection


