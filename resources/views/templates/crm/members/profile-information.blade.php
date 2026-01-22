@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    <x-page-card title="{{ __('content.my_account') }}">
        @slot('prepend')
            @include('templates.crm.partials.view-profile-tabs')
        @endslot

        <form class="form-horizontal" action="{{ route('store-profile-information') }}" method="POST">
            <div class="form-body">
                {{ method_field('PUT') }}
                {{ csrf_field() }}

                <div class="form-group row {{ $errors->has('first_name') || $errors->has('last_name') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="birthdate">{{ __('content.name') }}</label>
                    <div class="col-md-3 col-6 {{ $errors->has('first_name') ? ' has-error' : '' }}">
                        <input type="text" value="{{ old('first_name') ?? $user->first_name }}" class="form-control"
                            name="first_name" placeholder="{{ __('content.first_name') }}">
                        @if ($errors->has('first_name'))
                            <span class="help-block">
                                <strong>{{ $errors->first('first_name') }}</strong>
                            </span>
                        @endif
                    </div>
                    <div class="col-md-3 col-6 {{ $errors->has('last_name') ? ' has-error' : '' }}">
                        <input type="text" value="{{ old('last_name') ?? $user->last_name }}" class="form-control"
                            name="last_name" placeholder="{{ __('content.last_name') }}">
                        @if ($errors->has('last_name'))
                            <span class="help-block">
                                <strong>{{ $errors->first('last_name') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('email') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="email">{{ __('content.email') }}</label>
                    <div class="col-md-6">
                        <input type="text" name="email" class="form-control"
                            placeholder="{{ __('content.email_address') }}" value="{{ old('email') ?: $user->getRawOriginal('email') }}" />
                        @if ($errors->has('email'))
                            <span class="help-block">
                                {{ $errors->first('email') }}
                            </span>
                        @endif
                    </div>
                </div>

                @if ($isEmployeeOrAdmin)
                    <div class="form-group row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6 col-12 fw-bold">{{ __('content.phone_numbers') }}</div>
                    </div>
                    <div class="form-group row">
                        <div class="offset-md-3 col-md-2 col-4">{{ __('content.post_code') }}</div>
                        <div class="col-md-7 col-6">{{ __('content.phone_number') }} </div>
                    </div>

                    @foreach ($entities as $entity)
                        <div class="form-group row {{ $errors->has('post_code') || $errors->has('phone_number') ? ' has-error' : '' }}">
                            @if (isset($userPhones[$entity->id]))
                                @php
                                    $phone = explode('-', $userPhones[$entity->id]['phone']);
                                    $post_code = $phone[0] ?? '';
                                    $phone_number = $phone[1] ?? '';
                                @endphp
                            @else
                                @php
                                    $post_code = '';
                                    $phone_number = '';
                                @endphp
                            @endif

                            <label class="col-md-3 label-control" for="post_code">
                                {{ $entity->affiliateWebsite->iso }} {{ __('content.number') }}</label>
                            <div
                                class="col-md-2 col-4 {{ $errors->has('phones.' . $entity->id . '.post_code') ? ' has-error' : '' }}">
                                <input type="text"
                                    value="{{ old('phones.' . $entity->id . '.post_code', $post_code ?? '') }}"
                                    class="form-control" name="phones[{{ $entity->id }}][post_code]"
                                    placeholder="{{ __('content.post_code') }}">
                                @if ($errors->has('phones.' . $entity->id . '.post_code'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('phones.' . $entity->id . '.post_code') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <div
                                class="col-md-4 col-7 {{ $errors->has('phones.' . $entity->id . '.v') ? ' has-error' : '' }}">
                                <input type="text"
                                    value="{{ old('phones.' . $entity->id . '.phone_number', $phone_number ?? '') }}"
                                    class="form-control" name="phones[{{ $entity->id }}][phone_number]"
                                    placeholder="{{ __('content.phone_number') }}">
                                @if ($errors->has('phones.' . $entity->id . '.phone_number'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('phones.' . $entity->id . '.phone_number') }}</strong>
                                    </span>
                                @endif
                            </div>
                            @if (isset($userPhones[$entity->id]))
                                <div class="col-md-1 col-1">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" name="default_phone" class="custom-control-input"
                                            value="{{ $entity->id }}" id="default_phone_{{ $entity->id }}"
                                            @if ($userPhones[$entity->id]['default']) checked @endif>
                                        <label title="{{ __('content.default') }}" class="custom-control-label" for="default_phone_{{ $entity->id }}"></label>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                @else
                    <div class="form-group row {{ $errors->has('post_code') || $errors->has('phone_number') ? ' has-error' : '' }}">
                        @php $post_code = $phon_number = null; @endphp
                        @if ($user->phone)
                            @php
                                $phone = explode('-', (string) $user->getRawOriginal('phone'));
                                $post_code = $phone[0] ?? '';
                                $phon_number = $phone[1] ?? '';
                            @endphp
                        @endif
                        <label class="col-md-3 label-control" for="post_code">{{ __('content.phone_number') }}</label>
                        <div class="col-md-3 col-6 {{ $errors->has('post_code') ? ' has-error' : '' }}">
                            <input type="text" value="{{ old('post_code') ?? $post_code }}" class="form-control" name="post_code"
                                placeholder="{{ __('content.post_code') }}">
                            @if ($errors->has('post_code'))
                                <span class="help-block">
                                    {{ $errors->first('post_code') }}
                                </span>
                            @endif
                        </div>
                        <div class="col-md-3 col-6 {{ $errors->has('phone_number') ? ' has-error' : '' }}">
                            <input type="text" value="{{ old('phone_number') ?? $phon_number }}" class="form-control" name="phone_number"
                                placeholder="{{ __('content.phone_number') }}">
                            @if ($errors->has('phone_number'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('phone_number') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="form-group row {{ $errors->has('gender') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="gender">{{ __('content.gender') }}</label>
                    <div class="col-md-6">
                        @foreach ($genders as $gender)
                            <div class="custom-control custom-radio custom-control-inline">
                                <input id="{{ $gender->name }}" class="custom-control-input" type="radio" name="gender"
                                    value="{{ $gender->id }}"
                                    @if (old('gender') && old('gender') == $gender->id) checked
                                        @elseif ($user->gender_id == $gender->id)
                                            checked @endif />
                                <label class="custom-control-label" for="{{ $gender->name }}">
                                    {{ $gender->name }}</label>
                            </div>
                        @endforeach
                        @if ($errors->has('gender'))
                            <span class="help-block">
                                <strong>{{ $errors->first('gender') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                @if ($isEmployeeOrAdmin)
                    <div class="form-group row {{ $errors->has('job_title') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="job_title">{{ __('content.job_title') }}</label>
                        <div class="col-md-6">
                            <input type="text" name="job_title" class="form-control"
                                placeholder="{{ __('content.job_title') }}"
                                value="{{ old('job_title') ?: $user->userExtra?->job_title }}" />
                            @error('job_title')
                                <span class="help-block">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                    </div>
                @endif

                <div class="form-group row {{ $errors->has('birthdate') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="birthdate">{{ __('content.birthdate') }}</label>
                    <div class="col-md-6">
                        <input type="date" name="birthdate" class="form-control"
                            placeholder="{{ __('content.birthdate_address') }}"
                            value="{{ old('birthdate') ?: $user->birthdate }}" />
                        @if ($errors->has('birthdate'))
                            <span class="help-block">
                                {{ $errors->first('birthdate') }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('country_id') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="country_id">{{ __('content.country') }}</label>
                    <div class="col-md-6 col-12">
                        <select class="form-control selectpicker" name="country_id" data-live-search="true"
                            data-live-search-placeholder="{{ __('content.country') }}"
                            title="{{ __('content.country') }}">
                            <option value=''>{{ __('content.country') }}</option>
                            @foreach ($countries as $id => $name)
                                <option value="{{ $id }}"
                                    @if (old('country_id')) @if (old('country_id') == $id) selected @endif
                                @elseif ($user->country_id == $id) selected @endif>
                                    {{ $name }} </option>
                            @endforeach
                        </select>
                        @if ($errors->has('country_id'))
                            <span class="help-block">
                                <strong>{!! $errors->first('country_id') !!}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('citizenship_id') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="citizenship_id">{{ __('content.citizenship') }}</label>
                    <div class="col-md-6 col-12">
                        <select class="form-control selectpicker" name="citizenship_id" data-live-search="true"
                            data-live-search-placeholder="{{ __('content.citizenship') }}"
                            title="{{ __('content.citizenship') }}">
                            <option value=''>{{ __('content.citizenship') }}</option>
                            @foreach ($nationalities as $id => $name)
                                <option value="{{ $id }}"
                                    @if (old('citizenship_id')) @if (old('citizenship_id') == $id) selected @endif
                                @elseif ($user->citizenship_id == $id) selected @endif>
                                    {{ $name }} </option>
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
                    <label class="col-md-3 label-control" for="city">{{ __('content.address') }}</label>
                    <div class="col-md-6 col-12">
                        <input type="text" name="address" class="form-control" placeholder="{{ __('content.address') }}"
                            value="{{ old('address') ?: $user->address }}" />
                        @if ($errors->has('address'))
                            <span class="help-block">
                                <strong>{{ $errors->first('address') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('city') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="city">{{ __('content.city') }}</label>
                    <div class="col-md-6 col-12">
                        <input type="text" name="city" class="form-control"
                            placeholder="{{ __('content.city') }}" value="{{ old('city') ?: $user->city }}" />
                        @if ($errors->has('city'))
                            <span class="help-block">
                                <strong>{{ $errors->first('city') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <div class="row">
                    <div class="offset-md-3 col-md-3">
                        @if ($user->can('approved-account') && !$isEmployeeOrAdmin)
                            <x-button type="button" id="showDisclaimerBtn" class="btn btn-md btn-outline-dark">
                                {{ __('content.request') }}
                            </x-button>
                        @else
                            <x-button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                {{ __('content.update') }}
                            </x-button>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </x-page-card>
@endsection
