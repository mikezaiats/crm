@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.show_manaf_lookup')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('manaf-banks.update', $manaf_bank->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-group row {{ $errors->has('manaf_bank_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="manaf_bank_id">{{__('content.manaf_bank_id')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="manaf_bank_id" name="manaf_bank_id" value="{{ (old('manaf_bank_id')) ?: $manaf_bank->manaf_bank_id }}" class="form-control">
                            @if ($errors->has('manaf_bank_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('manaf_bank_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('bank_name_en') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="bank_name_en">{{__('content.bank_name_en')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="bank_name_en" name="bank_name_en" value="{{ (old('bank_name_en')) ?: $manaf_bank->bank_name_en }}" class="form-control">
                            @if ($errors->has('bank_name_en'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('bank_name_en') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('bank_name_ar') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="bank_name_ar">{{__('content.bank_name_ar')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="bank_name_ar" name="bank_name_ar" value="{{ (old('bank_name_ar')) ?: $manaf_bank->bank_name_ar }}" class="form-control">
                            @if ($errors->has('bank_name_ar'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('bank_name_ar') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('bank_code') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="bank_code">{{__('content.bank_code')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="bank_code" name="bank_code" value="{{ (old('bank_code')) ?: $manaf_bank->bank_code }}" class="form-control">
                            @if ($errors->has('bank_code'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('bank_code') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
