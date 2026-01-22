@if (!empty($application_strength) && $application_strength['strength_value'] < 100)
    <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-2" role="alert">
        <span class="alert-icon"><i class="las la-lightbulb"></i></span>
        <h6 class="text-uppercase font-weight-bold">{{ __('content.missing_info') }}</h6>
        <ul class="no-list mb-0 small">
            @foreach ($application_strength['strength_data'] as $strength_key => $profile_form)
                @if (is_array($profile_form))
                    @foreach ($profile_form as $user_id => $user_value)
                        @if ($user_value < 1)
                            <li>
                                {{ __('content.complete_the') }} {{ str_replace('_', ' ', $strength_key) }}
                            </li>
                        @endif
                    @endforeach
                @elseif ($profile_form < 1)
                    <li>
                        {{ __('content.complete_the') }} {{ str_replace('_', ' ', $strength_key) }}
                    </li>
                @endif
            @endforeach
        </ul>
    </div>
@endif

@if(!empty($wallet_details))
    <div class="card statistics-card">
        <div class="card-content">
            <div class="card-body overflow-hidden">
                <div class="float-left mb-0">
                    <h4 class="card-title font-weight-bold d-inline-block mb-0">{{__('content.wallet')}}</h4>
                    <span class="small">{{ number_format($wallet_details['balance'], 4) }} {{ $wallet_details['currency'] }}</span>
                </div>

                <div class="float-right">
                    @can('view-wallet_report')
                        <a target="_blank" class="mb-0 mr-05" data-title="tooltip" data-placement="top" title="{{ __('content.daily_balances') }}" href="{{ route('wallet-reports.daily-balance', $wallet_details['id']) }}">
                            <i class="las la-history"></i>
                        </a>
                    @endcan

                    @can('edit-app_wallet')
                        <a target="_blank" class="mb-0" data-title="tooltip" data-placement="top" title="{{ __('content.edit_wallet') }}" href="{{ route('app-wallets.edit', $wallet_details['id']) }}">
                            <i class="las la-pen"></i>
                        </a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
@endif

@php
    $last_login_timezone = $application->mainUser->latestTimezone();
    $reg_country_timezone = $application->mainUser->currentTimezone();
@endphp
@if ($last_login_timezone)
    <clock-component
        time_title="{{__('content.current_time')}}"
        last_login_tz_title="{{__('content.last_login_tz_title')}}"
        reg_country_tz_title="{{__('content.reg_country_tz_title')}}"
        last_login_timezone="{{ $last_login_timezone }}"
        reg_country_timezone="{{ $reg_country_timezone }}">
    </clock-component>
@endif

