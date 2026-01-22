@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    <x-page-card title="{{ __('content.refer_and_earn') }}">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-12 col-sm-12">
                @can ('access-user-account')
                    <div class="row mb-3">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 text-center font-weight-bold">
                            <h4>{{ __('content.refer_and_earn_desc_2') }}</h4>
                            <h5>{!! __('content.refer_and_earn_desc_3', [
                                'PARTNERSHIPS_URL' => route('partnerships')
                            ]) !!}</h5>
                        </div>
                    </div>

                    <div class="row text-center mb-3">
                        <div class="col-xl-3 col-lg-6 col-md-12 col-sm-12 mb-xl-0 mb-1">
                            <div class="open-app-steps">
                                <div class="app-step">
                                    <img class="step rounded-circle d-inline-block text-white bg-danger" src="{{ asset_local('templates/crm/default/imgs/share-referral-link.png') }}" alt="{{__('content.share_referral_link')}}">
                                    <div class="arrow"></div>
                                </div>
                            <h6 class="mt-1 text-capitalize">{{__('content.share_referral_link')}}</h6>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-6 col-md-12 col-sm-12 mb-xl-0 mb-1">
                            <div class="open-app-steps">
                                <div class="app-step">
                                    <img class="step rounded-circle d-inline-block text-white bg-danger" src="{{ asset_local('templates/crm/default/imgs/user-becomes-client.png') }}" alt="{{__('content.user_becomes_client')}}">
                                    <div class="arrow"></div>
                                </div>
                                <h6 class="mt-1 text-capitalize">{{__('content.user_becomes_client')}}</h6>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-6 col-md-12 col-sm-12 mb-xl-0 mb-1">
                            <div class="open-app-steps">
                                <div class="app-step">
                                    <img class="step rounded-circle d-inline-block text-white bg-danger" src="{{ asset_local('templates/crm/default/imgs/client-trades.png') }}" alt="{{__('content.client_trades')}}">
                                    <div class="arrow"></div>
                                </div>
                                <h6 class="mt-1 text-capitalize">{{__('content.client_trades')}}</h6>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-6 col-md-12 col-sm-12 mb-xl-0">
                            <div class="open-app-steps">
                                <div class="app-step">
                                    <img class="step rounded-circle d-inline-block text-white bg-danger" src="{{ asset_local('templates/crm/default/imgs/you-earn.png') }}" alt="{{__('content.you_earn')}}">
                                </div>
                                <h6 class="mt-1 text-capitalize">{{__('content.you_earn')}}</h6>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 mb-1">
                            <h5 class="font-weight-bold">{{ __('content.reff_links_with_id') }}</h5>
                        </div>
                    </div>
                @endcan

                @foreach ($affiliate_websites as $site)
                    @php $has_app_types = in_array($site->id, array_merge(...array_values($app_types))); @endphp
                    @if ($has_app_types)
                        @php $source = http_host_name($site->name); @endphp
                        <div class="row mb-1">
                            <div class="col-12">
                                <h5><b>{{ __('content.referral_link') }}:</b> {{ $site->regulation_entity_name }}</h5>
                            </div>

                            @foreach ($app_types as $type => $enabled_sites)
                                @if (in_array($site->id, $enabled_sites))
                                    <div class="col-xl-6 col-lg-12 col-md-12 mb-1">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text rounded-0 bg-primary text-white text-capitalize m-width-2">{{ trans('content.'.$type."_account")  }}</span>
                                            </div>

                                            @php
                                                if (in_array($site->iso, $site::$no_route_iso)) {
                                                    $link = $source . '?' . http_build_query(array_filter([
                                                        's_hash' => $referral_hash,
                                                    ]));
                                                } else {
                                                    $link = $source.route('open-account',[ 'app_type' => $type, 'token'=> $referral_hash], false);
                                                }
                                            @endphp

                                            <input type="text" class="form-control border" placeholder="{{ __('content.referral_link') }}" value="{{ $link }}">
                                            <div class="input-group-prepend">
                                                <a title="{{ __('content.copy') }}" data-placement="top" data-title="tooltip"
                                                    data-clipboard-text="{{ $link }}"
                                                    href="#" class="input-group-text bg-primary text-white copy-clipboard"><i class="las la-copy"></i>
                                                </a>

                                                <a rel="nofollow" title="{{ __('content.qr_scan') }}" data-toggle="modal" data-target="#img-viewer-modal" data-placement="top" data-title="tooltip"
                                                    data-asset-url="{{ generate_qr($link) }}"
                                                    class="input-group-text bg-primary text-white img-viewer-modal"><i class="las la-qrcode"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif
                @endforeach

                <div class="row mt-4">
                    <div class="col-xl-12 col-lg-12 col-md-12 mb-1">
                        <h5 class="font-weight-bold mb-1">{{ __('content.reff_links_with_keyword') }}</h5>
                        <p>{{ __('content.reff_links_with_keyword_c_1') }}</p>
                        <p>{{ __('content.reff_links_with_keyword_c_2') }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('store-affiliate-link-keyword')}}">
                    {{ method_field('PUT') }}
                    {{ csrf_field() }}

                    <div class="row {{ $errors->has('keyword') ? ' has-error' : '' }}">
                        <div class="col-xl-12 col-lg-12 col-md-12 mb-1">
                            <div class="input-group">
                                <input type="text" name="keyword" id="keyword" class="form-control border" placeholder="{{ __('content.keyword') }}"
                                value="{{ old('keyword') ?? $referral_keyword}}">
                                <div class="input-group-prepend">
                                    <button type="submit" class="btn btn-dark">
                                        @if ($referral_keyword)
                                            {{ __('content.update_link') }}
                                        @else
                                            {{ __('content.create_link') }}
                                        @endif
                                    </button>
                                </div>
                            </div>
                            @if ($errors->has('keyword'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('keyword') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>
                </form>

                @if ($referral_keyword)
                    <div class="mt-2">
                        @php $has_app_types = in_array($site->id, array_merge(...array_values($app_types))); @endphp
                        @if ($has_app_types)
                            <h5 class="font-weight-bold text-primary">{{ __('content.links_by_keyword') }}</h5>
                            @foreach ($affiliate_websites as $site)
                                @php $source = http_host_name($site->name); @endphp
                                <div class="row mb-1">
                                    <div class="col-12">
                                        <h5><b>{{ __('content.referral_link') }}:</b> {{ $site->regulation_entity_name }}</h5>
                                    </div>

                                    @foreach ($app_types as $type => $enabled_sites)
                                        @if (in_array($site->id, $enabled_sites))
                                            @php
                                                if (in_array($site->iso, $site::$no_route_iso)) {
                                                    $k_link = $source . '?' . http_build_query(array_filter([
                                                        's_hash' => $referral_keyword,
                                                    ]));
                                                } else {
                                                    $k_link = $source.route('open-account',[ 'app_type' => $type, 'k'=> $referral_keyword ], false);
                                                }
                                            @endphp

                                            <div class="col-xl-6 col-lg-12 col-md-12 mb-1">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text rounded-0 bg-primary text-white text-capitalize m-width-2">{{ trans('content.'.$type."_account")  }}</span>
                                                    </div>

                                                    <input type="text" class="form-control border" placeholder="{{ __('content.referral_link') }}" value="{{ $k_link }}">

                                                    <div class="input-group-prepend">
                                                        <a title="{{ __('content.copy') }}" data-placement="top" data-title="tooltip"
                                                            data-clipboard-text="{{ $k_link }}"
                                                            href="#" class="input-group-text bg-primary text-white copy-clipboard"><i class="las la-copy"></i></a>

                                                        <a rel="nofollow" title="{{ __('content.qr_scan') }}" data-toggle="modal" data-target="#img-viewer-modal"
                                                            data-placement="top" data-title="tooltip"
                                                            data-asset-url="{{ generate_qr($k_link) }}"
                                                            class="input-group-text bg-primary text-white img-viewer-modal"><i class="las la-qrcode"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endforeach
                        @endif
                    </div>
                @endif

                @if ($referral_group)
                    <div class="mt-2">
                        @php $has_app_types = in_array($site->id, array_merge(...array_values($app_types))); @endphp
                        @if ($has_app_types)
                            <h5 class="font-weight-bold text-primary">{{ __('content.links_by_group') }}</h5>
                            <h5>
                                <b>{{ __('content.referral_link') }}:</b> 
                                {{ $referral_group->mtGroup->affiliateWebsite->regulationEntity->name ?? '' }}
                                (<span class="small">{{ $referral_group->mtGroup->display_name ?? '' }}</span>)
                            </h5>
                            <div class="row mb-1">
                                @php 
                                    $affiliateWebsite = $referral_group->mtGroup->affiliateWebsite;
                                    $source =  http_host_name($affiliateWebsite->name) ;
                                @endphp
                                @foreach ($app_types as $type => $enabled_sites)
                                    @php
                                        if (in_array($affiliateWebsite->iso, $site::$no_route_iso)) {
                                            $g_link = $source . '?' . http_build_query(array_filter([
                                                's_hash' => $referral_hash,
                                                'g_id' => $referral_group->group_id,
                                            ]));
                                        } else {
                                            $g_link = $source.route('open-account',[
                                                'app_type' => $type, 
                                                'token'=> $referral_hash,
                                                'g_id' => $referral_group->group_id,
                                            ], false);
                                        }
                                    @endphp

                                    <div class="col-xl-6 col-lg-12 col-md-12 mb-1">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text rounded-0 bg-primary text-white text-capitalize m-width-2">{{ trans('content.'.$type."_account")  }}</span>
                                            </div>

                                            <input type="text" class="form-control border" placeholder="{{ __('content.referral_link') }}" value="{{ $g_link }}">

                                            <div class="input-group-prepend">
                                                <a title="{{ __('content.copy') }}" data-placement="top" data-title="tooltip"
                                                    data-clipboard-text="{{ $g_link }}"
                                                    href="#" class="input-group-text bg-primary text-white copy-clipboard"><i class="las la-copy"></i></a>

                                                <a rel="nofollow" title="{{ __('content.qr_scan') }}" data-toggle="modal" data-target="#img-viewer-modal"
                                                    data-placement="top" data-title="tooltip"
                                                    data-asset-url="{{ generate_qr($g_link) }}"
                                                    class="input-group-text bg-primary text-white img-viewer-modal"><i class="las la-qrcode"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </x-page-card>

    @include('templates.crm.partials.referral-links-chart')

@endsection

