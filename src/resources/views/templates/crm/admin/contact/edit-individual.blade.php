@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header d-flex justify-content-between">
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

                        <div class="form-group row {{ $errors->has('first_name')  ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="first_name">{{ __('content.first_name') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input {{ $readonly ?? '' }} type="text" id="first_name" name="first_name" placeholder="First name" value="{{old('first_name')??$contact->first_name}}" class="form-control" />
                                </div>
                                @if ($errors->has('first_name') || $errors->has('first_name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('first_name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="form-group row {{ $errors->has('last_name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="last_name">{{ __('content.last_name') }}</label>
                            <div class="col-md-9">
                                <div class="input-group double-input">
                                    <input {{ $readonly ?? '' }} type="text" id="last_name" name="last_name" placeholder="{{__('content.last_name')}}" value="{{old('last_name')??$contact->last_name}}" class="form-control" />
                                </div>
                                @if ($errors->has('first_name') || $errors->has('first_name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('last_name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('gender') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="gender">{{ __('content.gender') }}</label>
                            <div class="col-md-9">
                                @foreach($genders as $gender)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} id="individual-{{$gender->name}}" class="custom-control-input" type="radio" name="gender_id" value="{{$gender->id}}"
                                                @if (old('gender') && old('gender') == $gender->id)
                                                checked
                                                @elseif ($contact->gender_id == $gender->id)
                                                checked
                                            @endif
                                        />
                                        <label class="custom-control-label" for="individual-{{$gender->name}}"> {{ $gender->name }}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('gender'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('gender') }}</strong>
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

                        <div class="form-group row {{ $errors->has('channels') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="channels">{{__('content.channels')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="channels" name="channels" value="{{old('channels')??$contact->channels}}" class="form-control"/>
                                @if ($errors->has('channels'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('channels') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('social_links') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="social_links">{{__('content.social_links')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="social_links" name="social_links" value="{{old('social_links')??$contact->social_links}}" class="form-control"/>
                                @if ($errors->has('social_links'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('social_links') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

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

                        <div class="form-group row {{ $errors->has('equity') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="equity">{{__('content.equity')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="equity" name="equity" value="{{old('equity')??$contact->equity}}" class="form-control"/>
                                @if ($errors->has('equity'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('equity') }}</strong>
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
                                @foreach($statuses as $status_id => $status_name)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} id="{{ $status_id }}" class="custom-control-input" type="radio" name="status" value="{{ $status_id }}" {{ $contact->status == $status_id ? "checked" : "" }}>
                                        <label class="custom-control-label" for="{{ $status_id }}"> {{ $status_name }}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('status'))
                                    <span class="help-block">
                                    <strong>{{ $errors->first('status') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>

                        @if(!$readonly)
                            <div class="form-actions">
                                <div class="form-group">
                                    <div class="offset-md-3 col-md-9 d-flex justify-content-between">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>

                                        @if($unique_email)
                                            <button name="create_contact_app" type="submit" class="btn btn-success">{{ __('content.create_application') }}</button>
                                        @endif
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
