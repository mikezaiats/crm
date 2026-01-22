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
                <form class="form-horizontal" action="{{ route('ticket-reports.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->user_name ?? '' }}" name="user_name"
                                placeholder="{{ __('content.user_name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="ticket_subject" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.ticket_subject') }}"
                                title="{{ __('content.ticket_subject') }}">
                                <option value="">{{ __('content.ticket_subject') }}</option>
                                @foreach ($ticket_subjects as $subject_id => $subject_name)
                                    <option value="{{ $subject_id }}" @if ($request->get('ticket_subject') == $subject_id) selected @endif>
                                        {{ $subject_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="regulation_entity[]" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.regulation_entities') }}"
                                title="{{ __('content.regulation_entities') }}" multiple>
                                <option value="">{{ __('content.regulation_entities') }}</option>
                                @foreach ($regulation_entities as $entity_id => $entity_name)
                                    <option value="{{ $entity_id }}" @if ($request->regulation_entity && in_array($entity_id, $request->regulation_entity) == $entity_id) selected @endif>
                                        {{ $entity_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="country[]" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.countries') }}"
                                title="{{ __('content.countries') }}" multiple data-max-options="10">
                                <option value="">{{ __('content.countries') }}</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}" @if ($request->country && in_array($country->id, $request->country)) selected @endif>
                                        {{ $country->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="sort_by" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.sort_by') }}"
                                title="{{ __('content.sort_by') }}">
                                <option value="">{{ __('content.sort_by') }}</option>
                                <option value="desc" @if ($request->get('sort_by') == 'desc') selected @endif>
                                    {{ __('content.have_most_tickets') }}</option>
                                <option value="asc" @if ($request->get('sort_by') == 'asc') selected @endif>
                                    {{ __('content.have_least_tickets') }}</option>
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="status" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.status') }}"
                                title="{{ __('content.status') }}">
                                <option value="">{{ __('content.status') }}</option>
                                <option value="1" @if ($request->get('status') == '1') selected @endif>
                                    {{ __('content.closed') }}</option>
                                <option value="0" @if ($request->get('status') == '0') selected @endif>
                                    {{ __('content.not_closed') }}</option>
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="created_at_from">{{ __('content.from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="created_at_from"
                                    aria-describedby="created_at_from" value="{{ $request->created_at_from ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="created_at_to">{{ __('content.to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="created_at_to"
                                    aria-describedby="created_at_to" value="{{ $request->created_at_to ?? '' }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('ticket-reports.index') }}">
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
            <h4 class="card-title">{{ __('content.ticket_report') }}</h4>
            <div class="heading-elements">
                @can('export-ticket_report')
                    <a class="btn btn-warning text-white @if (count($users) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('ticket-reports.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i> <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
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
                                <th>{{ __('content.user_name') }}</th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.total_tickets') }}</th>
                                <th>{{ __('content.open_tickets') }}</th>
                                <th>{{ __('content.closed_tickets') }}</th>
                                <th>{{ __('content.last_ticket_date') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $counter = ($users->currentpage()-1) * $users->perpage() + 1; @endphp
                            @forelse ($users as $user)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $user->getUserHolderName() }}</td>
                                    <td>{{ $user->country->name ?? '-' }}</td>
                                    <td>{{ trans_choice('content.ticket_count', $user->tickets_count) ?? '-' }}</td>
                                    <td>{{ trans_choice('content.ticket_count', $user->open_tickets_count) ?? '-' }}
                                    </td>
                                    <td>{{ trans_choice('content.ticket_count', $user->closed_tickets_count) ?? '-' }}
                                    </td>
                                    <td>{{ $user->lastTicket->created_at ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $users])
                </div>
            </div>
        </div>
    </div>
@endsection
