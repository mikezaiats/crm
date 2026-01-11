@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">
                            @isset($readonly)
                                {{ __('content.show_country_entity_risk_level') }}
                            @else
                                {{ __('content.edit_country_entity_risk_levels') }}
                            @endisset
                        </h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('country-entity-risk-levels.update', $data->id) }}"
                                method="POST">
                                {{ csrf_field() }}
                                {{ method_field('PUT') }}

                                <div class="form-group row {{ $errors->has('affiliate_website_id') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control"
                                        for="affiliate_website_id">{{ __('content.affiliate_website') }}</label>
                                    <div class="col-md-9">
                                        <select name="affiliate_website_id" class="form-control selectpicker"
                                            data-live-search="true"
                                            data-live-search-placeholder="{{ __('content.affiliate_website_id') }}"
                                            title="{{ __('content.affiliate_website') }}" disabled="disabled">
                                            @foreach ($websites as $key => $affiliate_website)
                                                <option @if (old('affiliate_website_id') == $key || $data->affiliate_website_id == $key) selected @endif
                                                    value="{{ $key }}"> {{ $affiliate_website }}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('affiliate_website_id'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('affiliate_website_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('country_id') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="country_id">{{ __('content.country') }}</label>
                                    <div class="col-md-9">
                                        <select name="country_id" class="form-control selectpicker" data-live-search="true"
                                            data-live-search-placeholder="{{ __('content.country_id') }}"
                                            title="{{ __('content.country') }}" disabled="disabled">
                                            @foreach ($countries as $key => $country)
                                                <option @if (old('country_id') == $key || $data->country_id == $key) selected @endif
                                                    value="{{ $key }}"> {{ $country }}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('country_id'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('country_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('risk_level') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="risk_level">{{ __('content.risk_level') }}</label>
                                    <div class="col-md-9">
                                        <select name="risk_level" class="form-control selectpicker" data-live-search="true"
                                            data-live-search-placeholder="{{ __('content.risk_level') }}"
                                            title="{{ __('content.risk_level') }}">
                                            @foreach ($levels as $key => $risk_level)
                                                <option @if (old('risk_level') == $key || $data->risk_level == $key) selected @endif
                                                    value="{{ $key }}"> {{ __('content.' . $risk_level) }}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('risk_level'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('risk_level') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                @if (!$readonly)
                                    <div class="form-actions">
                                        <div class="row">
                                            <div class="offset-md-3 col-md-9">
                                                <button type="submit"
                                                    class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
