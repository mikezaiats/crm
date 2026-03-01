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
                <form class="form-horizontal" action="{{ route('affiliate-website-exceptions.index') }}"
                    method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="affiliate_website_id" id="affiliate_website_id"
                                class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.affiliate_website') }}"
                                title="{{ __('content.affiliate_website') }}">
                                <option value="">{{ __('content.affiliate_website') }}</option>
                                @foreach ($affiliateWebsites as $site_key => $site_name)
                                    <option @if ($request->get('affiliate_website_id') == $site_key) selected @endif
                                        value="{{ $site_key }}">{{ $site_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('affiliate-website-exceptions.index') }}">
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
            <h4 class="card-title">{{ __('content.affiliate_websites_exceptions') }}</h4>
            <div class="heading-elements">
                @can('create-affiliate_website_exception')
                    <a class="btn btn-success" href="{{ route('affiliate-website-exceptions.create') }}"><i
                            class="la la-plus"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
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
                                <th>{{ __('content.website') }}</th>
                                <th>{{ __('content.countries') }}</th>
                                <th>{{ __('content.redirect_to_website') }}</th>
                                <th>{{ __('content.source') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($affiliateWebsiteExceptions) > 0)
                                @php $counter = ($affiliateWebsiteExceptions->currentpage()-1) * $affiliateWebsiteExceptions->perpage() + 1; @endphp
                                @foreach ($affiliateWebsiteExceptions as $website)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $website->affiliateWebsite->name }}</td>
                                        <td>
                                            @if (!empty($website->country_ids))
                                                @foreach ($website->country_ids as $country_id)
                                                    @if (array_key_exists($country_id, $countries))
                                                        {{ $countries[$country_id] }}
                                                        {!! ($loop->first ? '' : $loop->index % 15 == 0) ? '<br/>' : ', ' !!}
                                                    @endif
                                                @endforeach
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $website->redirectAffiliateWebsite?->name ?? __('content.waiting_list') }}</td>
                                        <td>{{ $sources[$website->source] ?? '-' }}</td>
                                        <td>{{ $website->created_at ?? '-' }}</td>
                                        <td>{{ $website->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('affiliate-website-exceptions.show', $website->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-affiliate_website_exception')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('affiliate-website-exceptions.destroy', $website->id) }}"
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
                    @include('templates.pub.paginator', [
                        'model' => $affiliateWebsiteExceptions,
                    ])
                </div>
            </div>
        </div>
    </div>


@endsection
