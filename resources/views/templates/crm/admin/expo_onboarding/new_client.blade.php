<form id="expo-onboarding" class="form-horizontal" enctype="multipart/form-data" action="{{ route('expo-onboarding.store') }}" method="POST">
    <div class="form-body">
        {{ method_field('POST') }}
        {{ csrf_field() }}

        <div class="form-group row">
            <label for="first_name" class="label-control col-md-3">
                {{ __('content.name') }} <span class="text-danger">*</span>
            </label>
            <div class="col-6 col-lg-3 col-md-5 {{ $errors->has('first_name') ? 'has-error' : '' }}">
                <input type="text" id="first_name" name="first_name" class="form-control"
                    placeholder="{{ __('content.first_name') }}" value="{{ old('first_name') }}">
                @if ($errors->has('first_name'))
                    <span class="help-block text-danger">
                        <strong>{{ $errors->first('first_name') }}</strong>
                    </span>
                @endif
            </div>

            <div class="col-6 col-lg-3 col-md-4 {{ $errors->has('last_name') ? 'has-error' : '' }}">
                <input type="text" id="last_name" name="last_name" class="form-control"
                    placeholder="{{ __('content.last_name') }}" value="{{ old('last_name') }}">
                @if ($errors->has('last_name'))
                    <span class="help-block text-danger">
                        <strong>{{ $errors->first('last_name') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row">
            <label for="email" class="label-control col-md-3">
                {{ __('content.email') }} <span class="text-danger">*</span>
            </label>
            <div class="col-lg-6 col-md-9 {{ $errors->has('email') ? 'has-error' : '' }}">
                <input type="email" id="email" name="email" class="form-control"
                    placeholder="{{ __('content.email') }}" value="{{ old('email') }}">
                @if ($errors->has('email'))
                    <span class="help-block text-danger">
                        <strong>{{ $errors->first('email') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row">
            <label for="phone" class="label-control col-md-3">
                {{ __('content.phone') }} <span class="text-danger">*</span>
            </label>
            <div class="col-lg-6 col-md-9 {{ $errors->has('phone') ? 'has-error' : '' }}">
                <div class="input-group">
                    <input type="text" id="post_code" name="post_code" class="form-control rounded-start-pill" placeholder="971" value="{{ old('post_code') }}" style="max-width: 100px;">
                    <input type="text" id="phone" name="phone" class="form-control rounded-end-pill" placeholder="{{ __('content.phone') }}" value="{{ old('phone') }}">
                </div>
                @if ($errors->has('phone'))
                    <span class="help-block text-danger">
                        <strong>{{ $errors->first('phone') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row">
            <label for="referral_app_id" class="label-control col-md-3">
                {{ __('content.referral') }} <span class="text-danger">*</span>
            </label>
            <div class="col-lg-6 col-md-9 {{ $errors->has('referral_app_id') ? 'has-error' : '' }}">
                <select name="referral_app_id" id="referral_app_id" class="form-control selectpicker"
                    data-live-search="true" data-live-search-placeholder="{{ __('content.referral') }}"
                    title="{{ __('content.referral') }}">
                    <option value='' selected>{{ __('content.referral') }}</option>
                    @foreach ($referrals as $id => $name)
                        <option value="{{ $id }}" {{ old('referral_app_id') == $id ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
                @if ($errors->has('referral_app_id'))
                    <span class="help-block text-danger">
                        <strong>{{ $errors->first('referral_app_id') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row">
            <label for="sales_app_id" class="label-control col-md-3">
                {{ __('content.account_manager') }} <span class="text-danger">*</span>
            </label>
            <div class="col-lg-6 col-md-9 {{ $errors->has('sales_app_id') ? 'has-error' : '' }}">
                <select name="sales_app_id" id="sales_app_id" class="form-control selectpicker" data-live-search="true"
                    data-live-search-placeholder="{{ __('content.account_manager') }}"
                    title="{{ __('content.account_manager') }}">
                    <option value='' selected>{{ __('content.account_manager') }}</option>
                    @foreach ($salesApps as $id => $name)
                        <option value="{{ $id }}" {{ old('sales_app_id') == $id ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
                @if ($errors->has('sales_app_id'))
                    <span class="help-block text-danger">
                        <strong>{{ $errors->first('sales_app_id') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row">
            <label for="country" class="label-control col-md-3">
                {{ __('content.country') }} <span class="text-danger">*</span>
            </label>
            <div class="col-lg-6 col-md-9 {{ $errors->has('country') ? 'has-error' : '' }}">
                <select name="country" id="country" class="form-control selectpicker" data-live-search="true"
                    data-live-search-placeholder="{{ __('content.country') }}" title="{{ __('content.country') }}">
                    <option value='' selected>{{ __('content.country') }}</option>
                    @foreach ($countries as $id => $name)
                        <option value="{{ $id }}" {{ old('country') == $id ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
                @if ($errors->has('country'))
                    <span class="help-block text-danger">
                        <strong>{{ $errors->first('country') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row">
            <label for="id_type" class="label-control col-md-3">
                {{ __('content.document_type') }} <span class="text-danger">*</span>
            </label>
            <div class="col-lg-6 col-md-9 {{ $errors->has('id_type') ? 'has-error' : '' }}">
                <select name="id_type" id="id_type" class="form-control selectpicker" title="{{ __('content.document_type') }}">
                    <option value="" >{{ __('content.select') }}</option>
                    <option value='id_card' {{ old('id_type') == 'id_card' ? 'selected' : '' }} selected>{{ __('content.id_card') }}</option>
                    <option value='passport' {{ old('id_type') == 'passport' ? 'selected' : '' }}>{{ __('content.passport') }}</option>
                </select>
                @if ($errors->has('id_type'))
                    <span class="help-block text-danger">
                        <strong>{{ $errors->first('id_type') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row" id="display_front_id">
            <label for="front_id" class="label-control col-md-3">{{ __('content.POI_front') }} <span
                    class="text-danger">*</span>
            </label>
            <div class="col-lg-6 col-md-9 {{ $errors->has('front_id') ? 'has-error' : '' }}">
                <div class="custom-file">
                    <input name="front_id" type="file" class="custom-file-input" id="front_id"
                        value="{{ old('front_id') }}">
                    <label class="custom-file-label" for="front_id">{{ __('content.choose_file') }}</label>
                </div>
                @if ($errors->has('front_id'))
                    <span class="help-block text-danger">
                        <strong>{{ $errors->first('front_id') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row " id="display_back_id" style="display: none;">
            <label for="back_id" class="label-control col-md-3">{{ __('content.POI_back') }}
                <span class="text-danger">*</span>
            </label>
            <div class="col-lg-6 col-md-9 {{ $errors->has('back_id') ? 'has-error' : '' }}">

                <div class="custom-file">
                    <input name="back_id" type="file" class="custom-file-input" id="back_id"
                        value="{{ old('back_id') }}">
                    <label class="custom-file-label" for="back_id">{{ __('content.POI_back') }}</label>
                </div>
                @if ($errors->has('back_id'))
                    <span class="help-block text-danger">
                        <strong>{{ $errors->first('back_id') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row">
            <label class="label-control col-md-3">{{ __('content.legal_agreements') }}
                <span class="text-danger">*</span>
            </label>

            <div class="col-lg-6 col-md-9">
                <div class="custom-control custom-checkbox mb-1 {{ $errors->has('confirmation.ib_offer') ? 'has-error' : '' }}">
                    <input class="custom-control-input font-weight-bold" type="checkbox" id="new_ib_offer"
                        name="confirmation[ib_offer]" value="1" @if (old('confirmation.ib_offer')) checked @endif>
                    <label class="custom-control-label" for="new_ib_offer">
                        {{ __('content.accept_terms') }}
                        <a href="{{ isset($legalForms['expo-ib-offer']) ? asset('storage/account-forms/' . $legalForms['expo-ib-offer']) : '' }}"
                            target="_blank">
                            {{ __('content.expo_ib_offer') }}
                        </a>
                    </label>
                </div>

                <div class="custom-control custom-checkbox mb-1 {{ $errors->has('confirmation.expo_introducing_broker') ? 'has-error' : '' }}">
                    <input class="custom-control-input font-weight-bold" type="checkbox"
                        id="new_expo_introducing_broker" name="confirmation[expo_introducing_broker]" value="1"
                        @if (old('confirmation.expo_introducing_broker')) checked @endif>
                    <label class="custom-control-label" for="new_expo_introducing_broker">
                        {{ __('content.accept_terms') }}
                        <a href="{{ isset($legalForms['ib-agreement']) ? asset('storage/account-forms/' . $legalForms['ib-agreement']) : '' }}"
                            target="_blank">
                            {{ __('content.expo_agreement_1') }}
                        </a>
                    </label>
                </div>

                <div class="custom-control custom-checkbox mb-1 {{ $errors->has('confirmation.expo_client_referral') ? 'has-error' : '' }}">
                    <input class="custom-control-input font-weight-bold" type="checkbox"
                        id="new_expo_client_referral" name="confirmation[expo_client_referral]" value="1"
                        @if (old('confirmation.expo_client_referral')) checked @endif>
                    <label class="custom-control-label" for="new_expo_client_referral">
                        {{ __('content.accept_terms') }}
                        <a href="{{ isset($legalForms['client-referral-agreement-ae']) ? asset('storage/account-forms/' . $legalForms['client-referral-agreement-ae']) : '' }}"
                            target="_blank">
                            {{ __('content.expo_agreement_2') }}
                        </a>
                    </label>
                </div>

                <div class="custom-control custom-checkbox mb-1 {{ $errors->has('confirmation.customer_service_agreement') ? 'has-error' : '' }}">
                    <input @if ($submitDisabled) disabled @endif class="custom-control-input"
                        type="checkbox" id="confirmation_customer_service_agreement"
                        name="confirmation[customer_service_agreement]" value="1" @if (old('confirmation.customer_service_agreement')) checked @endif>
                    <label class="custom-control-label" for="confirmation_customer_service_agreement">
                        {{ __('content.accept_terms') }}
                        <a href="{{ isset($legalForms['client-service-agreement']) ? asset('storage/account-forms/' . $legalForms['client-service-agreement']) : '' }}"
                            target="_blank">
                            {{ __('content.expo_customer_service_agreement') }}
                        </a>
                    </label>
                </div>

                <div class="custom-control custom-checkbox mb-1 {{ $errors->has('confirmation.best_execution_policy') ? 'has-error' : '' }}">
                    <input @if ($submitDisabled) disabled @endif class="custom-control-input"
                        type="checkbox" id="confirmation_best_execution_policy"
                        name="confirmation[best_execution_policy]" value="1" @if (old('confirmation.best_execution_policy')) checked @endif>
                    <label class="custom-control-label" for="confirmation_best_execution_policy">
                        {{ __('content.accept_terms') }}
                        <a href="{{ isset($legalForms['best-execution-policy']) ? asset('storage/account-forms/' . $legalForms['best-execution-policy']) : '' }}"
                            target="_blank">
                            {{ __('content.best_execution_policy') }}
                        </a>
                    </label>
                </div>

                <div class="custom-control custom-checkbox mb-1 {{ $errors->has('confirmation.expo_terms_and_conditions') ? 'has-error' : '' }}">
                    <input class="custom-control-input font-weight-bold" type="checkbox"
                        id="new_expo_terms_and_conditions" name="confirmation[expo_terms_and_conditions]"
                        value="1" @if (old('confirmation.expo_terms_and_conditions')) checked @endif>
                    <label class="custom-control-label" for="new_expo_terms_and_conditions">
                        {{ __('content.accept_terms') }}
                        <a href="{{ isset($legalForms['terms-and-conditions']) ? asset('storage/account-forms/' . $legalForms['terms-and-conditions']) : '' }}"
                            target="_blank">
                            {{ __('content.terms_and_conditions') }}
                        </a>
                    </label>
                </div>

                <div class="custom-control custom-checkbox mb-1 {{ $errors->has('confirmation.expo_privacy_policy') ? 'has-error' : '' }}">
                    <input class="custom-control-input font-weight-bold" type="checkbox" id="new_expo_privacy_policy"
                        name="confirmation[expo_privacy_policy]" value="1"
                        @if (old('confirmation.expo_privacy_policy')) checked @endif>
                    <label class="custom-control-label" for="new_expo_privacy_policy">
                        {{ __('content.accept_terms') }}
                        <a href="{{ isset($legalForms['privacy-policy']) ? asset('storage/account-forms/' . $legalForms['privacy-policy']) : '' }}"
                            target="_blank">
                            {{ __('content.privacy_policy') }}
                        </a>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div class="form-actions">
        <div class="row">
            <div class="offset-md-3 col-md-3">
                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                    {{ __('content.submit_application') }}
                </button>
            </div>
        </div>
    </div>
</form>
