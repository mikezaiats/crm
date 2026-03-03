@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <a data-action="collapse">
            <div class="card-header">
                <h4 class="card-title">{{ __('content.search_filter') }}</h4>
            </div>
        </a>
        <div class="card-content card-filters collapse {{ collapsed_filter() }}">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('aml-reports.index') }}" method="GET">
                    <div class="form-group row mb-0">

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->app_ids ?? null }}" name="app_ids" class="form-control" placeholder="{{ __('content.app_id_comma') }}">
                        </div>

                        @if ($types)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="type" class="form-control text-capitalize selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.types') }}" title="{{ __('content.types') }}">
                                    @foreach ($types as $id => $name)
                                    <option @if ($request->get('type') && $id == $request->get('type')) selected @endif
                                        value="{{ $id }}">
                                        {{ $name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        @if ($entities)
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="entity[]" class="form-control text-capitalize selectpicker" multiple data-live-search="true" data-live-search-placeholder="{{ __('content.entity') }}" title="{{ __('content.entity') }}">
                                @foreach ($entities as $id => $name)
                                <option @if ($request->get('entity') && in_array($id, $request->get('entity'))) selected @endif
                                    value="{{ $id }}">
                                    {{ $name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        @if ($countries)
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="countries[]" class="form-control text-capitalize selectpicker" multiple data-live-search="true" data-live-search-placeholder="{{ __('content.countries') }}" title="{{ __('content.countries') }}">
                                @foreach ($countries as $id => $name)
                                <option @if ($request->get('countries') && in_array($id, $request->get('countries'))) selected @endif
                                    value="{{ $id }}">
                                    {{ $name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        @if ($nationalities)
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="nationalities[]" class="form-control text-capitalize selectpicker" multiple data-live-search="true" data-live-search-placeholder="{{ __('content.nationality') }}" title="{{ __('content.nationality') }}">
                                @foreach ($nationalities as $id => $name)
                                <option @if ($request->get('nationalities') && in_array($id, $request->get('nationalities'))) selected @endif
                                    value="{{ $id }}">
                                    {{ $name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="from_app_date"> {{ __('content.app_created_date') }} {{ __('content.from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="from_app_date" aria-describedby="from_app_date" value="{{ $request->from_app_date ?? '' }}">
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="to_app_date"> {{ __('content.app_created_date') }} {{ __('content.to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="to_app_date" aria-describedby="to_app_date" value="{{ $request->to_app_date ?? '' }}">
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="age_group" class="form-control text-capitalize selectpicker"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.age_group') }}"
                                    title="{{ __('content.age_group') }}">
                                    <option value="" {{ old('age_group', '') === '' ? 'selected' : '' }}>
                                        {{ __('content.all_age_group') }}
                                    </option>
                                @foreach ($ageGroups as $key => $value)
                                    <option value="{{ $key }}" {{ "$request->age_group" == $key ? 'selected' : '' }}>
                                        {{ $value }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="active_from_date"> {{ __('content.active_from_date') }}</span>
                                </div>
                                <input type="date" class="form-control" name="active_from_date" aria-describedby="active_from_date" value="{{ $request->active_from_date ?? '' }}">
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="active_to_date"> {{ __('content.active_to_date') }} </span>
                                </div>
                                <input type="date" class="form-control" name="active_to_date" aria-describedby="active_to_date" value="{{ $request->active_to_date ?? '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <input type="checkbox" value="1" id="with_no_aml_users" name="with_no_aml_users" class="custom-control-input" {{ $request->with_no_aml_users == 1 ? 'checked' : '' }}>
                            <label for="with_no_aml_users" class="custom-control-label text-capitalize">{{__("content.with_no_aml_users")}}</label>
                        </div>
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <input type="checkbox" value="1" id="high_risk" name="high_risk" class="custom-control-input" {{ $request->high_risk == 1 ? 'checked' : '' }}>
                            <label for="high_risk" class="custom-control-label text-capitalize">{{__("content.high_risk_countries")}}</label>
                        </div>
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <input type="checkbox" value="1" id="active_only" name="active_only" class="custom-control-input" {{ $request->active_only == 1 ? 'checked' : '' }}>
                            <label for="active_only" class="custom-control-label text-capitalize">
                                {{__("content.active_only") }} <i data-title="tooltip" data-placement="top" class="la la-question-circle text-info" data-original-title="{{ __('content.active_only_note') }}"></i>
                            </label>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('aml-reports.index') }}">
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
            <h4 class="card-title">{{ __('content.aml_report') }}</h4>
            <div class="heading-elements">
                <a class="btn btn-warning text-white @if (count($aml_report) == '0') disabled @endif" 
                    data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                    href="{{ route('aml-reports.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                    <i class="la la-download"></i> <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span></a>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{__('content.app_id')}}</th>
                                <th>{{ __('content.login') }}</th>
                                <th>{{ __('content.client_name') }}</th>
                                <th>{{__('content.entity')}}</th>
                                <th>{{__('content.country')}}</th>
                                <th>{{__('content.account_type')}}</th>
                                <th>{{__('content.nationality')}}</th>
                                <th>{{__('content.aml_flag')}}</th>
                                <th>{{__('content.referral')}}</th>
                                <th>{{__('content.age')}}</th>
                                <th>{{__('content.active')}}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.dataset') }}</th>
                                <th>{{ __('content.score') }}</th>
                                <th>{{ __('content.country') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($aml_report as $item)
                                @php
                                    $countamlResult = count($item->mainUser?->amlResult?->result);
                                    if ($countamlResult == 0) {
                                        $countamlResult++;
                                    }

                                    $countamlResult++;
                                @endphp
                                    <tr>
                                        <td rowspan="{{ $countamlResult }}">{{ $loop->index + 1 }}</td>
                                        <td rowspan="{{ $countamlResult }}">{{ $item->appIdentifierId() ?? '-' }}</td>
                                        <td rowspan="{{ $countamlResult }}" class="text-wrap">{{ $item->logins ?? '-' }}</td>
                                        <td rowspan="{{ $countamlResult }}">
                                            <a class="border-dashed" target="_blank" href="{{ route('manage-applications.show', $item->id) }}">
                                                {{ $item->mainUser->full_name ?? '-' }}
                                            </a>
                                        </td>
                                        <td rowspan="{{ $countamlResult }}">
                                            <div class="status badge badge-light-{{ $item->affiliateWebsite?->getBadgeClass() ?? 'primary'  }}">
                                                {{ $item->getRegulatedEntity() ?? '-' }}
                                            </div>
                                        </td>
                                        <td rowspan="{{ $countamlResult }}">{{ $item->mainUser?->country->name ?? '-' }}</td>
                                        <td rowspan="{{ $countamlResult }}">{{ $item->appType?->name ?? '-' }}</td>
                                        <td rowspan="{{ $countamlResult }}">{{ $item->mainUser?->userCitizenship->nationality ?? '-' }}</td>
                                        <td rowspan="{{ $countamlResult }}">{{ $item->mainUser?->amlResult != null ? __('content.yes') : __('content.no') }}</td>
                                        <td rowspan="{{ $countamlResult }}">{{ $item->referral_id != null ? __('content.yes') : __('content.no') }}</td>
                                        <td rowspan="{{ $countamlResult }}">{{ $item->mainUser?->age }}</td>
                                        <td rowspan="{{ $countamlResult }}">{{ $item->isActive() == true ?  __('content.yes') : __('content.no')}}</td>
                                        <td rowspan="{{ $countamlResult }}">{{ $item->created_at ?? '-' }}</td>
                                    </tr>
                                @foreach((array) $item->mainUser?->amlResult?->result as $detail)
                                    <tr>
                                        <td>{{ $detail['dataset'] ?? '-' }}</td>
                                        <td>{{ $detail['score'] ?? '-' }}</td>
                                        <td>{{ implode(', ', (array) $detail['countries']) }}</td>
                                    </tr>
                                @endforeach
                            @empty
                                <tr>
                                    <td colspan="16">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $aml_report])
                </div>
            </div>
        </div>
    </div>

@endsection
