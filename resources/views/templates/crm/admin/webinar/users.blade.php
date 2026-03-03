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
                <form class="form-horizontal" action="{{ route('webinar-users', $webinar->id) }}" method="GET">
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
                                href="{{ route('webinar-users', $webinar->id) }}">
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
                <a class="btn btn-success" href="{{ route('webinar-new-user', $webinar->id) }}">
                    <i class="la la-plus"></i>
                    <span class="d-lg-inline-block d-none">
                        {{ __('content.new_actual_attendees') }}
                    </span>
                </a>
                <a class="btn btn-warning text-white" href="{{ route('webinar-users.export', $webinar->id) }}">
                    <i class="la la-download"></i>
                    <span class="d-lg-inline-block d-none">
                        {{ __('content.export') }}
                    </span>
                </a>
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
                                <th>{{ __('content.source') }}</th>
                                <th>{{ __('content.confirm_disclaimer') }}</th>
                                <th>{{ __('content.affiliate_websites') }}</th>
                                <th>{{ __('content.register_date') }}</th>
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
                                            <td>{{ $user?->user?->application?->getAppAccountManagerName() }} </td>
                                            <td>{{ $user->user->country->name }}</td>
                                        @elseif($user->webinarGuestUsers)
                                            <td>{{ __('content.guest') }}</td>
                                            <td>{{ $user->webinarGuestUsers?->first_name . ' ' . $user->webinarGuestUsers?->last_name }}</td>
                                            <td>{{ $user->webinarGuestUsers?->email }}</td>
                                            <td>{{ $user->webinarGuestUsers->mobile }}</td>
                                            <td>{{ $user->webinarGuestUsers?->inCharge?->full_name ?? '-' }}</td>
                                            <td>{{ $user->webinarGuestUsers->country->name }}</td>
                                        @endif
                                        <td>{{ $user->source ?? '-' }}</td>
                                        <td>{{ $user->confirm_disclaimer ? __('content.yes') : __('content.no') }}</td>
                                        <td>{{ $user->affiliate_website_name ?? '-' }}</td>
                                        <td>{{ $user->created_at ?? '-' }}</td>

                                        @if($user->webinarGuestUsers)
                                            <td>
                                                <div class="dropdown">
                                                    <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                        aria-haspopup="true" aria-expanded="true">
                                                        <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                    </a>
                                                    <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                        <a class="dropdown-item" href="{{ route('webinars.view-assign', $user->webinarGuestUsers?->id) }}">
                                                            {{ __('content.assign') }}
                                                        </a>
                                                    </span>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="9">{{ __('content.no_data_available') }}</td>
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
