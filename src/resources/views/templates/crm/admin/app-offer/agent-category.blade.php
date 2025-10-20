@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.edit') }}</h4>
            <div class="heading-elements"></div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form action="{{ route('app-offers.store-agent-category') }}" method="POST" id="ib-offer-details" class="form-horizontal">

                    {{ csrf_field() }}

                    <input type="text" hidden name="app_offer_id" value="{{ $app_offer->id }}">

                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                        <select name="agent_category_id" id="agent_category_id" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.agent_category') }}"
                                title="{{ __('content.agent_category') }}">
                            <option value="">{{ __('content.agent_category') }}</option>
                            @foreach ($agent_categories as $agent_category)
                                <option value="{{ $agent_category->id }}"
                                    @if ($app_offer->agent_category_id == $agent_category->id) selected @endif>{{ $agent_category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-actions">
                        <div class="row card-body">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
