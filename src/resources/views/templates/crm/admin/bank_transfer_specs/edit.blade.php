@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show') }} @else {{__('content.edit') }} @endisset {{__('content.bank_transfer_specs')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('bank-trans-specs.update', $bank_specs->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}

                        <div class="form-group row {{ $errors->has('country_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="country_id">{{ __('content.country') }}</label>
                            <div class="col-md-9">
                                <select {{ $readonly }} id="country_id" name="country_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}" title="{{ __('content.country') }}">
                                    <option value="">{{ __('content.country') }}</option>
                                    @foreach($countries as $country)
                                        <option
                                            @if (old('country_id') == $bank_specs->id)
                                                selected
                                                @elseif ($bank_specs->country_id == $country->id)
                                                selected
                                                @endif
                                             value="{{$country->id}}">
                                            {{ $country->name }}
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

                        <div class="form-group row {{ $errors->has('account_number') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="account_number">{{ __('content.account_number') }}</label>
                            <div class="col-md-9">
                                @foreach ($statuses as $status_key => $status_name)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly }} id="accou }}nt_number_{{$status_key}}" class="custom-control-input" type="radio" name="account_number" value="{{ $status_key }}"
                                               @if ((old('account_number') && old('account_number') == $status_key)) checked @elseif ($bank_specs->account_number == $status_key) checked @endif/>
                                        <label class="custom-control-label" for="account_number_{{$status_key}}"> {{ $status_name }}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('account_number'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('account_number') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('swift_code') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="account_number">{{ __('content.swift_code') }}</label>
                            <div class="col-md-9">
                                @foreach ($statuses as $status_key => $status_name)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly }} id="swift_code_{{$status_key}}" class="custom-control-input" type="radio" name="swift_code" value="{{ $status_key }}"
                                            @if ((old('swift_code') && old('swift_code') == $status_key)) checked @elseif ($bank_specs->swift_code == $status_key) checked @endif/>
                                        <label class="custom-control-label" for="swift_code_{{$status_key}}"> {{ $status_name }}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('swift_code'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('swift_code') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('bsb_code') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="bsb_code">
										{{ __('content.bsb_code') }}
										<i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" title="{{ __('content.bsb_code_tip') }}"></i>
									</label>
                            <div class="col-md-9">
                                @foreach ($statuses as $status_key => $status_name)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly }} id="bsb_code_{{$status_key}}" class="custom-control-input" type="radio" name="bsb_code" value="{{ $status_key }}"
                                            @if ((old('bsb_code') && old('bsb_code') == $status_key)) checked @elseif ($bank_specs->bsb_code == $status_key) checked @endif/>
                                        <label class="custom-control-label" for="bsb_code_{{$status_key}}"> {{ $status_name }}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('bsb_code'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('bsb_code') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('iban') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="account_number">{{ __('content.iban') }}</label>
                            <div class="col-md-9">
                                @foreach ($statuses as $status_key => $status_name)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly }} id="iban_{{$status_key}}" class="custom-control-input" type="radio" name="iban" value="{{ $status_key }}"
                                        @if ((old('iban') && old('iban') == $status_key)) checked @elseif ($bank_specs->iban == $status_key) checked @endif/>
                                        <label class="custom-control-label" for="iban_{{$status_key}}"> {{ $status_name }}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('iban'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('iban') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('routing') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="routing">{{ __('content.routing') }}</label>
                            <div class="col-md-9">
                                @foreach ($statuses as $status_key => $status_name)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly }} id="routing_{{$status_key}}" class="custom-control-input" type="radio" name="routing" value="{{ $status_key }}"
                                               @if ((old('routing') && old('routing') == $status_key)) checked @elseif ($bank_specs->routing == $status_key) checked @endif/>
                                        <label class="custom-control-label" for="routing_{{$status_key}}"> {{ $status_name }}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('routing'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('routing') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if (!$readonly)
                            <div class="form-actions">
                                <div class="row">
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
