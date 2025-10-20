@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                @include('templates.crm.admin.mt_account_management.search')
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card border border-dark shadow-none">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.history') }}:
                            {{ $mt_account->mtGroup->tradingPlatform->name }} - {{ $mt_account->login }}
                        </h4>
                        <div class="heading-elements">
                            @can('export-deals-manage_mt_account')
                                <a class="btn btn-warning text-white @if (isset($history) && count($history) == '0') disabled @endif"
                                    data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                                    href="{{ route('manage-mt-accounts.export-deals', $mt_account->id) }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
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
                                    data-paging="false" data-info="false" data-searching="false" data-order='[[1, "desc"]]'>
                                    <thead>
                                        <tr>
                                            <th>{{ __('content.deal') }}</th>
                                            <th>{{ __('content.time') }}</th>
                                            <th>{{ __('content.type') }}</th>
                                            <th>{{ __('content.symbol') }}</th>
                                            <th>{{ __('content.volume') }}</th>
                                            <th>{{ __('content.price') }}</th>
                                            <th>{{ __('content.S/L') }}</th>
                                            <th>{{ __('content.T/P') }}</th>
                                            <th>{{ __('content.time') }}</th>
                                            <th>{{ __('content.price') }}</th>
                                            <th>{{ __('content.reason') }}</th>
                                            <th>{{ __('content.commission') }}</th>
                                            <th>{{ __('content.swap') }}</th>
                                            <th>{{ $mt_account->mtGroup->currency->code }}</th>
                                            <th>{{ __('content.comment') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (isset($history) && count($history) > 0)
                                            @foreach ($history as $item)
                                                @php
                                                    $action = $actions[$item->action];
                                                    $extended = in_array($action, ['Balance', 'Balance']) ? true : false;
                                                @endphp
                                                <tr>
                                                    <td>{{ $item->ticket }}</td>
                                                    <td>{{ $item->open_time }}</td>
                                                    <td>{{ $action }}</td>
                                                    <td @if ($extended) colspan="10" @endif>
                                                        @if ($extended)
                                                            {{ $item->comment }}
                                                        @else
                                                            {{ $item->symbol }}
                                                        @endif
                                                    </td>
                                                    <td @if ($extended) style='display:none' @endif>
                                                        {{ $item->volume }}</td>
                                                    <td @if ($extended) style='display:none' @endif>
                                                        {{ $item->open_price }}</td>
                                                    <td @if ($extended) style='display:none' @endif>
                                                        {{ $item->sl_price }}</td>
                                                    <td @if ($extended) style='display:none' @endif>
                                                        {{ $item->tp_price }}</td>
                                                    <td @if ($extended) style='display:none' @endif>
                                                        {{ $item->close_time }}</td>
                                                    <td @if ($extended) style='display:none' @endif>
                                                        {{$item->close_price }}</td>
                                                    <td @if ($extended) style='display:none' @endif>
                                                        {{ $reasons[$item->reason] }}</td>
                                                    <td @if ($extended) style='display:none' @endif>
                                                        {{ $item->commission }}</td>
                                                    <td @if ($extended) style='display:none' @endif>
                                                        {{ $item->swaps }}</td>
                                                    <td>{{ $item->profit }}</td>
                                                    <td>{{ $item->comment }}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="15">
                                                    {{ __('content.no_data_available') }}
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
