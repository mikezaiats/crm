@section('header')
    <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/jvectormap.css') }}">
@endsection

<div class="card border">
    <div class="card-content">
        <div class="row">
            <div class="col-xl-7 col-lg-7 col-md-12">
                <div class="height-400 position-relative world-map-markers"></div>
            </div>
            <div class="col-xl-5 col-lg-5 col-md-12">
                <div class="card-body p-0 pr-lg-1 pt-2">
                    <ul class="nav nav-tabs nav-underline no-hover-bg">
                        <li class="nav-item">
                            <a class="nav-link active" id="base-daily-tab" data-toggle="tab" aria-controls="daily-tab"
                                href="#daily-tab" aria-expanded="true">
                                <h6 class="text-uppercase">{{ __('content.daily') }}</h6>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="base-monthly-tab" data-toggle="tab" aria-controls="monthly-tab"
                                href="#monthly-tab" aria-expanded="false">
                                <h6 class="text-uppercase">{{ __('content.monthly') }}</h6>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="base-all-tab" data-toggle="tab" aria-controls="all-tab"
                                href="#all-tab" aria-expanded="false">
                                <h6 class="text-uppercase">{{ __('content.all') }}</h6>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content px-1 world-map-data">
                        <div role="tabpanel" class="tab-pane active" id="daily-tab" aria-expanded="true" aria-labelledby="base-daily-tab">
                            <div class="card-body h-100 px-0 text-center">
                                <div class="mb-2 mt-1">
                                    <h4 class="font-weight-bold">{{ __('content.clients_all_over_the_world') }}</h4>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <h5 class="mb-0 fs-6 data-counter text-dark-lighter total_demo_daily counter">&nbsp;</h5>
                                            <h4 class="x-small">{{ __('content.demo_accounts') }}</h4>
                                        </div>
                                        <div class="mb-0">
                                            <h5 class="mb-0 fs-6 data-counter text-dark-lighter total_individual_daily counter">&nbsp;</h5>
                                            <h4 class="x-small">{{ __('content.individual_accounts') }}</h4>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <h5 class="mb-0 fs-6 data-counter text-dark-lighter total_corporate_daily counter">&nbsp;</h5>
                                            <h4 class="x-small">{{ __('content.corporate_accounts') }}</h4>
                                        </div>
                                        <div class="mb-0">
                                            <h5 class="mb-0 fs-6 data-counter text-dark-lighter total_partner_daily counter">&nbsp;</h5>
                                            <h4 class="x-small">{{ __('content.agent_accounts') }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane" id="monthly-tab" aria-labelledby="base-monthly-tab">
                            <div class="card-body h-100 px-0 text-center">
                                <div class="mb-2 mt-1">
                                    <h4 class="font-weight-bold">{{ __('content.clients_all_over_the_world') }}</h4>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <h5 class="mb-0 fs-6 data-counter text-dark-lighter total_demo_monthly counter">&nbsp;</h5>
                                            <h4 class="x-small">{{ __('content.demo_accounts') }}</h4>
                                        </div>
                                        <div class="mb-0">
                                            <h5 class="mb-0 fs-6 data-counter text-dark-lighter total_individual_monthly counter">&nbsp;</h5>
                                            <h4 class="x-small">{{ __('content.individual_accounts') }}</h4>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <h5 class="mb-0 fs-6 data-counter text-dark-lighter total_corporate_monthly counter">&nbsp;</h5>
                                            <h4 class="x-small">{{ __('content.corporate_accounts') }}</h4>
                                        </div>
                                        <div class="mb-0">
                                            <h5 class="mb-0 fs-6 data-counter text-dark-lighter total_partner_monthly counter">&nbsp;</h5>
                                            <h4 class="x-small">{{ __('content.agent_accounts') }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane" id="all-tab" aria-labelledby="base-all-tab">
                            <div class="card-body h-100 px-0 text-center">
                                <div class="mb-2 mt-1">
                                    <h4 class="font-weight-bold">{{ __('content.clients_all_over_the_world') }}</h4>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <h5 class="mb-0 fs-6 data-counter text-dark-lighter total_demo_all counter">&nbsp;</h5>
                                            <h4 class="x-small">{{ __('content.demo_accounts') }}</h4>
                                        </div>
                                        <div class="mb-0">
                                            <h5 class="mb-0 fs-6 data-counter text-dark-lighter total_individual_all counter">&nbsp;</h5>
                                            <h4 class="x-small">{{ __('content.individual_accounts') }}</h4>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <h5 class="mb-0 fs-6 data-counter text-dark-lighter total_corporate_all counter">&nbsp;</h5>
                                            <h4 class="x-small">{{ __('content.corporate_accounts') }}</h4>
                                        </div>
                                        <div class="mb-0">
                                            <h5 class="mb-0 fs-6 data-counter text-dark-lighter total_partner_all counter">&nbsp;</h5>
                                            <h4 class="x-small">{{ __('content.agent_accounts') }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        loadMapData();
    });
</script>

@section('footer')
    <script defer src="{{ asset_local('templates/pub/js/jvectormap.js') }}"></script>
    <script defer src="{{ asset_local('templates/pub/js/jvectormap-world-mill.js') }}"></script>
@endsection
