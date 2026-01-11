@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">
                @isset($readonly)
                    {{__('content.show_oauth_client')}}
                @else
                    {{__('content.edit_oauth_client')}}
                @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('oauth-clients.update', $client->id) }}"
                      method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                        <div class="col-md-9">
                            <input {{ $readonly ?? '' }} type="text" id="name" name="name"
                                   value="{{ (old('name')) ?: $client->name }}"
                                   class="form-control">
                            @if ($errors->has('name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('name') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('whitelisted_ips') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control"
                               for="whitelisted_ips">{{__('content.whitelisted_ips')}}</label>
                        <div class="col-md-9">
                            <input data-role="tagsinput" type="text" name="whitelisted_ips" class="form-control"
                                   value="{{ (old('whitelisted_ips' , $client->whitelisted_ips?->implode(','))) }}"/>
                            @if ($errors->has('whitelisted_ips'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('whitelisted_ips') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('public_key') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="public_key">
                            {{__('content.public_key')}}
                            <i data-title="tooltip" data-placement="top"
                               data-original-title="Client public key ."
                               class="la la-question-circle text-info">
                            </i>
                        </label>
                        <div class="col-md-9">
                            <textarea class="form-control" id="public_key"
                                      rows="12"
                                      name="public_key">{{old('public_key' , $client->public_key)}}</textarea>
                            @if ($errors->has('public_key'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('public_key') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('private_key') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="private_key">
                            {{__('content.private_key')}}
                            <i data-title="tooltip" data-placement="top"
                               data-original-title="Our private key for this client ."
                               class="la la-question-circle text-info">
                            </i>
                        </label>
                        <div class="col-md-9">
                            <textarea class="form-control" id="private_key"
                                      rows="12"
                                      name="private_key">{{old('private_key' , $client->private_key)}}</textarea>
                            @if ($errors->has('private_key'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('private_key') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    @if (!$readonly)
                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit"
                                            class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

@endsection
