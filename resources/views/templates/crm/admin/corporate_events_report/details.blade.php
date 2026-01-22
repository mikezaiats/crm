@extends('templates.crm.layout')
@section('content')

   <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ $eventTitle }}: {{ $symbol }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.login') }}</th>
                                <th>{{ __('content.volume') }}</th>
                                <th>{{ __('content.open_time') }}</th>
                                <th>{{ __('content.open_price') }}</th>
                                <th>{{ __('content.profit') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($results as $item)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $item['login'] }}</td>
                                    <td>{{ $item['volume'] }}</td>
                                    <td>{{ $item['time'] }}</td>
                                    <td>{{ $item['price'] }}</td>
                                    <td>{{ $item['profit'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $results])
                </div>
            </div>
        </div>
    </div>

@endsection
