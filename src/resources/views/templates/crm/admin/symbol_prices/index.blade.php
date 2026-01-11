@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.symbol_prices') }}</h4>
            <div class="heading-elements"> </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>{{ __('content.symbol') }}</th>
                                <th>{{ __('content.ask') }}</th>
                                <th>{{ __('content.ask_low') }}</th>
                                <th>{{ __('content.ask_high') }}</th>
                                <th>{{ __('content.bid') }}</th>
                                <th>{{ __('content.bid_low') }}</th>
                                <th>{{ __('content.bid_high') }}</th>
                                <th>{{ __('content.open_price') }}</th>
                                <th>{{ __('content.close_price') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($symbols) > 0)
                                @foreach ($symbols as $symbol)
                                    <tr @if ($symbol['Ask'] == 0) class="text-danger" @endif>
                                        <td>{{ $symbol['Symbol'] ?? '-' }}</td>
                                        <td>{{ $symbol['Ask'] ?? '-' }}</td>
                                        <td>{{ $symbol['AskLow'] ?? '-' }}</td>
                                        <td>{{ $symbol['AskHigh'] ?? '-' }}</td>
                                        <td>{{ $symbol['Bid'] ?? '-' }}</td>
                                        <td>{{ $symbol['BidLow'] ?? '-' }}</td>
                                        <td>{{ $symbol['BidHigh'] ?? '-' }}</td>
                                        <td>{{ $symbol['PriceOpen'] ?? '-' }}</td>
                                        <td>{{ $symbol['PriceClose'] ?? '-' }}</td>
                                        <td>{{ $symbol['Timestamp'] ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="10">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
