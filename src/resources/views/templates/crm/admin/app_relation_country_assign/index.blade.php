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
                <form class="form-horizontal" action="{{ current_route() }}" method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select class="form-control selectpicker" name="entity_id"
                            title="{{ __('content.regulation_entity') }}"
                            data-live-search="true"
									 data-live-search-placeholder="{{ __('content.regulation_entity') }}">
                                <option value="">{{ __('content.regulation_entity') }}</option>
                                @foreach ($entities as $e_id => $e_name)
                                    <option @if($request->get('entity_id') == $e_id) selected @endif  value="{{ $e_id }}">{{ $e_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="assign_role" class="form-control selectpicker" title="{{ __('content.assign_role') }}" data-live-search="true" >
                                <option value="">{{ __('content.assign_role') }}</option>
                                <option value="acquisition" @if($request->get('assign_role') == 'acquisition') selected @endif>{{ __('content.acquisition') }}</option>
                                <option value="retention" @if($request->get('assign_role') == 'retention') selected @endif>{{ __('content.retention') }}</option>
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="country_id" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.countries') }}"
                                title="{{ __('content.countries') }}">
                                <option value="">{{ __('content.countries') }}</option>
                                @foreach ($countries as $country_id => $country_name)
                                    <option @if($request->get('country_id') == $country_id) selected @endif value="{{ $country_id }}">{{ $country_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="citizenship_id" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.citizenship') }}"
                                title="{{ __('content.citizenship') }}">
                                <option value="">{{ __('content.citizenship') }}</option>
                                @foreach ($countries as $country_id => $country_name)
                                    <option @if($request->get('citizenship_id') == $country_id) selected @endif value="{{ $country_id }}">{{ $country_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="lead_source" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.lead_source') }}"
                                title="{{ __('content.lead_source') }}">
                                <option value="">{{ __('content.lead_source') }}</option>
                                @foreach ($lead_sources as $lead_source_id => $lead_source_name)
                                    <option @if($request->get('lead_source') == $lead_source_id) selected @endif value="{{ $lead_source_id }}">{{ $lead_source_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                         <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div>
                                <h6 class="card-title font-weight-bold mb-1 text-uppercase text-secondary">{{ __('content.referral') }}</h6>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="" id="all_referral" name="referral" checked="checked" class="custom-control-input" @if (!$request->referral) checked @endif> 
                                    <label for="all_referral" class="custom-control-label text-capitalize">{{ __('content.all') }}</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="yes" id="has_referral" name="referral" class="custom-control-input" @if ($request->referral == 'yes') checked @endif> 
                                    <label for="has_referral" class="custom-control-label text-capitalize">{{ __('content.has_referral') }}</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="no" id="has_no_referral" name="referral" class="custom-control-input" @if ($request->referral == 'no') checked @endif> 
                                    <label for="has_no_referral" class="custom-control-label text-capitalize">{{ __('content.has_no_referral') }}</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ current_route() }}">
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
            <h4 class="card-title">{{ __('content.country_auto_assign') }}</h4>
            <div class="heading-elements">
                @can('create-app_relation_country_assign')
                    <a class="btn btn-success" href="{{ route('app-relation-country-assigns.create') }}">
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
                                <th>{{ __('content.referral') }}</th>
                                <th>{{ __('content.relation_type') }}</th>
                                <th>{{ __('content.entities') }}</th>
                                <th>{{ __('content.account_type') }}</th>
                                <th>{{ __('content.lead_source') }}</th>
                                <th>{{ __('content.countries') }}</th>
                                <th>{{ __('content.citizenship') }}</th>
                                <th>{{ __('content.language') }}</th>
                                <th>{{ __('content.assign_role') }}</th>
                                <th>{{ __('content.account_manager') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($appRelations) > 0)
                                @php $counter = ($appRelations->currentpage()-1) * $appRelations->perpage() + 1; @endphp
                                @foreach ($appRelations as $app_relation)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            @if ($app_relation->parent_app_id)
                                                {{ $app_relation->parentApp?->mainUser?->full_name ?? '-' }}
                                                ({{ $app_relation->parent_app_id ?? '' }})
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="text-uppercase">{{ $app_relation->relation_type ?? '-' }}</td>
                                        <td>
                                            @forelse ((array) $app_relation->entities as $entity_id)
                                                @if (array_key_exists($entity_id, $entities))
                                                    {{ $entities[$entity_id] }}
                                                    {!! !$loop->last ? '<br/>' : '' !!}
                                                @endif
                                            @empty
                                                -
                                            @endforelse
                                        </td>
                                        <td>
                                            @forelse ((array) $app_relation->app_type_ids as $app_type_id)
                                                @if (array_key_exists($app_type_id, $app_types))
                                                    {{ $app_types[$app_type_id] }}
                                                    {!! !$loop->last ? '<br/>' : '' !!}
                                                @endif
                                            @empty
                                                -
                                            @endforelse
                                        </td>
                                        <td>
                                            @forelse ((array) $app_relation->referral_ids as $lead_source_id)
                                                @if (array_key_exists($lead_source_id, $lead_sources))
                                                    {{ $lead_sources[$lead_source_id] }}
                                                    {!! !$loop->last ? '<br/>' : '' !!}
                                                @endif
                                            @empty
                                                -
                                            @endforelse
                                        </td>
                                        <td>
                                            @forelse ((array) $app_relation->country_ids as $country_id)
                                                @if (array_key_exists($country_id, $countries))
                                                    {{ $countries[$country_id] }}
                                                    {!! ($loop->first ? '' : $loop->index % 15 == 0) ? '<br/>' : ', ' !!}
                                                @endif
                                            @empty
                                                -
                                            @endforelse
                                        </td>
                                        <td>
                                            @forelse ((array) $app_relation->citizenship_ids as $citizenship_id)
                                                @if (array_key_exists($citizenship_id, $countries))
                                                    {{ $countries[$citizenship_id] }}
                                                    {!! ($loop->first ? '' : $loop->index % 15 == 0) ? '<br/>' : ', ' !!}
                                                @endif
                                            @empty
                                                -
                                            @endforelse
                                        </td>
                                        <td>
                                            @forelse ((array) $app_relation->language_ids as $language_id)
                                                @if (array_key_exists($language_id, $languages))
                                                    {{ $languages[$language_id] }}
                                                    {!! !$loop->last ? '<br/>' : '' !!}
                                                @endif
                                            @empty
                                                -
                                            @endforelse
                                        </td>
                                        <td class="text-uppercase">{{ $app_relation->assign_role }}</td>
                                        <td>
                                            @forelse ((array) $app_relation->application_ids as $app_id)
                                                @if (array_key_exists($app_id, $account_managers))
                                                    {{ $account_managers[$app_id] }}
                                                    ({{ $app_id ?? '' }})

                                                    {!! !$loop->last ? '<br/>' : '' !!}
                                                @endif
                                            @empty
                                                -
                                            @endforelse
                                        </td>
                                        <td>{{ $app_relation->created_at ?? '-' }}</td>
                                        <td>{{ $app_relation->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav_{{ $counter }}" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav_{{ $counter }}" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('app-relation-country-assigns.show', $app_relation->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-app_relation_country_assign')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('app-relation-country-assigns.destroy', $app_relation->id) }}"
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
                                    <td colspan="14">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $appRelations])
                </div>
            </div>
        </div>
    </div>

@endsection
