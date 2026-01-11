@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    <x-page-card title="{{ __('content.user_management') }}">
        @slot('prepend')
            @include('templates.crm.partials.view-affiliate-tabs')
        @endslot

        @slot('actions')
            @can('access-affiliate-links')
                <x-button prependIcon="la la-download" class="{{ !count($applications) ? 'disabled' : '' }}" size="sm"
                    href="{{ route('affiliate-users.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                    <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                </x-button>
            @endcan
        @endslot

        <form class="form-horizontal" action="{{ route('affiliate-users') }}" method="GET" class="form-horizontal">
            <div class="form-group row mb-0">
                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                    <input type="text" value="{{ $request->app_id ?? '' }}" name="app_id"
                        placeholder="{{ __('content.app_id') }}" class="form-control" />
                </div>

                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                    <input type="text" value="{{ $request->name ?? '' }}" name="name"
                        placeholder="{{ __('content.name') }}" class="form-control" />
                </div>

                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                    <input type="text" value="{{ $request->email ?? '' }}" name="email"
                        placeholder="{{ __('content.email') }}" class="form-control" />
                </div>

                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                    <input type="text" value="{{ $request->phone ?? '' }}" name="phone"
                        placeholder="{{ __('content.phone_number') }}" class="form-control" />
                </div>

                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                    <input type="text" value="{{ $request->country ?? '' }}" name="country"
                        placeholder="{{ __('content.country') }}" class="form-control" />
                </div>

                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                    <select name="app_type" class="form-control selectpicker" data-live-search="true"
                        data-live-search-placeholder="{{ __('content.type') }}" title="{{ __('content.app_type') }}">
                        <option value="">{{ __('content.app_type') }}</option>
                        @foreach ($app_types as $typeId => $typeName)
                            <option @if ($request->app_type == $typeId) selected @endif value="{{ $typeId }}">
                                {{ $typeName }}</option>
                        @endforeach
                    </select>
                </div>

                @if (count($app_statuses_filter))
                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                        <select name="app_status" class="form-control selectpicker" data-live-search="true"
                            data-live-search-placeholder="{{ __('content.status') }}"
                            title="{{ __('content.app_status') }}">
                            <option value="">{{ __('content.app_status') }}</option>
                            @foreach ($app_statuses_filter as $sKey => $sData)
                                <option value="{{ $sKey }}"
                                    @if ($request->get('app_status') == $sKey) selected @endif>
                                    {{ str_replace('-', ' ', $sKey) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" id="daterange">{{ __('content.created_at') }}</span>
                        </div>
                        <input type="text" name="daterange" class="daterange form-control"
                            value="{{ $request->daterange ?? '' }}" />
                    </div>
                </div>
            </div>
            <div class="form-group row mb-0">
                <div class="col-xl-12 col-lg-12 col-md-12">
                    <x-button outlined href="{{ route('affiliate-users') }}" prependIcon="la la-reply">
                        {{ __('content.reset') }}
                    </x-button>
                    <x-button type="submit" prependIcon="la la-search">
                        {{ __('content.search') }}
                    </x-button>
                </div>
            </div>
        </form>

        <div class="table-responsive mt-2">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('content.app_id') }}</th>
                        <th>{{ __('content.name') }}</th>
                        <th>{{ __('content.email') }}</th>
                        <th>{{ __('content.phone_number') }}</th>
                        <th>{{ __('content.country') }}</th>
                        <th>{{ __('content.app_type') }}</th>
                        <th>{{ __('content.referral_source') }}</th>
                        <th>{{ __('content.status') }}</th>
                        <th>{{ __('content.created_at') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @if (count($applications) > 0)
                        @php $counter = ($applications->currentpage()-1) * $applications->perpage() + 1; @endphp
                        @foreach ($applications as $app)
                            <tr>
                                <td>{{ $counter++ }}</td>
                                <td>{{ $app->id ?? '-' }}</td>
                                <td>{{ $app->mainUser->full_name ?? '-' }}</td>
                                <td>{{ $app->mainUser->email ?? '-' }}</td>
                                <td>{{ $app->mainUser->phone ?? '-' }}</td>
                                <td>{{ $app->mainUser->country->name ?? '-' }}</td>
                                <td>{{ $app->appType->display_name ?? '-' }}</td>
                                <td>{{ $app->referral_value_id ?? '-' }}</td>
                                <td>
                                    <div class="status badge app-status {{ $app->getStatusBadge() }}" data-toggle="popover"
                                        data-placement="top" data-html="true" data-trigger="hover"
                                        title="{{ __('content.profile_completion') }} {{ $app->profile_strength_percentage }}%"
                                        data-content="@include('components.application-missing-information', [
                                            'application_strength' => $app->getAppProfileStrength($app),
                                            'profile_strength_percentage' => $app->profile_strength_percentage,
                                        ])">
                                        {{ __('content.' . $app->getStatus()) }}
                                    </div>
                                </td>
                                <td>{{ $app->created_at ?? '-' }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr class="no-hover">
                            <td colspan="10">
                                <x-no-data img="templates/crm/client/imgs/users.svg"
                                    title="{{ __('content.no_data_available') }}">
                                </x-no-data>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
            @include('templates.pub.paginator', ['model' => $applications])
        </div>
    </x-page-card>

@endsection
