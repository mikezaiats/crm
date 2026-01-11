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
											<th>{{ __('content.equity') }}</th>
											<th>{{ __('content.free_margin') }}</th>
											<th>{{ __('content.credit') }}</th>
                                	<th>{{ __('content.currency') }}</th>
                                	<th>{{ __('content.created_at') }}</th>
                            </tr>
                        </thead>
                        <tbody>
									@php $counter = 1; @endphp
									@forelse ($daily_balances as $app_wallet)
										<tr>
											<td>{{ $counter++ }}</td>
											<td>{{ number_format($app_wallet->balance, 4, '.', '') }}</td>
											<td>{{ number_format($app_wallet->equity, 4, '.', '') }}</td>
											<td>{{ number_format($app_wallet->free_margin, 4, '.', '') }}</td>
											<td>{{ number_format($app_wallet->credit, 4, '.', '') }}</td>
											<td>{{ $app_wallet->currency ?? '-' }}</td>
											<td>{{ $app_wallet?->time ?? '-' }}</td>
										</tr>
									@empty
										<tr>
											<td colspan="7">{{ __('content.no_data_available') }}</td>
										</tr>
									@endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
