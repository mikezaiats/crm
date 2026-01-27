@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    <div class="card border border-dark shadow-none">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.orders') }}:
                {{ $mt_account->mtGroup->tradingPlatform->name }} - {{ $mt_account->login }}
            </h4>
            <div class="heading-elements">
                <a class="btn btn-dark text-white"
                    href="{{ route('manage-mt-accounts.orders-history', $mt_account->id) }}">
                    <i class="la la-history"></i>
                    <span class="d-lg-inline-block d-none">{{ __('content.orders_history') }}</span>
                </a>

                @can('export-orders-manage_mt_account')
                    <a class="btn btn-warning text-white @if (count($orders) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('manage-mt-accounts.export-orders', $mt_account->id) }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-striped datatable-filter"
                        data-paging="false" data-info="false" data-searching="false">
                        <thead>
                            <tr>
                                <th>{{ __('content.order') }}</th>
                                <th>{{ __('content.symbol') }}</th>
                                <th>{{ __('content.reason') }}</th>
                                <th>{{ __('content.time') }}</th>
                                <th>{{ __('content.type') }}</th>
                                <th>{{ __('content.volume') }}</th>
                                <th>{{ __('content.price') }}</th>
                                <th>{{ __('content.current_price') }}</th>
                                <th>{{ __('content.order_state') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($orders) > 0)
                                @foreach ($orders as $item)
                                    <tr>
                                        <td>{{ $item->order }} </td>
                                        <td>{{ $item->symbol }} </td>
                                        <td>{{ $reasons[$item->reason] }}</td>
                                        <td>{{ $item->time_setup }} </td>
                                        <td>{{ $types[$item->type] ?? '-' }}</td>
                                        <td>{{ $item->volume_initial ? $item->volume_initial : '-' }} </td>
                                        <td>{{ $item->price_order }} </td>
                                        <td>{{ $item->price_current }} </td>
                                        <td>{{ $states[$item->state] ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="9"> {{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
