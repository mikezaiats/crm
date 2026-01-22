@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_app_available_groups') }} @else {{__('content.edit_app_available_groups') }} @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="edit-mt-account" class="form-horizontal" action="{{ route('app-available-offers.update', $app_available_offer->id) }}" method="POST">

                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <input type="hidden" id="application_id" name="application_id" value="{{$app_available_offer->application_id}}">

                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('app_offer_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="app_offer_id">{{ __('content.app_offer') }}</label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} id="app_offer_id" name="app_offer_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.app_offer') }}" title="{{ __('content.app_offer') }}">
                                    <option value="">{{ __('content.app_offer') }}</option>
                                    @foreach($app_offers as $app_offer_item)
                                        <option value='{{$app_offer_item->id}}'
                                            @if(old('app_offer_id') == $app_offer_item->id || empty(old('app_offer_id')) && $selected_app_offer->id == $app_offer_item->id) selected @endif>
                                            {{ $selected_app_offer->application->mainUser->full_name }} - [ App Offer ID : {{$app_offer_item->id}}]
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('app_offer_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('app_offer_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if ($app_relation?->parentApplication?->referralLinksConfig?->type != 1)
                            <div class="form-group row {{ $errors->has('app_offer_scenario_group_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="app_offer_scenario_group_id">{{ __('content.offer_scenario_group') }}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="app_offer_scenario_group_id" name="app_offer_scenario_group_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.offer_scenario_group') }}" title="{{ __('content.offer_scenario_group') }}">
                                        <option value="">{{ __('content.app_offer') }}</option>
                                        @foreach($app_offer_scenario_groups as $group)
                                            <option value='{{$group->id}}' @if(old('app_offer_scenario_group_id') == $group->id || empty(old('app_offer_scenario_group_id')) && $app_available_offer->app_offer_scenario_group_id == $group->id) selected @endif>
                                                {{$group->offerScenarioGroup->name}}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('app_offer_scenario_group_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('app_offer_scenario_group_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (!$readonly)
                            <div class="form-actions">
                                <div class="row">
                                    <div class="offset-md-3 col-md-9">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
