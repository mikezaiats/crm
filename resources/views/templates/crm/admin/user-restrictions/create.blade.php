@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.create_new_user_restriction')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('user-restrictions.store') }}" method="POST">
                                {{ csrf_field() }}

                                <div class="form-group row {{ $errors->has('email') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="email">{{__('content.email')}}</label>
                                    <div class="col-md-9">
                                        <input type="text" id="email" name="email" value="{{ old('email')}}" class="form-control">
                                        @if ($errors->has('email'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('email') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('ip_addresses') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="ip_addresses">{{__('content.ip_addresses')}}</label>
                                    <div class="col-md-9">
                                        <input type="text" id="ip_addresses" name="ip_addresses" value="{{ old('ip_addresses')}}" class="form-control"  data-role="tagsinput">
                                        @if ($errors->has('ip_addresses'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('ip_addresses') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="offset-md-3 col-md-9">
                                        <div class="custom-control custom-checkbox">
                                            <input checked value="1" type="checkbox" class="custom-control-input" name="login" id="login" {{ $readonly ?? '' }}>
                                            <label class="custom-control-label text-capitalize" for="login">
                                                {{ __('content.login') }}
                                            </label>
                                        </div>

                                        <div class="custom-control custom-checkbox">
                                            <input checked value="1" type="checkbox" class="custom-control-input" name="reset_password" id="reset_password" {{ $readonly ?? '' }}>
                                            <label class="custom-control-label text-capitalize" for="reset_password">
                                                {{ __('content.reset_password') }}
                                            </label>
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
