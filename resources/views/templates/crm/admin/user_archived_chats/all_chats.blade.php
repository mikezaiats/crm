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
                <form class="form-horizontal" action="{{ route('user-archived-chats.index') }}" method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->application_id ?? '' }}" name="application_id" placeholder="{{ __('content.app_id') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('user_name') ?? '' }}" name="user_name" placeholder="{{ __('content.user_name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="date" value="{{ $request->get('from_date') ?? '' }}" name="from_date" placeholder="{{ __('content.from_date') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="date" value="{{ $request->get('to_date') ?? '' }}" name="to_date" placeholder="{{ __('content.to_date') }}" class="form-control" />
                        </div>

                        @if (count($regulation_entities) > 0)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="regulation_entity" id="regulation_entity" class="form-control selectpicker"
                                        title="{{ __('content.regulation_entity') }}"
                                        data-live-search="true" data-live-search-placeholder="{{ __('content.regulation_entity') }}">
                                    <option value="">{{ __('content.regulation_entity') }}</option>
                                    @foreach ($regulation_entities as $e_key => $e_name)
                                        <option value="{{ $e_key }}" @if ($request->get('regulation_entity') == $e_key) selected @endif>
                                            {{ $e_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->chat_id ?? '' }}" name="chat_id" placeholder="{{ __('content.chat_id') }}" class="form-control" />
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('user-archived-chats.index') }}">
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
            <h4 class="card-title">{{ __('content.archived_chats') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.chat_id') }}</th>
                                <th>{{ __('content.thread_id') }}</th>
                                <th>{{ __('content.app_id') }} / {{ __('content.email') }}</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.entity') }}</th>
                                <th>{{ __('content.ip_address') }}</th>
                                <th>{{ __('content.replies_number') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($threads) > 0)
                                @php $counter = ($threads->currentPage() - 1) * $threads->perPage() + 1; @endphp
                                @foreach ($threads as $thread)
                                @php
                                    $c = $thread->userArchivedChat;
                                    $app_id = $c->application?->appIdentifierId();
                                @endphp
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $c->chat_id ?? '-' }}</td>
                                        <td>
                                            @if ($thread->thread_id)
                                                <a href="{{ route('user-archived-chats.show', [$c->id, $thread->thread_id]) }}" class="border-dashed" target="_blank">
                                            @endif

                                            {{ $thread->thread_id ?? '-' }}

                                            @if ($thread->thread_id)
                                                </a>
                                            @endif
                                        </td>
                                        @if ($app_id )
                                            <td>{{ $app_id ?? '-' }}</td>
                                            <td>
                                                @can('view-manage_application')
                                                    <a target="_blank" class="border-dashed" href="{{ route('manage-applications.show', $c->application_id) }}">
                                                @endcan

                                                {{ $c->application?->mainUser->getUserHolderName() }}

                                                @can('view-manage_application')
                                                    </a>
                                                @endcan
                                            </td>
                                            <td>
                                                <div class="status badge badge-light-{{ $c->application?->affiliateWebsite?->getBadgeClass() ?? 'primary' }}">
                                                    {{ $c->application?->getRegulatedEntity() ?? '-' }}
                                                </div>
                                            </td>
                                        @else
                                            <td>{{ $c->email ?? __('content.anonymous') }}</td>
                                            <td>{{ $c->name ?? __('content.anonymous') }}</td>
                                            <td>{{ __('content.not_allocated') }}</td>
                                        @endif
                                        <td>{{ $c->ip_address ?? '-' }}</td>
                                        <td>{{ trans_choice('content.replies_count', $thread->replies_count) }}</td>
                                        <td>{{ $thread->created_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item" href="{{ route('user-archived-chats.show', [$c->id, $thread->thread_id]) }}">{{ __('content.show') }}</a>

                                                    @can('delete-user_archived_chats')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('user-archived-chats.destroy', [$c->id, $thread->thread_id]) }}"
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
                                    <td colspan="11">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $threads])
                </div>
            </div>
        </div>
    </div>

@endsection
