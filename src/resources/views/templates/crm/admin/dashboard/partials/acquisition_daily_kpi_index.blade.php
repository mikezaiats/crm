<div class="table-responsive max-height-400">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>{{ __('content.user_name') }}</th>
                <th>{{ __('content.total_calls') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $value)
                <tr>
                    <td>{{ $value['name'] }}</td>
                    <td>{{ $value['total_calls'] }} / {{$value['total_calls_target']}} </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
