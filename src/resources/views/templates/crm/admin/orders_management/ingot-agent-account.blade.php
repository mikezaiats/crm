<div class="form-group row">
    <div class="offset-md-3 col-md-9">
        <span class="font-weight-bold text-uppercase">{{ __('content.agent_account') }}</span>
    </div>
</div>

<input hidden name="order_id" value="{{$order->id}}">

@php
    $ib_offer_currency = $ib_offer?->mtAccount?->mtGroup?->tradingPlatform->id ;
    $ib_offer_platform = $ib_offer?->mtAccount?->mtGroup?->currency->id ;
    $trading_server_selected = $order->extra_data['trading_server'] ?? null;
@endphp

<div class="form-group row {{ $errors->has('trading_server') ? ' has-error' : '' }}">
    <label for="trading_server" class="col-md-3 label-control">{{ __('content.trading_server') }}</label>
    <div class="col-md-9">
        <select name="trading_server" class="form-control selectpicker" data-placeholder="{{ __('content.trading_server') }}"
            data-live-search="true" data-live-search-placeholder="{{ __('content.trading_server') }}">
            <option value="">{{ __('content.trading_server') }}</option>
            @foreach ($trading_servers as $id => $name)
                <option value="{{ $id }}"
                @if(old('trading_server') == $id)
                    selected
                @elseif ($trading_server_selected == $id)
                    selected
                @endif
                > {{ $name }}</option>
            @endforeach
        </select>
        @if ($errors->has('trading_server'))
            <span class="help-block">
                <strong>{{ $errors->first('trading_server') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('trading_platform') ? ' has-error' : '' }}">
    <label class="label-control col-md-3" for="trading_platform">{{ __('content.trading_platform') }}</label>
    <div class="col-md-9">
        <select {{ $readonly ?? '' }} id="trading_platform" name="trading_platform"
                class="form-control selectpicker"
                data-live-search="true" data-live-search-placeholder="{{ __('content.trading_platform') }}"
                title="{{ __('content.trading_platform') }}">
            <option value="">{{ __('content.trading_platform') }}</option>
            @foreach ($trading_platforms as $platformId => $platformName)
                <option value="{{ $platformId  }}"
                    @if (old('trading_platform') == $platformId )
                        selected
                    @elseif ($ib_offer_platform && $ib_offer_platform == $platformId)
                        selected
                    @elseif ($order->trading_platform == $platformId)
                        selected
                    @endif>
                    {{ $platformName }}
                </option>
            @endforeach
        </select>
        @if ($errors->has('trading_platform'))
            <span class="help-block"> <strong>{{ $errors->first('trading_platform') }}</strong></span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('currency') ? ' has-error' : '' }}">
    <label class="label-control col-md-3" for="currency">{{ __('content.currency') }}</label>
    <div class="col-md-9">
        <select {{ $readonly ?? '' }} id="currency" name="currency" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.currency') }}" title="{{ __('content.currency') }}">
            <option value="">{{ __('content.currency') }}</option>
            @foreach ($currencies as $currencyId => $currencyCode)
                <option value="{{ $currencyId }}"
                    @if (old('currency') == $currencyId) selected
                    @elseif ($ib_offer_currency && $ib_offer_currency == $currencyId) selected
                    @elseif ($order->currency == $currencyId) selected
                    @endif>
                    {{ $currencyCode }}
                </option>
            @endforeach
        </select>
        @if ($errors->has('currency'))
            <span class="help-block">
                <strong>{{ $errors->first('currency') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('mt_group_type') ? ' has-error' : '' }}">
    <label class="label-control col-md-3" for="mt_group_type">{{ __('content.mt_group_type') }}</label>
    <div class="col-md-9">
        @foreach ($mt_groups_types as $type)
            <div class="custom-control custom-radio custom-control-inline">
                <input {{ $readonly ?? '' }}
                        id="mt_group_type_{{ $type }}"
                        class="custom-control-input"
                        value="{{ $type }}" type="radio"
                        name="mt_group_type" @if (old('mt_group_type') == $type || $order->mt_group_type == $type ) checked @endif>
                <label class="custom-control-label" for="mt_group_type_{{ $type }}">
                    {{ __("content.$type") }}
                </label>
            </div>
        @endforeach
        @if ($errors->has('mt_group_type'))
            <span class="help-block">
                <strong>{{ $errors->first('mt_group_type') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('agent_number') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="agent_number">{{ __('content.agent_number') }}</label>
    <div class="col-md-9">
        <input {{ $readonly ?? '' }} name="agent_number" class="form-control" type="text" placeholder="{{ __('content.agent_number') }}" value="{{ old('agent_number') ?? $order->agent_number }}"/>
        @if ($errors->has('agent_number'))
            <span class="help-block">
                <strong>{{ $errors->first('agent_number') }}</strong>
            </span>
        @endif
    </div>
</div>

<div id="new_group" class="hidden">
    <div class="form-group row {{ $errors->has('group_name') ? ' has-error' : '' }}">
        <label class="label-control col-md-3" for="group_name">{{ __('content.group_name') }}</label>
        <div class="col-md-9">
            <input {{ $readonly ?? '' }} name="group_name" class="form-control" type="text"
                    placeholder="{{ __('content.group_name') }}"
                    value="{{ old('group_name') ?? $order->group_name }}"/>
            @if ($errors->has('group_name'))
                <span class="help-block">
                    <strong>{{ $errors->first('group_name') }}</strong>
                </span>
            @endif
        </div>
    </div>
</div>

<div id="shared_group" class="hidden">
    <div class="form-group row {{ $errors->has('mt_group') ? ' has-error' : '' }}">
        <label class="label-control col-md-3" for="mt_group_id">{{ __('content.mt_group') }}</label>
        <div class="col-md-9">
            <select {{ $readonly ?? '' }} id="mt_group" name="mt_group[]" multiple class="form-control selectpicker"
            data-live-search="true" title="{{ __('content.mt_group') }}">
            </select>
            @if ($errors->has('mt_group'))
                <span class="help-block"> <strong>{{ $errors->first('mt_group_id') }}</strong></span>
            @endif
        </div>
    </div>
</div>

<div class="form-group row {{ $errors->has('referral_links_config') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="referral_links_config">{{__('content.referral_links_config') }} </label>
    <div class="col-md-9">
        <select name="referral_links_config" id="referral_links_config" class="form-control selectpicker">
            <option value="">{{__('content.referral_links_config')}}</option>
            @foreach ($referral_link_types as $typeId => $typeName)
                <option
                    @if (old('referral_links_config' == $typeId))
                        selected
                    @elseif(!empty($application->referralLinksConfig) &&  $application->referralLinksConfig?->type == $typeId)
                        selected
                    @elseif (!$application->referralLinksConfig?->type && $typeId == '0')
                        selected
                    @endif value="{{ $typeId }}">
                    {{ $typeName }}
                </option>
            @endforeach
        </select>
        @if ($errors->has('referral_links_config'))
            <span class="help-block">
                    {{ $errors->first('referral_links_config') }}
                </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('mt_account_limit') ? ' has-error' : '' }}">
    <label class="label-control col-md-3"> {{ __('content.mt_account_limit') }}
        <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" title="{{ __('content.mt_accounts_limit_note') }}"></i>
    </label>
    <div class="col-md-9">
        <input {{ $readonly ?? '' }}
               name="mt_account_limit" class="form-control" type="text" placeholder="{{ __('content.mt_account_limit') }}"
               value="{{ old('mt_account_limit') ?? $application->mtAccountLimit?->mt_account_limit }}"/>
        @if ($errors->has('mt_account_limit'))
            <span class="help-block">
                {{ $errors->first('mt_account_limit') }}
            </span>
        @endif
    </div>
</div>
