@extends('templates.crm.layout') @section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.archived_chat') }} #{{$archived_chat->id}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <span class="font-weight-bold">{{ __('content.chat_id') }}:</span>
                        {{ $archived_chat->chat_id ?? '-' }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <span class="font-weight-bold">{{ __('content.submission_date') }}:</span>
                        {{ $archived_chat->created_at ?? '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12 col-lg-11 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ __('content.communication_history') }}</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <div class="timeline-card border-grey border-lighten-2 mb-0">
                            @foreach ($archived_chat?->userArchivedChatConversations as $conv)
                                @php
                                    $application_id = $archived_chat->application?->mainUser?->application_id ?? null;
                                    $isClient = in_array($conv->user?->role?->name, $client_roles);
                                    $profileLink = $isClient && $application_id;
                                @endphp
                                <div class="media @if ($isClient) flex-row-reverse text-right @endif">
                                    <div class="@if ($isClient) pl-1 @else pr-1 @endif">
                                        <span class="avatar border rounded width-50 height-50">
                                            @if ($profileLink)
                                                <a target="_blank" href="{{ route('manage-applications.show', $archived_chat->application->mainUser->application_id) }}">
                                            @endif

                                            @isset($conv->user?->profile_pic)
                                                <img class="rounded align-self-start" 
                                                    src="{{ asset('storage/users/' . $conv->user?->profile_pic) }}" alt="{{ $conv->user?->first_name ?? 'User' }}">
                                            @else
                                                <img class="rounded align-self-start" 
                                                    src="{{ asset_local('templates/pub/imgs/mini-dark-logo.png') }}" alt="User"> 
                                            @endisset

                                            @if ($profileLink)
                                                </a>
                                            @endif
                                        </span>
                                    </div>

                                    <div class="media-body">
                                        <p class="text-dark text-bold-600">
                                            @if ($profileLink)
                                                <a target="_blank" href="{{ route('manage-applications.show', $archived_chat->application->mainUser->application_id) }}">
                                            @endif

                                            {{ $conv->user?->getUserHolderName() ?? ($archived_chat?->name ?? __('content.anonymous')) }}

                                            @if ($profileLink)
                                                </a>
                                            @endif
                                        </p>

                                        <ul class="list-inline mb-05">
                                            <li class="text-muted x-small"><i class="la la-clock-o"></i>
                                                {{ $conv->created_at ?? '-' }}
                                            </li>
                                        </ul>

                                        <p class="text-secondary m-0">{!! $conv->description !!}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
