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
                <form class="form-horizontal" action="{{ route('country-entity-risk-levels.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="affiliate_website_id" id="affiliate_website_id" class="form-control selectpicker"
                                title="{{ __('content.affiliate_website') }}" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.affiliate_website') }}">
                                <option value="">{{ __('content.affiliate_website') }}</option>
                                @foreach ($websites as $e_key => $e_name)
                                    <option value="{{ $e_key }}" @if ($request->get('affiliate_website_id') == $e_key) selected @endif>
                                        {{ $e_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="country_id" id="country_id" class="form-control selectpicker"
                                title="{{ __('content.country') }}" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.country') }}">
                                <option value="">{{ __('content.country') }}</option>
                                @foreach ($countries as $e_key => $e_name)
                                    <option value="{{ $e_key }}" @if ($request->get('country_id') == $e_key) selected @endif>
                                        {{ $e_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="risk_level" id="risk_level" class="form-control selectpicker"
                                title="{{ __('content.risk_level') }}" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.risk_level') }}">
                                <option value="">{{ __('content.risk_level') }}</option>
                                @foreach ($levels as $e_key => $e_name)
                                    <option value="{{ $e_key }}" @if ($request->get('risk_level') == $e_key) selected @endif>
                                        {{ __('content.'.$e_name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('countries.index') }}">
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
            <h4 class="card-title">{{ __('content.country_entity_risk_levels') }}</h4>
            <div class="heading-elements">
                @can('create-country_entity_risk_level')
                    <a class="btn btn-success" href="{{ route('country-entity-risk-levels.create') }}">
                        <i class="la la-plus"></i> 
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
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.website') }}</th>
                                <th>{{ __('content.risk_level') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($data) > 0)
                                @php $counter = ($data->currentpage()-1) * $data->perpage() + 1; @endphp
                                @foreach ($data as $item)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $item->country_name ?? '-' }}</td>
                                        <td>{{ $item->affiliate_website_name ?? '-' }}</td>
                                        <td>{{ $item->created_at ?? '-' }}</td>
                                        <td>{{ $item->updated_at ?? '-' }}</td>
                                        <td>{{ $item->affiliate_website_name ?? '-' }}</td>
                                        <td>{{ $item->getRiskLevel() ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('country-entity-risk-levels.show', $item->id) }}">{{ __('content.show') }}
                                                    </a>
                                                    @can('delete-country_entity_risk_level')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('country-entity-risk-levels.destroy', $item->id) }}"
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
                                    <td colspan="7">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $data])
                </div>
            </div>
        </div>
    </div>

@endsection
