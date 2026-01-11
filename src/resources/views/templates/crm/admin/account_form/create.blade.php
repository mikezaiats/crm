@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_account_forms')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('account-forms.store') }}" method="POST" enctype='multipart/form-data'>
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input type="text" name="name" value="{{ old('name')}}" class="form-control">
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('file') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="file">{{__('content.file')}}</label>
                            <div class="col-md-9">
                                <div class="custom-file">
                                    <input type="file" id="path" name="file" value="{{ old('file')}}" class="custom-file-input">
                                    <label class="custom-file-label" for="path">{{ __('content.choose_file') }}</label>
                                </div>
                                @if ($errors->has('file'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('file') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('account_form_category_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="account_form_category_id">{{__('content.account_form_category')}}</label>
                            <div class="col-md-9">
                                <select name="account_form_category_id"
                                class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.account_manager') }}" title="{{ __('content.account_manager') }}">
                                    <option value="">{{ __('content.account_manager') }}</option>
                                    @foreach($accountFormCategory as $accountCategory)
                                    <option value="{{$accountCategory->id}}" @if(old('account_form_category_id')==$accountCategory->id) selected
                                        @endif>{{$accountCategory->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                            <div class="col-md-9">
                                @foreach($all_websites as $website)
                                    <div class="custom-control custom-checkbox">
                                        <input name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}">
                                        <label class="custom-control-label" for="websites_{{$website->id}}">{{$website->site_name}}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('websites'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('websites') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('visibility') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">{{__('content.show_in_account_forms') }} </label>
                            <div class="col-md-9">
                                @foreach ($visibility as  $vkey => $vvalue)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input name="visibility" value="{{$vkey}}" type="radio" class="custom-control-input"
                                        id="visibility_{{ $vkey }}" @if (old('visibility') ==  $vkey) checked @endif>
                                        <label class="custom-control-label" for="visibility_{{ $vkey }}">{{ $vvalue }}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('visibility'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('visibility') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row authorized_regions {{ $errors->has('countries') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">{{__('content.enable_in')}}</label>
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="custom-control custom-checkbox custom-control-inline">
                                            <input type="checkbox" class="custom-control-input" id="all_countries" name="countries[]" value="all"
                                                @if(old('countries') && in_array('all', old('countries'))) checked @endif>
                                            <label class="custom-control-label" for="all_countries">{{ __('content.all_countries') }}</label>
                                        </div>
                                        <div class="custom-control custom-checkbox custom-control-inline">
                                            <input type="checkbox" class="custom-control-input check_all" id="select_all_country">
                                            <label class="custom-control-label" for="select_all_country">{{ __('content.select_all') }}</label>
                                        </div>
                                    </div>
                                    @foreach($all_countries as $region=>$countries)
                                        <div class="col-md-4 col-sm-6 col-xs-12 mt-2 mb-2 all_countries_checkboxes">
                                            <h5 class="text-uppercase"><strong>{{$region}}</strong></h5>
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input check_regions" region="{{$region}}" id="select_{{str_replace(' ', '_', $region)}}">
                                                <label class="custom-control-label" for="select_{{str_replace(' ', '_', $region)}}">{{__('content.select_all')}}</label>
                                            </div>
                                            @foreach($countries as $country)
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input all" id="country_ids_{{$country->id}}" name="countries[]"
                                                    value="{{$country->id}}" region="{{$country->region}}">
                                                    <label class="custom-control-label" for="country_ids_{{$country->id}}">{{ $country->name }}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                                @if ($errors->has('countries'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('countries') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
