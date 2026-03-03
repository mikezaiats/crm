@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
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
                            <form class="form-horizontal" action="{{ route('institutional-contact-requests.index') }}"
                                method="GET" class="form-horizontal">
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
                                        <select name="status" class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.status') }}"
                                            title="{{ __('content.status') }}">
                                            <option value="">{{ __('content.status') }}</option>
                                            <option value="0" @if ($request->get('status') !== null && !$request->get('status')) selected="selected" @endif>
                                                {{ __('content.not_contacted') }}</option>
                                            <option value="1" @if ($request->get('status')) selected="selected" @endif>
                                                {{ __('content.contacted') }}</option>
                                        </select>
                                    </div>

                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->country ?? '' }}" name="country"
                                            placeholder="{{ __('content.country') }}" class="form-control" />
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                            <i class="la la-search"></i> {{ __('content.search') }}
                                        </button>
                                        <a class="btn btn-outline-danger btn-loading"
                                            href="{{ route('institutional-contact-requests.index') }}">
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
                        <h4 class="card-title">{{ __('content.institutional_contact_requests') }}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('content.name') }}</th>
                                            <th>{{ __('content.services') }}</th>
                                            <th>{{ __('content.email') }}</th>
                                            <th>{{ __('content.phone_number') }}</th>
                                            <th>{{ __('content.country') }}</th>
                                            <th>{{ __('content.status') }}</th>
                                            <th>{{ __('content.account_manager') }}</th>
                                            <th>{{ __('content.created_at') }}</th>
                                            <th>{{ __('content.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($institutional) > 0)
                                            @php $counter = ($institutional->currentpage()-1) * $institutional->perpage() + 1; @endphp
                                            @foreach ($institutional as $item)
                                                <tr>
                                                    <td>{{ $counter++ }}</td>
                                                    <td>{{ $item->name }}</td>
                                                    <td>
                                                        @php
                                                            $item_types = json_decode($item->services, true);
                                                        @endphp
                                                        @foreach ($item_types as $type)
                                                            {{ $loop->first ? '' : ', ' }}
                                                            {{ $service_types[$type] }}
                                                        @endforeach
                                                    </td>
                                                    <td>{{ $item->email }}</td>
                                                    <td>{{ $item->phone }}</td>
                                                    <td>{{ $item->country->name ?? '-' }}</td>
                                                    <td>
                                                        @if ($item->status)
                                                            <div class="status badge badge-outline-success">
                                                                {{ __('content.contacted') }}</div>
                                                        @else
                                                            <div class="status badge badge-outline-warning">
                                                                {{ __('content.not_contacted') }}</div>
                                                        @endif
                                                    </td>
                                                    <td>{{ $item->inCharge->first_name ?? '-' }} {{ $item->inCharge->last_name ?? '' }}</td>
                                                    <td>{{ $item->created_at ?? '-' }}</td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                                aria-haspopup="true" aria-expanded="true">
                                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                            </a>
                                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                                <a class="dropdown-item"
                                                                    href="{{ route('institutional-contact-requests.show', $item->id) }}">
                                                                    {{ __('content.show') }}
                                                                </a>

                                                                @can('delete-institutional_contact_request')
                                                                    <a class="confirmation_dialog dropdown-item"
                                                                        data-url="{{ route('institutional-contact-requests.destroy', $item->id) }}"
                                                                        data-method="DELETE">
                                                                        {{ __('content.delete') }}
                                                                    </a>
                                                                @endcan

                                                                @can('view-assign-institutional_contact_request')
                                                                    @if ($item->assigned_user_id)
                                                                        <a class="dropdown-item" data-placement="top"
                                                                            data-title="tooltip"
                                                                            title="{{ __('content.assign') }}"
                                                                            href="{{ route('institutional-contact-requests.view-assign', $item->id) }}">
                                                                            {{ __('content.assign') }}
                                                                        </a>
                                                                    @else
                                                                        <a class="dropdown-item" data-placement="top"
                                                                            data-title="tooltip"
                                                                            title="{{ __('content.assign') }}"
                                                                            href="{{ route('institutional-contact-requests.view-assign', $item->id) }}">
                                                                            {{ __('content.assign') }}
                                                                        </a>
                                                                    @endif
                                                                @endcan

                                                                @if (auth()->user()?->can('save-contact-reminder-manage_application'))
                                                                    @php $has_reminder = !empty($contact_app_ids) && in_array($item->id, $contact_app_ids) @endphp
                                                                    <a href="#"
                                                                        onclick="return contactReminderModal(this, {{ $item->id }}, 'InstitutionalContactRequest')"
                                                                        class="rem-{{ $item->id }} dropdown-item @if ($has_reminder) has_reminder @endif"
                                                                        data-placement="top" data-title="tooltip"
                                                                        title="{{ __('content.contact_reminder') }}">
                                                                        {{ __('content.contact_reminder') }}
                                                                    </a>
                                                                @endif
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
                                @include('templates.pub.paginator', ['model' => $institutional])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
