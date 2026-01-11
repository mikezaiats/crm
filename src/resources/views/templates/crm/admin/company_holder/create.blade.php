@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.create_company_holder') }}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form enctype="multipart/form-data" class="form-horizontal" action="{{ route('company-holders.store') }}" method="POST">
                                {{ csrf_field() }}
								<input type="hidden" name="referrer" value="{{ ($referrer ?? '') }}"/>

                                <div class="form-body">
                                    <div class="form-group row {{ $errors->has('company_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="company_id">{{ __('content.company') }}</label>
                                        <div class="col-md-9">
                                            <select id="company_id" name="company_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.company') }}" title="{{ __('content.company') }}">
                                                <option value="">{{ __('content.company') }}</option>
                                                @foreach($companies as $company)
                                                    <option value="{{$company->id}}"
                                                        @if(old('company_id') == $company->id
                                                        || empty(old('company_id')) && $selected_company_id == $company->id)
                                                            selected
                                                        @endif
                                                        >{{$company->company_name}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('company_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('company_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="name" placeholder="{{ __('content.name') }}" name="name" value="{{old('name')}}" class="form-control"/>
                                            @if ($errors->has('name'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('name') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('email') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="email">{{ __('content.email') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" placeholder="{{ __('content.email') }}" id="email" name="email" value="{{ old('email')}}" class="form-control">
                                            @if ($errors->has('email'))
                                                <span class="help-block">
                                                    {{ $errors->first('email') }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('post_code') || $errors->has('phone_number') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="phone_number">{{ __('content.phone_number') }}</label>
                                        <div class="col-md-3 col-6">
                                            <input placeholder="{{ __('content.post_code') }}" type="text" value="{{ old('post_code') }}" class="form-control" name="post_code">
                                            @if ($errors->has('post_code'))
                                                <span class="help-block">
                                                    {{ $errors->first('post_code') }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="col-md-6 col-8">
                                            <input placeholder="{{ __('content.phone_number') }}" type="text" value="{{ old('phone_number') }}" class="form-control" name="phone_number">
                                            @if ($errors->has('phone_number'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('phone_number') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('gender_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="gender_id">{{ __('content.gender') }}</label>
                                        <div class="col-md-9">
                                            @foreach($genders as $gender)
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input {{ $readonly ?? '' }} id="{{$gender->name}}" class="custom-control-input" type="radio" name="gender_id" value="{{$gender->id}}"
                                                           @if (old('gender_id') && old('gender_id') == $gender->id)
                                                           checked
                                                        @endif
                                                    />
                                                    <label class="custom-control-label" for="{{$gender->name}}"> {{ $gender->name }}</label>
                                                </div>
                                            @endforeach
                                            @if ($errors->has('gender'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('gender') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('birthdate') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="birthdate">{{ __('content.birthdate') }}</label>
                                        <div class="col-md-9">
                                            <input type="date" id="birthdate" name="birthdate" value="{{ old('birthdate')}}" class="form-control">
                                            @if ($errors->has('birthdate'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('birthdate') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('country_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="country_id">{{ __('content.country') }}</label>
                                        <div class="col-md-9">
                                            <select id="country_id" name="country_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}" title="{{ __('content.country') }}">
                                                <option value="">{{ __('content.country') }}</option>
                                                @foreach($countries as $coun)
                                                    <option value="{{$coun->id}}" @if(old('country_id')== $coun->id) selected @endif>{{$coun->name}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('country_id'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('country_id') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('citizenship_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="citizenship_id">{{ __('content.citizenship') }}</label>
                                        <div class="col-md-9">
                                            <select id="citizenship_id" name="citizenship_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.citizenship') }}" title="{{ __('content.citizenship') }}">
                                                <option value="">{{ __('content.citizenship') }}</option>
                                                @foreach($countries as $coun)
                                                    <option value="{{$coun->id}}" @if(old('citizenship_id') == $coun->id) selected @endif>{{$coun->name}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('citizenship_id'))
                                                <span class="help-block">
                                                    <strong>{!! $errors->first('citizenship_id') !!}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('address') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="address">{{ __('content.address') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" placeholder="{{ __('content.address') }}" id="address" name="address" value="{{ old('address')}}" class="form-control">
                                            @if ($errors->has('address'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('address') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('percentage_shareholding') ? ' has-error' : '' }}">
                                        <label for="percentage_shareholding"
                                            class="col-md-3 label-control">{{ __('content.percentage_shareholding') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" name="percentage_shareholding" class="form-control"
                                                placeholder="{{ __('content.percentage_shareholding') }} "
                                                value="{{ old('percentage_shareholding') }}" />
                                            @if ($errors->has('percentage_shareholding'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('percentage_shareholding') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('user_documents.id_card_1') ? ' has-error' : '' }}">
                                        <label for="user_documents[id_card_1]"
                                            class="col-md-3 label-control">{{ __('content.id_card_1') }}</label>
                                        <div class="input-group col-9">
                                            <div class="custom-file">
                                                <input type="file" id="user_documents[id_card_1]" name="user_documents[id_card_1]"
                                                    value="{{ old('user_documents.id_card_1') }}" class="custom-file-input">
                                                <label class="custom-file-label"
                                                    for="user_documents[id_card_1]">{{ __('content.choose_file') }}</label>
                                            </div>

                                            @if ($errors->has('user_documents.id_card_1'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('user_documents.id_card_1') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('user_documents.id_card_2') ? ' has-error' : '' }}">
                                        <label for="user_documents[id_card_2]"
                                            class="col-md-3 label-control">{{ __('content.id_card_2') }}</label>
                                        <div class="input-group col-9">
                                            <div class="custom-file">
                                                <input type="file" id="user_documents[id_card_2]" name="user_documents[id_card_2]"
                                                    value="{{ old('user_documents.id_card_2') }}" class="custom-file-input">
                                                <label class="custom-file-label"
                                                    for="user_documents[id_card_2]">{{ __('content.choose_file') }}</label>
                                            </div>

                                            @if ($errors->has('user_documents.id_card_2'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('user_documents.id_card_2') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('user_documents.utility_bill') ? ' has-error' : '' }}">
                                        <label for="user_documents[utility_bill]"
                                            class="col-md-3 label-control">{{ __('content.proof_of_residence') }}</label>
                                        <div class="input-group col-9">
                                            <div class="custom-file">
                                                <input type="file" id="user_documents[utility_bill]" name="user_documents[utility_bill]"
                                                    value="{{ old('user_documents.utility_bill') }}" class="custom-file-input">
                                                <label class="custom-file-label"
                                                    for="user_documents[utility_bill]">{{ __('content.choose_file') }}</label>
                                            </div>

                                            @if ($errors->has('user_documents.utility_bill'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('user_documents.utility_bill') }}</strong>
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
            </div>
        </div>
    </section>

@endsection
