@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@if ($readonly) {{ __('content.show_contact') }} @else {{ __('content.update_contact') }} @endif</h4>
            @if(!$unique_email)
                <p class="badge badge-success"> {{ __('content.application_exists')}}</p>
            @endif
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="edit-contacts" class="form-horizontal" action="{{ route('contacts.update', $contact->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}

                        <div class="form-group row {{ $errors->has('company_name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="company_name">{{__('content.company_name')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="company_name" name="company_name" value="{{old('company_name')??$contact->company_name}}" class="form-control"/>
                                @if ($errors->has('company_name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('company_name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('website_url') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="website_url">{{__('content.website_url')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="website_url" name="website_url" value="{{old('website_url')??$contact->website_url}}" class="form-control"/>
                                @if ($errors->has('website_url'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('website_url') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('email') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="email">{{__('content.email')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="email" name="email" value="{{old('email')??$contact->email}}" class="form-control"/>
                                @if ($errors->has('email'))
                                    <span class="help-block">
                                        {{ $errors->first('email') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('phone') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="phone">{{__('content.phone_number')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="phone" name="phone" value="{{old('phone')??$contact->phone}}" class="form-control"/>
                                @if ($errors->has('phone'))
                                    <span class="help-block">
                                        {{ $errors->first('phone') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('country') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="country">{{__('content.country')}}</label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} id="country" name="country" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.country')}}" title="{{__('content.country')}}">
                                    <option value=''>{{ __('content.country') }}</option>
                                    <option value='-'>{{ __('content.remove_selection') }}</option>
                                    @foreach($countries as $coun)
                                        <option value="{{$coun->name}}" @if(old('country') == $coun->name || empty(old('country')) && strtolower($contact->country) == strtolower($coun->name))
                                            selected @endif>{{$coun->name}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('country'))
                                    <span class="help-block">
                                        {{ $errors->first('country') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('city') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="city">{{__('content.city')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="city" name="city" value="{{old('city')??$contact->city}}" class="form-control"/>
                                @if ($errors->has('city'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('city') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('address') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="address">{{__('content.address')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="address" name="address" value="{{old('address')??$contact->address}}" class="form-control"/>
                                @if ($errors->has('address'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('address') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('capital') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="capital">{{__('content.capital')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="capital" name="capital" value="{{old('capital')??$contact->capital}}" class="form-control"/>
                                @if ($errors->has('capital'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('capital') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('license_type_legal_status') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="license_type_legal_status">{{__('content.license_type_legal_status')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="license_type_legal_status" name="license_type_legal_status" value="{{old('license_type_legal_status')??$contact->license_type_legal_status}}" class="form-control"/>
                                @if ($errors->has('license_type_legal_status'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('license_type_legal_status') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('company_size') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="company_size">{{__('content.company_size')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="company_size" name="company_size" value="{{old('company_size')??$contact->company_size}}" class="form-control"/>
                                @if ($errors->has('company_size'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('company_size') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('gm_info') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="gm_info">{{__('content.gm_info')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="gm_info" name="gm_info" value="{{old('gm_info')??$contact->gm_info}}" class="form-control"/>
                                @if ($errors->has('gm_info'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('gm_info') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('ceo_info') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="ceo_info">{{__('content.ceo_info')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="ceo_info" name="ceo_info" value="{{old('ceo_info')??$contact->ceo_info}}" class="form-control"/>
                                @if ($errors->has('ceo_info'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('ceo_info') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('sales_manager_info') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="sales_manager_info">{{__('content.sales_manager_info')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="sales_manager_info" name="sales_manager_info" value="{{old('sales_manager_info')??$contact->sales_manager_info}}" class="form-control"/>
                                @if ($errors->has('sales_manager_info'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('sales_manager_info') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('sales_executive_info') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="sales_executive_info">{{__('content.sales_executive_info')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="sales_executive_info" name="sales_executive_info" value="{{old('sales_executive_info')??$contact->sales_executive_info}}" class="form-control"/>
                                @if ($errors->has('sales_executive_info'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('sales_executive_info') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('comment') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="comment">{{__('content.comment')}}</label>
                            <div class="col-md-9">
                                <textarea {{ $readonly ?? '' }} id="comment" rows="10" name="comment" class="wysiwyg form-control">{{ old('comment')??$contact->comment}}</textarea>
                                @if ($errors->has('comment'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('comment') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if(auth()->user()?->can('view-assign-contact') || $logged_in_user_id == $contact->assigned_user_id)
                            <div class="form-group row {{ $errors->has('rate') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="rate">{{__('content.rate_contact')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="range" class="custom-range" id="rate" name="rate" min="0" max="100" value="{{old('rate')??$contact->rate}}">
                                    @if ($errors->has('rate'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('rate') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="status">{{__('content.status')}}</label>
                            <div class="col-md-9">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input {{ $readonly ?? '' }} id="status_1" class="custom-control-input" type="radio" name="status" value="1" {{ $contact->status == '1' ? "checked" : "" }}>
                                    <label class="custom-control-label" for="status_1"> {{__('content.contacted')}}</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input {{ $readonly ?? '' }} id="status_0" class="custom-control-input" type="radio" name="status" value="0" {{ $contact->status == '0' ? "checked" : "" }}>
                                    <label class="custom-control-label" for="status_0"> {{__('content.not_contacted')}}</label>
                                </div>
                                @if ($errors->has('status'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('status') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if(!$readonly )
                            <div class="form-actions">
                                <div class="form-group">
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
