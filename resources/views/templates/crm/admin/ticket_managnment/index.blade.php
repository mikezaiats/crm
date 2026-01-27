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
                <form class="form-horizontal" action="{{ route('manage-tickets.index') }}" method="GET">

                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('application_id') ?? '' }}" name="application_id"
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
                            <select name="sort_by" class="form-control text-capitalize selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.sort_by') }}"
                                title="{{ __('content.sort_by') }}">
                                <option value="">{{ __('content.sort_by') }}</option>
                                <option @if ($request->get('sort_by') == 'created_at') selected @endif value="created_at">
                                    {{ __('content.created_at') }}</option>
                                <option @if ($request->get('sort_by') == 'updated_at') selected @endif value="updated_at">
                                    {{ __('content.updated_at') }}</option>
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="direction" class="form-control text-capitalize selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.sort_direction') }}"
                                title="{{ __('content.sort_direction') }}">
                                <option value="">{{ __('content.sort_direction') }}</option>
                                <option @if ($request->get('direction') == 'asc') selected @endif value="asc">
                                    {{ __('content.ascending') }}</option>
                                <option @if ($request->get('direction') == 'desc') selected @endif value="desc">
                                    {{ __('content.descending') }}
                                </option>
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="status" class="form-control selectpicker text-capitalize"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.status') }}"
                                title="{{ __('content.status') }}">
                                <option selected value="">{{ __('content.status') }}</option>
                                @foreach ($statuses as $sKey => $sData)
                                    @if (!in_array($sData, ['closed', 'in_active']))
                                        <option value="{{ $sKey }}"
                                            @if ($request->get('status') != '' && $request->get('status') == $sKey) selected @endif>
                                            {{ __('content.' . $sData) }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="feedback[]" class="form-control text-capitalize selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.ticket_tags') }}" multiple
                                title="{{ __('content.ticket_tags') }}">
                                <option value="">{{ __('content.tag') }}</option>
                                @foreach ($ticket_tags as $tag)
                                    <option @if ($request->tag && in_array($tag->id, $request->tag)) selected @endif value="{{ $tag->id }}">
                                        {{ $tag->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('first_reply_by') ?? '' }}" name="first_reply_by"
                                placeholder="{{ __('content.first_reply_by') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="last_reply" class="form-control text-capitalize selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.last_reply_by') }}"
                                title="{{ __('content.last_reply_by') }}">
                                <option value="">{{ __('content.last_reply_by') }}</option>
                                <option value="client" @if ($request->get('last_reply') != null && $request->get('last_reply') == 'client') selected @endif>
                                    {{ __('content.client') }}</option>
                                <option value="agent" @if ($request->get('last_reply') != null && $request->get('last_reply') == 'agent') selected @endif>
                                    {{ __('content.support_agent') }}</option>
                            </select>
                        </div>


                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('manage-tickets.index') }}">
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
            <h4 class="card-title">{{ __('content.pending_tickets') }}</h4>
            <div class="heading-elements">
                @can('view-ticket')
                    <a class="btn btn-dark" href="{{ route('tickets.index') }}">
                        <i class="la la-history"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.tickets_history') }}</span>
                    </a>
                @endcan
                @can('create-manage_ticket')
                    <a class="btn btn-success" href="{{ route('manage-tickets.create') }}"> <i class="la la-plus"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.create_ticket') }}</span></a>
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
                                <th>{{ __('content.app_id') }}</th>
                                <th>{{ __('content.ticket_number') }}</th>
                                <th>{{ __('content.user_name') }}</th>
                                <th>{{ __('content.entity') }}</th>
                                <th>{{ __('content.risk_level') }}</th>
                                <th>{{ __('content.category') }}</th>
                                <th>{{ __('content.problem_description') }}</th>
                                <th>{{ __('content.first_reply_by') }}</th>
                                <th>{{ __('content.last_reply_by') }}</th>
                                <th>{{ __('content.replies_number') }}</th>
                                <th>{{ __('content.transfer_to') }}</th>
                                <th>{{ __('content.last_view') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.timeframe') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody id="tickets-table-body">
                            @if (count($tickets) > 0)
                                @php $counter = ($tickets->currentpage()-1) * $tickets->perpage() + 1; @endphp
                                @foreach ($tickets as $t)
                                    <tr id="{{$t->id}}">
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $t->user->application->appIdentifierId() }}</td>
                                        <td>{{ $t->number }}</td>
                                        <td>
                                            @can('view-manage_application')
                                                <a target="_blank" class="border-dashed" href="{{ route('manage-applications.show', $t->user->application_id) }}">
                                            @endcan
                                                {{ $t->user->getUserHolderName() }}
                                                    @can('view-manage_application')
                                                </a>
                                            @endcan
                                        </td>
                                        <td>
                                            <div class="status badge badge-light-{{ $t->user->application->affiliateWebsite?->getBadgeClass() ?? 'primary' }}">{{ $t->user->application->getRegulatedEntity() ?? '-' }}</div>
                                        </td>
                                        <td>
                                            @php $risk_level = $t->user?->country?->getRiskStatus($t->user->application->affiliate_website_id); @endphp
                                            @if ($risk_level)
                                                <div class="status badge {{ $t->user?->country?->getRiskStatusBadge($t->user->application->affiliate_website_id)}}">
                                                    {{  $risk_level }}
                                                </div>
                                            @else
                                                <div class="status badge badge-outline-secondary">
                                                    {{ __('content.not_set') }}
                                                </div>
                                            @endif
                                        </td>
                                        <td>{{ $t->subject_subject ?? $t->subject_id }}</td>
                                        <td>
                                            <a class="border-dashed" href="{{ route('manage-tickets.show', $t->id) }}">
                                                {{ Str::limit(strip_tags($t->description), 40) ?? '-' }}
                                            </a>
                                        </td>
                                        <td>{{ $t->firstAgentTicketConversation ? $t->firstAgentTicketConversation->user->getUserHolderName() : '-' }}</td>
                                        <td>{{ $t->latestTicketConversation ? $t->latestTicketConversation->user->getUserHolderName() : '-' }}</td>
                                        <td>{{ trans_choice('content.replies_count', $t->ticket_conversations_count) }}</td>
                                        <td>{{ $t->role_display_name ?? '-' }}</td>
                                        <td>
                                            {{ $t->lastViewer ? $t->lastViewer->user->getUserHolderName() . ' (' . $t->lastViewer->created_at->diffForHumans() . ')' : __('content.not_viewed_yet') }}
                                        </td>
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
                                            <div class="status badge badge-outline-secondary">
                                                {{ $t->created_at->diffForHumans() }}
                                            </div>
                                        </td>
                                        <td>{{ $t->created_at ?? '-' }}</td>
                                        <td>{{ $t->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('manage-tickets.show', $t->id) }}">{{ __('content.show') }}</a>
                                                    @can('delete-manage_ticket')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('manage-tickets.destroy', $t->id) }}"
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
                                    <td colspan="19">{{ __('content.no_data_available') }}</td>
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
