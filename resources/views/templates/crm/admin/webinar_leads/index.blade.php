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
                <form class="form-horizontal" action="{{ route('webinars-leads.index') }}" method="GET">
                    <div class="form-group row mb-0">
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
                            <input type="text" name="source" value="{{ $request->get('source') ?? '' }}"
                                   class="form-control" placeholder="{{ __('content.source') }}" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->webinar ?? '' }}" name="webinar"
                                placeholder="{{ __('content.webinar') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="date" value="{{ $request->from_date ?? '' }}" name="from_date"
                                placeholder="{{ __('content.from_date') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="date" value="{{ $request->to_date ?? '' }}" name="to_date"
                                placeholder="{{ __('content.to_date') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="regulation_entity" id="regulation_entity" class="form-control selectpicker"
                                title="{{ __('content.regulation_entity') }}"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.regulation_entity') }}">
                                <option value="">{{ __('content.regulation_entity') }}</option>
                                @foreach ($regulation_entities as $e_key => $e_name)
                                    <option value="{{ $e_key }}" @if ($request->get('regulation_entity') == $e_key) selected @endif>
                                        {{ $e_name }}</option>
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
                                href="{{ route('webinars-leads.index') }}">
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
            <h4 class="card-title">{{ __('content.actual_attendees') }}</h4>
            <div class="heading-elements">
                @can('export-webinar-leads')
                    <a class="btn btn-warning text-white"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('webinars-leads.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">
                            {{ __('content.export') }}
                        </span>
                    </a>
                @endcan
                @can('view-import-webinar-leads')
                    <a class="btn btn-danger text-white" href="{{ route('webinars-leads.view-import') }}">
                        <i class="las la-upload"></i> <span class="d-lg-inline-block d-none">{{ __('content.import') }}</span>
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
                                <th>{{ __('content.user_type') }}</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.email') }}</th>
                                <th>{{ __('content.mobile') }}</th>
                                <th>{{ __('content.account_manager') }}</th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.webinar') }}</th>
                                <th>{{ __('content.source') }}</th>
                                <th>{{ __('content.affiliate_websites') }}</th>
                                <th>{{ __('content.register_date') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($webinar_users) > 0)
                                @php $counter = ($webinar_users->currentpage()-1) * $webinar_users->perpage() + 1; @endphp
                                @foreach ($webinar_users as $user)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        @if ($user->user)
                                            <td>{{ __('content.registered') }}</td>
                                            <td>{{ $user->user?->getUserHolderName() }}</td>
                                            <td>{{ $user->user->email }}</td>
                                            <td>{{ $user->user->phone }}</td>
                                            <td>{{ $user->user->application->appRelation->closerApplication->mainUser->full_name ?? '-' }}</td>
                                            <td>{{ $user->user->country->name ?? '-' }}</td>
                                        @elseif($user->webinarGuestUsers)
                                            <td>{{ __('content.guest') }}</td>
                                            <td>{{ $user->webinarGuestUsers?->first_name . ' ' . $user->webinarGuestUsers?->last_name }}</td>
                                            <td>{{ $user->webinarGuestUsers?->email }}</td>
                                            <td>{{ $user->webinarGuestUsers->mobile }}</td>
                                            <td>
                                                @if ($user->webinarGuestUsers->inCharge)
                                                    {{ $user->webinarGuestUsers->inCharge->first_name }}  {{ $user->webinarGuestUsers->inCharge->last_name ?? '' }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>{{ $user->webinarGuestUsers->country->name ?? '-' }}</td>
                                        @endif
                                        <td>{{ $user->webinar->title }}</td>
                                        <td>
                                            @php $short_source = array_first(array_filter(explode('/', (string) $user->source ))) @endphp
                                            @if ($short_source && strlen($user->source ) > 25 && !in_array(auth()->user()?->role?->name, auth()->user()?->role::$leads_generator_roles))
                                                <span data-placement="top" data-title="tooltip" data-original-title="{{ $user->source  ?? '-' }}">
                                                    {{ $short_source }}
                                                </span>
                                            @else
                                                {{ $user->source  ?? '-' }}
                                            @endif
                                        </td>
                                        <td>{{ $user->affiliate_website_name ?? '-' }}</td>
                                        <td>{{ $user->created_at ?? '-' }}</td>
                                        <td>{{ $user::$statues[$user->status] ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    @if($user->webinarGuestUsers)
                                                        <a class="dropdown-item"
                                                            href="{{ route('webinars-leads.view-assign', $user->webinarGuestUsers?->id) }}">
                                                            {{ __('content.assign') }}
                                                        </a>
                                                    @endif
                                                    <a class="dropdown-item" href="{{ route('webinars-leads.show', $user->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="13">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $webinar_users])
                </div>
            </div>
        </div>
    </div>

@endsection
