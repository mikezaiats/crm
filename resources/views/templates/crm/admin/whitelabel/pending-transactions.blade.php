@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.pending_transactions') }}</h4>
            <div class="heading-elements">
                @can('internal-transfer-request-whitelabel_transaction')
                    <a class="btn btn-dark text-white" href="{{ route('whitelabel.internal-transfer-request') }}">
                        {{ __('content.internal_transfer') }}
                    </a>
                @endcan

                @can('create-whitelabel_transaction')
                    <a class="btn btn-success text-white" href="{{ route('whitelabel.create') }}">
                       {{ __('content.create') }}
                    </a>
                @endcan
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('content.reference_id') }}</th>
                            <th>{{ __('content.account_number') }}</th>
                            <th>{{ __('content.account_name') }}</th>
                            <th>{{ __('content.amount') }}</th>
                            <th>{{ __('content.trading_platform') }}</th>
                            <th>{{ __('content.type') }}</th>
                            <th>{{ __('content.status') }}</th>
                            <th>{{ __('content.created_date') }}</th>
                            <th>{{ __('content.last_update_time') }}</th>
                            <th>{{ __('content.action') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($transactions as $indexKey => $transaction)
                            <tr>
                                <td>{{ $indexKey+1}}</td>
                                <td>{{ $transaction->id}}</td>
                                <td>{{ array_to_string([ $transaction->account_number, $transaction->to_account_number]) ?? '-' }}</td>
                                <td>{{ $transaction->account_name ?? '-' }}</td>
                                <td>{{ $transaction->amount  }}</td>
                                <td>{{ strtoupper($transaction->trading_platform_name) }}</td>
                                <td>{{ str_replace('Whitelabel' , '' , $transaction->type_name) }}</td>
                                <td> {!! $transaction->statusBadge !!}</td>
                                <td>{{ $transaction->created_at->toDateTimeString()}}</td>
                                <td>{{ $transaction->updated_at->toDateTimeString()}}</td>
                                <td>
                                    <div class="dropdown">
                                        <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                           aria-haspopup="true" aria-expanded="true">
                                            <i class="la la-ellipsis-v la-2x align-middle"></i>
                                        </a>
                                        <span aria-labelledby="ActionNav" class="dropdown-menu">
                                            <a class="dropdown-item"
                                               href="{{ route('whitelabel.show', $transaction->id) }}">
                                                {{ __('content.show') }}
                                            </a>
                                        </span>
                                    </div>
                               </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11">{{ __('content.no_data_available') }}</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>

                    @include('templates.pub.paginator', ['model' => $transactions])
                </div>
            </div>
        </div>
    </div>

@endsection
