@extends('templates.crm.layout')
@section('content')

    @php
        $access_cs_kpi_audit = auth()->user()->can('is-cs-kpi-audit');
    @endphp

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
                <form class="form-horizontal" action="{{ route('tickets.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->application_id ?? '' }}" name="application_id"
                                placeholder="{{ __('content.app_id') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('number') ?? '' }}" name="number"
                                placeholder="{{ __('content.ticket_number') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('user_name') ?? '' }}" name="user_name"
                                placeholder="{{ __('content.user_name') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('country') ?? '' }}" name="country"
                                placeholder="{{ __('content.country') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('first_reply_by') ?? '' }}"
                                name="first_reply_by" placeholder="{{ __('content.first_reply_by') }}"
                                class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="category" class="form-control text-capitalize selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.category') }}"
                                title="{{ __('content.category') }}">
                                <option value="">{{ __('content.category') }}</option>
                                @foreach ($categories as $id => $value)
                                    <option @if ($request->get('category') != '' && $request->get('category') == $id) selected @endif value="{{ $id }}">
                                        {{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="from_date">{{ __('content.from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="from_date" aria-describedby="from_date"
                                    value="{{ $request->from_date ?? '' }}">
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="to_date">{{ __('content.to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="to_date" aria-describedby="to_date"
                                    value="{{ $request->to_date ?? '' }}">
                            </div>
                        </div>

                        @if (count($regulation_entities) > 0)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="regulation_entity" id="regulation_entity" class="form-control selectpicker"
                                    title="{{ __('content.regulation_entity') }}"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.regulation_entity') }}">
                                    <option value="">{{ __('content.regulation_entity') }}</option>
                                    @foreach ($regulation_entities as $e_key => $e_name)
                                        <option value="{{ $e_key }}"
                                            @if ($request->get('regulation_entity') == $e_key) selected @endif>{{ $e_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="status" class="form-control text-capitalize selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.status') }}"
                                title="{{ __('content.status') }}">
                                <option value="">{{ __('content.status') }}</option>
                                @foreach ($statuses as $id => $value)
                                    <option @if ($request->get('status') != '' && $request->get('status') == $id) selected @endif value="{{ $id }}">
                                        {{ __('content.' . $value) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="sort_by" class="form-control text-capitalize selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.sort') }}"
                                title="{{ __('content.sort') }}">
                                <option value="">{{ __('content.sort') }}</option>
                                <option @if ($request->get('sort_by') == 'created_at') selected @endif value="created_at">
                                    {{ __('content.created_at') }}</option>
                                <option @if ($request->get('sort_by') == 'updated_at') selected @endif value="updated_at">
                                    {{ __('content.updated_at') }}</option>
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="direction" class="form-control text-capitalize selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.direction') }}"
                                title="{{ __('content.direction') }}">
                                <option value="">{{ __('content.direction') }}</option>
                                <option @if ($request->get('direction') == 'asc') selected @endif value="asc">{{ __('content.ascending') }}</option>
                                <option @if ($request->get('direction') == 'desc') selected @endif value="desc">{{ __('content.descending') }}</option>
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="rate" id="rate" class="form-control selectpicker"
                                title="{{ __('content.ticket_rate') }}"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.ticket_rate') }}">
                                <option value="">{{ __('content.ticket_rate') }}</option>
                                @foreach ($rates as $rate_id => $rate_name)
                                    <option @if ($request->rate != '' && $request->rate == $rate_id) selected @endif value="{{ $rate_id }}">
                                        {{ __('content.' . $rate_name) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="tag[]" class="form-control text-capitalize selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.ticket_tags') }}" multiple
                                title="{{ __('content.ticket_tags') }}">
                                <option value="">{{ __('content.tag') }}</option>
                                @foreach ($ticket_tags as $tag)
                                    <option @if ($request->tag && in_array($tag->id, $request->tag)) selected @endif value="{{ $tag->id }}">
                                        {{ $tag->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-1">
                        <div class="col-xl-12 col-lg-12 col-md-4">
                            <div class="custom-control custom-checkbox custom-control-inline">
                                <input type="checkbox" value="1" class="custom-control-input" id="re_opened"
                                    name="re_opened" @if ($request->get('re_opened')) checked @endif>
                                <label class="custom-control-label"
                                    for="re_opened">{{ __('content.re_opended') }}</label>
                            </div>
                        </div>

                        <div class="col-xl-12 col-lg-12 col-md-4">
                            <div class="custom-control custom-checkbox custom-control-inline">
                                <input type="checkbox" value="1" class="custom-control-input" id="include_content_in_export"
                                    name="include_content_in_export" @if ($request->get('include_content_in_export')) checked @endif>
                                <label class="custom-control-label"
                                    for="include_content_in_export">{{ __('content.include_content_in_export') }}</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('tickets.index') }}">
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
            <h4 class="card-title">{{ __('content.tickets_history') }}</h4>
            <div class="heading-elements">
                @can('export-transaction')
                    <a class="btn btn-warning text-white @if (count($tickets) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('tickets.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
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
                                <th>{{ __('content.ticket_number') }}</th>
                                <th>{{ __('content.user_name') }}</th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.category') }}</th>
                                <th>{{ __('content.problem_description') }}</th>
                                <th>{{ __('content.first_reply_by') }}</th>
                                <th>{{ __('content.last_reply_by') }}</th>
                                <th>{{ __('content.replies_number') }}</th>
                                <th>{{ __('content.re_opended') }}</th>
                                <th>{{ __('content.transfer_to') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.ticket_closed_by') }}</th>
                                @if($access_cs_kpi_audit)
                                    <th>{{ __('content.resolved_period') }}</th>
                                    <th>{{ __('content.within_kpi') }}</th>
                                    <th>{{ __('content.first_response_time') }}</th>
                                    <th>{{ __('content.within_kpi') }}</th>
                                @endif
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.ticket_rate') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($tickets) > 0)
                            @php $counter = ($tickets->currentpage()-1) * $tickets->perpage() + 1; @endphp
                                @foreach ($tickets as $t)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            <a href="{{ route('tickets.show', $t->id) }}" target="_blank" class="border-dashed">
                                                {{ $t->number }}
                                            </a>
                                        </td>
                                        <td>
                                            <x-permission-link permission="view-manage_application" href="{{ route('manage-applications.show', $t->user->application_id) }}">
                                                {{ $t->user->getUserHolderName() }}
                                            </x-permission-link>
                                        </td>
                                        <td>{{ $t->user->getUserCountry() }}</td>
                                        <td>{{ $t->subject_subject ?? $t->subject_id }}</td>
                                        <td>{{ Str::limit(strip_tags($t->description), 25) }}</td>
                                        <td>{{ $t->firstAgentTicketConversation ? $t->firstAgentTicketConversation->user->getUserHolderName() : '-' }}</td>
                                        <td>{{ $t->latestTicketConversation ? $t->latestTicketConversation->user->getUserHolderName() : '-' }}</td>
                                        <td>{{ trans_choice('content.replies_count', $t->ticket_conversations_count) }}</td>
                                        <td>{{ trans_choice('content.re_opened_count', $t->openedCount()) }} </td>
                                        <td>{{ $t->role_display_name }}</td>
                                        <td>{{ $t->created_at ?? '-' }}</td>
                                        <td>{{ $t->updated_at ?? '-' }}</td>
                                        <td>{{ $t?->closedBy?->full_name ?? '-' }}</td>
                                        @if($access_cs_kpi_audit)
                                            <td>
                                                {{ $t->getExecutionTime() }}
                                            </td>
                                            <td>
                                                {{ is_null($t->satisfyingKpiCS()) ? '-' : ($t->satisfyingKpiCS() ? __('content.yes') : __('content.no'))  }}
                                            </td>
                                            <td>
                                                {{ $t->getFirstResponseTime() }}
                                            </td>
                                            <td>
                                                {{ is_null($t->satisfyingKpiFRT()) ? '-' : ($t->satisfyingKpiFRT() ? __('content.yes') : __('content.no'))  }}
                                            </td>
                                        @endif
                                        <td>
                                            <div
                                                class="status badge @if (isset($statuses[$t->status]) && ($statuses[$t->status] == 'waiting_client_feedback' || $statuses[$t->status] == 'pending')) badge-outline-warning
                                                @elseif(isset($statuses[$t->status]) && $statuses[$t->status] == 'under_review')
                                                    badge-outline-secondary
                                                @elseif(isset($statuses[$t->status]) && $statuses[$t->status] == 'on_hold')
                                                    badge-outline-danger
                                                    @elseif(isset($statuses[$t->status]) && in_array($statuses[$t->status], ['closed', 'in_active']))
                                                badge-outline-success
                                                @elseif(isset($statuses[$t->status]) && $statuses[$t->status] == 're_opended')
                                                badge-outline-secondary @endif">
                                                {{ $statuses[$t->status] ? __('content.' . $statuses[$t->status]) : $t->status }}
                                            </div>
                                        </td>
                                        <td>
                                            {{ isset($t->ticket_rate_rate) && isset($rates[$t->ticket_rate_rate]) 
                                                ? $t->ticketRate::$rates[$t->ticket_rate_rate] 
                                                : __('content.not_rated') }}
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item" href="{{ route('tickets.show', $t->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-ticket')
                                                        <a class="confirmation_dialog dropdown-item" data-placement="top"
                                                            data-title="tooltip" title="{{ __('content.delete') }}"
                                                            data-url="{{ route('tickets.destroy', $t->id) }}"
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
                                    <td colspan="@if($access_cs_kpi_audit) 23 @else 19 @endif">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $tickets])
                </div>
            </div>
        </div>
    </div>

@endsection
