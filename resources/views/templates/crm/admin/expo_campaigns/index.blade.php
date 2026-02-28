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
                <form class="form-horizontal" action="{{ route('expo-campaigns.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('expo-campaigns.index') }}">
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
            <h4 class="card-title">{{ __('content.expo_campaigns') }}</h4>
            <div class="heading-elements">
                @can('create-expo_campaigns')
                    <a class="btn btn-success" href="{{ route('expo-campaigns.create') }}"><i class="la la-plus"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
                @endcan
                @can('export-expo_campaigns')
                    <a class="btn btn-warning text-white @if (count($expoCampaigns) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('expo-campaigns.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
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
                                <th>{{ __('content.slug') }}</th>
                                <th>{{ __('content.start_date') }}</th>
                                <th>{{ __('content.end_date') }}</th>
                                <th>{{ __('content.max_capacity_per_slot') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($expoCampaigns) > 0)
                                @php $counter = ($expoCampaigns->currentpage()-1) * $expoCampaigns->perpage() + 1; @endphp
                                @foreach ($expoCampaigns as $expoCampaign)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $expoCampaign->name }}</td>
                                        <td>{{ $expoCampaign->slug }}</td>
                                        <td>{{ $expoCampaign->start_date->format('Y-m-d') }}</td>
                                        <td>{{ $expoCampaign->end_date->format('Y-m-d') }}</td>
                                        <td>{{ $expoCampaign->max_capacity_per_slot }}</td>
                                        <td>{{ $expoCampaign->created_at ?? '-' }}</td>
                                        <td>{{ $expoCampaign->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('expo-campaigns.show', $expoCampaign->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>
                                                    @can('delete-expo_campaigns')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('expo-campaigns.destroy', $expoCampaign->id) }}"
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
                                    <td colspan="9">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $expoCampaigns])

                </div>
            </div>
        </div>
    </div>

@endsection