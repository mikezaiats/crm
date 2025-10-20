@extends('templates.crm.client-layout')
@section('content')

    @php
        $time_zone = null;
        $last_ip = $user->application->mainUser->latestLogin?->ip_address;
        if ($last_ip) {
            $geo_location = LocationHelper::get($last_ip);
            if ($geo_location && isset($geo_location->time_zone)) {
                $time_zone = $geo_location->time_zone?->name;
            }
        }
    @endphp

    <x-page-card title="{{ __('content.request_a_call') }}">
        <form id="user-request-call" class="form-horizontal" enctype="multipart/form-data"
            action="{{ route('store-call-request') }}" method="POST">
            <div class="form-body">
                {{ csrf_field() }}
                <input type="hidden" id="user_timezone" name="text" value="{{ $time_zone }}" />

                <div class="form-group row {{ $errors->has('date') ? ' has-error' : '' }} group request_date">
                    <label for="group" class="col-md-3 label-control">{{ __('content.created_at') }}</label>
                    <div class="col-md-6" id="request_date">
                        <input id="requested_date" required type="text" name="date" value="{{ old('date') }}"
                            class="form-control datetpicker-next">
                        @if ($errors->has('date'))
                            <span class="help-block">
                                <strong>{{ $errors->first('date') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
                <div class="form-group row {{ $errors->has('time') ? ' has-error' : '' }} group">
                    <label for="group" class="col-md-3 label-control">{{ __('content.time') }}</label>
                    <div class="col-md-6">
                        <select name="time" id="request_time"
                            data-none-results-text="{{ __('content.no_results_available') }}"
                            data-none-selected-text="{{ __('content.nothing_selected') }}"
                            class="form-control selectpicker" required></select>
                    </div>
                </div>

                <div class="form-actions">
                    <div class="row">
                        <div class="offset-md-3 col-md-3">
                            <x-button type="submit">{{ __('content.request_a_call') }}</x-button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </x-page-card>
@endsection
