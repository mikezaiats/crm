@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.add') }} {{ __('content.webinar') }} {{ __('content.user') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('webinar-new-user-store', $webinar->id) }}" method="POST" id="webinar-new-user" enctype="multipart/form-data">
                    <div class="form-body">
                        @csrf

                        <div class="form-group row align-items-center {{ $errors->has('user_type') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="user_type">{{ __('content.user_type') }}</label>
                            <div class="col-md-9">
                                <div class="custom-control custom-radio custom-control-inline mb-0">
                                    <input value="exists" type="radio" class="custom-control-input" id="exists" name="user_type"
                                           @if(old('user_type') == 'exists') checked @endif>
                                    <label class="custom-control-label" for="exists">{{__('content.exists')}}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline mb-0">
                                    <input value="guest" type="radio" class="custom-control-input" id="guest" name="user_type"
                                           @if(old('user_type') == 'guest') checked @endif>
                                    <label class="custom-control-label" for="guest">{{__('content.guest')}}</label>
                                </div>
                                @if ($errors->has('user_type'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('user_type') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div id="exists_user_data" style="display: none">
                            <div class="form-group row {{ $errors->has('user_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="user_id">{{__('content.user_name')}}</label>
                                <div class="col-md-9">
                                    <select id="user_id" name="user_id" class="form-control ajax-selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{" title="{{__('content.user_name')}}">
                                    </select>
                                    @if ($errors->has('user_id'))
                                        <span class="help-block">
                                        <strong>{{ $errors->first('user_id') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>

                        </div>

                        <div id="guest_user_data" style="display: none">
                            <div class="form-group row {{ $errors->has('first_name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="first_name">{{ __('content.first_name') }}</label>
                                <div class="col-md-9">
                                    <div class="input-group">
                                        <input type="text" id="first_name" name="first_name" value="{{ old('first_name')}}" class="form-control" placeholder="{{ __('content.first_name') }}">
                                    </div>
                                    @if ($errors->has('first_name'))
                                        <span class="help-block">
                                        <strong>{{ $errors->first('first_name') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('last_name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="last_name">{{ __('content.last_name') }}</label>
                                <div class="col-md-9">
                                    <div class="input-group">
                                        <input type="text" id="last_name" name="last_name" value="{{ old('last_name')}}" class="form-control" placeholder="{{ __('content.last_name') }}">
                                    </div>
                                    @if ($errors->has('last_name'))
                                        <span class="help-block">
                                        <strong>{{ $errors->first('last_name') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('email') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="last_name">{{ __('content.email') }}</label>
                                <div class="col-md-9">
                                    <div class="input-group">
                                        <input type="email" id="email" name="email" value="{{ old('email')}}" class="form-control" placeholder="{{ __('content.email') }}">
                                    </div>
                                    @if ($errors->has('email'))
                                        <span class="help-block">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('mobile') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="mobile">{{ __('content.mobile') }}</label>
                                <div class="col-md-9">
                                    <div class="input-group">
                                        <input type="text" id="mobile" name="mobile" value="{{ old('mobile')}}" class="form-control" placeholder="{{ __('content.mobile') }}">
                                    </div>
                                    @if ($errors->has('mobile'))
                                        <span class="help-block">
                                        <strong>{{ $errors->first('mobile') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row @error('source') has-error @enderror">
                                <label class="col-md-3 label-control" for="source">{{ __('content.source') }}</label>
                                <div class="col-md-9">
                                    <div class="input-group">
                                        <input type="text" id="source" name="source" value="{{ old('source')}}" class="form-control" placeholder="{{ __('content.source') }}">
                                    </div>
                                    @error('source')
                                        <span class="help-block">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('country_id') ? ' has-error' : '' }}">
                                <label class="label-control col-md-3">{{ __('content.country') }}</label>
                                <div class="col-md-9">
                                    <select name="country_id" id="country_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}" title="{{ __('content.country') }}">
                                        <option value="">{{ __('content.organizers') }}</option>
                                        @foreach($countries as $id => $name)
                                            <option value="{{$id}}" @if(old('country_id') == $id || old('country_id') && in_array($id, old('country_id'))) selected @endif>
                                                {{$name}}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('country_id'))
                                        <span class="help-block">
                                        <strong>{{ $errors->first('country_id') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row @error('affiliate_id') has-error @enderror">
                                <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                                <div class="col-md-9">
                                    @foreach($affiliate_websites as $id => $name)
                                        <div class="custom-control custom-radio">
                                            <input name="affiliate_id" value="{{$id}}" type="radio" class="custom-control-input" id="affiliate_id{{$id}}"
                                                   @if (old('affiliate_id') && in_array($id, old('affiliate_id')))
                                                       checked
                                                @endif
                                            >
                                            <label class="custom-control-label" for="affiliate_id{{$id}}">{{$name}}</label>
                                        </div>
                                    @endforeach

                                    @error('affiliate_id')
                                        <span class="help-block">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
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
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
