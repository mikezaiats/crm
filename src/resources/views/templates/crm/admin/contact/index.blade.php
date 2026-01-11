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
                <form class="form-horizontal" action="{{ route('contacts.index') }}" method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="name" class="form-control"
                                placeholder="{{ __('content.user_name') }}" value="{{ $request->get('name') }}" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="email" class="form-control"
                                placeholder="{{ __('content.email_address') }}" value="{{ $request->get('email') }}" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="phone" class="form-control"
                                placeholder="{{ __('content.phone_number') }}" value="{{ $request->get('phone') }}" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="country" class="form-control"
                                placeholder="{{ __('content.country') }}" value="{{ $request->get('country') }}" />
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
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('contacts.index') }}">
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
            <h4 class="card-title">{{ __('content.contacts') }}</h4>
            <div class="heading-elements">
                @can('create-contact')
                    <a class="btn btn-success" href="{{ route('contacts.create') }}"><i class="la la-plus"></i> <span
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
                                <th>{{ __('content.category') }}</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.email') }}</th>
                                <th>{{ __('content.phone_number') }}</th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.account_manager') }}</th>
                                <th>{{ __('content.created_by') }}</th>
                                <th>{{ __('content.rate') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($contacts) > 0)
                                @php $counter = ($contacts->currentpage()-1) * $contacts->perpage() + 1; @endphp

                                @foreach ($contacts as $contact)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $contact->contact_category }}</td>
                                        <td>
                                            @if ($contact->contact_category == 'broker')
                                                {{ $contact->company_name ?? '-' }}
                                            @else
                                                {{ $contact->first_name ?? '-' }}
                                            @endif
                                        </td>
                                        <td>{{ $contact->email ?? '-' }}</td>
                                        <td>{{ $contact->phone ?? '-' }}</td>
                                        <td>{{ $contact->country ?? '-' }}</td>

                                        <td>{{ $contact->inCharge ? $contact->inCharge->full_name : '-' }}
                                        </td>
                                        <td>{{ $contact->owner->full_name ?? '-' }}</td>
                                        <td>{{ $contact->rate ?? '-' }}</td>
                                        <td>
                                            @if ($contact->status == '0')
                                                <div class="status badge badge-outline-danger">
                                                    {{ __('content.not_contacted') }}</div>
                                            @elseif($contact->status == '1')
                                                <div class="status badge badge-outline-success">
                                                    {{ __('content.contacted') }}</div>
                                            @else
                                                <div class="status badge badge-outline-warning">
                                                    {{ __('content.open_account') }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('contacts.show', $contact->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-contact')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('contacts.destroy', $contact->id) }}"
                                                            data-method="DELETE">
                                                            {{ __('content.delete') }}
                                                        </a>
                                                    @endcan

                                                    @can('view-assign-contact')
                                                        @if ($contact->assigned_user_id)
                                                            <a class="dropdown-item"
                                                                title="{{ __('content.assign') }}"
                                                                href="{{ route('contacts.view-assign', $contact->id) }}">
                                                                {{ __('content.assign') }}
                                                            </a>
                                                        @else
                                                            <a class="dropdown-item"
                                                                title="{{ __('content.assign') }}"
                                                                href="{{ route('contacts.view-assign', $contact->id) }}">
                                                                {{ __('content.assign') }}
                                                            </a>
                                                        @endif
                                                    @endcan
                                                    @if (auth()->user()?->can('save-contact-reminder-manage_application'))
                                                        @php $has_reminder = !empty($contact_app_ids) && in_array($contact->id, $contact_app_ids) @endphp
                                                        <a class="dropdown-item" href="#"
                                                            onclick="return contactReminderModal(this, {{ $contact->id }}, 'Contact')"
                                                            class="rem-{{ $contact->id }} btn btn-sm mb-1 cont-reminder text-white <?php if($has_reminder):?> has_reminder btn-warning <?php else:?> btn-info<?php endif;?>"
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
                                    <td colspan="11">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $contacts])
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.contacts_rate') }}</h4>
            <div class="heading-elements">
                <ul class="list-inline mb-0">
                    <li><a class="charts active px-0" data-url="{{ route('charts.contacts') }}" data-canvas-id="contacts"><i
                                data-placement="top" data-title="tooltip" title="{{ __('content.reload') }}"
                                class="la la-redo-alt"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="card-content collapse show">
            <div class="card-body">
                <div>
                    <canvas class="chartjs" id="contacts" height="330"></canvas>
                </div>
            </div>
        </div>
    </div>

@endsection
