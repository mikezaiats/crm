@extends('templates.crm.client-layout')
@section('content')
    <x-page-card title="{{ __('content.add') }} {{ __('content.shareholders_and_directors') }}">
        <form class="form-horizontal tab_style" enctype="multipart/form-data" action="{{ route('store-company-holders') }}"
            method="POST">
            <div class="form-body">
                {{ method_field('PUT') }}
                {{ csrf_field() }}

                <div class="form-group row">
                    <div class="offset-md-3 col-md-9">
                        <label
                            class="font-weight-bold mb-0 text-uppercase">{{ __('content.shareholders_and_directors_details') }}</label>
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                    <label for="name" class="col-md-3 label-control">{{ __('content.name') }}</label>
                    <div class="col-md-9">
                        <input type="text" name="name" class="form-control" placeholder="{{ __('content.name') }}"
                            value="{{ old('name') }}" />
                        @if ($errors->has('name'))
                            <span class="help-block">
                                <strong>{{ $errors->first('name') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('email') ? ' has-error' : '' }}">
                    <label for="email" class="col-md-3 label-control">{{ __('content.email') }}</label>
                    <div class="col-md-9">
                        <input type="text" name="email" class="form-control"
                            placeholder="{{ __('content.email_address') }}" value="{{ old('email') }}" />
                        @if ($errors->has('email'))
                            <span class="help-block">
                                <strong>{{ $errors->first('email') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('post_code') || $errors->has('phone') ? ' has-error' : '' }}">
                    <label for="phone" class="col-md-3 label-control">{{ __('content.phone_number') }}</label>

                    <div class="col-3 {{ $errors->has('post_code') ? ' has-error' : '' }}">
                        <input type="text" class="form-control" name="post_code"
                            placeholder="{{ __('content.post_code') }}" value="{{ old('post_code') }}">
                        @if ($errors->has('post_code'))
                            <span class="help-block">
                                <strong>{{ $errors->first('post_code') }}</strong>
                            </span>
                        @endif
                    </div>

                    <div class="col-9 col-md-6 {{ $errors->has('phone') ? ' has-error' : '' }}">
                        <input type="text" class="form-control" name="phone"
                            placeholder="{{ __('content.phone_number') }}" value="{{ old('phone') }}">
                        @if ($errors->has('phone'))
                            <span class="help-block">
                                <strong>{{ $errors->first('phone') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('gender_id') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="gender_id">{{ __('content.gender') }}</label>
                    <div class="col-md-6">
                        @foreach ($genders as $gender)
                            <div class="custom-control custom-radio custom-control-inline">
                                <input id="{{ $gender->name }}" class="custom-control-input" type="radio"
                                    name="gender_id" value="{{ $gender->id }}"
                                    @if (old('gender_id') && old('gender_id') == $gender->id) checked @endif />
                                <label class="custom-control-label" for="{{ $gender->name }}">
                                    {{ $gender->name }}</label>
                            </div>
                        @endforeach
                        @if ($errors->has('gender_id'))
                            <span class="help-block">
                                <strong>{{ $errors->first('gender_id') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('birthdate') ? ' has-error' : '' }}">
                    <label for="birthdate" class="col-md-3 label-control">{{ __('content.birthdate') }}</label>
                    <div class="col-md-9">
                        <input type="date" name="birthdate" class="form-control" value="{{ old('birthdate') }}"
                            placeholder="{{ __('content.birthdate') }}" />
                        @if ($errors->has('birthdate'))
                            <span class="help-block">
                                <strong>{{ $errors->first('birthdate') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('citizenship_id') ? ' has-error' : '' }}">
                    <label for="citizenship_id" class="col-md-3 label-control">{{ __('content.citizenship') }}</label>
                    <div class="col-md-9">
                        <select class="form-control selectpicker" name="citizenship_id" data-live-search="true"
                            data-live-search-placeholder="{{ __('content.citizenship') }}"
                            title="{{ __('content.citizenship') }}">
                            <option value=''>{{ __('content.citizenship') }}</option>
                            @for ($c = 0; $c < count($countries); $c++)
                                <option value="{{ $countries[$c]->id }}" @if (old('citizenship_id') == $countries[$c]->id) selected @endif>
                                    {{ $countries[$c]->name }}</option>
                            @endfor
                        </select>
                        @if ($errors->has('citizenship_id'))
                            <span class="help-block">
                                <strong>{!! $errors->first('citizenship_id') !!}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('country_id') ? ' has-error' : '' }}">
                    <label for="country_id" class="col-md-3 label-control">{{ __('content.country') }}</label>
                    <div class="col-md-9">
                        <select class="form-control selectpicker" name="country_id" data-live-search="true"
                            data-live-search-placeholder="{{ __('content.country') }}"
                            title="{{ __('content.country') }}">
                            <option value=''>{{ __('content.country') }}</option>
                            @for ($c = 0; $c < count($countries); $c++)
                                <option value="{{ $countries[$c]->id }}" @if (old('country_id') == $countries[$c]->id) selected @endif>
                                    {{ $countries[$c]->name }}</option>
                            @endfor
                        </select>
                        @if ($errors->has('country_id'))
                            <span class="help-block">
                                <strong>{{ $errors->first('country_id') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('address') ? ' has-error' : '' }}">
                    <label for="address" class="col-md-3 label-control">{{ __('content.address') }}</label>
                    <div class="col-md-9">
                        <input type="text" name="address" class="form-control"
                            placeholder="{{ __('content.address') }}" value="{{ old('address') }}" />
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

                <div class="form-group row">
                    <div class="offset-md-3 col-md-9">
                        <label
                            class="font-weight-bold mb-0 text-uppercase">{{ __('content.shareholder_documents') }}</label>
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
                    <div class="offset-md-3 col-md-3">
                        <x-button type="submit" outlined color="dark">{{ __('content.create') }}</x-button>
                    </div>
                </div>
            </div>
        </form>
    </x-page-card>
@endsection
