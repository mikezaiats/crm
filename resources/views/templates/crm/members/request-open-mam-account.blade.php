@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.Request Open PAMM/MAM Account') }}">
        <form class="form-horizontal" action="{{ route('store-request-open-mam-account') }}" method="POST"
            enctype="multipart/form-data">
            <div class="form-body">
                {{ csrf_field() }}

                <div class="form-group row {{ $errors->has('login_number') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="login_number">{{ __('content.login') }}</label>
                    <div class="col-md-9">
                        <select id="login_number" name="login_number" class="form-control selectpicker"
                            data-live-search="true" data-live-search-placeholder="{{ __('content.login') }}"
                            title="{{ __('content.login') }}">
                            <option value=''>{{ __('content.login') }}</option>
                            @foreach ($accounts as $account)
                                <option class="text-uppercase" value="{{ $account->id }}"
                                    @if (old('login_number') == $account->id) selected @endif>{{ $account->login }}</option>
                            @endforeach
                        </select>
                        @if ($errors->has('login_number'))
                            <span class="help-block">
                                <strong>{{ $errors->first('login_number') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('performance_fees') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control"
                        for="performance_fees">{{ __('content.performance_fees') }}</label>
                    <div class="col-md-9">
                        <div class="input-group">
                            <input type="string" name="performance_fees" value="{{ old('performance_fees') }}"
                                class="form-control" placeholder="{{ __('content.performance_fees') }}">
                            <div class="input-group-append">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                        @if ($errors->has('performance_fees'))
                            <span class="help-block">
                                <strong>{{ $errors->first('performance_fees') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('commission_fees') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="commission_fees">{{ __('content.commission_fees') }}</label>
                    <div class="col-md-9">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">US$</span>
                            </div>
                            <input type="text" name="commission_fees" value="{{ old('commission_fees') }}"
                                class="form-control" placeholder="{{ __('content.commission_fees') }}">
                        </div>
                        @if ($errors->has('commission_fees'))
                            <span class="help-block">
                                <strong>{{ $errors->first('commission_fees') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('frequency') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="frequency">{{ __('content.frequency') }}</label>
                    <div class="col-md-9">
                        <select id="frequency" name="frequency" class="form-control selectpicker" data-live-search="true"
                            data-live-search-placeholder="{{ __('content.frequency') }}"
                            title="{{ __('content.frequency') }}">
                            <option value=''>{{ __('content.frequency') }}</option>
                            <option value="3" @if (old('frequency') == '3') selected @endif>
                                {{ __('content.every_three_months') }}</option>
                            <option value="6" @if (old('frequency') == '6') selected @endif>
                                {{ __('content.every_six_months') }}</option>
                            <option value="12" @if (old('frequency') == '12') selected @endif>
                                {{ __('content.every_twelve_months') }}</option>
                        </select>
                        @if ($errors->has('frequency'))
                            <span class="help-block">
                                <strong>{{ $errors->first('frequency') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                @can('access_asic_regulation')
                    <div class="form-group row {{ $errors->has('certificate') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="certificate">{{ __('content.certificate') }}</label>
                        <div class="col-md-9">
                            <div class="custom-file">
                                <input type="file" id="certificate" name="certificate" class="custom-file-input">
                                <label class="custom-file-label" for="certificate">{{ __('content.choose_file') }}</label>
                                @if ($errors->has('certificate'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('certificate') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endcan

                <div class="form-group row {{ $errors->has('terms') ? ' has-error' : '' }}">
                    <div class="offset-md-3 col-md-9">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" value="1" class="custom-control-input font-weight-bold"
                                name="terms" id="terms" @if (old('terms')) checked @endif>
                            <label class="custom-control-label text-justify" for="terms">
                                <p>{{ __('content.mam_request_terms_content_1') }}</p>
                                <p><b>{{ __('content.mam_request_terms_content_2') }}</b></p>
                                <ul>
                                    <li>{{ __('content.mam_request_terms_content_3') }}</li>
                                    <li>{{ __('content.mam_request_terms_content_4') }}</li>
                                    <li>{{ __('content.mam_request_terms_content_5') }}</li>
                                    <li>{{ __('content.mam_request_terms_content_6') }}</li>
                                    <li>{{ __('content.mam_request_terms_content_7') }}</li>
                                    <li>{{ __('content.mam_request_terms_content_8') }}</li>
                                    <li>{{ __('content.mam_request_terms_content_9') }}</li>
                                </ul>
                            </label>
                        </div>
                        @if ($errors->has('terms'))
                            <span class="help-block">
                                <strong>{{ $errors->first('terms') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="offset-md-3 col-md-3">
                            <x-button type="submit" class="btn-loading">{{ __('content.request') }}</x-button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </x-page-card>

@endsection
