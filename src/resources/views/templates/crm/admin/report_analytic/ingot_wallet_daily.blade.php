@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.daily_balances') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.balance') }}</th>
                                <th>{{ __('content.currency') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $counter = ($daily_balances->currentpage()-1) * $daily_balances->perpage() + 1; @endphp
                            @forelse ($daily_balances as $app_wallet)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ number_format($app_wallet->balance, 4, '.', '') }}</td>
                                    <td>{{ $app_wallet->currency_code ?? '-' }}</td>
                                    <td>{{ $app_wallet?->created_at ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $daily_balances])
                </div>
            </div>
        </div>
    </div>

@endsection
