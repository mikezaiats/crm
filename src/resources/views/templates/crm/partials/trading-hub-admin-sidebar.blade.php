@php
    $menus_items = config('adminroutes.admin_menu');
    # filter permissions
    $permission_arr = $permissions= [];
    foreach($user_permissions as $p){
        if(!array_key_exists($p, $permission_arr) || (array_key_exists($p, $permission_arr) && count($permission_arr[$p])<4)){
            $permission_arr[]= $p;
        }
    }
    # prepare groups
    foreach($menus_items as $group => $group_arr){
        $permissions[$group] = 0;
        foreach ($group_arr['list'] as $item => $item_arr){
            $view_permission = 'view-'.$item_arr['permission'];
            if(in_array($view_permission, $permission_arr)){
                if(Gate::allows($view_permission)){
                    $permissions[$group] = 1;
                    break;
                }
                if($permissions[$group]){
                    break;
                }
            }
        }
    }
@endphp

<li class="nav-item">
    <a class="menu-item" href="{{ route('dashboard') }}">
        <i class="las la-compass"></i>
        <span class="menu-title">{{ __('content.dashboard') }}</span>
     </a>
</li>

@if(auth()->user()->isAdmin() && config('telescope.enabled'))
    <li class="nav-item">
        <a class="menu-item">
            <i class="las la-tv"></i>
            <span class="menu-title">{{ __('content.monitoring') }}</span>
        </a>
        <ul class="menu-content">
            <li class="nav-item">
                <a class="menu-item" target="_blank" href="{{ route('telescope') }}">
                    {{ __('content.telescope') }}
                </a>
            </li>
        </ul>
    </li>
@endif

@foreach($menus_items as $group => $group_arr)
    @if($permissions[$group])
        <li class="nav-item">
            <a class="menu-item">
                <i class="{{$group_arr['icon'] }}"></i> <span class="menu-title">{{ __('content.'.$group ) }}</span>
            </a>
            <ul class="menu-content">
                @foreach ($group_arr['list'] as $item => $item_arr)
                    @php $view_permission = 'view-'.$item_arr['permission']; @endphp
                    @if(in_array($view_permission , $permission_arr))
                        <li class="nav-item">
                            @php $route_name = $item_arr['url'].'.index'; @endphp
                            @if (Route::has($route_name))
                                <a class="menu-item" href="{{ route($route_name) }}">{{ __('content.'.$item ) }}</a>
                            @endif
                        </li>
                    @endif
                @endforeach
            </ul>
        </li>
    @endif
@endforeach

@can('access-account-manager-account')
    <li id="management-nav" class="nav-item">
        <a class="menu-item">
            <i class="las la-plus-square"></i>
            <span class="menu-title">{{ __('content.requests') }}</span>
        </a>
        <ul class="menu-content">
            @can('create-credit-request-manage_mt_account')
                <li class="nav-item">
                    <a class="menu-item" href="{{ route('manage-mt-accounts.create-credit-request') }}">
                        {{ __('content.mt_account_credit') }}
                    </a>
                </li>
            @endcan

            <li class="nav-item">
                <a class="menu-item" href="{{ route('admin-request-instrument') }}">
                    {{ __('content.new_instrument') }}
                </a>
            </li>

            <li class="nav-item">
                <a class="menu-item" href="{{ route('admin-request-change-leverage') }}">
                    {{ __('content.change_leverage') }}
                </a>
            </li>

            <li class="nav-item">
                <a class="menu-item" href="{{ route('admin-request-report') }}">
                    {{ __('content.new_report') }}
                </a>
            </li>

            @can('request-vacation')
                <li class="nav-item">
                    <a class="menu-item" href="{{ route('vacation-request') }}">
                        {{ __('content.request_vacation') }}
                    </a>
                </li>
            @endcan
        </ul>
    </li>
@endcan

@can('access-affiliate-links')
    @can('access-account-manager-account')
        <li class="nav-item">
            <a class="menu-item" href="{{ route('affiliate-program') }}">
                <i class="las la-handshake"></i>
                <span class="menu-title">{{ __('content.affiliate_links') }}</span>
            </a>
        </li>
    @else
        <li id="management-nav" class="nav-item">
            <a class="menu-item">
                <i class="las la-handshake"></i>
                <span class="menu-title">{{ __('content.ingoteers') }}</span>
            </a>
            <ul class="menu-content">
                <li class="nav-item">
                    <a class="menu-item" href="{{ route('affiliate-program') }}">
                        <span class="menu-title">{{ __('content.affiliate_links') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="menu-item" href="{{ route('affiliate-users') }}">
                        {{ __('content.user_applications') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="menu-item" href="{{ route('affiliate-accounts') }}">
                        {{ __('content.metatrader_accounts') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="menu-item" href="{{ route('affiliate-transactions') }}">
                        {{ __('content.user_transactions') }}
                    </a>
                </li>
            </ul>
        </li>
    @endif
@endcan

@can('transactions-history-whitelabel_transaction')
    <li class="nav-item">
        <a class="menu-item" href="{{ route('whitelabel.transactions-history') }}">
            <i class="la la-history"></i>
            <span class="menu-title">{{ __('content.transactions_history') }}</span>
        </a>
    </li>
@endcan

