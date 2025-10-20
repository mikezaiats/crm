@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.change_leverage') }}">
        <form class="form-horizontal" action="{{ route('store-change-leverage', $mt_account->id) }}" method="POST" enctype="multipart/form-data">
            <div class="form-body">
                {{ method_field('PUT') }}
                {{ csrf_field() }}

                <div class="form-group row {{ $errors->has('login') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="login">{{ __('content.mt_login') }}</label>
                    <div class="col-md-6">
                        <input readonly class="form-control" name="login" id="login" value="{{ $mt_account->login }}" />
                        @if ($errors->has('login'))
                            <span class="help-block"><strong>{{ $errors->first('login') }}</strong></span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('leverage') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="leverage">{{ __('content.leverage') }}</label>
                    <div class="col-md-6">
                        <select class="form-control selectpicker" name="leverage" id="leverage"
                            data-live-search="true" data-live-search-placeholder="{{ __('content.leverage') }}"
                            title="{{ __('content.leverage') }}">
                            <option value=''>{{ __('content.leverage') }}</option>
                            @foreach ($leverages as $l)
                                <option value="{{ $l }}"
                                        @selected(old('leverage') == $l)
                                        @if ($current_leverage == $l) disabled @endif>
                                    1:{{ $l }}
                                </option>
                            @endforeach
                        </select>
                        @if ($errors->has('leverage'))
                            <span class="help-block">
                                <strong>{{ $errors->first('leverage') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                @can('access-jsc-regulation')
                    <div class="form-group row {{ $errors->has('terms2') ? ' has-error' : '' }}">
                        <div class="offset-md-3 col-md-6">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input font-weight-bold"
                                       name="terms2" id="terms2" @if (old('terms2')) checked @endif>
                                @php
                                    $leverage_ackn = null;
									if (in_array('leverage-acknowledgement', $leverage_terms)) {
										$leverage_ackn = asset(
											'storage/account-forms/' .
												$leverage_terms['leverage-acknowledgement'],
										);
									}
                                @endphp

                                <label class="custom-control-label" for="terms2"> {!! __('content.change_leverage_jo_confirm2', [
                                        'URL' => $leverage_ackn,
                                    ]) !!}</label>
                            </div>
                            @if ($errors->has('terms2'))
                                <span class="help-block">
                                        <strong>{{ $errors->first('terms2') }}</strong>
                                    </span>
                            @endif
                        </div>
                    </div>
                @endcan

                <div class="form-group row {{ $errors->has('terms') ? ' has-error' : '' }}">
                    <div class="offset-md-3 col-md-6">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" value="1" class="custom-control-input font-weight-bold" name="terms" id="terms" @if (old('terms')) checked @endif>
                            @if($is_dynamic_leverage)
                                <label class="custom-control-label" for="terms">
                                    <ul class="mb-0 pl-2">
                                        <li>
                                            <p class="small">
                                                {!! __('content.dynamic_leverage_disclaimer_request_change_1', [
												'TERMS_LINK' => array_key_exists('dynamic-leverage-terms-and-conditions', $leverage_terms)
													? asset('storage/account-forms/' . $leverage_terms['dynamic-leverage-terms-and-conditions'])
													: '',
											]) !!}
                                            </p>
                                        </li>
                                        <li>
                                            <p class="small">
                                                {!! __('content.dynamic_leverage_disclaimer_request_change_2', [
												'TERMS_LINK' => array_key_exists('dynamic-leverage-terms-and-conditions', $leverage_terms)
													? asset('storage/account-forms/' . $leverage_terms['dynamic-leverage-terms-and-conditions'])
													: '',
											]) !!}
                                            </p>
                                        </li>
                                    </ul>
                                </label>
                            @else
                                @php
                                    $leverage_cg_term = null;
									if (array_key_exists('leverage-change-terms', $leverage_terms)) {
										$leverage_cg_term = asset(
											'storage/account-forms/' . $leverage_terms['leverage-change-terms'],
										);
									}
                                @endphp

                                <label class="custom-control-label" for="terms">
                                    @can('access-jsc-regulation')
                                        {!! __('content.change_leverage_jo_confirm', [
											'URL' => $leverage_cg_term,
										]) !!}
                                    @else
                                        {!! __('content.change_leverage_confirm', [
											'URL' => $leverage_cg_term,
										]) !!}
                                    @endcan
                                </label>
                            @endif
                        </div>
                        @if ($errors->has('terms'))
                            <span class="help-block">
                                <strong>{{ $errors->first('terms') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <div class="row">
                    <div class="offset-md-3 col-md-6">
                        <x-button type="submit" class="btn-loading">
                            @if($is_dynamic_leverage)
                                {{ __('content.submit') }}
                            @else
                                {{ __('content.request') }}
                            @endif
                        </x-button>
                    </div>
                </div>
            </div>
        </form>
    </x-page-card>

@endsection
