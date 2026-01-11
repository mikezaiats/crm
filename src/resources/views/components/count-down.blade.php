<div wire:poll.1000ms>
    @if ($status)
        <span class="px-1 font-weight-bold text-uppercase">{{__('content.expire_time_in')}}</span>
        <span class="crypto-timer text-center text-danger" id="crypto-min-data">
            <span class="count font-weight-bold">{{ $this->mins }}</span> {{ __('content.min') }}
        </span>
        &nbsp;
        <span class="crypto-timer text-center text-danger" id="crypto-sec-data">
            <span class="count font-weight-bold">{{ $this->sec }}</span> {{ __('content.sec') }}
        </span>
    @else
        <span class="px-1 font-weight-bold text-uppercase text-danger">{{__('content.time_has_expired')}}</span>
    @endif
</div>
