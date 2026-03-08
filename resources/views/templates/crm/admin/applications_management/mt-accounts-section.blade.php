<div class="card">
    <div class="card-header">
        <h4 class="card-title">{{ __('content.metatrader_accounts') }}</h4>
        <div class="heading-elements">
            @can('create-mt_account')
                <a class="btn btn-success" href="{{ route('mt-accounts.create', ['app_id' => $application->id]) }}">
                    <i class="la la-plus"></i> <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
                </a>
            @endcan
        </div>
    </div>

    <div class="card-content">
        <div class="card-body">
            <div class="form-body">
                @php
                    $meta_actions = auth()->user()?->canany(['hide-mt_account', 'view-mt_account', 'edit-mt_account', 'delete-mt_account', 'admin-access']);
                    $meta_data = auth()->user()?->can(['view-manage_mt_account', 'access-mt-statistics']);
                @endphp
                @if ($trashed_mt_accounts && count($trashed_mt_accounts) > 0)
                    <h6 class="font-weight-bold text-uppercase text-secondary">{{ __('content.active_accounts') }}</h5>
                @endif
                <div class="table-responsive max-height-400">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.mt_id') }}</th>
                                <th>{{ __('content.login') }}</th>
                                <th>{{ __('content.platform') }}</th>
                                <th>{{ __('content.group_name') }}</th>
                                <th>{{ __('content.display_name') }}</th>
                                <th>{{ __('content.currency') }}</th>
                                <th>{{ __('content.type') }}</th>
                                <th>{{ __('content.trading_server') }}</th>
                                @if ($meta_data)
                                    <th>{{ __('content.balance') }}</th>
                                    <th>{{ __('content.equity') }}</th>
                                    <th>{{ __('content.free_margin') }}</th>
                                    <th>{{ __('content.credit') }}</th>
                                    <th>{{ __('content.leverage') }}</th>
                                @endif
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($user_accounts && count($user_accounts) > 0)
                                @foreach ($user_accounts as $mt_account)
                                    @php $metaTraderRelation = $mt_account->isReal() ? $mt_account->metaTraderRealAccount : $mt_account->metaTraderDemoAccount; @endphp

                                    <tr class="{{ $mt_account->hidden || $mt_account->disabled_at ? 'bg-secondary ' : '' }}">
                                        <td>{{ $loop->index + 1 }}</td>
                                        <td>{{ $mt_account->id }}</td>
                                        <td>
                                            <x-permission-link permission="view-mt_account" href="{{ route('mt-accounts.show', $mt_account->id) }}">
                                                {{ $mt_account->login ?? '-' }}
                                            </x-permission-link>
                                        </td>
                                        <td class="text-uppercase">
                                            {{ $mt_account->mtGroup?->tradingPlatform?->name ?? '-' }}
                                        </td>
                                        <td>
                                            <x-permission-link permission="view-mt_group" href="{{ route('mt-groups.show', $mt_account->mt_group_id) }}">
                                                {{ $mt_account->mtGroup?->name ?? '-' }}
                                            </x-permission-link>
                                        </td>
                                        <td>
                                            {{ $mt_account->mtGroup?->display_name ?? '-' }}

                                            @if($mt_account->mtGroup?->allow_swap_free_request && auth()->user()?->can('request-swap-free-mt_account'))
                                                <span data-placement="top" data-title="tooltip" class="d-inline-block" data-original-title="{{ __('content.swap_free_request') }}">
                                                    <a href="{{ route('mt-accounts.request-swap-free', $mt_account->id) }}">
                                                        <i class="las la-pen ml-05 text-danger"></i>
                                                    </a>
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ $mt_account->mtGroup?->currency->code ?? '-' }}</td>
                                        <td class="text-capitalize">{{ $mt_account->mtGroup?->account_type ?? '-' }}</td>
                                        <td>{{ $mt_account->mtGroup?->tradingServer->display_name ?? '-' }}</td>
                                        @if ($meta_data)
                                            <td>{{ is_null($metaTraderRelation?->balance) ? '-' : number_format($metaTraderRelation->balance, 2) }}</td>
                                            <td>{{ is_null($metaTraderRelation?->equity) ? '-' : number_format($metaTraderRelation->equity, 2) }}</td>
                                            <td>{{ is_null($metaTraderRelation?->free_margin) ? '-' : number_format($metaTraderRelation->free_margin, 2) }}</td>
                                            <td>{{ is_null($metaTraderRelation?->credit) ? '-' : number_format($metaTraderRelation->credit, 2) }}</td>
                                            <td>
                                                {{ $metaTraderRelation?->leverage ? ('1:' . $metaTraderRelation->leverage) : '-' }}

                                                @if($mt_account->mtGroup?->allow_swap_free_request
                                                    && auth()->user()?->can('request-change-leverage-mt_account')
                                                    && $metaTraderRelation?->equity > 0)
                                                    <span data-placement="top" data-title="tooltip" class="d-inline-block"
                                                        data-original-title="{{ __('content.change_leverage') }}">
                                                        <a href="{{ route('mt-accounts.request-change-leverage', $mt_account->id) }}">
                                                            <i class="las la-pen ml-05 text-danger"></i>
                                                        </a>
                                                    </span>
                                                @endif
                                            </td>
                                        @endif
                                        @if ($mt_account->hidden || $mt_account->disabled_at)
                                            <td colspan="2">
                                                {{ __('content.account_is_hidden') }}
                                                @if ($mt_account->disabled_at)
                                                    ({{ __('content.on') }}: {{ $mt_account->disabled_at }})
                                                @endif
                                            </td>
                                        @else
                                            <td>{{ $mt_account->created_at ?? '-' }}</td>
                                            <td>{{ $mt_account->updated_at ?? '-' }}</td>
                                        @endif
                                        <td>
                                            @if($meta_actions || ($meta_data && $metaTraderRelation))
                                                <div class="dropdown">
                                                    <a id="ActionNav" data-boundary="window"
                                                        data-toggle="dropdown" aria-haspopup="true"
                                                        aria-expanded="true">
                                                        <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                    </a>

                                                    <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                        @can('view-mt_account')
                                                            <a class="dropdown-item"
                                                                href="{{ route('mt-accounts.show', $mt_account->id) }}">
                                                                {{ __('content.show') }}
                                                            </a>
                                                        @endcan

                                                        @can('hide-mt_account')
                                                            <a class="dropdown-item confirmation_dialog"
                                                                data-url="{{ route('mt-accounts.hide', $mt_account->id) }}"
                                                                data-method="POST">
                                                                {{ $mt_account->hidden || $mt_account->disabled_at ? __('content.unhide') : __('content.hide') }}
                                                            </a>
                                                        @endcan

                                                        @can('edit-mt_account')
                                                            <a class="dropdown-item mt-cg-password" data-id="{{ $mt_account->id }}">
                                                                {{ __('content.reset_password') }}
                                                            </a>
                                                        @endcan

                                                        @can('delete-mt_account')
                                                            <a class="dropdown-item confirmation_dialog"
                                                                data-url="{{ route('mt-accounts.destroy', $mt_account->id) }}"
                                                                data-method="DELETE">
                                                                {{ __('content.delete') }}
                                                            </a>
                                                        @endcan

                                                        <div class="dropdown-divider"></div>

                                                        @can('admin-access')
                                                            <a href="{{ route('activity-log.index', [
                                                                    'subject_type' => get_class($mt_account),
                                                                    'subject_id' => $mt_account->id
                                                                ]) }}" class="dropdown-item">
                                                                {{ __('content.logs') }}
                                                            </a>
                                                        @endcan

                                                        @if ($mt_account->mtGroup?->account_type && $metaTraderRelation && $meta_data)
                                                            <a href="{{ route('manage-mt-accounts.summary', $mt_account->id) }}" class="dropdown-item">
                                                                {{ __('content.advanced_report') }}
                                                            </a>

                                                            @if (!in_array($mt_account->mtGroup?->account_type, ['demo']))
                                                                <a href="{{ route('manage-mt-accounts.transactions', $mt_account->id) }}"  class="dropdown-item">
                                                                    {{ __('content.transactions') }}
                                                                </a>
                                                            @endif

                                                            @if (in_array($mt_account->mtGroup?->account_type, $mt_account->mtGroup::AGENT_ACCOUNT_TYPES))
                                                                @if ($mt_account->mtGroup?->tradingPlatform->name == 'mt4')
                                                                    <a href="{{ route('manage-mt-accounts.commissions', $mt_account->id) }}" class="dropdown-item">
                                                                        {{ __('content.rebates_and_commission') }}
                                                                    </a>
                                                                @endif
                                                            @else
                                                                @if ($mt_account->mtGroup?->tradingPlatform->name == 'mt5')
                                                                    <a href="{{ route('manage-mt-accounts.orders', $mt_account->id) }}" class="dropdown-item">
                                                                        {{ __('content.orders') }}
                                                                    </a>
                                                                @endif

                                                                <a href="{{ route('manage-mt-accounts.positions', $mt_account->id) }}" class="dropdown-item">
                                                                    {{ __('content.positions') }}
                                                                </a>
                                                            @endif
                                                            <a href="{{ route('manage-mt-accounts.history', $mt_account->id) }}" class="dropdown-item">
                                                                {{ __('content.history') }}
                                                            </a>
                                                        @endif
                                                    </span>
                                                </div>
                                            @else
                                                <a data-boundary="window"
                                                    data-title="tooltip"
                                                    data-placement="top"
                                                    data-original-title="{{ __('content.no_data_available') }}">
                                                    <i class="la la-ellipsis-v la-2x align-middle text-secondary"></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="{{ $meta_data ? 17 : 12 }}">
                                        {{ __('content.no_data_available') }}
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                @if ($trashed_mt_accounts && count($trashed_mt_accounts) > 0)
                    <h6 class="font-weight-bold text-uppercase text-secondary mt-3">{{ __('content.archived_accounts') }}</h5>
                    <div class="table-responsive max-height-400 mb-0">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('content.mt_id') }}</th>
                                    <th>{{ __('content.login') }}</th>
                                    <th>{{ __('content.platform') }}</th>
                                    <th>{{ __('content.group_name') }}</th>
                                    <th>{{ __('content.display_name') }}</th>
                                    <th>{{ __('content.currency') }}</th>
                                    <th>{{ __('content.type') }}</th>
                                    <th>{{ __('content.trading_server') }}</th>
                                    <th>{{ __('content.created_at') }}</th>
                                    <th>{{ __('content.deleted_at') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($trashed_mt_accounts as $trashed_account)
                                    <tr>
                                        <td>{{ $loop->index + 1 }}</td>
                                        <td>{{ $trashed_account->id }}</td>
                                        <td>{{ $trashed_account->login }}</td>
                                        <td class="text-uppercase">
                                            {{ !empty($trashed_account->mtGroup?->tradingPlatform) ? $trashed_account->mtGroup?->tradingPlatform->name : '-' }}
                                        </td>
                                        <td>
                                            <x-permission-link permission="view-mt_group" href="{{ route('mt-groups.show', $trashed_account->mt_group_id) }}">
                                                {{ $trashed_account->mtGroup?->name ?? '-' }}
                                            </x-permission-link>
                                        </td>
                                        <td>{{ $trashed_account->mtGroup?->display_name ?? '-' }}</td>
                                        <td>{{ $trashed_account->mtGroup?->currency->code ??'-' }}</td>
                                        <td class="text-capitalize">{{ $trashed_account->mtGroup?->account_type ?? '-' }}</td>
                                        <td>{{ $trashed_account->mtGroup?->tradingServer->display_name ?? '-' }}</td>
                                        <td>{{ $trashed_account->created_at ?? '-' }}</td>
                                        <td>{{ $trashed_account->deleted_at ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
