<div class="form-group row">
    <div class="offset-md-3 col-md-9">
        <span class="font-weight-bold text-uppercase">{{ __('content.agent_account') }}</span>
    </div>
</div>

<input hidden name="order_id" value="{{$order->id}}">

@php $ib_offer_currency = $ib_offer?->mtAccount?->mtGroup?->tradingPlatform->id ; @endphp
@php $ib_offer_platform = $ib_offer?->mtAccount?->mtGroup?->currency->id ; @endphp

<div class="form-group row {{ $errors->has('cellxpert_currency') ? ' has-error' : '' }}">
    <label class="label-control col-md-3" for="currency">{{ __('content.currency') }}</label>
    <div class="col-md-9">
        <select {{ $readonly ?? '' }} id="cellxpert_currency" name="cellxpert_currency" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.currency') }}" title="{{ __('content.currency') }}">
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
        @if ($errors->has('cellxpert_currency'))
            <span class="help-block">
                <strong>{{ $errors->first('cellxpert_currency') }}</strong>
            </span>
        @endif
    </div>
</div>

<div id="enabled_groups" style="display: none">
    <div class="form-group row {{ $errors->has('cellXpert_mt_group') ? ' has-error' : '' }}">
        <label class="label-control col-md-3" for="mt_group_id">{{ __('content.mt_group') }}</label>
        <div class="col-md-9">
            <select {{ $readonly ?? '' }} id="cellXpert_mt_group" name="cellXpert_mt_group[]" multiple class="form-control selectpicker"
            data-live-search="true" title="{{ __('content.mt_group') }}">
            </select>
            @if ($errors->has('cellXpert_mt_group'))
                <span class="help-block"> <strong>{{ $errors->first('cellXpert_mt_group') }}</strong></span>
            @endif
        </div>
    </div>
</div>
