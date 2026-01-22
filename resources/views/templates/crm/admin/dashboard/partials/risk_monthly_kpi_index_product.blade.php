<div class="table-responsive max-height-400">
    <table class="table table-hover mb-0 table-layers">
        <thead>
            <tr>
                <th style="vertical-align: middle;" rowspan="2">{{ '#' }}</th>
                <th style="vertical-align: middle;" rowspan="2">{{ __('content.name') }}</th>
                @foreach ($column_names as $column_name)
                    <th colspan="4">{{ __("content.$column_name") }}</th>
                @endforeach
            </tr>
            <tr>
                @foreach ($order_types as $order_type)
                    <th>{{ __('content.min') }}</th>
                    <th>{{ __('content.max') }}</th>
                    <th>{{ __('content.avg')}}</th>
                    <th>{{ __('content.count')}}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>

        @foreach ($data as $user_data)
            <tr>
                <td>{{ ++$loop->index }}</td>
                <td>{{ $user_data['name'] }}</td>
                @foreach($order_types as $column_name)
                    <td>{{ isset($user_data[$column_name]) ? $user_data[$column_name]["min_$column_name"] : '_' }}</td>
                    <td>{{ isset($user_data[$column_name]) ? $user_data[$column_name]["max_$column_name"] : '_' }}</td>
                    <td>{{ isset($user_data[$column_name]) ? $user_data[$column_name]["avg_$column_name"] : '_' }}</td>
                    <td class="font-weight-bold">{{ isset($user_data[$column_name]) ? $user_data[$column_name]["total_$column_name"] : 0 }}</td>
                @endforeach
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
