@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    <div class="card border border-dark shadow-none">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.orders_history') }}:
                {{ $mt_account->mtGroup->tradingPlatform->name }} - {{ $mt_account->login }}
            </h4>
            <div class="heading-elements">
                @can('export-order-history-manage_mt_account')
                    <a class="btn btn-warning text-white"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('manage-mt-accounts.export-order-history', $mt_account->id) }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="orders-history-table" class="table table-bordered table-hover table-striped">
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
                        <tbody></tbody>
                    </table>
                </div>
                <div id="scroll-loading" class="text-center p-2" style="display:none;">
                    <i class="la la-spinner la-spin"></i> {{ __('content.loading') }}...
                </div>
                <div id="record-count" class="text-muted small p-1"></div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
@include('templates.crm.admin.mt_account_management._datatable_scroll', [
    'tableSelector' => '#orders-history-table',
    'dtColumns' => json_encode([
        ['data' => 'order'],
        ['data' => 'symbol'],
        ['data' => 'reason'],
        ['data' => 'time_setup'],
        ['data' => 'type'],
        ['data' => 'volume_initial'],
        ['data' => 'order_price'],
        ['data' => 'current_price'],
        ['data' => 'state'],
    ]),
    'defaultSortCol' => 3,
    'defaultSortDir' => 'desc',
])
@endsection
