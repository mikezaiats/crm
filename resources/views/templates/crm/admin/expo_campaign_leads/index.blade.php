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
                <form class="form-horizontal" action="{{ route('expo-campaign-leads.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-4 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-4 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('email') ?? '' }}" name="email"
                                placeholder="{{ __('content.email') }}" class="form-control" />
                        </div>

                        <div class="col-xl-4 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('phone') ?? '' }}" name="phone"
                                placeholder="{{ __('content.phone') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('expo-campaign-leads.index') }}">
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
            <h4 class="card-title">{{ __('content.expo_campaign_leads') }}</h4>
            <div class="heading-elements">
                @can('create-expo_campaign_leads')
                    <a class="btn btn-success" href="{{ route('expo-campaign-leads.create') }}"><i class="la la-plus"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
                @endcan
                @can('export-expo_campaign_leads')
                    <a class="btn btn-warning text-white @if (count($expoCampaignLeads) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('expo-campaign-leads.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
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
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.email') }}</th>
                                <th>{{ __('content.phone') }}</th>
                                <th>{{ __('content.campaign_name') }}</th>
                                <th>{{ __('content.date') }}</th>
                                <th>{{ __('content.time') }}</th>
                                <th>{{ __('content.register_date') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($expoCampaignLeads) > 0)
                                @php $counter = ($expoCampaignLeads->currentpage()-1) * $expoCampaignLeads->perpage() + 1; @endphp
                                @foreach ($expoCampaignLeads as $expoCampaignLead)
                                    <tr>

                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $expoCampaignLead->name }}</td>
                                        <td>{{ $expoCampaignLead->email }}</td>
                                        <td>{{ $expoCampaignLead->phone }}</td>
                                        <td>{{ $expoCampaignLead->expoCampaignSlot?->expoCampaign?->name ?? 'N/A' }}</td>
                                        <td>{{ $expoCampaignLead->expoCampaignSlot?->date->format('Y-m-d') ?? 'N/A' }}</td>
                                        <td>{{ $expoCampaignLead->expoCampaignSlot?->start_time?->format('H:i') . ' - ' . $expoCampaignLead->expoCampaignSlot?->end_time?->format('H:i')  }}</td>
                                        <td>{{ $expoCampaignLead->created_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('expo-campaign-leads.show', $expoCampaignLead->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>
                                                    @can('delete-expo_campaign_leads')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('expo-campaign-leads.destroy', $expoCampaignLead->id) }}"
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
                                    <td colspan="12">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $expoCampaignLeads])

                </div>
            </div>
        </div>
    </div>

@endsection