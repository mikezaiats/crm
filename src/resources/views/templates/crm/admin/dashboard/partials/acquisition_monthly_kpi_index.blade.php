<div class="table-responsive max-height-400">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>{{ __('content.user_name') }}</th>
                <th>{{ __('content.conversion_rate') }}</th>
                <th>{{ __('content.calls') }}</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($data as $value)
                <tr>
                    <td>{{ $value['name'] }}</td>
                    <td>{{ $value['conversion_rate'] }} % / 10% </td>
                    <td>{{ $value['calls'] }} / 20</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
