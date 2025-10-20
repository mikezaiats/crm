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
                            <form class="form-horizontal" action="{{ route('contact-requests.index') }}" method="GET"
                                class="form-horizontal">
                                <div class="form-group row mb-0">
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <select name="subject" class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.subject') }}"
                                            title="{{ __('content.subject') }}">
                                            <option value="">{{ __('content.subject') }}</option>
                                            @foreach ($subjects as $k => $s)
                                                <option value="{{ $k }}"
                                                    @if ($request->get('subject') == $k) selected="selected" @endif>
                                                    {{ $s }}</option>
                                            @endforeach
                                        </select>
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
                                        <input type="text" value="{{ $request->get('name') }}" name="name"
                                            placeholder="{{ __('content.name') }}" class="form-control" />
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->get('email') }}" name="email"
                                            placeholder="{{ __('content.email_address') }}" class="form-control" />
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->get('phone') }}" name="phone"
                                            placeholder="{{ __('content.phone_number') }}" class="form-control" />
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->get('city') }}" name="city"
                                            placeholder="{{ __('content.city') }}" class="form-control" />
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                            <i class="la la-search"></i> {{ __('content.search') }}
                                        </button>
                                        <a class="btn btn-outline-danger btn-loading"
                                            href="{{ route('contact-requests.index') }}">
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
                        <h4 class="card-title">{{ __('content.contact_requests_list') }}</h4>
                        <div class="heading-elements">
                            @can('create-contact_request')
                                <a class="btn btn-success" href="{{ route('contact-requests.create') }}"><i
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
                                            <th>{{ __('content.name') }}</th>
                                            <th>{{ __('content.subject') }}</th>
                                            <th>{{ __('content.email_address') }}</th>
                                            <th>{{ __('content.phone_number') }}</th>
                                            <th>{{ __('content.contact_time') }}</th>
                                            <th>{{ __('content.status') }}</th>
                                            <th>{{ __('content.account_manager') }}</th>
                                            <th>{{ __('content.created_at') }}</th>
                                            <th>{{ __('content.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($contact_request) > 0)
                                            @php $counter = ($contact_request->currentpage()-1) * $contact_request->perpage() + 1; @endphp
                                            @foreach ($contact_request as $item)
                                                <tr>
                                                    <td>{{ $counter++ }}</td>
                                                    <td>{{ $item->name }}</td>
                                                    <td>{{ $item->contactRequestSubject->subject ?? '-' }}</td>
                                                    <td>{{ $item->email }}</td>
                                                    <td>{{ $item->phone }}</td>
                                                    <td>{{ $item->contact_time ?? __('content.any_time') }}</td>
                                                    <td>
                                                        @if ($item->status)
                                                            <div class="status badge badge-outline-success">
                                                                {{ __('content.contacted') }}</div>
                                                        @else
                                                            <div class="status badge badge-outline-warning">
                                                                {{ __('content.not_contacted') }}</div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($item->inCharge)
                                                            {{ $item->inCharge->first_name }}
                                                            {{ $item->inCharge->last_name ?? '' }}
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td>{{ date('d-M-Y', strtotime($item->created_at)) }}</td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                                aria-haspopup="true" aria-expanded="true">
                                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                            </a>
                                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                                <a class="dropdown-item"
                                                                    href="{{ route('contact-requests.show', $item->id) }}">
                                                                    {{ __('content.show') }}
                                                                </a>

                                                                @can('delete-contact_request')
                                                                    <a class="confirmation_dialog dropdown-item"
                                                                        data-url="{{ route('contact-requests.destroy', $item->id) }}"
                                                                        data-method="DELETE">
                                                                        {{ __('content.delete') }}
                                                                    </a>
                                                                @endcan

                                                                @can('view-assign-contact_request')
                                                                    @if ($item->assigned_user_id)
                                                                        <a class="dropdown-item"
                                                                            href="{{ route('contact-requests.view-assign', $item->id) }}">
                                                                            {{ __('content.assign') }}
                                                                        </a>
                                                                    @else
                                                                        <a class="dropdown-item"
                                                                            href="{{ route('contact-requests.view-assign', $item->id) }}">
                                                                            {{ __('content.assign') }}
                                                                        </a>
                                                                    @endif
                                                                @endcan

                                                                @can('save-contact-reminder-manage_application')
                                                                    @php $has_reminder = !empty($contact_app_ids) && in_array($item->id, $contact_app_ids) @endphp
                                                                    <a class="dropdown-item" href="#"
                                                                        onclick="return contactReminderModal(this, {{ $item->id }}, 'ContactRequest')"
                                                                        class="rem-{{ $item->id }} btn btn-sm cont-reminder text-white <?php if($has_reminder):?> has_reminder btn-warning <?php else:?> btn-info<?php endif;?>">
                                                                        {{ __('content.contact_reminder') }}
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
                                @include('templates.pub.paginator', ['model' => $contact_request])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
