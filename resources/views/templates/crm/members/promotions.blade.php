@extends('templates.crm.client-layout')
@section('content')

    <section class="jumbotron mb-0 rounded-0 cover-banner promotions-banner">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="text-white">
                        <h2 class="text-uppercase text-white mb-2 line-title-white"> {{ __('content.promotion_inner_title') }} </h2>
                        <h4 class="text-white"> {{ __('content.promotion_inner_desc_1') }} </h4>
                        <p> {{ __('content.promotion_inner_desc_2') }} </p>
                        <p class="text-white mt-1 small">{!! __('content.contest_end_date') !!}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="jumbotron mb-0 rounded-0">
        <div class="container">
            <div class="row mb-2">
                <div class="col-md-12">
                    <h3 class="text-uppercase font-weight-bold"> {{ __('content.rewards') }} </h3>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-3 col-lg-6 col-md-12 mb-xl-0 mb-2">
                    <div class="text-center reward-card p-2">
                        <p class="text-danger display-5 font-weight-bold"> 1 </p>
                        <img class="img-fluid img-reponsive mb-1" src="{{ asset_local('templates/crm/default/imgs/reward.png')}}" alt="vector">
                        <p class="font-weight-bold mb-0"> $10,000 </p>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6 col-md-12 mb-xl-0 mb-2">
                    <div class="text-center reward-card p-2">
                        <p class="text-danger display-5 font-weight-bold"> 2 </p>
                        <img class="img-fluid img-reponsive mb-1" src="{{ asset_local('templates/crm/default/imgs/reward.png')}}" alt="vector">
                        <p class="font-weight-bold mb-0"> $5,000 </p>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6 col-md-12 mb-xl-0 mb-2">
                    <div class="text-center reward-card p-2">
                        <p class="text-danger display-5 font-weight-bold"> 3 </p>
                        <img class="img-fluid img-reponsive mb-1" src="{{ asset_local('templates/crm/default/imgs/reward.png')}}" alt="vector">
                        <p class="font-weight-bold mb-0"> $3,000 </p>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6 col-md-12 mb-xl-0 mb-2">
                    <div class="text-center reward-card p-2">
                        <p class="text-danger display-5 font-weight-bold"> 4 </p>
                        <img class="img-fluid img-reponsive mb-1" src="{{ asset_local('templates/crm/default/imgs/reward.png')}}" alt="vector">
                        <p class="font-weight-bold mb-0"> $2,000 </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="jumbotron mb-0 rounded-0">
        <div class="container">
            <div class="row mb-2">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                    <h3 class="text-uppercase font-weight-bold"> {{ __('content.terms_conditions') }} </h3>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                    <ul class="check-circle-ul list-group mb-0">
                        <li class="list-inline-item mb-1">{{ __('content.existing_clients_t_c_1') }}</li>
                        <li class="list-inline-item mb-1">{{ __('content.existing_clients_t_c_2') }}</li>
                        <li class="list-inline-item mb-1">{{ __('content.existing_clients_t_c_3') }}</li>
                        <li class="list-inline-item mb-1">{{ __('content.existing_clients_t_c_4') }}</li>
                        <li class="list-inline-item mb-1">{{ __('content.existing_clients_t_c_5') }}</li>
                        <li class="list-inline-item mb-1">{{ __('content.existing_clients_t_c_6') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="jumbotron rounded-0">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 mb-2 mb-lg-0">
                    <img class="img-fluid" src="{{ asset_local('templates/crm/default/imgs/platform2.png')}}" alt="{{ __('content.are_you_ready_to_start')}}">
                </div>
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                    <div class="vertical-align">
                        <h3 class="text-uppercase font-weight-bold text-danger line-title-danger"> {{ __('content.are_you_ready_to_start') }} </h3>
                        <p class="mb-2"> {{ __('content.open_a_account_and_start_trading') }} </p>
                        @can('auth-deposit')
                            <a href="{{ route('deposit-fund') }}" class="btn btn-danger"> {{__('content.deposit_now') }} </a>
                        @elsecan('auth-open-trading-account')
                            <a href="{{ route('real-account') }}" class="btn btn-danger"> {{__('content.open_a_real_account') }} </a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

