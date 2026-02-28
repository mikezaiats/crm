@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.report_sections_list') }}</h4>
                        <div class="heading-elements">
                            @can('create-market_report_instrument')
                                @if ($request->get('report_id'))
                                    <a class="btn btn-success"
                                        href="{{ route('market-report-instruments.create', ['report_id' => $request->get('report_id')]) }}"><i
                                            class="la la-plus"></i> <span
                                            class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
                                @else
                                    <a class="btn btn-success" href="{{ route('market-report-instruments.create') }}"><i
                                            class="la la-plus"></i> <span
                                            class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
                                @endif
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
                                            <th>{{ __('content.report') }}</th>
                                            <th>{{ __('content.title') }}</th>
                                            <th>{{ __('content.symbol') }}</th>
                                            <th>{{ __('content.created_at') }}</th>
                                            <th>{{ __('content.updated_at') }}</th>
                                            <th>{{ __('content.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($market_report_instruments) > 0)
                                            @php $counter = ($market_report_instruments->currentpage()-1) * $market_report_instruments->perpage() + 1; @endphp
                                            @foreach ($market_report_instruments as $instrument)
                                                <tr>
                                                    <td>{{ $counter++ }}</td>
                                                    <td>{{ $instrument->marketReport->title ?? '-' }}</td>
                                                    <td>{{ $instrument->title ?? '-' }}</td>
                                                    <td>{{ $instrument->instrument->symbol ?? '-' }}</td>
                                                    <td>{{ $instrument->created_at ?? '-' }}</td>
                                                    <td>{{ $instrument->updated_at ?? '-' }}</td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                                aria-haspopup="true" aria-expanded="true">
                                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                            </a>
                                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                                <a class="dropdown-item"
                                                                    href="{{ route('market-report-instruments.show', $instrument->id) }}">{{ __('content.show') }}
                                                                </a>
                                                                @can('delete-market_report_instrument')
                                                                    <a class="dropdown-item confirmation_dialog"
                                                                        data-url="{{ route('market-report-instruments.destroy', $instrument->id) }}"
                                                                        data-method="DELETE" data-placement="top"
                                                                        data-title="tooltip" title="">
                                                                        {{ __('content.delete') }}
                                                                    </a>
                                                                @endcan
                                                            </span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7">{{ __('content.no_data_available') }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                                @include('templates.pub.paginator', [
                                    'model' => $market_report_instruments,
                                ])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
