@php
    $app_offer = $data['app_offer'];
    $categories_count = $data['categories_count'];
    $categories = $data['categories'];
    $ib_list = $data['ib_list'];
    $ib_offer_scenario_details_prepared = $data['ib_offer_scenario_details_prepared'];
    $attachment = $data['attachment'] ?? false;
@endphp

<style>
    body {
        margin: 0;
        font-family: "Open Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        font-size: 0.8rem;
        font-weight: 300;
        line-height: 1.30;
        color: #6b6f82;
        text-align: left;
    }

    .table th,
    .table td {
        padding: 1rem 0.5rem;
        font-size: 8px;
        vertical-align: middle;
        border-top: 0px;
        border-bottom: 0px;
        font-weight: 700;
    }

    .offer th {
        font-size: 12px !important;
    }

    .table th,
    .table td {
        padding: 0.75rem 2rem;
    }

    .text-capitalize {
        text-transform: capitalize !important;
    }

    th {
        white-space: nowrap;
    }

    th {
        text-align: inherit;
    }

    .table-responsive {
        display: block;
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .mt-5 {
        margin-top: 4rem !important;
    }

    .mb-5 {
        margin-bottom: 4rem !important;
    }

    .mt-4 {
        margin-top: 2.5rem !important;
    }

    .mt-3 {
        margin-top: 2rem !important;
    }

    .mt-2 {
        margin-top: 1.5rem !important;
    }

    .mb-2 {
        margin-bottom: 1.5rem !important;
    }

    .mt-1 {
        margin-top: 1rem !important;
    }

    .table tr+tr {
        border-top: 1px solid rgba(206, 212, 218, 0.5);
    }

    .bg-danger {
        background-color: #dc3545 !important;
    }

    .text-white {
        color: #ffffff !important;
    }

    .bg-dark {
        background-color: #34373a !important;
    }



    tbody {
        display: table-row-group;
        vertical-align: middle;
        border-color: inherit;
    }

    .table-dark.table-bordered,
    .table-responsive>.table-bordered {
        border: 1px solid #dee2e6;
    }

    .table-responsive>.table-bordered {
        border: 0;
    }

    a,
    .table,
    .main-menu.menu-light .navigation li a {
        color: #34373a;
    }

    .table-bordered {
        border: 1px solid #e3ebf3;
    }

    .text-center {
        text-align: center !important;
    }

    .mb-0,
    .my-0 {
        margin-bottom: 0 !important;
    }

    .table-bordered {
        border: 1px solid #e3ebf3;
    }

    .table {
        width: 100%;
        margin-bottom: 1rem;
        color: #6b6f82;
    }

    table {
        border-collapse: collapse;
    }

    *,
    *::before,
    *::after {
        box-sizing: border-box;
    }

    table {
        display: table;
        border-collapse: separate;
        box-sizing: border-box;
        text-indent: initial;
        border-spacing: 2px;
        border-color: grey;
    }

    tbody tr:nth-child(even) {
        background: #cccccc;
    }

    tbody tr:nth-child(odd) {
        background: #FFF;
    }
</style>

<body>
    <div class="form-group row mb-4">
        <div>
            <img src={{ asset_local('templates/pub/imgs/mini-dark-logo.png') }}>
        </div>
        <div class="mt-4 mb-2">
            <div style="margin-left: 5px">
                <b style="color:#545d64">{{ __('content.name') }}:</b>
                <span style="text-transform: capitalize">
                    {{ $app_offer->application->mainUser->first_name . ' ' . $app_offer->application->mainUser->last_name }}
                </span>
            </div>
            <div style="margin-left: 5px;margin-top:5px">
                <b style="color:#545d64">{{ __('content.platform') }}:</b>
                <span style="text-transform: capitalize">
                    {{ $app_offer->platformsNames() }}
                </span>
            </div>
        </div>
    </div>
    @foreach ($ib_list as $child_id => $parent)
        @foreach ($app_offer->appOfferScenarioGroups as $scenario_group)
            @php
                $global_entity_scenario = $scenario_group->offerScenarioGroup->globalScenario;
                $none_global_scenario   = $scenario_group->offerScenarioGroup->noneGlobalScenario;
                $ordered_scenarios      = $global_entity_scenario->merge($none_global_scenario);
                $global_entity_scenario = $scenario_group->offerScenarioGroup->globalScenario()->first();

                if (! $global_entity_scenario) {
                    continue;
                }

                $relation = $global_entity_scenario->calculation_model ==  $global_entity_scenario::BASED_SECURITY ? 'Security': 'Symbol' ;
                $user_name = $app_offer::getApplicationUserName($child_id);
            @endphp

            <div class="table-responsive mt-3">
                <table class="table table-offer mb-0 text-center offer mt-2">
                    <thead>
                    <tr class="bg-dark text-white">
                        <th class="text-center text-white" colspan="{{ 4 * (count($scenario_group->offerScenarioGroup->offerScenarios) * $categories_count) }}">
                            {{ $scenario_group->offerScenarioGroup->name }} ({{$user_name}})
                        </th>
                    </tr>

                    <tr class="bg-dark text-white">
                        <th rowspan="2" class="text-center text-white th-custom th-custom-ib-offer border-right" style="vertical-align: middle;">{{$relation}}</th>
                        <th rowspan="2" colspan="2" class="text-center text-white th-custom th-custom-ib-offer border-right" style="vertical-align: middle;">Max Commission</th>
                        @foreach ($ordered_scenarios as $scenario)
                            <th rowspan="2" class="text-center text-white border-right" colspan="{{$categories_count}}">{{ $scenario->name }}</th>
                        @endforeach
                    </tr>

                    <tr class="bg-dark text-white">
                        @foreach ($ordered_scenarios as $scenario)
                            @if($categories)
                                @foreach ($categories as $category)
                                    <th class="text-white border-right" style="font-size: 10px !important;">{{$category->name}}</th>
                                @endforeach
                            @endif
                        @endforeach
                    </tr>
                    </thead>
                    @foreach ($global_entity_scenario->details as $global_detail)
                        @php
                            $scenarios        = $ordered_scenarios;
                            $net_markup       = $global_detail->markup - $global_detail->lp ;
                            $value_type       = $global_detail->values_type == $global_detail::values_type_percentage ? '%' : $global_detail->OfferScenario->currency->code;
                            $max_commission   = $global_detail->max_commission;
                            $app_id           = $child_id;
                        @endphp
                        <tr>
                            <td>{{$global_detail->$relation->name }} </td>
                            <td colspan="2"> {{$max_commission}} {{$value_type}}</td>
                            @foreach($scenarios as $scenario)
                                @if($categories)
                                    @foreach($categories as $category)
                                        @php
                                            $scenario_details_id = $scenario->mtGroup->affiliateWebsite->iso == 'global' ? $global_detail->id : $scenario->getDetailsId($global_detail);

                                            if($scenario_details_id)
                                                $commission_field = "offer_scenario.$scenario->id.$scenario_details_id.$app_id.$category->id.max_ib_commission";
                                            else
                                                $commission_field = null;
                                            $class = 'item_'. $global_detail->$relation->id.'_category_'.$category->id;
                                        @endphp
                                        <td>
                                            @if($commission_field)
                                               $ib_offer_scenario_details_prepared[$commission_field] ?? null) }}">
                                                @error($commission_field)
                                                <span class="help-block">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            @else
                                                <i class="text-danger la la-close"></i>
                                            @endif
                                        </td>
                                    @endforeach
                                @else
                                    @php
                                        $scenario_details_id = $scenario->mtGroup->affiliateWebsite->iso == 'global' ? $global_detail->id : $scenario->getDetailsId($global_detail);
                                        $commission_field    = "offer_scenario.$scenario->id.$scenario_details_id.$app_id.max_ib_commission";
                                        $class = 'item_'. $global_detail->$relation->id;
                                    @endphp
                                    <td>
                                        {{$ib_offer_scenario_details_prepared[$commission_field]}}
                                    </td>
                                @endif
                            @endforeach
                        </tr>
                        @endforeach
                        </thead>
                </table>
            </div>
        @endforeach
    @endforeach
    @if($app_offer->terms())
        <div class="form-group">
            <div class="col-md-9">
                <div class="h6 font-weight-bold">{{ __('content.terms_and_conditions') }} : </div>
                <div class="text-decoration-underline-dotted">
                    {!! $app_offer->terms() !!}
                </div>
            </div>
        </div>
    @endif
</body>