@if(auth()->user()?->canany([
    'login-as-employee-user',
    'login-as-client-user',
    'view-transaction',
    'view-fraud_dashboard',
    'view-order',
    'view-manage_order',
    'view-manage_ticket',
    'create-manage_transaction',
    'view-manage_transaction',
    'create-mt_account',
    'create-watch_list',
    'save-contact-reminder-manage_application',
    'duplicate-manage_application',
    'view-user_archived_chats',
    'archive-manage_application',
    'suspend-manage_application',
    'enable-disable-manage_application',
    'activity-manage_application',
    'view-app_relation_report',
    'view-email_history',
    'view-user_login_log',
    'view-convers_chats',
    ]) || auth()->user()->can('show-whatsapp-icon-for-account-manager', $application))

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.quick_actions') }}</h4>
        </div>
        <div class="card-body pt-0 quick_actions">
            <div class="row">
                @if($application->id != auth()->user()?->application_id)
                    @if(auth()->user()?->can('login-as-employee-user') && in_array($application->appType->name, ['employee', 'admin']))
                        <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs text-center">
                            <a href="{{ route('users.login-as-employee', $application->mainUser->id) }}">
                                <i class="las la-sign-in-alt la-3x w-100 mb-05"></i>
                                <p class="xx-small text-uppercase"> {{ __('content.login_as') }} {{ $application->mainUser->first_name }}</p>
                            </a>
                        </div>
                    @elseif(auth()->user()?->can('login-as-client-user') )
                        <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs text-center">
                            <a href="{{ route('users.login-as-client', $application->mainUser->id) }}">
                                <i class="las la-sign-in-alt la-3x w-100 mb-05"></i>
                                <p class="xx-small text-uppercase"> {{ __('content.login_as') }} {{ $application->mainUser->first_name }}</p>
                            </a>
                        </div>
                    @endif
                @endif

                @if (!in_array($application->appType->name, ['admin', 'employee']))
                    @can('export-pdf-manage_application')
                        <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs">
                            <div class="text-center">
                                <a href="{{ route("manage-applications.export-pdf", $application->id) }}">
                                    <i class="la la-download la-3x w-100 mb-05"></i>
                                    <p class="xx-small text-uppercase"> {{ __('content.export_app_data') }} </p>
                                </a>
                            </div>
                        </div>
                    @endcan

                    @can('view-fraud_dashboard')
                        <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs">
                            <div class="text-center">
                                <a href="{{ route('fraud-dashboard', $application->id) }}">
                                    <i class="las la-radiation la-3x w-100 mb-05"></i>
                                    <p class="xx-small text-uppercase"> {{ __('content.fraud_dashboard') }} </p>
                                </a>
                            </div>
                        </div>
                    @endcan

                    @can('create-manage_transaction')
                        <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs">
                            <div class="text-center">
                                <a href="{{ route('manage-transactions.create', ['user_id' => $application->user->first->id]) }}">
                                    <i class="las la-hand-holding-usd la-3x w-100 mb-05"></i>
                                    <p class="xx-small text-uppercase"> {{ __('content.add_mt_transaction') }} </p>
                                </a>
                            </div>
                        </div>
                    @endcan

                    @if (isset($app_watch_lists) && auth()->user()?->can('create-watch_list'))
                        <div class="col-xl-4 col-lg-12 col-2lg-6 col-4 py-xs">
                            <div class="text-center">
                                <a href="#" onclick="return appWatchListsModal(this)" watch_app_id="{{$application->id}}">
                                    <i class="lar la-star la-3x w-100 mb-05"></i>
                                    <p class="xx-small text-uppercase"> {{ __('content.add_to_favorite') }} </p>
                                </a>
                            </div>
                        </div>
                    @endif

                    @if (isset($contact_app_ids) && auth()->user()?->can('save-contact-reminder-manage_application'))
                        @php $has_reminder = !empty($contact_app_ids) && in_array($application->id, $contact_app_ids); @endphp
                        <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs">
                            <div class="text-center">
                                <a href="#" onclick="return contactReminderModal(this, {{$application->id}}, 'Application')" class="rem-{{$application->id}}">
                                    <i class="las la-calendar la-3x w-100 mb-05"></i>
                                    <p class="xx-small text-uppercase"> {{ __('content.set_reminder') }} </p>
                                </a>
                            </div>
                        </div>
                    @endif

                    @can('view-transaction')
                        <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs">
                            <div class="text-center">
                                <a href="{{ route('wallet-summary', $application->id) }}">
                                    <i class="las la-file-invoice-dollar la-3x w-100 mb-05"></i>
                                    <p class="xx-small text-uppercase"> {{ __('content.latest_transactions') }} </p>
                                </a>
                            </div>
                        </div>
                    @endcan

                    @can('view-order')
                        <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs">
                            <div class="text-center">
                                <a href="{{ route('account-orders', $application->id) }}">
                                    <i class="las la-briefcase la-3x w-100 mb-05"></i>
                                    <p class="xx-small text-uppercase"> {{ __('content.account_orders') }} </p>
                                </a>
                            </div>
                        </div>
                    @endcan

                    @can('view-manage_order')
                        <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs">
                            <div class="text-center">
                                <a href="{{ route('manage-orders.index', ['application_id' => $application->id]) }}">
                                        <i class="las la-business-time la-3x w-100 mb-05"></i>
                                        <p class="xx-small text-uppercase"> {{ __('content.pending_orders') }} </p>
                                </a>
                            </div>
                        </div>
                    @endcan

                    @can('view-manage_ticket')
                        <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs">
                            <div class="text-center">
                                <a href="{{ route('manage-tickets.index', ['application_id' => $application->id]) }}">
                                        <i class="las la-headset la-3x w-100 mb-05"></i>
                                        <p class="xx-small text-uppercase"> {{ __('content.pending_tickets') }} </p>
                                </a>
                            </div>
                        </div>
                    @endcan

                    @can('view-manage_complaint')
                        <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs">
                            <div class="text-center">
                                <a href="{{ route('manage-complaints.index', ['application_id' => $application->id]) }}">
                                        <i class="las la-bug la-3x w-100 mb-05"></i>
                                        <p class="xx-small text-uppercase"> {{ __('content.pending_complaints') }} </p>
                                </a>
                            </div>
                        </div>
                    @endcan

                    @can('view-manage_transaction')
                        <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs">
                            <div class="text-center">
                                <a href="{{ route('manage-transactions.index', ['app_id' => $application->id]) }}">
                                    <i class="las la-donate la-3x w-100 mb-05"></i>
                                    <p class="xx-small text-uppercase"> {{ __('content.pending_transactions') }} </p>
                                </a>
                            </div>
                        </div>
                    @endcan

                    @can('view-user_archived_chats')
                        <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs">
                            <div class="text-center">
                                <a class="" href="{{ route('user-archived-chats.index', ['application_id' => $application->id]) }}">
                                    <i class="la la-archive la-3x w-100 mb-05"></i>
                                    <p class="xx-small text-uppercase"> {{ __('content.archived_chats') }} </p>
                                </a>
                            </div>
                        </div>
                    @endcan

                    @can('view-convers_chats')
                        <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs">
                            <div class="text-center">
                                <a class="" href="{{ route('whatsapp-chats.index', ['application_id' => $application->id]) }}">
                                    <i class="la la-whatsapp la-3x w-100 mb-05"></i>
                                    <p class="xx-small text-uppercase"> {{ __('content.whatsapp_chats') }} </p>
                                </a>
                            </div>
                        </div>
                    @endcan

                    @can('view-user_login_log')
                        <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs">
                            <div class="text-center">
                                <a class="" href="{{ route('user-login-logs.index', ['app_ids' => $application->id]) }}">
                                    <i class="la la-user-clock la-3x w-100 mb-05"></i>
                                    <p class="xx-small text-uppercase"> {{ __('content.user_login_logs') }} </p>
                                </a>
                            </div>
                        </div>
                    @endcan

                    @can('view-email_history')
                        <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs">
                            <div class="text-center">
                                <a href="{{ route('emails-history.show', [$application->id]) }}">
                                    <i class="las la-envelope-open-text la-3x w-100 mb-05"></i>
                                    <p class="xx-small text-uppercase"> {{ __('content.emails_history') }} </p>
                                </a>
                            </div>
                        </div>
                    @endcan

                    @can('view-app_relation_report')
                        <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs">
                            <div class="text-center">
                                <a href="{{ route('app-relation-reports.show', [ $application->id]) }}">
                                    <i class="las la-project-diagram la-3x w-100 mb-05"></i>
                                    <p class="xx-small text-uppercase"> {{ __('content.app_relation_history') }} </p>
                                </a>
                            </div>
                        </div>
                    @endcan
                @endif

                @if(auth()->user()?->can('activity-manage_application') && config('activitylog.enabled'))
                    <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs">
                        <div class="text-center">
                            <a href="{{ route('manage-applications.activity', $application->id) }}">
                                <i class="las la-history la-3x w-100 mb-05"></i>
                                <p class="xx-small text-uppercase"> {{ __('content.journal') }} </p>
                            </a>
                        </div>
                    </div>
                @endif

                @can('archive-manage_application')
                    <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs">
                        <div class="text-center">
                            @if($application->archivedApplication)
                                <a class="confirmation_dialog" data-url="{{ route('manage-applications.archive',['param'=>$application->archivedApplication->id]) }}" data-method="POST">
                                    <i class="la la-clipboard la-3x w-100 mb-05"></i>
                                    <p class="xx-small text-uppercase"> {{ __('content.unarchive') }} </p>
                                </a>
                            @else
                                <a href="#" onclick="return showAppStatusAppModal(this, {{$application->id}}, 'archive')">
                                    <i class="la la-clipboard la-3x w-100 mb-05"></i>
                                    <p class="xx-small text-uppercase"> {{ __('content.archive') }} </p>
                                </a>
                            @endif
                        </div>
                    </div>
                @endcan

                @can('suspend-manage_application')
                    <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs">
                        <div class="text-center">
                            <a class="confirmation_dialog" data-url="{{ route('manage-applications.suspend' ,$application->id) }}" data-method="POST">
                                @if($application->suspendedApplication)
                                    <i class="la la-check la-3x w-100 mb-05"></i>
                                    <p class="xx-small text-uppercase"> {{ __('content.activate') }} </p>
                                @else
                                    <i class="las la-ban la-3x w-100 mb-05"></i>
                                    <p class="xx-small text-uppercase"> {{ __('content.freeze') }} </p>
                                @endif
                            </a>
                        </div>
                    </div>
                @endcan

                @can('duplicate-manage_application')
                    <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs">
                        <div class="text-center">
                            @if ($application->duplicatedApplication)
                                <a class="confirmation_dialog" data-url="{{ route('manage-applications.verify', $application->id) }}" data-method="POST">
                                    <i class="la la-copy la-3x w-100 mb-05"></i>
                                    <p class="xx-small text-uppercase"> {{ __('content.remove_duplicate') }} </p>
                                </a>
                            @else
                                <a class="confirmation_dialog" data-url="{{ route('manage-applications.duplicate', $application->id) }}" data-method="POST">
                                    <i class="la la-copy la-3x w-100 mb-05"></i>
                                    <p class="xx-small text-uppercase"> {{ __('content.duplicate') }} </p>
                                </a>
                            @endif
                        </div>
                    </div>
                @endcan

                @can('enable-disable-manage_application')
                    <div class="col-xl-4 col-2lg-6 col-lg-12 col-4 py-xs">
                        <div class="text-center">
                            @if($application->disabledApplication)
                                <a class="confirmation_dialog" data-url="{{ route('manage-applications.enable-disable',['param'=>$application->disabledApplication->id]) }}" data-method="POST">
                                    <i class="la la-unlock la-3x w-100 mb-05"></i>
                                    <p class="xx-small text-uppercase"> {{ __('content.enable') }} </p>
                                </a>
                            @else
                                <a href="#" onclick="return showAppStatusAppModal(this, {{$application->id}}, 'disable')">
                                    <i class="la la-lock la-3x w-100 mb-05"></i>
                                    <p class="xx-small text-uppercase"> {{ __('content.disable') }} </p>
                                </a>
                            @endif
                        </div>
                    </div>
                @endcan
            </div>
        </div>
    </div>
