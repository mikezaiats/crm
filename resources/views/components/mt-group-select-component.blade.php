@php
    $mt_groups = App\Models\MtGroup::query()
             ->withAggregate('currency', 'code')
             ->withAggregate('tradingPlatform', 'name')
             ->withAggregate('tradingServer', 'display_name')
             ->get();
@endphp

<select id="{{$id}}" name="{{$name}}"
        class="form-control selectpicker"
        data-live-search="true"
        data-live-search-placeholder="{{ __('content.mt_group') }}"
        title="{{ __('content.mt_group') }}">
    <option value="">{{ __('content.mt_group') }}</option>
    @foreach($mt_groups as $mt_group)
        <option value="{{ $mt_group->id }}" @if(old($name , $selected)== $mt_group->id) selected @endif>
            {{ $mt_group->trading_server_display_name }}
            [{{ $mt_group->trading_platform_name }} / {{$mt_group->currency_code}}]: {{$mt_group->name}}
        </option>
    @endforeach
</select>
