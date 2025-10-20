@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_error_log') }} @else {{__('content.edit_error_log') }} @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('error-logs.update', $error->id) }}" method="POST">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}

                        @if ($error->user_id)
                            <div class="form-group row {{ $errors->has('user_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="user_id">{{__('content.name')}}</label>
                                <div class="col-md-9">
                                    <input readonly type="text" id="user_id" name="user_id"
                                        value="{{ $error->user->full_name }}" class="form-control">
                                    @if ($errors->has('user_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('user_id') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if ($error->url)
                            <div class="form-group row {{ $errors->has('url') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="url"> {{__('content.url')}}</label>
                                <div class="col-md-9">
                                    <input readonly type="text" id="line" name="url" value="{{ $error->url }}"
                                        class="form-control">
                                    @if ($errors->has('url'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('url') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="form-group row {{ $errors->has('ip_address') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="ip_address">{{__('content.ip_address')}}</label>
                            <div class="col-md-9">
                                <input readonly type="text" id="ip_address" name="ip_address" value="{{ $error->ip_address }}" class="form-control">
                                @if ($errors->has('ip_address'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('ip_address') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if ($error->table_name)
                            <div class="form-group row {{ $errors->has('table_name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="table_name">{{__('content.table_name')}}</label>
                                <div class="col-md-9">
                                    <input readonly type="text" id="table_name" name="table_name"
                                        value="{{ $error->table_name }}" class="form-control">
                                    @if ($errors->has('table_name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('table_name') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if ($error->file)
                            <div class="form-group row {{ $errors->has('file') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="file"> {{__('content.file')}}</label>
                                <div class="col-md-9">
                                    <input readonly type="text" id="file" name="file" value="{{ $error->file }}"
                                        class="form-control">
                                    @if ($errors->has('file'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('file') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if ($error->line)
                            <div class="form-group row {{ $errors->has('line') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="line"> {{__('content.line')}}</label>
                                <div class="col-md-9">
                                    <input readonly type="text" id="line" name="line" value="{{ $error->line}}"
                                        class="form-control">
                                    @if ($errors->has('line'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('line') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if ($error->error)
                            <div class="form-group row {{ $errors->has('error') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="error"> {{__('content.error')}}</label>
                                <div class="col-md-9">
                                    <textarea rows="3" readonly id="error" name="error"
                                        class="form-control">{{ $error->error }}</textarea>
                                    @if ($errors->has('error'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('error') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if ($error->debug)
                            <div class="form-group row {{ $errors->has('debug') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="error"> {{__('content.debug')}}</label>
                                <div class="col-md-9">
                                    <textarea rows="30" readonly id="debug" name="debug"
                                        class="form-control">{{ $error->debug }}</textarea>
                                    @if ($errors->has('debug'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('debug') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (!empty($error->request))
                            <div class="form-group row {{ $errors->has('request') ? 'has-error' : '' }}">
                                <label class="col-md-3 label-control" for="request">{{ __('content.request') }}</label>
                                <div class="col-md-9">
                                    @php
                                        $errorRequest = $error->request;
                                        $decodedRequest = json_decode($errorRequest, true);
                                        if (json_last_error() !== JSON_ERROR_NONE) {
                                            $decodedRequest = $errorRequest;
                                        }
                                    @endphp

                                    @if (is_array($decodedRequest))
                                        <div class="table-bordered">
                                            {!! recursive_array_list_print($decodedRequest) !!}
                                        </div>
                                    @else
                                        <textarea readonly id="request" name="request" class="form-control" rows="5">{{ $decodedRequest }}</textarea>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="form-group row {{ $errors->has('comment') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="comment"> {{__('content.comment')}}</label>
                            <div class="col-md-9">
                                <textarea {{ $readonly ?? '' }} rows="5" id="comment" name="comment"
                                    class="form-control">{{ old('comment') ?? $error->comment }}</textarea>
                                @if ($errors->has('comment'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('comment') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="status">{{__('content.status')}}</label>
                            <div class="col-md-9">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input {{ $readonly ?? '' }} id="status_0" class="custom-control-input" value="0"
                                        type="radio" name="status" @if(old('status')=='0' || empty(old('status')) &&
                                        $error->status == '0') checked @endif>
                                    <label class="custom-control-label" for="status_0"> {{__('content.pending')}}</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input id="status_1" class="custom-control-input" value="1" type="radio" name="status"
                                        @if(old('status')=='1' || empty(old('status')) && $error->status == '1') checked
                                    @endif>
                                    <label class="custom-control-label" for="status_1"> {{__('content.resolved')}}</label>
                                </div>
                                @if ($errors->has('status'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('status') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if(!$readonly)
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
