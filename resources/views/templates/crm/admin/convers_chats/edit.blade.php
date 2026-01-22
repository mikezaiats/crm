@extends('templates.crm.layout') @section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.convers_chat') }} #{{ $conversConversation->cid }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <h5 class="font-weight-bold text-info">{{ __('content.details') }}</h5>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-3">
                        <p><span class="font-weight-bold">{{ __('content.type') }}:</span>
                            {{ ucfirst($conversConversation->typ) }}
                        </p>
                    </div>

                    <div class="col-md-3">
                        <p><span class="font-weight-bold">{{ __('content.bot_channel') }}:</span>
                            {{ $conversConversation->bot }}
                        </p>
                    </div>

                    @if($conversConversation->email)
                        <div class="col-md-3">
                            <p><span class="font-weight-bold">{{ __('content.user_email') }}:</span>
                                {{ $conversConversation->email }}
                            </p>
                        </div>
                    @endif

                    @if($conversConversation->phone)
                        <div class="col-md-3">
                            <p><span class="font-weight-bold">{{ __('content.user_phone') }}:</span>
                                {{ $conversConversation->phone }}
                            </p>
                        </div>
                    @endif

                    @php
                        $agents = $conversConversation->conversChats
                            ->filter(fn($chat) => !empty($chat->agent))
                            ->unique('agentemail');
                    @endphp

                    @if($agents->isNotEmpty())
                        <div class="col-md-3">
                            <p><span class="font-weight-bold">{{ __('content.agents') }}:</span></p>
                            <ul>
                                @foreach($agents as $agent)
                                    <li>{{ $agent->agent ?? '-' }} ({{ $agent->agentemail ?? 'N/A' }})</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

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
                        @if ($conversConversation->conversChats->count())
                            <div class="chat-container">
                                @foreach ($conversConversation->conversChats->sortBy('dt') as $msg)
                                    @php
                                        $isAgent = $msg->sender === 'agent';
                                        $clientName = $conversConversation->clientApplication?->mainUser?->full_name ?? 'Client';
                                    @endphp

                                    <div class="d-flex {{ $isAgent ? 'justify-content-end' : 'justify-content-start' }} mb-2">
                                        <div class="p-2 rounded shadow-sm {{  'bg-light' }}" style="max-width: 70%;">
                                            <div class="font-weight-bold small mb-1">
                                                {{ $isAgent ? $msg->agent : $clientName }}
                                                <span class="text-muted small ml-2">{{ \Carbon\Carbon::parse($msg->dt)->format('Y-m-d H:i') }}</span>
                                            </div>
                                            <div>{!! $msg->msg !!}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
