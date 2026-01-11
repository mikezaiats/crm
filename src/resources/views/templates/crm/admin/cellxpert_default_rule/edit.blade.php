@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title"> {{__('content.edit_cellxpert_rule') }} </h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="edit-cellxpert-rule" class="form-horizontal" action="{{ route('cellxpert-default-rules.update', $cellxpertRule->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('country_ids') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.countries') }}  </label>
                            <div class="col-md-9">
                                <select name="country_ids[]" id="country_ids" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.countries')}}" title="{{__('content.countries')}}" multiple data-actions-box="true">
                                    @foreach ($countries as $country_key => $country_name)
                                        <option value="{{$country_key}}"
                                            @if ($cellxpertRule->country_ids && is_array($cellxpertRule->country_ids) && in_array($country_key, $cellxpertRule->country_ids)) selected @endif
                                            >{{$country_name}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('country_ids'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('country_ids') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('app_type_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="app_type_id">{{ __('content.account_type') }}</label>
                            <div class="col-md-9">
                                <select id="app_type_id" name="app_type_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.account_type') }}"
                                title="{{ __('content.account_type') }}">
                                    @foreach($app_types as $type_id => $type_name)
                                        <option value="{{ $type_id }}"  @if ($cellxpertRule->app_type_id && $type_id == $cellxpertRule->app_type_id) selected @endif>{{ $type_name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('app_type_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('app_type_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="affiliate_id" class="col-sm-3 label-control">{{ __('content.cellxpert_affiliate_id') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="affiliate_id" class="form-control"
                                    placeholder="{{ __('content.cellxpert_affiliate_id') }}" value="{{ $cellxpertRule->affiliate_id }}" />
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
