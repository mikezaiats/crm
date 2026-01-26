@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.request_card') }}">
        <form class="form-horizontal" id="request-ingot-card" enctype="multipart/form-data" 
            action="{{ route('store-ingot-card-request') }}" method="POST">
            <div class="form-body">
                @csrf


                <div class="form-group row {{ $errors->hasAny(['first_name', 'middle_name', 'last_name'])  ? 'has-error' : '' }}">
                    <label class="col-md-3 label-control {{ $errors->hasAny(['first_name', 'middle_name', 'last_name']) ? ' has-error' : '' }}" for="name">{{ __('content.name') }}</label>
                    <div class="col-md-6 col-12">
                        <div class="d-flex gx-1">
                            <div class="w-50">
                                <input type="text"
                                    value="{{ old('first_name') ? :($pending_order?->extra_data['first_name'] ?? ($user->userExtra?->first_name_en ?: $user->first_name)) }}"
                                    class="form-control"
                                    name="first_name"
                                    placeholder="{{ __('content.first_name') }}">
                                @if ($errors->has('first_name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('first_name') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="w-50">
                                <input type="text"
                                    value="{{ old('middle_name') ? :($pending_order?->extra_data['middle_name'] ?? ($user->userExtra?->second_name_en ?: '')) }}"
                                    class="form-control"
                                    name="middle_name"
                                    placeholder="{{ __('content.second_name') }}">
                                @error('middle_name')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="w-50">
                                <input type="text"
                                    value="{{ old('last_name') ? :($pending_order?->extra_data['last_name'] ?? ($user->userExtra?->last_name_en ?: $user->last_name)) }}"
                                    class="form-control"
                                    name="last_name"
                                    placeholder="{{ __('content.last_name') }}">
                                @if ($errors->has('last_name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('last_name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group row {{ $errors->hasAny(['first_name_on_card', 'last_name_on_card']) ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="name_on_card">
                        {{ __('content.name_on_card') }}
                        <br/>
                        <span class="small">{{ __('content.in_english') }}</span>
                    </label>
                    <div class="col-md-6 col-12">
                        <div class="d-flex gx-1">
                            <div class="w-50">
                                <input type="text"
                                    value="{{ old('first_name_on_card') ? :($pending_order?->extra_data['first_name_on_card'] ?? ($user->userExtra?->first_name_en ?: '')) }}"
                                    class="form-control text-uppercase"
                                    name="first_name_on_card"
                                    placeholder="{{ __('content.first_name') }}">
                                @error('first_name_on_card')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="w-50">
                                <input type="text"
                                    value="{{ old('last_name_on_card') ? :($pending_order?->extra_data['last_name_on_card'] ?? ($user->userExtra?->last_name_en ?: '')) }}"
                                    class="form-control text-uppercase"
                                    name="last_name_on_card"
                                    placeholder="{{ __('content.last_name') }}">
                                @error('last_name_on_card')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('gender') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="gender">{{ __('content.gender') }}</label>
                    <div class="col-md-9">
                        @foreach ($genders as $gender)
                            <div class="custom-control custom-radio custom-control-inline">
                                <input id="{{ "gender_" . $gender->id }}" class="custom-control-input"
                                    type="radio" name="gender"
                                    value="{{ $gender->id }}"
                                    @if(old('gender') && old('gender') == $gender->id) checked
                                    @elseif ($pending_order?->extra_data['gender'] && $pending_order?->extra_data['gender'] == $gender->name) checked
                                    @elseif ($user->gender_id == $gender->id) checked @endif />
                                <label class="custom-control-label" for="{{  "gender_" . $gender->id }}">{{ $gender->name }}</label>
                            </div>
                        @endforeach
                        @if ($errors->has('gender'))
                            <span class="help-block">
                                <strong>{{ $errors->first('gender') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('birthdate') ? 'has-error' : '' }}">
                    <label class="col-md-3 label-control" for="birthdate">{{ __('content.birthdate') }}</label>
                    <div class="col-md-6 col-12">
                        <input type="date" value="{{ old('birthdate') ?: $pending_order?->extra_data['birthdate'] ?? $user->birthdate }}"
                                class="form-control" name="birthdate"
                                placeholder="{{ __('content.birthdate') }}">
                        @if ($errors->has('birthdate'))
                            <span class="help-block">
                                <strong>{{ $errors->first('birthdate') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('email') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="email">
                        {{ __('content.email_address') }}
                    </label>
                    <div class="col-md-6">
                        <input type="text" name="email" class="form-control"
                            placeholder="{{ __('content.email_address') }}"
                            value="{{ old('email') ? : ($pending_order?->extra_data['email'] ?: $user->email) }}"/>
                        @if ($errors->has('email'))
                            <span class="help-block">
                                {{ $errors->first('email') }}
                            </span>
                        @endif
                    </div>
                </div>

                @php
                    $post_code = $phone_number = null;
                    if ($pending_order?->extra_data['phone_number']){
                        $user_phone = $pending_order?->extra_data['phone_number'];
                    }else{
                        $user_phone = $user->phone;
                    }

                    $phone_number = $user_phone;
                    if ($user_phone && Str::contains($user_phone, '-')) {
                        $user_phone = explode('-', $user_phone);
                        $post_code = $user_phone[0] ?? null;
                        $phone_number = $user_phone[1] ?? null;
                    }
                @endphp

                <div class="form-group row {{ $errors->has('post_code') || $errors->has('phone_number') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="phone_number">{{ __('content.mobile_number') }}</label>
                    <div class="col-md-2 col-4 {{ $errors->has('post_code') ? ' has-error' : '' }}">
                        <input type="text" class="form-control" name="post_code" id="g2p_phone_code" placeholder="{{ __('content.post_code') }}" value="{{ old('post_code') ?: $post_code }}">
                        @error('post_code')
                            <span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-4 col-8 {{ $errors->has('phone_number') ? ' has-error' : '' }}">
                        <input type="text" class="form-control" name="phone_number" placeholder="{{ __('content.mobile_number') }}" value="{{ old('phone_number') ?: $phone_number }}">
                        @error('phone_number')
                            <span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-md-3 label-control"></label>
                    <div class="col-md-6 col-12">
                        <div class="alert alert-danger alert-icon-left mb-0" role="alert">
                            <span class="alert-icon"><i class="la la-exclamation-circle text-danger"></i></span>
                            <p class="mb-0">{{ __('content.address_info') }}</p>
                        </div>
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('nationality') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="nationality">{{ __('content.nationality') }}</label>
                    <div class="col-md-6 col-12">
                        <select class="form-control selectpicker" name="nationality"
                                data-live-search="true"
                                data-live-search-placeholder="{{ __('content.nationality') }}"
                                title="{{ __('content.nationality') }}">
                            <option value=''>{{ __('content.nationality') }}</option>
                            @foreach ($nationalities as $nationality)
                                <option value="{{$nationality['nationality_code']}}" data-country-code="{{ $nationality['country_code'] }}"
                                    @if (old('nationality') && old('nationality') == $nationality['nationality_code']) 
                                        selected 
                                    @elseif($pending_order?->extra_data['nationality'] && $pending_order?->extra_data['nationality'] == $nationality['nationality_code'])
                                        selected
                                    @elseif ($user->citizenship_id == $nationality['id'])
                                        selected
                                    @endif
                                >
                                    {{ $nationality['nationality'] }} </option>
                            @endforeach
                        </select>
                        @if ($errors->has('nationality'))
                            <span class="help-block">
                                <strong>{!! $errors->first('nationality') !!}</strong>
                            </span>
                        @endif
                    </div>
                </div>
                
                <div class="form-group row {{ $errors->has('country') ? ' has-error' : '' }}" >
                    <label class="col-md-3 label-control" for="country">{{ __('content.country') }}</label>
                    <div class="col-md-6 col-12">
                        <select class="form-control selectpicker" name="country"
                                data-live-search="true"
                                data-live-search-placeholder="{{ __('content.country') }}"
                                title="{{ __('content.country') }}">
                            <option value=''>{{ __('content.country') }}</option>
                            @foreach ($countries as $country)
                                <option value="{{$country['name']}}"
                                    @if (old('country') && old('country') == $country['name']) 
                                        selected
                                    @elseif($pending_order?->extra_data['country'] && $pending_order?->extra_data['country'] == $country['name'])
                                        selected
                                    @elseif ($user->country_id == $country['id'])
                                        selected
                                    @endif
                                >
                                    {{ $country['nationality'] }} </option>
                            @endforeach
                        </select>
                        @if ($errors->has('country'))
                            <span class="help-block">
                                <strong>{!! $errors->first('country') !!}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('city') ? ' has-error' : '' }}" >
                    <label class="col-md-3 label-control" for="city">
                        {{ __('content.city') }}
                    </label>
                    <div class="col-md-6 col-12">
                        <input type="text" name="city" class="form-control"
                                placeholder="{{ __('content.city') }}"
                                value="{{ old('city') ? : ($pending_order?->extra_data['city'] ?: $user->city) }}"/>
                        @if ($errors->has('city'))
                            <span class="help-block">
                                <strong>{{ $errors->first('city') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('area') ? ' has-error' : '' }}" >
                    <label class="col-md-3 label-control" for="area">
                        {{ __('content.area') }}
                    </label>
                    <div class="col-md-6 col-12">
                        <input type="text" name="area" class="form-control"
                                placeholder="{{ __('content.area') }}"
                                value="{{ old('area') ? : $pending_order?->extra_data['area'] ?? '' }}"/>
                        @if ($errors->has('area'))
                            <span class="help-block">
                                <strong>{{ $errors->first('area') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('street') ? ' has-error' : '' }} street_card" style="display: none;">
                    <label class="col-md-3 label-control" for="street">
                        {{ __('content.street_number') }}
                    </label>
                    <div class="col-md-6 col-12">
                        <input type="text" name="street" class="form-control"
                                placeholder="{{ __('content.street_number') }}"
                                value="{{ old('street') ? : ($pending_order?->extra_data['street'] ?: $user->userExtra?->street) }}"/>
                        @if ($errors->has('street'))
                            <span class="help-block">
                                <strong>{{ $errors->first('street') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('building') ? ' has-error' : '' }} building_card" style="display: none;">
                    <label class="col-md-3 label-control" for="building">
                        {{ __('content.building') }}
                    </label>
                    <div class="col-md-6 col-12">
                        <input type="text" name="building" class="form-control"
                                placeholder="{{ __('content.building') }}"
                                value="{{ old('building', $pending_order->extra_data['building'] ?? '') }}"/>
                        @if ($errors->has('building'))
                            <span class="help-block">
                                <strong>{{ $errors->first('building') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row id_number {{ $errors->has('id_number') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="id_number">
                        <span class="national_number_title" style="display: none;">{{ __('content.national_number_gate') }}</span>
                        <span class="passport_number_title" style="display: none;">{{ __('content.passport_number_non_jod') }}</span>
                    </label>
                    <div class="col-md-6 col-12">
                        @php
                            $id_number = ($user->userExtra?->id_number ?? $user->userExtra?->passport_id) ?? null;
                        @endphp

                        <input name="id_number" type="text" value="{{ old('id_number') ?: ($pending_order?->extra_data['id_number'] ?? $id_number) }}"
                                class="form-control" placeholder="{{ __('content.number') }}">
                        @error('id_number')
                            <span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row @error('confirmation') has-error @enderror">
                    <div class="offset-md-3 col-md-6">
                        <div class="custom-control custom-checkbox text-justify">
                            <input type="checkbox" value="1" class="custom-control-input font-weight-bold" name="confirmation" id="confirmation"
                                    @if (old('confirmation')) checked @endif>
                            <label class="custom-control-label" for="confirmation">{!! __('content.terms_and_conditions_request_card', [
                                'URL' => $transaction_request_card ? asset('storage/account-forms/' . $transaction_request_card) : '#',
                            ]) !!}</label>
                        </div>

                        @error('confirmation')
                            <span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-actions submit_to_request_otp">
                <div class="row">
                    <div class="offset-md-3 col-md-3">
                        <x-button type="submit">{{ __('content.request') }}</x-button>
                    </div>
                </div>
            </div>
        </form>
    </x-page-card>

@endsection