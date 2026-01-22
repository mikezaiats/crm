@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.bulk_sms')}}</h4>
        </div>

        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" id="notification-filter" action="{{ route('bulk-sms.send-sms') }}"
                      method="POST">
                    <div class="form-body">
                        @csrf

                        <div class="form-group row {{ $errors->has('clients') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="clients">{{ __('content.mobile_numbers') }}</label>
                            <div class="col-md-9">
                                <textarea id="clients" name="clients" class="form-control" placeholder="{{ __('content.mobile_numbers_note') }}" rows="8">{{ old('clients') }}</textarea>
                                @if ($errors->has('clients'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('clients') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('message') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="message">{{ __('content.message') }}</label>
                            <div class="col-md-9">
                                <textarea id="message" name="message" class="form-control" placeholder="{{ __('content.message_length_sms_note') }}" rows="5">{{ old('message') }}</textarea>
                                @if ($errors->has('message'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('message') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.send') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
