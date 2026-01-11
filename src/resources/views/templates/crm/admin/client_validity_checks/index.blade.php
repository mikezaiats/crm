@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.client_validity_checks') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form action="{{ route('client-validity-checks.store') }}" method="POST" class="form-horizontal">
                    {{ csrf_field() }}
                    <div class="form-body">
                        <div class="form-group row">
                            <label for="email" class="label-control col-md-3">
                                {{ __('content.email_address') }}
                            </label>
                            <div class="col-lg-6 col-md-9 {{ $errors->has('email') ? ' has-error' : '' }}">
                                <input type="email" id="email" name="email" class="form-control" placeholder="{{ __('content.email_address') }}" 
                                    value="{{ old('email') ?? $request->email }}">
                                @if ($errors->has('email'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="phone" class="label-control col-md-3">
                                {{ __('content.phone_number') }}
                            </label>
                            <div class="col-lg-6 col-md-9 {{ $errors->has('phone') ? ' has-error' : '' }} {{ $errors->has('post_code') ? ' has-error' : '' }}">
                                <div class="input-group">
                                    <input type="text" id="post_code" name="post_code" class="form-control rounded-start-pill" placeholder="{{ __('content.post_code') }}"
                                     value="{{ old('post_code') ?? $request->post_code }}" style="max-width: 125px;">
                                    <input type="text" id="phone" name="phone" class="form-control rounded-end-pill" placeholder="{{ __('content.phone_number') }}" 
                                        value="{{ old('phone') ?? $request->phone }}">
                                    @if ($errors->has('phone') || $errors->has('post_code'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('phone') ?? $errors->first('post_code') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if (Session::has('success_msg'))
                            <div class="form-group row">
                                <div class="offset-md-3 col-lg-6 col-md-9">
                                    <div class="alert alert-info alert-icon-left alert-arrow-left alert-dismissible mb-0" role="alert">
                                        <span class="alert-icon text-info"><i class="las la-check"></i></span>
                                        <p class="mb-0">{!! session('success_msg') !!}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if (Session::has('failed_msg'))
                            <div class="form-group row">
                                <div class="offset-md-3 col-lg-6 col-md-9">
                                    <div class="alert alert-warning alert-icon-left alert-arrow-left alert-dismissible mb-0" role="alert">
                                        <span class="alert-icon text-warning"><i class="las la-check"></i></span>
                                        <p class="mb-0">{!! session('failed_msg') !!}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-3">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                    {{ __('content.check') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection