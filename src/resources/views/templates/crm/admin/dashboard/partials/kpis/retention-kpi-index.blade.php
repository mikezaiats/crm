<div class="table-responsive max-height-400">
    <table class="table table-hover mb-0 table-layers">
        <thead>
        <tr>
            <th>{{ __('content.name') }}</th>
            <th>{{ __('content.active_clients') }}</th>
            <th>{{ __('content.inactive_clients') }}</th>
            <th>{{ __('content.deposits') }}</th>
            <th>{{ __('content.withdrawals') }}</th>
            <th>{{ __('content.net_deposit')}}</th>
        </tr>
        </thead>
        <tbody>
            @foreach($data as $retention)
                <tr>
                    <td>{{$retention['name']}} </td>
                    <td>{{$retention['active_clients']}} </td>
                    <td>{{$retention['inactive_clients']}} </td>
                    <td>{{ isset($retention['deposits']) ? number_format($retention['deposits'] , 2) : 0 }}  USD </td>
                    <td>{{ isset($retention['withdrawals']) ? number_format($retention['withdrawals'] , 2) : 0 }}  USD </td>
                    <td>{{ isset($retention['net_deposits']) ? number_format($retention['net_deposits'], 2 ) : 0 }} USD </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

