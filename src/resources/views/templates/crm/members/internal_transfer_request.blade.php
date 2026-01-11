@extends('templates.crm.client-layout')
@section('content')
    <x-page-card title="{{ __('content.requests') }}">

        @slot('prepend')
            @include('templates.crm.partials.view-user-request-tabs')
        @endslot

        <form id="internal-transfer-request" class="form-horizontal"
            action="{{ route('user-requests.save-internal-transfer') }}" method="POST">
            <div class="form-body">
                {{ csrf_field() }}

                <div class="form-group row  {{ $errors->has('transfer_from') ? ' has-error' : '' }}">
                    <label for="transfer_from" class="col-md-3 label-control">{{ __('content.from') }}</label>
                    <div class="col-lg-5 col-md-4 col-9">
                        <input type="text" name="transfer_from" class="form-control"
                            placeholder="{{ __('content.mt_account') }}" value="{{ old('transfer_from') }}" />
                        @if ($errors->has('transfer_from'))
                            <span class="help-block">
                                <strong>{{ $errors->first('transfer_from') }}</strong>
                            </span>
                        @endif
                    </div>
                    <div class="col-lg-1 col-md-2 col-3">
                        <select name="trading_platform_from" class="form-control selectpicker text-uppercase">
                            @foreach ($trading_platforms as $platformId => $platformName)
                                <option value="{{ $platformId }}"
                                    @if (old('trading_platform_from') == $platformId || count($trading_platforms) == 1) selected
                                    @elseif ($loop->last)
                                        selected @endif>
                                    {{ $platformName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group row  {{ $errors->has('transfer_to') ? ' has-error' : '' }}">
                    <label for="transfer_to" class="col-md-3 label-control">{{ __('content.to') }}</label>
                    <div class="col-lg-5 col-md-4 col-9">
                        <input type="text" name="transfer_to" class="form-control"
                            placeholder="{{ __('content.mt_account') }}" value="{{ old('transfer_to') }}" />
                        @if ($errors->has('transfer_to'))
                            <span class="help-block">
                                <strong>{{ $errors->first('transfer_to') }}</strong>
                            </span>
                        @endif
                    </div>
                    <div class="col-lg-1 col-md-2 col-3">
                        <select name="trading_platform_to" class="form-control selectpicker">
                            @foreach ($trading_platforms as $platformId => $platformName)
                                <option value="{{ $platformId }}"
                                    @if (old('trading_platform_to') == $platformId || count($trading_platforms) == 1) selected
                                    @elseif ($loop->last)
                                        selected @endif>
                                    {{ $platformName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group row  {{ $errors->has('transfer_amount') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="transfer_amount">{{ __('content.amount') }}</label>
                    <div class="col-md-6">
                        <div class="input-group">
                            <input type="text" name="transfer_amount" class="form-control"
                                placeholder="{{ __('content.amount') }}" value="{{ old('transfer_amount') }}" />
                            <div class="input-group-append">
                                <span class="input-group-text">$</span>
                            </div>
                        </div>

                        @if ($errors->has('transfer_amount'))
                            <span class="help-block">
                                <strong>{{ $errors->first('transfer_amount') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row">
                    <div class="offset-md-3 col-md-6">
                        <p class="small mb-0 text-secondary text-justify">{{ __('content.fund_transfer_note') }}</p>
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <div class="row">
                    <div class="offset-md-3 col-md-6">
                        <x-button type="submit">{{ __('content.request') }}</x-button>
                    </div>
                </div>
            </div>
        </form>
    </x-page-card>
@endsection