@endif

@if (isset($call_history ) && !$call_history->isEmpty())
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.calls_history') }}</h4>
        </div>
        <div class="card-body pt-0">
            <div class="card-overflow-height">
                @foreach ($call_history as $call)
                    <div class="media">
                        @if ($call->record_file)
                            <audio class="d-none reset_recording" preload="none" type="audio/wav"
                                data-uuid="{{ asset('/storage/calls-records/'. $call->record_file) }}"
                                src="{{ asset('/storage/calls-records/'. $call->record_file) }}"></audio>

                            <a class="bordered-icon play_recording mr-1"
                                data-uuid="{{ asset('/storage/calls-records/'. $call->record_file) }}"
                                title="{{ __('content.play_pause') }}"
                                data-placement="top"
                                data-title="tooltip"
                                data-uuid="{{ asset('/storage/calls-records/'. $call->record_file) }}">
                                    <i class="la la-play la-2x text-dark"></i>
                            </a>
                        @else
                            <span class="bordered-icon p-5px mr-1">
                                <img class="voip-img"
                                title="{{ $call->direction . ": " . $call->status}}"
                                src="{{ asset_local('templates/crm/partials/imgs/ziwo_voip/' .$call->direction. '.svg') }}"/>
                            </span>
                        @endif

                        <div class="media-body">
                            <h5 class="font-weight-bold mb-0">{{ $call->client_number }}</h5>
                            @if (!empty($call->client_number))
                                <p class="small mb-0"><b>{{ __('content.caller_name') }}: </b>
                                    @if ($call->direction == 'inbound')
                                        {{ $call->getUsername($call->client_user_id) }}
                                    @else
                                        {{ $call->getUsername($call->agent_user_id) }}
                                    @endif
                                </p>
                            @endif

                            @if ($call->duration)
                                <p class="small mb-0"><b>{{ __('content.duration') }} : </b> {{ gmdate("H:i:s", $call->duration) }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif

@if (!in_array($application->appType->name, ['admin', 'employee']) && isset($signed_docs))
    <div class="card">
        <div class="card-header pb-1">
            <h4 class="card-title">
                {{ __('content.signed_legal_docs') }}
                @if ($signed_docs && $application->mainUser?->userExtra?->legal_docs_signed_at)
                    <p class="xx-small text-secondary">
                        {{ __('content.acknowledged_at') }}:
                        {{ $application->mainUser->userExtra?->legal_docs_signed_at ?? null }}
                    </p>
                @endif
            </h4>
        </div>
        <div class="card-body pt-0">
            @if($signed_docs && count($signed_docs) > 0)
                @foreach ($signed_docs as $dateKey => $group)
                    @php $collapseId = 'signed-docs-' . md5($dateKey); @endphp
                    <div class="card border mb-05">
                        <div class="card-header">
                            <a class="d-flex justify-content-between align-items-center"
                                data-toggle="collapse"
                                href="#{{ $collapseId }}"
                                role="button"
                                aria-expanded="false"
                                aria-controls="{{ $collapseId }}">
                                <span class="small">
                                    <i class="las la-calendar"></i> {{ $group['date'] }}
                                </span>
                                <span class="badge badge-dark badge-pill">
                                    {{ trans_choice('content.document_number_count', count($group['docs'])) }}
                                </span>
                            </a>
                        </div>
                        <div id="{{ $collapseId }}" class="collapse">
                            <ul class="list-group list-group-flush">
                                @foreach ($group['docs'] as $doc)
                                    <li class="list-group-item">
                                        <div class="d-flex align-items-baseline">
                                            <a target="_blank" href='#pdf-viewer-modal' data-asset-url="{{ $doc['url'] }}" data-toggle='modal' class="pdf-viewer-modal x-small">
                                                {{ $doc['name'] }}
                                            </a>
                                        </div>
                                        <span class="text-muted xx-small">
                                            <i class="las la-clock"></i> {{ $doc['time'] }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="alert alert-danger mb-0 small" role="alert">
                    <p class="mb-0">
                        {{ __('content.no_signed_docs_note') }}

                        @if(!$application->mainUser->isAnonymous() && auth()->user()?->can('sync-signed-documents-manage_application'))
                            {!! __('content.no_signed_docs_action', [
                                'link' => route('manage-applications.sync-signed-documents', [$application->id])
                            ]) !!}
                        @endif
                    </p>
                </div>
            @endif
        </div>
    </div>

    <x-user-internal-events :applicationId="$application->id" />
@endif
