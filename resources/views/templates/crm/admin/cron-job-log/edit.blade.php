@extends('templates.crm.layout')
@section('content')

<div class="card">
    <div class="card-header">
        <h4 class="card-title">@isset($readonly) {{__('content.show_error_log') }} @else {{__('content.edit_error_log')}}
            @endisset</h4>
    </div>
    <div class="card-content">
        <div class="card-body">
            <form class="form-horizontal" action="{{ route('error-logs.update', $log->id) }}" method="POST">
                <div class="form-body">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    @if ($log->user_id)
                        <div class="form-group row {{ $errors->has('user_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="user_id">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input readonly type="text" id="user_id" name="user_id"
                                    value="{{ (old('user_id')?? $log->user->first_name)}}" class="form-control">
                                @if ($errors->has('user_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('user_id') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($log->url)
                        <div class="form-group row {{ $errors->has('url') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="url"> {{__('content.url')}}</label>
                            <div class="col-md-9">
                                <input readonly type="text" id="line" name="url" value="{{ (old('url')??$log->url)}}"
                                    class="form-control">
                                @if ($errors->has('url'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('url') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($log->table_name)
                        <div class="form-group row {{ $errors->has('table_name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="table_name">{{__('content.table_name')}}</label>
                            <div class="col-md-9">
                                <input readonly type="text" id="table_name" name="table_name"
                                    value="{{ (old('table_name')??$log->table_name)}}" class="form-control">
                                @if ($errors->has('table_name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('table_name') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($log->file)
                        <div class="form-group row {{ $errors->has('file') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="file"> {{__('content.file')}}</label>
                            <div class="col-md-9">
                                <input readonly type="text" id="file" name="file" value="{{ (old('file')??$log->file)}}"
                                    class="form-control">
                                @if ($errors->has('file'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('file') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($log->line)
                        <div class="form-group row {{ $errors->has('line') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="line"> {{__('content.line')}}</label>
                            <div class="col-md-9">
                                <input readonly type="text" id="line" name="line" value="{{ (old('line')??$log->line)}}"
                                    class="form-control">
                                @if ($errors->has('line'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('line') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($log->error)
                        <div class="form-group row {{ $errors->has('error') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="error"> {{__('content.error')}}</label>
                            <div class="col-md-9">
                                <textarea rows="10" readonly id="error" name="error"
                                    class="form-control">{{ (old('error')??$log->error)}}</textarea>
                                @if ($errors->has('error'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('error') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($log->debug)
                        <div class="form-group row {{ $errors->has('debug') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="error"> {{__('content.debug')}}</label>
                            <div class="col-md-9">
                                <textarea rows="10" readonly id="debug" name="debug"
                                    class="form-control">{{ (old('debug')??$log->debug)}}</textarea>
                                @if ($errors->has('debug'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('debug') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($log->request)
                        <div class="form-group row {{ $errors->has('request') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="request">{{__('content.request')}}</label>
                            <div class="col-md-9">
                                <textarea readonly id="request" name="request"
                                    class="form-control">{{ old('request') ?? $log->request  }}</textarea>
                                @if ($errors->has('request'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('request') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="form-group row {{ $errors->has('command') ? ' has-error' : '' }}">
                        <label readonly="true" class="col-md-3 label-control" for="command">{{__('content.command')}}</label>
                        <div class="col-md-9">
                            <input readonly type="text" id="command" name="command"
                                value="{{ (old('command')??$log->command)}}" class="form-control">
                            @if ($errors->has('command'))
                            <span class="help-block">
                                <strong>{{ $errors->first('command') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                        <label readonly="true" class="col-md-3 label-control" for="status">{{__('content.status')}}</label>
                        <div class="col-md-9">
                            <input readonly type="text" id="status" name="status"
                                value="{{ (old('status')??$log->status)}}" class="form-control">
                            @if ($errors->has('status'))
                            <span class="help-block">
                                <strong>{{ $errors->first('status') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>

                    @php $data = json_decode($log->payload, true) ?? []; @endphp
                    @if (count($data))
                        <div class="form-group row {{ $errors->has('payload') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="payload"> {{__('content.payload')}}</label>
                            <div class="col-md-9">
                                <div class="border rounded">
                                    {!! recursive_array_list_print($data) !!}
                                </div>
                                @if ($errors->has('payload'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('payload') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
