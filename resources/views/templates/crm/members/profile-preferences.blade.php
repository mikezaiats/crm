@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    <x-page-card title="{{ __('content.my_account') }}">
        @slot('prepend')
            @include('templates.crm.partials.view-profile-tabs')
        @endslot

        <form class="form-horizontal" enctype="multipart/form-data" action="{{ route('store-profile-preferences') }}"  method="POST">
            <div class="form-body">
                @method('PUT')
                @csrf

                <div class="form-group row @error('language_id') has-error @enderror">
                    <label class="col-md-3 label-control" for="language_id">
                        {{ __('content.language') }}
                        <i data-title="tooltip" data-placement="top" data-original-title="{{ __('content.language_note') }}"
                            class="la la-question-circle text-info"></i>
                    </label>

                    @if ($languages)
                        <div class="col-md-6">
                            <select name="language_id" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.language') }}"
                                title="{{ __('content.language') }}">
                                <option value="">{{ __('content.language') }}</option>
                                @foreach ($languages as $langId => $localeName)
                                    <option value="{{ $langId }}"
                                        @if (old('language_id') == $langId) selected @elseif(auth()->user()?->pref_lang == $langId)
                                    selected @endif>
                                        {{ $localeName }}</option>
                                @endforeach
                            </select>
                            @error('language_id')
                                <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    @endif
                </div>

                <div class="form-group row @error('timezone_id') has-error @enderror">
                    <label class="col-md-3 label-control" for="timezone_id">
                        {{ __('content.time_zone') }}
                        <i data-title="tooltip" data-placement="top"
                            data-original-title="{{ __('content.timezone_note') }}"
                            class="la la-question-circle text-info"></i>
                    </label>
                    <div class="col-md-6">
                        <select name="timezone_id" class="form-control selectpicker" data-live-search="true"
                            data-live-search-placeholder="{{ __('content.time_zone') }}"
                            title="{{ __('content.time_zone') }}">
                            <option value="">{{ __('content.time_zone') }}</option>
                            @foreach ($timezones as $id => $name)
                                <option value="{{ $id }}"
                                    @if (old('timezone_id') == $id) selected @elseif(auth()->user()?->timezone_id == $id)
                                selected @endif>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                        @error('timezone_id')
                            <span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                @can('access-account-manager-account')
                    <div class="form-group row @error('sales') has-error @enderror">
                        <label class="col-md-3 label-control" for="sales">
                            {{ __('content.preferences') }}
                        </label>
                        <div class="col-md-6">
                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="display_account_manager_widget" class="custom-control-input"
                                    id="display_account_manager_widget" name="sales[]"
                                    @if (in_array('display_account_manager_widget', data_get($preferences, 'global.sales', []))) checked @endif>
                                <label class="custom-control-label text-capitalize" for="display_account_manager_widget">
                                    {{ __('content.account_manager_card') }}
                                </label>
                            </div>

                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="receive_team_notifications"
                                    class="custom-control-input" id="receive_team_notifications"
                                    name="sales[]"
                                    @if (in_array('receive_team_notifications', data_get($preferences , 'global.sales' , []))) checked @endif />
                                <label class="custom-control-label text-capitalize" for="receive_team_notifications">
                                    {{ __('content.receive_team_notifications') }}
                                </label>
                            </div>
                         </div>
                    </div>
                @endcan

                <div class="form-group row @error('notification_subscription') has-error @enderror">
                    <label class="col-md-3 label-control" for="notification_subscription">
                        {{ __('content.notifications') }}
                    </label>
                    <div class="col-md-6">
                        @foreach ($subscription_keys as $key)
                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="{{ $key }}" class="custom-control-input"
                                    id="{{ $key }}" name="notification_subscription[]"
                                    @if (in_array($key, data_get($preferences, 'global.notification_subscription', []))) checked @endif>
                                <label class="custom-control-label text-capitalize" for="{{ $key }}">
                                    {{ __('content.' . $key) }}
                                </label>
                            </div>
                            @if ($errors->has($key))
                                <span class="help-block">
                                    <strong>{{ $errors->first($key) }}</strong>
                                </span>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-3 offset-md-3">
                        <x-button type="submit">{{ __('content.update') }}</x-button>
                    </div>
                </div>
            </div>
        </form>
    </x-page-card>

@endsection
