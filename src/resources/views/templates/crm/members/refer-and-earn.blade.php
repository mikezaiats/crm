@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.partnership') }}">
        @if (!$approved)
            <div class="row mb-2 h5 justify-content-center">
                <x-no-data img="templates/crm/client/imgs/partners.svg">
                    @slot('title')
                        <div style="max-width: 600px"> {{ __('content.partnership_verified_restriction') }}</div>
                    @endslot
                    @slot('button')
                        <x-button href="{{ route('verification') }}">
                            {{ __('content.complete_verification') }}
                        </x-button>
                    @endslot
                </x-no-data>
            </div>
        @else
            <h5 class="font-weight-bold"> {{ __('content.benefits_to_become_agent') }} </h5>

            <div class="d-flex flex-lg-row flex-column my-4 row-eq-height" style="justify-content: space-between;">
                <div class="card overwrite-style text-center me-3">
                    <div class="card-body align-content-center my-2">
                        <div class="mb-2">
                            <i class="las la-chart-bar la-4x text-primary"></i>
                        </div>
                        <h5 class="mb-0 text-primary">{{ __('content.details_statistics') }}</h5>
                    </div>
                </div>
                <div class="card overwrite-style text-center me-3">
                    <div class="card-body align-content-center my-2">
                        <div class="mb-2">
                            <i class="las la-hand-holding-usd la-4x text-primary"></i>
                        </div>

                       <h5 class="mb-0 text-primary">{{ __('content.regular_commission_payouts') }}</h5>
                    </div>
                </div>
                <div class="card overwrite-style text-center me-3">
                    <div class="card-body align-content-center my-2">
                        <div class="mb-2">
                            <i class="las la-user-alt la-4x text-primary"></i>
                        </div>

                       <h5 class="mb-0 text-primary">{{ __('content.dedicated_account_manager') }}</h5>
                    </div>
                </div>
                <div class="card overwrite-style text-center me-3">
                    <div class="card-body align-content-center my-2">
                        <div class="mb-2">
                            <i class="las la-file-invoice la-4x text-primary"></i>
                        </div>

                       <h5 class="mb-0 text-primary">{{ __('content.real_time_reporting') }}</h5>
                    </div>
                </div>
                <div class="card overwrite-style text-center">

                    <div class="card-body align-content-center my-2">
                        <div class="mb-2">
                            <i class="las la-donate la-4x text-primary"></i>
                        </div>

                       <h5 class="mb-0 text-primary">{{ __('content.no_limits_on_the_commissions') }}</h5>
                    </div>
                </div>
            </div>

            <h5 class="font-weight-bold"> {{ __('content.join_to_become_agent') }} </h5>
            @if (auth()->user()->can('join-cpa-program'))
                <div class="pt-2">
                    <form class="form-horizontal" action="{{ route('store-affiliate-program') }}" method="POST">
                        {{ csrf_field() }}

                        <div class="form-group row {{ $errors->has('confirm') ? ' has-error' : '' }}">
                            <div class="col-md-12">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="confirm" name="confirm"
                                        value="1">
                                    <label class="custom-control-label" for="confirm">{!! __('content.accept_the_terms_and_conditions', [
                                        'url' => asset('storage/account-forms/' . $cpa_terms),
                                        'legal_entity' => auth()->user()->application->getRegulatedEntity(),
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
                                <x-button type="submit"
                                    prependIcon="la la-plus">{{ __('content.submit_request') }}</x-button>
                            </div>
                        </div>
                    </form>
                </div>
            @elseif(auth()->user()->partnershipLead && auth()->user()->partnershipLead->status == '0')
                <p class="text-secondary">{{ __('content.request_was_sent_for_review') }}</p>
            @endif
        @endif
    </x-page-card>

@endsection
