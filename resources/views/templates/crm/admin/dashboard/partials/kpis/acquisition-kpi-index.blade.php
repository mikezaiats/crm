<div class="table-responsive max-height-400">
    <table class="table table-hover mb-0 table-layers">
        <thead>
        <tr>
            <th>{{ __('content.name') }}</th>
            <th>{{ __('content.registered_app') }}</th>
            <th>{{ __('content.first_time_deposits') }}</th>
            <th>{{ __('content.conversion_rate') }}</th>
            <th>{{ __('content.first_time_deposits_amount')}}</th>
        </tr>
        </thead>
        <tbody>
            @foreach($data as $acquisition)
                <tr>
                    <td>{{$acquisition['name']}} </td>
                    <td>{{ $acquisition['registered_app'] ?? 0 }}  </td>
                    <td>{{ $acquisition['first_time_deposits'] ??  0 }}   </td>
                    <td>{{ isset($acquisition['conversion_rate']) ? number_format($acquisition['conversion_rate'] , 2) . '%' : 0 }}   </td>
                    <td>{{ isset($acquisition['first_time_deposits_amount']) ? number_format($acquisition['first_time_deposits_amount'] , 2) . " USD" : 0 }} </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

