@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset($readonly) {{__('content.details_companies_form') }} @else {{__('content.update_companies_form') }}  @endisset</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('companies.update', $company->id) }}" method="POST">
                                {{ csrf_field() }}
                                {{ method_field('PUT') }}
                                <input type="hidden" name="referrer" value="{{$referrer}}"/>

                                <div class="form-body">
                                    <div class="form-group row {{ $errors->has('application_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="application_id">{{__('content.user_name')}}</label>
                                        <div class="col-md-9">
                                            <select {{ $readonly ?? '' }} id="application_id" name="application_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.user_name')}}" title="{{__('content.user_name')}}">
                                                <option value="">{{ __('content.user_name') }}</option>
                                                @foreach($applications as $app)
                                                    <option value="{{$app->id}}" @if(old('application_id')==$app->id || empty(old('application_id')) && $company->application_id==$app->id) selected @endif>
                                                        @foreach($app->user as $user)
                                                            {{ $loop->first ? '' : ', ' }}
                                                            {{ $user->first_name }} {{ $user->last_name ?? '' }}
                                                        @endforeach
                                                    </option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('application_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('application_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('company_name') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="name">{{ __('content.company_name') }}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="text" id="company_name" name="company_name" value="{{ (old('company_name')) ?: $company->company_name }}" class="form-control">
                                            @if ($errors->has('company_name'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('company_name') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('company_type') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="name">{{ __('content.company_type') }}</label>
                                       <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="text" id="company_type" name="company_type" value="{{ (old('company_type')) ?: $company->company_type }}" class="form-control">
                                            @if ($errors->has('company_type'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('company_type') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('company_number') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="company_number">{{ __('content.company_number') }} </label>

                                       <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="text" id="company_number" name="company_number" value="{{ (old('company_number')) ?: $company->company_number }}" class="form-control">
                                            @if ($errors->has('company_number'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('company_number') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('lei_number') ? ' has-error' : '' }}">
                                        <label for="lei_number" class="col-sm-3 label-control">{{ __('content.companys_lei_no') }}
                                            <i class="la la-question-circle text-info" data-title="tooltip"  data-placement="top" title="{{__('content.companys_lei_no_tooltip')}}"></i>
                                        </label>
                                        <div class="col-md-9">
                                            <input type="text" name="lei_number" class="form-control"  placeholder="{{ __('content.companys_lei_no_ex') }}" value="{{ (old('company_number')) ?: $company->lei_number }}"/>
                                            @if ($errors->has('lei_number'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('lei_number') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('country_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="country_id">{{ __('content.country') }}</label>
                                        <div class="col-md-9">
                                            <select {{ $readonly ?? '' }} id="country_id" name="country_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}" title="{{ __('content.country') }}">
                                                <option value="">{{ __('content.country') }}</option>
                                                @foreach($countries as $coun)
                                                    <option value="{{$coun->id}}" @if($company->country_id==$coun->id) selected @endif> {{$coun->name}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('country_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('country_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('registered_address') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="registered_address">{{ __('content.registered_address') }}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="text" id="registered_address" name="registered_address" value="{{ (old('registered_address')) ?: $company->registered_address }}" class="form-control">
                                            @if ($errors->has('registered_address'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('registered_address') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>



                                    <div class="form-group row {{ $errors->has('business_phone') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="business_phone">{{ __('content.business_phone') }}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="text" id="business_phone" name="business_phone" value="{{ old('business_phone')?: $company->business_phone }}" class="form-control">
                                            @if ($errors->has('business_phone'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('business_phone') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                </div>
                                @if (!$readonly)
                                    <div class="form-actions">
                                        <div class="row">
                                            <div class="offset-md-3 col-md-9">
                                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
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
