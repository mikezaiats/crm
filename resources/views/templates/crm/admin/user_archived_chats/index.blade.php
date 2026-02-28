@extends('templates.crm.layout')
@section('content')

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
                                <th>{{ __('content.user_name') }}</th>
                                <th>{{ __('content.entity') }}</th>
                                <th>{{ __('content.timeframe') }}</th>
                                <th>{{ __('content.replies_number') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                        @if (count($chats) > 0)
                            @php $counter = ($chats->currentpage()-1) * $chats->perpage() + 1; @endphp
                            @foreach ($chats as $c)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>
                                        @can('view-manage_application')
                                            <a target="_blank" class="border-dashed" href="{{ route('manage-applications.show', $c->application_id) }}">
                                        @endcan

                                        {{ $c->application->mainUser->getUserHolderName() }}

                                        @can('view-manage_application')
                                            </a>
                                        @endcan
                                    </td>
                                    <td>
                                        <div class="status badge badge-light-{{ $c->application->affiliateWebsite?->getBadgeClass() ?? 'primary' }}">{{ $c->application->getRegulatedEntity() ?? '-' }}</div>
                                    </td>
                                    <td>
                                        <div class="status badge badge-outline-danger">
                                            {{ $c->created_at->diffForHumans() }}
                                        </div>
                                    </td>
                                    <td>{{ trans_choice('content.replies_count', $c->userArchivedChatConversations) }}
                                    </td>
                                    <td>{{ $c->created_at ?? '-' }}</td>
                                    <td>{{ $c->updated_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                               aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="{{ route('user-archived-chats.show', $c->id) }}">{{ __('content.show') }}
                                                </a>

                                                @can('delete-user_archived_chats')
                                                    <a class="confirmation_dialog dropdown-item"
                                                        data-url="{{ route('user-archived-chats.destroy', $c->id) }}"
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
                                <td colspan="8">{{ __('content.no_data_available') }}</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $chats])
                </div>
            </div>
        </div>
    </div>

@endsection
