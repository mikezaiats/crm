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
                <form class="form-horizontal" action="{{ route('affiliate-websites.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.url') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('affiliate-websites.index') }}">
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
            <h4 class="card-title">{{ __('content.affiliate_websites') }}</h4>
            <div class="heading-elements">
                @can('view-affiliate_website_config_key')
                    <a class="btn btn-secondary" href="{{ route('affiliate-website-configs.index') }}">
                        <i class="la la-cog"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.websites_config') }}</span>
                    </a>
                @endcan

                @can('view-affiliate_website_translatable_config')
                    <a class="btn btn-secondary" href="{{ route('affiliate-website-translatable-configs.index') }}">
                        <i class="las la-cogs"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.websites_translatable_config') }}</span>
                    </a>
                @endcan

                @can('view-affiliate_website_exception')
                    <a class="btn btn-info" href="{{ route('affiliate-website-exceptions.index') }}">
                        <i class="las la-redo"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.affiliate_websites_exceptions') }}</span>
                    </a>
                @endcan

                @can('create-affiliate_website')
                    <a class="btn btn-success" href="{{ route('affiliate-websites.create') }}">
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
                                <th>{{ __('content.site_url') }}</th>
                                <th>{{ __('content.portal_url') }}</th>
                                <th>{{ __('content.crm_url') }}</th>
                                <th>{{ __('content.aliases') }}</th>
                                <th>{{ __('content.entity') }}</th>
                                <th>{{ __('content.iso') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($affiliateWebsite) > 0)
                                @php $counter = ($affiliateWebsite->currentpage()-1) * $affiliateWebsite->perpage() + 1; @endphp
                                @foreach ($affiliateWebsite as $website)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $website->site_name ?? '-' }}</td>
                                        <td>{{ $website->name ?? '-' }}</td>
                                        <td>{{ $website->crm_name ?? '-' }}</td>
                                        <td>
                                            @if (is_array($website->aliases) && !empty($website->aliases))
                                                {!!  implode('<br/>', $website->aliases ?? []) !!}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $website->regulationEntity->name ?? '-' }}</td>
                                        <td>{{ $website->iso ?? '-' }}</td>
                                        <td>{{ $website->created_at ?? '-' }}</td>
                                        <td>{{ $website->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('affiliate-websites.show', $website->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-affiliate_website')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('affiliate-websites.destroy', $website->id) }}"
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
                                    <td colspan="10">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $affiliateWebsite])
                </div>
            </div>
        </div>
    </div>

@endsection
