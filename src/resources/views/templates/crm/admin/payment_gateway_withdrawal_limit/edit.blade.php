@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">
                @isset($readonly)
                    {{ __('content.show_payment_gateway_withdrawal_limit') }}
                @else
                    {{ __('content.edit_payment_gateway_withdrawal_limit') }}
                @endisset
            </h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('payment-gateway-withdrawal-limits.update', $limit->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-body">
                        <div class="form-group row @error('payment_gateway_id') has-error @enderror">
                            <label class="col-md-3 label-control" for="payment_gateway_id">
                                {{ __('content.payment_gateway') }}
                            </label>
                            <div class="col-md-9">
                                <select @disabled($readonly ?? false) id="payment_gateway_id" name="payment_gateway_id" class="form-control selectpicker"
                                        data-live-search="true" title="{{ __('content.select_payment_gateway') }}" required>
                                    @foreach($paymentGateways as $id => $name)
                                        <option value="{{ $id }}" @selected(old('payment_gateway_id', $limit->payment_gateway_id) == $id)>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('payment_gateway_id')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row @error('countries') has-error @enderror">
                            <label class="col-md-3 label-control" for="countries">
                                {{ __('content.country') }}
                            </label>
                            <div class="col-md-9">
                                <select @disabled($readonly ?? false) id="countries" name="countries[]" class="form-control selectpicker" multiple
                                        data-live-search="true" title="{{ __('content.all_countries') }}"
                                        data-actions-box="true">
                                    @foreach($allCountries as $region => $countries)
                                        <optgroup label="{{ $region }}">
                                            @foreach($countries as $country)
                                                @php
                                                    $selectedCountries = old('countries', $limit->countries ?? []);
                                                @endphp
                                                <option value="{{ $country->id }}" @selected(is_array($selectedCountries) && in_array($country->id, $selectedCountries))>
                                                    {{ $country->name }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                @error('countries')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <small class="form-text text-muted">
                                    {{ __('content.country_specific_limit_note') }}
                                </small>
                            </div>
                        </div>

                        <div class="form-group row @error('limit_type') has-error @enderror">
                            <label class="col-md-3 label-control">
                                {{ __('content.limit_type') }}
                            </label>
                            <div class="col-md-9">
                                @foreach($limitTypes as $value => $label)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input @disabled($readonly ?? false) type="radio" id="limit_type_{{ $value }}" name="limit_type"
                                               class="custom-control-input limit-type-radio" value="{{ $value }}"
                                               @checked(old('limit_type', $limit->limit_type) == $value) required>
                                        <label class="custom-control-label" for="limit_type_{{ $value }}">
                                            {{ $label }}
                                        </label>
                                    </div>
                                @endforeach
                                @error('limit_type')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <small class="form-text text-muted">
                                    {{ __('content.limit_type_help') }}
                                </small>
                            </div>
                        </div>

                        <div class="form-group row @error('limit_value') has-error @enderror">
                            <label class="col-md-3 label-control" for="limit_value">
                                {{ __('content.limit_value') }}
                            </label>
                            <div class="col-md-9">

                                    <!-- Amount Input with USD -->
                                    <div id="amount_input_group" style="display: none;">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">USD</span>
                                            </div>
                                            <input @disabled($readonly ?? false) type="text" id="limit_value_amount"
                                                   class="form-control" value="{{ old('limit_value', $limit->limit_value) }}">
                                        </div>
                                    </div>

                                    <!-- Count Input -->
                                    <div id="count_input_group" style="display: none;">
                                        <input @disabled($readonly ?? false) type="number" id="limit_value_count"
                                               class="form-control" value="{{ old('limit_value', $limit->limit_value) }}"
                                               step="1" min="1" pattern="[0-9]*" inputmode="numeric"
                                               oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');">
                                    </div>

                                @error('limit_value')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row @error('limit_interval') has-error @enderror">
                            <label class="col-md-3 label-control">
                                {{ __('content.limit_interval') }}
                            </label>
                            <div class="col-md-9">
                                @foreach($limitIntervals as $value => $label)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input @disabled($readonly ?? false) type="radio" id="limit_interval_{{ $value }}" name="limit_interval"
                                               class="custom-control-input" value="{{ $value }}"
                                               @checked(old('limit_interval', $limit->limit_interval) == $value) required>
                                        <label class="custom-control-label" for="limit_interval_{{ $value }}">
                                            {{ $label }}
                                        </label>
                                    </div>
                                @endforeach
                                @error('limit_interval')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row @error('enabled') has-error @enderror">
                            <label class="col-md-3 label-control">
                                {{ __('content.status') }}
                            </label>
                            <div class="col-md-9">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input @disabled($readonly ?? false) type="radio" id="enabled_yes" name="enabled" class="custom-control-input"
                                           value="1" @checked(old('enabled', $limit->enabled) == '1')>
                                    <label class="custom-control-label" for="enabled_yes">
                                        {{ __('content.enabled') }}
                                    </label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input @disabled($readonly ?? false) type="radio" id="enabled_no" name="enabled" class="custom-control-input"
                                           value="0" @checked(old('enabled', $limit->enabled) == '0')>
                                    <label class="custom-control-label" for="enabled_no">
                                        {{ __('content.disabled') }}
                                    </label>
                                </div>
                                @error('enabled')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row @error('notify_on_limit_reached') has-error @enderror">
                            <label class="col-md-3 label-control">
                                {{ __('content.notify_on_limit_reached') }}
                            </label>
                            <div class="col-md-9">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input @disabled($readonly ?? false) type="radio" id="notify_yes" name="notify_on_limit_reached" class="custom-control-input"
                                           value="1" @checked(old('notify_on_limit_reached', $limit->notify_on_limit_reached) == '1')>
                                    <label class="custom-control-label" for="notify_yes">
                                        {{ __('content.yes') }}
                                    </label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input @disabled($readonly ?? false) type="radio" id="notify_no" name="notify_on_limit_reached" class="custom-control-input"
                                           value="0" @checked(old('notify_on_limit_reached', $limit->notify_on_limit_reached) == '0')>
                                    <label class="custom-control-label" for="notify_no">
                                        {{ __('content.no') }}
                                    </label>
                                </div>
                                @error('notify_on_limit_reached')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <small class="form-text text-muted">
                                    {{ __('content.notify_on_limit_reached_help') }}
                                </small>
                            </div>
                        </div>
                    </div>

                    @if (!$readonly)
                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <x-button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                        {{ __('content.update') }}
                                    </x-button>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

@endsection
