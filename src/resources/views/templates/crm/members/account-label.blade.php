@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.account_label') }}">
        <form class="form-horizontal" action="{{ route('store-account-label') }}" method="POST" enctype="multipart/form-data" >
            <div class="form-body">
                {{ method_field('PUT') }}
                {{ csrf_field() }}

                <div class="form-group row {{ $errors->has('login') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="login">{{ __('content.mt_login') }}</label>
                    <div class="col-md-6">
                        <input readonly class="form-control" name="login" id="login" value="{{ $mt_account->login }}" />
                        @if ($errors->has('login'))
                            <span class="help-block">
                                <strong>{{ $errors->first('login') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('label') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="label">{{ __('content.label') }}</label>
                    <div class="col-md-6">
                        <input class="form-control" name="label" id="label" value="{{ $mt_account->label }}" placeholder="{{ __('content.label') }}" />
                        @if ($errors->has('label'))
                            <span class="help-block">
                                <strong>{{ $errors->first('label') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <div class="row">
                    <div class="offset-md-3 col-md-6">
                        <x-button type="submit" class="btn-loading">{{ __('content.update') }}</x-button>
                    </div>
                </div>
            </div>
        </form>
    </x-page-card>

@endsection
