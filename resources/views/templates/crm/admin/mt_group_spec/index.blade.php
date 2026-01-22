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
                <form class="form-horizontal" action="{{ route('mt-group-specs.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->internal_account_name ?? '' }}" name="internal_account_name"
                                   placeholder="{{ __('content.internal_account_name') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->group_name ?? '' }}" name="group_name"
                                placeholder="{{ __('content.group_name') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->group_type ?? '' }}" name="group_type"
                                placeholder="{{ __('content.group_type') }}" class="form-control" />
                        </div>

                        @if (count($affiliate_websites) > 0)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="site_id" id="site_id" class="form-control selectpicker"
                                    title="{{ __('content.regulation_entity') }}"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.regulation_entity') }}">
                                    <option value="">{{ __('content.regulation_entity') }}</option>
                                    @foreach ($affiliate_websites as $e_key => $e_name)
                                        <option value="{{ $e_key }}"
                                            @if ($request->get('site_id') == $e_key) selected @endif>{{ $e_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        @if (count($countries) > 0)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="country_id" id="countries" class="form-control selectpicker"
                                    title="{{ __('content.country') }}"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}">
                                    <option value="">{{ __('content.country') }}</option>
                                    @foreach ($countries as $c_key => $c_name)
                                        <option value="{{ $c_key }}"
                                            @if ($request->get('country_id') == $c_key) selected @endif>{{ $c_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif


                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('mt-group-specs.index') }}">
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
            <h4 class="card-title">{{ __('content.mt_group_specification') }}</h4>
            <div class="heading-elements">
                @can('view-mt_group_spec_swap')
                    <a class="btn btn-dark" href="{{ route('mt-group-spec-swaps.index') }}">
                        <i class="las la-stream"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.mt_specs_swaps') }}</span>
                    </a>
                @endcan

                @can('create-mt_group_spec')
                    <a class="btn btn-success" href="{{ route('mt-group-specs.create') }}"><i class="la la-plus"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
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
                                <th>{{ __('content.account_name') }}</th>
                                <th>{{ __('content.internal_account_name') }}</th>
                                <th>{{ __('content.min_deposit') }}</th>
                                <th>{{ __('content.spread_type') }}</th>
                                <th>{{ __('content.trading_platforms') }}</th>
                                <th>{{ __('content.websites') }}</th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.swap_free') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($specs) > 0)
                                @php $counter = ($specs->currentpage()-1) * $specs->perpage() + 1; @endphp
                                @foreach ($specs as $spec)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $spec->account_name ?? '-' }}</td>
                                        <td>{{ $spec->internal_account_name ?? '-' }}</td>
                                        <td>${{ $spec->min_deposit ?? 0 }}</td>
                                        <td>{{ $spec->spread_type }}</td>
                                        <td>
                                            @php $platforms = []; @endphp
                                            @foreach ($trading_platforms as $platform_id => $name)
                                                @if (in_array($platform_id, json_decode($spec->trading_platform_ids)))
                                                    @php $platforms[] .= $name @endphp
                                                @endif
                                            @endforeach
                                            {{ implode(', ', (array) $platforms) }}
                                        </td>
                                        <td>
                                            @if ($affiliate_websites && $spec->affiliate_website_id ?? [])
                                                {{ $spec->affiliateWebsite?->site_name ?? '-' }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if ($spec->authorized_regions && in_array('all', $spec->authorized_regions))
                                                {{ __('content.all_countries') }}
                                            @else
                                                @forelse ((array) $spec->authorized_regions as $country_id)
                                                    @if (array_key_exists($country_id, $countries))
                                                        {{ $country_codes[$country_id] }}
                                                        {!! ($loop->first ? '' : $loop->index % 20 == 0) ? '<br/>' : ($loop->last ? '.' : ' ,') !!}
                                                    @endif
                                                @empty
                                                    -
                                                @endforelse
                                            @endif
                                        </td>
                                        <td>{{ !blank($spec->swap_free) ? __('content.' . $spec::$swapFreeTypes[$spec->swap_free]) : '-'  }}</td>
                                        <td>{{ $spec->created_at ?? '-' }}</td>
                                        <td>{{ $spec->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('mt-group-specs.show', $spec->id) }}">{{ __('content.show') }}
                                                    </a>
                                                    @can('delete-mt_group_spec')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('mt-group-specs.destroy', $spec->id) }}"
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
                    @include('templates.pub.paginator', ['model' => $specs])
                </div>
            </div>
        </div>
    </div>

@endsection
