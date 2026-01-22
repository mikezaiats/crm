@extends('templates.crm.client-layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.become_a_partner') }}</h4>
            <x-tutorial-videos/>
        </div>
        <div class="card-content">
            <div class="card-body mt-2">
                <div class="row mb-2 mx-lg-4 mx-0">
                    <div class="col-md-12">
                        <h4 class="text-uppercase font-weight-bold line-title-dark mb-0"> {{ __('content.become_a_partner') }} </h4>
                    </div>
                </div>

                <div class="row mx-lg-4 mx-0">
                    <div class="col-md-12 text-justify">
                        <p>{{ __('content.become_a_partner_description_1')}}</p>
                    </div>
                </div>

                <hr class="separator m-0 my-3 mx-lg-4 mx-0">

                <div class="row mb-0 mx-lg-4 mx-0">
                    <div class="col-xl-4 col-lg-12">
                    <h4 class="mb-3 font-weight-bold">{{ __('content.introducing_broker_key')}}</h4>
                    </div>

                    <div class="col-xl-4 col-lg-12 mb-lg-0 mb-2">
                        <div class="media">
                            <img class="img-fluid align-self-center mr-1" src="{{ asset_local('templates/crm/default/imgs/become-a-partner/icon-1.png')}}" alt="{{ __('content.attractive_ib_commissions')}}">
                            <div class="media-body">
                                <p class="font-weight-bold">{{ __('content.attractive_ib_commissions')}}</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-lg-12 mb-lg-0 mb-2">
                        <div class="media">
                            <img class="img-fluid align-self-center mr-1" src="{{ asset_local('templates/crm/default/imgs/become-a-partner/icon-2.png')}}" alt="{{ __('content.promotional_materials')}}">
                            <div class="media-body">
                                <p class="font-weight-bold">{{ __('content.promotional_materials')}}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row pb-0 mx-lg-4 mx-0">
                    <div class="col-xl-4 offset-xl-4 col-lg-12  mb-lg-0 mb-2">
                        <div class="media">
                            <img class="img-fluid align-self-center mr-1" src="{{ asset_local('templates/crm/default/imgs/become-a-partner/icon-3.png')}}" alt="{{ __('content.simple_client_onboarding')}}<">
                            <div class="media-body">
                                <p class="font-weight-bold">{{ __('content.simple_client_onboarding')}}</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-lg-12">
                        <div class="media">
                            <img class="img-fluid align-self-center mr-1" src="{{ asset_local('templates/crm/default/imgs/become-a-partner/icon-4.png')}}" alt="{{ __('content.24_6_round_support')}}">
                            <div class="media-body">
                                <p class="font-weight-bold">{{ __('content.24_6_round_support')}}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="separator m-0 my-3 mx-lg-4 mx-0">

                <div class="row mb-2 mx-lg-4 mx-0">
                    <div class="col-md-12">
                        <h4 class="text-uppercase font-weight-bold  mb-0"> {{ __('content.how_does_our_ib_program_work') }} </h4>
                    </div>
                </div>

                <div class="row mx-lg-4 mx-0">
                    <div class="col-12 text-justify">
                        <p>{{ __('content.become_a_partner_detail_1')}}</p>
                        <p>{{ __('content.become_a_partner_detail_2')}}</p>
                        <p>{{ __('content.become_a_partner_detail_3')}}</p>
                    </div>
                </div>

                <hr class="separator m-0 my-3 mx-lg-4 mx-0">

                <div class="row mb-3 mx-lg-4 mx-0">
                    <div class="col-md-12 text-center line-title">
                        <h3 class="text-uppercase font-weight-bold"> {{ __('content.how_it_works_affiliate_links') }} </h3>
                    </div>
                </div>

                <div class="row row-eq-height mx-lg-4 mx-0">
                    <div class="col-xl-2 offset-xl-1 col-lg-12 col-md-12 mb-xl-0 mb-3 mb-md-2">
                        <div class="card w-100 box-shadow-gray text-center bg-sim-light">
                            <div class="card-body py-2">
                                <div class="card-badge-title transition">
                                    <span class="font-weight-bold">1</span>
                                </div>
                                <img class="img-fluid my-1" src="{{ asset_local('templates/crm/default/imgs/refer-and-earn-icons/icon-1.png')}}" alt="vector">
                                <p class="font-weight-bold mb-0"> {{ __('content.submit_your_request_with_one_click') }} </p>
                            </div>
                        </div>
                        <div class="arrow"></div>
                    </div>

                    <div class="col-xl-2 col-lg-12 col-md-12 mb-xl-0 mb-3 mb-md-2">
                        <div class="card w-100 box-shadow-gray text-center bg-sim-light">
                            <div class="card-body py-2">
                                <div class="card-badge-title transition">
                                    <span class="font-weight-bold">2</span>
                                </div>
                                <img class="img-fluid my-1" src="{{ asset_local('templates/crm/default/imgs/refer-and-earn-icons/icon-2.png')}}" alt="vector">
                                <p class="font-weight-bold mb-0"> {{ __('content.use_your_unique_ib_link_to_register_a_client') }} </p>
                            </div>
                        </div>
                        <div class="arrow"></div>
                    </div>

                    <div class="col-xl-2 col-lg-12 col-md-12 mb-xl-0 mb-3 mb-md-2">
                        <div class="card w-100 box-shadow-gray text-center bg-sim-light">
                            <div class="card-body py-2">
                                <div class="card-badge-title transition">
                                    <span class="font-weight-bold">3</span>
                                </div>
                                <img class="img-fluid my-1" src="{{ asset_local('templates/crm/default/imgs/refer-and-earn-icons/icon-3.png')}}" alt="vector">
                                <p class="font-weight-bold mb-0"> {{ __('content.wait_until_your_referred_client_trades') }} </p>
                            </div>
                        </div>
                        <div class="arrow"></div>
                    </div>

                    <div class="col-xl-2 col-lg-12 col-md-12 mb-xl-0 mb-3 mb-md-2">
                        <div class="card w-100 box-shadow-gray text-center bg-sim-light">
                            <div class="card-body py-2">
                                <div class="card-badge-title transition">
                                    <span class="font-weight-bold">4</span>
                                </div>
                                <img class="img-fluid my-1" src="{{ asset_local('templates/crm/default/imgs/refer-and-earn-icons/icon-4.png')}}" alt="vector">
                                <p class="font-weight-bold mb-0"> {{ __('content.earn_your_commission') }} </p>
                            </div>
                        </div>
                        <div class="arrow"></div>
                    </div>

                    <div class="col-xl-2 col-lg-12 col-md-12">
                        <div class="card w-100 box-shadow-gray text-center bg-sim-light">
                            <div class="card-body py-2">
                                <div class="card-badge-title transition">
                                    <span class="font-weight-bold">5</span>
                                </div>
                                <img class="img-fluid my-1" src="{{ asset_local('templates/crm/default/imgs/refer-and-earn-icons/icon-5.png')}}" alt="vector">
                                <p class="font-weight-bold mb-0"> {{ __('content.withdraw_your_money') }} </p>
                            </div>
                        </div>
                    </div>
                </div>

                @can('join-cpa-program')
                    <hr class="separator m-0 my-3 mx-lg-4 mx-0">

                    <div class="row mx-lg-4 mx-0">
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                            <img class="img-fluid mb-3 vertical-align" src="{{ asset_local('templates/crm/default/imgs/become-a-partner/platform.png')}}" alt="{{ __('content.become_a_partner')}}">
                        </div>

                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 text-lg-left text-center">
                            <img class="img-fluid mb-1 d-lg-block d-none" src="{{ asset_local('templates/crm/default/imgs/become-a-partner/join_partners.png')}}" alt="{{ __('content.become_a_partner')}}">
                            <h3 class="text-uppercase font-weight-bold text-danger mb-2"> {!! __('content.join_ingot_brokers_partners') !!} </h3>
                            <p class="mb-2 h5"> {{ __('content.grow_your_profit')}}</p>

                            <form class="form-horizontal" action="{{ route('store-affiliate-program') }}" method="POST">
                                {{ csrf_field() }}

                                <div class="form-group row {{ $errors->has('confirm') ? ' has-error' : '' }}">
                                    <div class="col-md-12">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="confirm" name="confirm" value="1">
                                            <label class="custom-control-label" for="confirm">{!! __('content.accept_the_terms_and_conditions', [
                                                'url' => asset('storage/account-forms/'.$cpa_terms),
                                                'legal_entity' => auth()->user()->application->getRegulatedEntity()
                                                ]) !!}</label>
                                        </div>

                                        @if ($errors->has('confirm'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('confirm') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-dark btn-loading">{{ __('content.request')}}</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endcan
            </div>
        </div>
    </div>

@endsection
