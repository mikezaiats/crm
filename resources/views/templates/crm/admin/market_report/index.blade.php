@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <a data-action="collapse">
            <div class="card-header">
                <h4 class="card-title">{{ __('content.search_filter') }}</h4>
                <div class="heading-elements">
                    <ul class="list-inline mb-0">
                        <li><i class="la la-plus"></i></li>
                    </ul>
                </div>
            </div>
        </a>
        <div class="card-content card-filters collapse {{ collapsed_filter() }}">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('market-reports.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('title') ?? '' }}" name="title"
                                placeholder="{{ __('content.title') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="type" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.all_type') }}"
                                title="{{ __('content.all_type') }}">
                                <option value="">{{ __('content.all_type') }}</option>
                                @foreach ($market_report_types as $key => $value)
                                    <option value="{{ $key }}" @if ($key == $request->get('type')) selected @endif>
                                        {{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('market-reports.index') }}">
                                <i class="la la-reply"></i> {{ __('content.reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            @if (!empty($type_id))
                <h4 class="card-title">{{ ucfirst($market_reports[0]->marketReportType->type) }}</h4>
            @else
                <h4 class="card-title">{{ __('content.market_reports') }}</h4>
            @endif
            <div class="heading-elements">
                @can('view-market_report_type')
                    <a class="btn btn-dark" href="{{ route('market-report-types.index') }}"><i class="las la-stream"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.market_report_types') }}</span>
                    </a>
                @endcan

                @can('export-market_report')
                    <a class="btn btn-warning text-white @if (count($market_reports) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('market-reports.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan
                @can('create-market_report')
                <a class="btn btn-success" href="{{ route('market-reports.create') }}"> <i class="la la-plus"></i>
                    <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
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
                                <th>{{ __('content.title') }}</th>
                                <th>{{ __('content.type') }}</th>
                                <th>{{ __('content.report_date') }}</th>
                                <th>{{ __('content.websites') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($market_reports) > 0)
                                @php $counter = ($market_reports->currentpage()-1) * $market_reports->perpage() + 1; @endphp
                                @foreach ($market_reports as $report)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $report->title }}</td>
                                        <td>{{ $report->marketReportType->type }}</td>
                                        <td>{{ $report->report_date }}</td>
                                        <td>
                                            @php $sites = json_decode((string) $report->websites, true) ?? []; @endphp
                                            @forelse ($sites as $site_id)
                                                @if (array_key_exists($site_id, $affiliateWebsiteArr))
                                                    {{ $affiliateWebsiteArr[$site_id] }}
                                                    {!! !$loop->last ? '<br/>' : '' !!}
                                                @endif
                                            @empty
                                                -
                                            @endforelse
                                        </td>
                                        <td>{{ $report->created_at ?? '-' }}</td>
                                        <td>{{ $report->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="status badge @if ($report::$statuses[$report->status] == 'Draft') badge-outline-warning
                                            @elseif($report::$statuses[$report->status] == 'Published')
                                            badge-outline-success @endif">
                                                {{ $report::$statuses[$report->status] }}</div>
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('market-reports.show', $report->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @if ($report->marketReportType->multi_section && auth()->user()?->can('view-market_report_instrument'))
                                                        <a class="dropdown-item"
                                                            href="{{ route('market-report-instruments.index', ['report_id' => $report->id]) }}">
                                                            {{ __('content.show_sections') }}
                                                        </a>
                                                    @endif

                                                    @can('send-email-market_report')
                                                        @if($report->status == 1 && $report->marketReportType->mailable == '1' && $report->email_sent == 0)
                                                            <a class="dropdown-item ajax_send_report_dialog"
                                                                data-url="{{ route('market-reports.send-email', $report->id) }}"
                                                                data-method="POST">
                                                                {{ __('content.send_email') }}
                                                            </a>
                                                        @endif
                                                    @endcan

                                                    @can('delete-market_report')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('market-reports.destroy', $report->id) }}"
                                                            data-method="DELETE">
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
                                    <td colspan="8">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $market_reports])
                </div>
            </div>
        </div>
    </div>

    @can('send-email-market_report')
        <div class="modal fade" id="market-report-modal" tabindex="-1" role="dialog" aria-labelledby="sendReportModalLavel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="sendReportModalLavel">{{ __('content.filter_receipts') }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form class="ajax_form form-horizontal" action="#" method="POST" id="report_send_email">
                            <div class="alert alert-success" style="display:none;">
                                <span class="mb-0"></span>
                            </div>

                            <div class="alert alert-info" style="display:none;">
                                <span class="mb-0"></span>
                            </div>

                            @csrf
                            {{ method_field('POST') }}

                            <div class="form-group row">
                                <div class="offset-md-3 col-md-9">
                                    <p class="mb-0">
                                        {{ __('content.ingot_popup_send_report_modal_message') }}
                                    </p>
                                </div>
                            </div>

                            @isset($account_types)
                                <div class="form-group row">
                                    <label class="col-md-3 label-control">{{ __('content.account_type') }}</label>
                                    <div class="col-md-9">
                                        <select name="account_types[]" class="form-control selectpicker" data-live-search="true"
                                            data-live-search-placeholder="{{ __('content.account_type') }}"
                                            title="{{ __('content.account_type') }}" multiple data-actions-box="true">
                                            @foreach ($account_types as $account_type_id => $account_type)
                                                :?>
                                                <option value="{{ $account_type_id }}" selected>{{ $account_type }}</option>
                                            @endforeach
                                        </select>
                                        <span class="help-block" for="account_types"></span>
                                    </div>
                                </div>
                            @endisset

                            @isset($regions)
                                <div class="form-group row">
                                    <label class="col-md-3 label-control">{{ __('content.region') }}</label>
                                    <div class="col-md-9">
                                        <select name="regions[]" class="form-control selectpicker" data-live-search="true"
                                            data-live-search-placeholder="{{ __('content.region') }}"
                                            title="{{ __('content.region') }}" multiple data-actions-box="true">
                                            @foreach ($regions as $region)
                                                :?>
                                                <option selected>{{ $region }}</option>
                                            @endforeach
                                        </select>
                                        <span class="help-block" for="regions"></span>
                                    </div>
                                </div>
                            @endisset

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success"
                                    id="modal-btn-yes">{{ __('send') }}</button>
                                <button type="button" class="btn btn-danger" data-dismiss="modal"
                                    aria-label="Close">{{ __('cancel') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endcan

@endsection
