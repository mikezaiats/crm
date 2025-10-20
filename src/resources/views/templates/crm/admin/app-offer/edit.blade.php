@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">
                {{ __('content.offer') }}
                @if ($disabled)
                    <span class="small">({{ __('content.view_only') }})</span>
                @endif
            </h4>
            <div class="heading-elements"></div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form action="{{ route('app-offers.store') }}" method="POST" id="ib-offer-details" class="form-horizontal">
                    {{ csrf_field() }}

                    <input type="text" name="app_offer_id" hidden value="{{ $app_offer->id }}">
                    <input type="text" name="application_id" hidden value="{{ $app_offer->application_id }}">

                    <div class="card-content">
                        <div class="card-body">
                            <div class="form-group row">
                                <div class="col-md-3">
                                    <span class="h6 font-weight-bold">{{ __('content.offer_display_name') }} : </span>
                                    <span class="text-decoration-underline-dotted">
                                        {{ $app_offer->display_name }}
                                    </span>
                                </div>
                                <div class="col-md-3">
                                    <span class="h6 font-weight-bold">{{ __('content.user_name') }} : </span>
                                    <span class="text-decoration-underline-dotted">
                                        {{ $app_offer->application->mainUser->first_name . ' ' . $app_offer->application->mainUser->last_name }}
                                        @if($app_offer->agentCategory)
                                            <span class="font-italic small">
                                                ({{ $app_offer->agentCategory->name }})
                                            </span>
                                        @endif
                                    </span>
                                </div>
                                <div class="col-md-3">
                                    <span class="h6 font-weight-bold">{{ __('content.status') }} : </span>
                                    <span class="text-capitalize text-decoration-underline-dotted">
                                      {{ $app_offers_statuses[$app_offer->status] ?? '-' }}
                                    </span>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-md-3">
                                    <span class="h6 font-weight-bold">{{ __('content.account_manager') }} : </span>
                                    <span class="text-capitalize text-decoration-underline-dotted">
                                        {{ $app_offer->application->getAccountManager()?->mainUser?->full_name ?? '-' }}
                                    </span>
                                </div>
                                <div class="col-md-3">
                                    <span class="h6 font-weight-bold">{{ __('content.created_by') }} : </span>
                                    <span class="text-capitalize text-decoration-underline-dotted">
                                        {{ $app_offer->createdBy?->getUserHolderName() ?? '-'}}
                                    </span>
                                </div>
                                <div class="col-md-3">
                                    <span class="h6 font-weight-bold">{{ __('content.trading_platform') }} : </span>
                                    <span class="text-capitalize text-decoration-underline-dotted">
                                        {{ $app_offer->platformsNames() }}
                                    </span>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-md-3">
                                    <span class="h6 font-weight-bold">{{ __('content.created_at') }} : </span>
                                    <span class="text-decoration-underline-dotted">
                                        {{ $app_offer->created_at }}
                                    </span>
                                </div>

                                @can('change-deduct-scalping-app_offer')
                                    <div class ="col-md-3">
                                        <span class="h6 font-weight-bold">{{ __('content.deduct_scalping') }} : </span>
                                        <span class="text-capitalize text-decoration-underline-dotted">
                                            {{ $app_offer->deduct_scalping ? __('content.yes') : __('content.no') }}
                                        </span>
                                    </div>
                                @endcan
                            </div>

                            @foreach ($ib_list as $child_id => $parent)
                                @foreach ($app_offer->appOfferScenarioGroups as $scenario_group)
                                    @php $global_entity_scenario = $scenario_group->offerScenarioGroup->globalScenario; @endphp
                                    @if(count($global_entity_scenario))
                                        @php
                                             $none_global_scenario   = $scenario_group->offerScenarioGroup->noneGlobalScenario;
                                             $ordered_scenarios      = $global_entity_scenario->merge($none_global_scenario);
                                             $global_entity_scenario = $scenario_group->offerScenarioGroup->globalScenario()->with([
                                                'details.OfferScenario.currency',
                                                'details.Security'
                                             ])->first();
                                             $relation               = $global_entity_scenario->calculation_model ==  $global_entity_scenario::BASED_SECURITY ? 'Security': 'Symbol' ;
                                             $user_name = $app_offer::getApplicationUserName($child_id);
                                        @endphp
                                        <div class="table-responsive mb-3">
                                            <table class="table table-hover table-bordered table-offer mb-0 text-center offer mt-2">
                                                <thead>
                                                    <tr class="bg-dark text-white">
                                                        <th class="text-white" colspan="{{ 4 * (count($scenario_group->offerScenarioGroup->offerScenarios) * $categories_count) }}">
                                                            {{ $scenario_group->offerScenarioGroup->name }} ({{$user_name}})
                                                        </th>
                                                    </tr>

                                                    <tr class="bg-dark text-white">
                                                        <th rowspan="2" class="text-white th-custom th-custom-ib-offer border-right" style="vertical-align: middle;">{{$relation}}</th>
                                                        <th rowspan="2" colspan="2" class="text-white th-custom th-custom-ib-offer border-right" style="vertical-align: middle;">Max Commission</th>
                                                        @foreach ($ordered_scenarios as $scenario)
                                                            <th class="text-white border-right" colspan="{{$categories_count}}">{{ $scenario->name }}
                                                                @if($ordered_scenarios->count() > 1)
                                                                    <a class="apply-to-others font-size-xsmall font-weight-bold " data-scenario-id = {{$scenario->id}}>
                                                                        <i class="la la-copy" data-title="tooltip" data-html="true" data-placement="top" data-original-title="{!! __("content.apply_to_all_btn") !!}"></i>
                                                                    </a>
                                                                @endif
                                                            </th>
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
                                                                            <input type="text"
                                                                                   class="ib-offers-input offer scenario_{{$scenario->id}} {{$class}}" {{ $disabled }}
                                                                                   name="offer_scenario[{{ $scenario->id }}][{{ $scenario_details_id }}][{{ $app_id }}][{{ $category->id }}][max_ib_commission]"
                                                                                   value="{{ old($commission_field) ?? ($ib_offer_scenario_details_prepared[$commission_field] ?? null) }}">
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
                                                                    <input type="text"
                                                                           class="ib-offers-input offer scenario_{{$scenario->id}} {{$class}}" {{ $disabled }}
                                                                           name="offer_scenario[{{ $scenario->id }}][{{ $scenario_details_id }}][{{ $app_id }}][max_ib_commission]"
                                                                           value="{{ old($commission_field) ?? ($ib_offer_scenario_details_prepared[$commission_field] ?? null) }}">
                                                                    @error($commission_field)
                                                                    <span class="help-block">
                                                                                <strong>{{ $message }}</strong>
                                                                            </span>
                                                                    @enderror
                                                                </td>
                                                            @endif
                                                        @endforeach
                                                    </tr>
                                                    @endforeach
                                                    </thead>
                                            </table>
                                        </div>
                                    @endif
                                @endforeach
                            @endforeach
                        </div>
                    </div>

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

                    @if($app_offer->commission_model == $app_offer::MODEL_FIXED_PERCENT)
                        @can('clone-app_offer')
                            <div class="row">
                                <div class="col-12">
                                    <div class="card-body py-0 mb-1 float-end text-right">
                                        <button type="submit"
                                                data-method="POST"
                                                class="clone_offer btn btn-outline-warning btn-loading">
                                            <i class="las la-copy"></i> {{__('content.clone_offer')}}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif

                    @if(!$disabled)
                        <div class="form-actions">
                            <div class="row card-body">
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.app_offer_log') }}</h4>
        </div>
        <div class="card-content collapse show">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.currency') }}</th>
                                <th>{{ __('content.trading_platform') }}</th>
                                <th>{{ __('content.comment') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($app_offer->appOfferLog) > 0)
                                @php $counter = 1;@endphp
                                @foreach ($app_offer->appOfferLog as $log)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $log->currency->code ?? '-' }}</td>
                                        <td class="text-uppercase">{{ $log->platforms() ?? '-' }}</td>
                                        <td>{{ $log->comment ?? '-' }}</td>
                                        <td>
                                            <div class="status badge
                                                @if($log->status == $app_offer::STATUS_APPROVED)
                                                    badge-outline-success
                                                @elseif($log->status == $app_offer::STATUS_PENDING)
                                                    badge-outline-warning
                                                @elseif($log->status == $app_offer::STATUS_NOT_APPROVED)
                                                    badge-outline-danger
                                                @elseif($log->status == $app_offer::STATUS_DEACTIVATED)
                                                    badge-info
                                                @else
                                                    badge-outline-secondary
                                                @endif">
                                                {{ $app_offers_statuses[$log->status] ?? '-' }}
                                            </div>
                                        </td>
                                        <td>{{ $log->created_at }}</td>

                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="9">{{ __('content.there_are_no_transactions') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            $(".apply-to-others").on('click',function () {
                var base_url = $('meta[name=base-url]').attr("content");
                var scenario_id = $(this).data('scenario-id');
                var app_offer_id = {{$app_offer->id}};
                $.ajax({
                    type: "get",
                    data: {
                        scenario_id: scenario_id,
                        app_offer_id: app_offer_id,
                    },
                    dataType: 'json',
                    url: base_url + '/api/get-scenario-details',
                    success: function (data) {
                        $(data.data).each(function(key, scenario) {
                            if(data.categories){
                                $(data.categories).each(function (id, category) {
                                    if (scenario.symbol_id){
                                        item = scenario.symbol_id;
                                    } else {
                                        item = scenario.security_id;
                                    }
                                    let field_value = ".item_" + item + "_category_" + category.id;
                                    let scenario_input = ".scenario_"+scenario_id+"";
                                    field_value = $(field_value + scenario_input).val();
                                    let class_name = ".item_" + item + "_category_" + category.id;
                                    $(class_name).val(field_value);
                                });

                            }else{
                                if (scenario.symbol_id){
                                    item = scenario.symbol_id;
                                } else {
                                    item = scenario.security_id;
                                }
                                let field_value = ".item_" + item;
                                let scenario_input = ".scenario_"+scenario_id+"";
                                field_value = $(field_value + scenario_input).val();
                                let class_name = ".item_" + item;
                                $(class_name).val(field_value);

                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection

<div class="modal fade" id="clone-offer" tabindex="-1" role="dialog" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-lg modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmModalLabel">{{ __('content.clone_offer') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body m-25">
                <p class="mb-2">{{__('content.offer_clone_desc')}}</p>
                <div class="form-group row align-items-center">
                    <label class="col-md-2 label-control" for="application_id">{{ __('content.user_name') }}</label>
                    <div class="col-md-9">
                        <input name="status" type="hidden">
                        <div id="for-picker">
                            <input hidden name="app_offer_id" id="app_offer_id" value="{{$app_offer->id}}">
                            <select id="application_id" name="application_id" style="width:auto;"
                                class="form-control ajax-selectpicker" data-container="#for-picker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.user_name') }}"
                                title="{{ __('content.user_name') }}">

                                @if(Session::get('users'))
                                    <option value="{{Session::get('users')->id}}" selected>
                                        {{ Session::get('users')->first_name . ' ' . Session::get('users')->last_name }}
                                    </option>
                                @endif
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal" aria-label="Close" id="btn-no">{{__('cancel')}}</button>
                <button type="button" class="btn btn-success" id="btn-yes">{{__('submit')}}</button>
            </div>
        </div>
    </div>
</div>
