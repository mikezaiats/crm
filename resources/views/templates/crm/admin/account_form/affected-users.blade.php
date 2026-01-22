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
                <form class="form-horizontal" action="{{ route('account-form-versions.affected-users', $version->id) }}"
                      method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->application_id ?? '' }}" name="application_id"
                                   placeholder="{{ __('content.app_id') }}" class="form-control"/>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->name ?? '' }}" name="name"
                                   placeholder="{{ __('content.name') }}" class="form-control"/>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->email ?? '' }}" name="email"
                                   placeholder="{{ __('content.email') }}" class="form-control"/>
                        </div>

                        @if (count($regulationEntities) > 0)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="regulation_entity_id" id="regulation_entity_id"
                                        class="form-control selectpicker"
                                        title="{{ __('content.regulation_entity') }}" data-live-search="true"
                                        data-live-search-placeholder="{{ __('content.regulation_entity') }}">
                                    <option value="">{{ __('content.regulation_entity') }}</option>
                                    @foreach ($regulationEntities as $id => $name)
                                        <option value="{{ $id }}"
                                                @if ($request->get('regulation_entity_id') == $id) selected @endif>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="country[]" class="form-control selectpicker"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.country') }}"
                                    data-actions-box="true"
                                    data-max-options="15"
                                    title="{{ __('content.country') }}"
                                    multiple>
                                @foreach ($countries as $id => $name)
                                    <option value="{{ $id }}"
                                            @if ($request->get('country') && in_array($id, (array) $request->get('country'))) selected @endif>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-3 col-md-12 mb-1">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="accepted"
                                       name="accepted" @if ($request->get('accepted')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                       for="accepted">{{ __('content.accepted') }}</label>
                            </div>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="not_accepted"
                                       name="not_accepted" @if ($request->get('not_accepted')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                       for="not_accepted">{{ __('content.not_accepted') }}</label>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-12 mb-1">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="notified"
                                       name="notified" @if ($request->get('notified')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                       for="notified">{{ __('content.notified') }}</label>
                            </div>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="not_notified"
                                       name="not_notified" @if ($request->get('not_notified')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                       for="not_notified">{{ __('content.not_notified') }}</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                               href="{{ route('account-form-versions.affected-users' , $version->id) }}">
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
            <h4 class="card-title"> {{__('content.affected_users')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>{{__('content.app_id')}}</th>
                            <th>{{__('content.app_type')}}</th>
                            <th>{{__('content.name')}}</th>
                            <th>{{__('content.email')}}</th>
                            <th>{{__('content.country')}}</th>
                            <th>{{__('content.entity')}}</th>
                            <th>{{__('content.notified')}}</th>
                            <th>{{__('content.accepted')}}</th>
                            <th>{{__('content.accepted_at')}}</th>
                        </tr>
                        </thead>
                        <tbody>
                            @php $counter = ($affectedUsers->currentpage()-1) * $affectedUsers->perpage() + 1; @endphp
                            @forelse($affectedUsers as $user)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $user->application->appIdentifierId() }}</td>
                                    <td>{{ $user->application->appType->display_name ?? '-' }}</td>
                                    <td>
                                        <a class="border-dashed" target="_blank" href="{{ route('manage-applications.show', $user->application_id) }}">
                                            {{ Str::limit($user?->getUserHolderName(), 25) ?? '-' }}
                                        </a>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @php
                                            $country_name = $country_code = null;
                                            if (in_array($user->application->appType->name, ['corporate', 'agent-corporate'])) {
                                                $country_name = $user->application->company->country->name ?? null;
                                                $country_code = $user->application->company->country->country_code ?? null;
                                            }else{
                                                $country_name = $user->country->name ?? null;
                                                $country_code = $user->country->country_code ?? null;
                                            }
                                        @endphp

                                        @if ($country_name)
                                            <span class="fflag fflag-{{ $country_code }}"></span>
                                            {{ $country_name }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <div
                                                class="status badge badge-light-{{ $user->application->affiliateWebsite?->getBadgeClass() ?? 'primary'  }}">
                                            {{ $user->application->getRegulatedEntity() ?? '-' }}
                                        </div>
                                    </td>
                                    <td>{{ $user->pivot?->notified ? __('content.yes') : __('content.no') }}</td>
                                    <td>{{ $user->pivot?->accepted_at ? __('content.yes') : __('content.no') }}</td>
                                    <td>{{ $user->pivot?->accepted_at ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">
                                        {{ __('content.no_data_available') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    @include('templates.pub.paginator', ['model' => $affectedUsers])
                </div>
            </div>
        </div>
    </div>
@endsection
