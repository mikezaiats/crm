@extends('templates.crm.client-layout')
@section('content')

    @cannot('access-agent-offer')
        <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible" role="alert">
            <span class="alert-icon"><i class="la la-bell"></i></span>
            <p>{!! __('content.complete_profile_ib_offers', ['LINK' => route('verification')]) !!}</p>
        </div>
    @endif

    <div class="card">
        <div class="card-content">
            <div class="card-body">
                <div class="card-content">
                    <div class="card-body">
                        @foreach ($ib_list as $child_id => $parent)
                            @if(auth()->user()?->application->id  == $child_id)
                                @foreach ($app_offer->appOfferScenarioGroups as $scenario_group)
                                    @php
                                        $global_entity_scenario = $scenario_group->offerScenarioGroup->globalScenario;
                                        $none_global_scenario   = $scenario_group->offerScenarioGroup->noneGlobalScenario;
                                        $ordered_scenarios      = $global_entity_scenario->merge($none_global_scenario);
                                        $global_entity_scenario = $scenario_group->offerScenarioGroup->globalScenario()->first();
                                        $relation               = $global_entity_scenario->calculation_model ==  $global_entity_scenario::BASED_SECURITY ? 'Security': 'Symbol' ;
                                        $user_name = $app_offer::getApplicationUserName($child_id);
                                    @endphp

                                    <div class="table-responsive mt-3">
                                        <table class="table table-offer mb-0 text-center offer mt-2">
                                            <thead>
                                            <tr class="bg-dark text-white">
                                                <th class="text-white" colspan="{{ 4 * (count($scenario_group->offerScenarioGroup->offerScenarios) * $categories_count) }}">
                                                    {{ $scenario_group->offerScenarioGroup->name }}
                                                </th>
                                            </tr>

                                            <tr class="bg-dark text-white">
                                                <th rowspan="2" class="text-white th-custom th-custom-ib-offer border-right" style="vertical-align: middle;">{{$relation}}</th>
{{--                                                <th rowspan="2" colspan="2" class="text-white th-custom th-custom-ib-offer border-right" style="vertical-align: middle;">Net Markup</th>--}}
                                                <th rowspan="2" colspan="2" class="text-white th-custom th-custom-ib-offer border-right" style="vertical-align: middle;">Max Commission</th>
                                                @foreach ($ordered_scenarios as $scenario)
                                                    <th class="text-white border-right" colspan="{{$categories_count}}">{{ $scenario->name }}</th>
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
{{--                                                    <td colspan="2"> {{$net_markup}} {{$value_type}} </td>--}}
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
                                                                               class="ib-offers-input offer scenario_{{$scenario->id}} {{$class}}" disabled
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
                                                                       class="ib-offers-input offer scenario_{{$scenario->id}} {{$class}}" disabled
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
                                @endforeach
                            @endif
                        @endforeach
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

                    @can('access-agent-offer')
                        @if(!in_array($app_offer->status ,[\App\Models\AppOffer::STATUS_APPROVED , \App\Models\AppOffer::STATUS_NOT_APPROVED]))
                            <div class="row {{$disable_actions}}" >
                                <div class="col-12">
                                    <div class="card-body py-0 mb-1 float-end text-right">
                                        <button type="submit"
                                                data-url="{{ route('offer-reject', $app_offer->id) }}"
                                                data-method="POST"
                                                class="confirmation_dialog_reject_offer btn btn-sm btn-outline-danger btn-loading"
                                                style="margin-inline-end: 5px"><i class="las la-times"></i> {{__('content.reject')}}
                                        </button>

                                        <button type="submit"
                                                data-url="{{ route('offer-approve', $app_offer->id) }}"
                                                data-method="POST"
                                                class="confirmation_dialog btn btn-sm btn-success btn-loading"><i class="las la-check"></i> {{__('content.approve')}}
                                        </button>

                                    </div>
                                </div>
                            </div>
                        @endif
                    @endcan
                </div>
            </div>
        </div>
    </div>
@endsection

<div class="modal fade" id="confirmation-modal-reject-offer" tabindex="-1" role="dialog" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmModalLabel">{{ __('content.confirm') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-1">{{__('content.offer_rejection_reason')}}</p>
                <textarea rows="5" type="text" name="comment" id="comment" class="form-control" placeholder="{{ __('content.write_comment') }}">{{ (old('comment')) }}</textarea>
                <span class="help-block"><strong id="comment-validation"></strong></span>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal" aria-label="Close" id="btn-no">{{__('cancel')}}</button>
                <button type="button" class="btn btn-success" id="btn-yes">{{__('submit')}}</button>
            </div>
        </div>
    </div>
</div>

