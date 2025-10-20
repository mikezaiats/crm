@extends('templates.crm.client-layout')
@section('content')
    <x-page-card title="{{ __('content.funds_management') }}">

        @slot('prepend')
            @include('templates.crm.partials.view-funds-management-tabs')
        @endslot

        <form id="transfer-fund" class="form-horizontal" enctype="multipart/form-data" action="{{ route('store-exchange') }}"
            method="POST">
            <div class="form-body">
                {{ csrf_field() }}

                <div class="form-group username-form-group row {{ $errors->has('email') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="email">{{ __('content.email') }}</label>
                    <div class="col-md-4">
                        <input type="text" name="email" id="email" class="form-control mb-1 mb-md-0"
                            placeholder="{{ __('content.email') }}" value="{{ old('email') }}" />
                        <span class="help-block validation-email" style="display: none">
                            <strong>{{ __('content.wrong_email') }}</strong>
                        </span>
                    </div>
                    <div class="col-md-2">
                        <x-button class="check-email btn btn-success btn-block"
                            type="button">{{ __('content.check_email') }}
                        </x-button>
                    </div>
                </div>

                <div class="form-group row username-block" style="display: none">
                    <div class="offset-md-3 col-md-6">
                        <input readonly class="username-label form-control disabled is-valid" type="text" name="username"
                            id="username" value="" />
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('transfer_amount') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="transfer_amount">{{ __('content.amount_usd') }}</label>
                    <div class="col-md-6">
                        <input type="text" name="transfer_amount" id="transfer_amount" class="form-control mb-1 mb-md-0"
                            placeholder="{{ __('content.amount_usd') }}" value="{{ old('transfer_amount') }}" />
                        @if ($errors->has('transfer_amount'))
                            <span class="help-block">
                                <strong>{{ $errors->first('transfer_amount') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <div class="row">
                    <div class="offset-md-3 col-md-3">
                        <x-button type="submit" class="disabled  btn-loading submit exchange">{{ __('content.transfer') }}
                        </x-button>
                    </div>
                </div>
            </div>
        </form>


    </x-page-card>
@endsection
