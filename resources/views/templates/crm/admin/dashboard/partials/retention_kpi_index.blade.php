<div class="table-responsive max-height-400">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>{{ __('content.user_name') }}</th>
                <th>{{ __('content.inactive_to_active') }}</th>
                <th>{{ __('content.total_deposits') }}</th>
                <th>{{ __('content.first_deposit') }}</th>
                <th>{{ __('content.redeposits') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $value)
                <tr>
                    <td>{{ $value['name'] }}</td>
                    <td>{{ $value['inactive_to_active'] }}% / 20%</td>
                    <td>{{ $value['total_deposits'] }} </td>
                    <td>{{ $value['first_deposits'] }}$ / 50,000$ </td>
                    <td>{{ $value['redeposits'] }}$ / 50,000$ </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
