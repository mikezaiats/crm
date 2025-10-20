<div>
    @if($end_interval)
        <div wire:poll.1000ms="intervalTime" style="direction: ltr">
            <div class="d-inline-block">
                <p class="display-2 text-white d-inline-block">{{ $mins }}</p>
                <p class="bg-time px-1 text-white text-capitalize">{{ __('content.mins')}}</p>
            </div>

            <div class="d-inline-block time-separator">
                <p class="display-4 text-white">{{ $separator }}</p>
            </div>

            <div class="d-inline-block">
                <p class="display-3 text-white">{{ $sec }}</p>
                <p class="bg-time px-1 text-white text-capitalize">{{ __('content.seconds')}}</p>
            </div>

            <div class="mt-2">
                <p class="h4 text-white">{{ __('content.we_will_open_account_in_40_1')}}</p>
                <p class="h5 text-white"><a class="text-white" href="{{ route('40-min-guarantee') }}" target="_blank">{{ __('content.we_will_open_account_in_40_2')}}</a> <span class="text-capitalize">{{ __('content.read_more')}}</span> </p>
            </div>
        </div>
    @else
        <h5 class="text-white h4">{{ __('content.message_in_case_time_out') }}</h5>
    @endif
</div>
