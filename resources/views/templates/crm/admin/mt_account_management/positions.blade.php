@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    <div class="card border border-dark shadow-none">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.positions') }}:
                {{ $mt_account->mtGroup->tradingPlatform->name }} - {{ $mt_account->login }}
            </h4>
            <div class="heading-elements">
                @can('export-positions-manage_mt_account')
                    <a class="btn btn-warning text-white @if ($positions->count() == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('manage-mt-accounts.export-positions', $mt_account->id) }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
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
                        data-paging="false" data-info="false" data-searching="false" data-order='[[7, "desc"]]'>
                        <thead>
                            <tr>
                                <th>{{ __('content.ticket') }}</th>
                                <th>{{ __('content.symbol') }}</th>
                                <th>{{ __('content.action') }}</th>
                                <th>{{ __('content.volume') }}</th>
                                <th>{{ __('content.reason') }}</th>
                                <th>{{ __('content.swaps') }}</th>
                                <th>{{ __('content.open_price') }}</th>
                                <th>{{ __('content.open_time') }}</th>
                                <th>{{ __('content.profit') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($positions->count())
                                @foreach ($positions as $position)
                                    <tr>
                                        <td>{{ $position->ticket }} </td>
                                        <td>{{ $position->symbol }}</td>
                                        <td>{{ $actions[$position->action] }}</td>
                                        <td>{{ $position->volume }}</td>
                                        <td>{{ $reasons[$position->reason] }}</td>
                                        <td>{{ $position->swaps ?? '' }}</td>
                                        <td>{{ $position->open_price }}</td>
                                        <td>{{ $position->time_created }}</td>
                                        <td class="@if ($position->profit > 0) text-success @elseif ($position->profit < 0) text-danger @endif">
                                            {{ $position->profit }}
                                        </td>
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
