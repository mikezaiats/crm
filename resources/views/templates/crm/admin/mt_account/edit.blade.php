@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.mt_account_details') }} @else {{__('content.edit_mt_account') }}  @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="edit-mt-account" class="form-horizontal" action="{{ route('mt-accounts.update', $mt_account->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="referrer" value="{{$referrer}}"/>

                    <div class="form-body">
                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="application_id">{{__('content.client_name')}}</label>
                            <div class="col-md-9">
                                <input type="text" value="{{ $mt_account->application->mainUser->full_name }}" class="form-control" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="login">{{ __('content.mt_login') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="login" class="form-control" value="{{ $mt_account->login }}" disabled>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('mt_group_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="mt_group_id">
                                {{__('content.mt_group')}}
                            </label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }}
                                    id="mt_group_id"
                                    name="mt_group_id"
                                    class="form-control selectpicker ajax-api-selectpicker"
                                    data-live-search="true"
                                    data-abs-ajax-url="{{ route('get-groups-by-type') }}"
                                    title="{{ __('content.mt_group') }}">

                                    @if ($mt_account->mtGroup)
                                        <option value="{{ $mt_account->mt_group_id }}" selected>{{ $mt_account->mtGroup->name }}</option>
                                    @endif
                                </select>

                                @if ($errors->has('mt_group_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('mt_group_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if ($has_covering)
                            <div class="form-group row {{ $errors->has('covered_mt_accounts') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="should_create_version">
                                    {{__('content.covered_mt_accounts')}}
                                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                    title="{{ __('content.covered_mt_accounts_description' , [ 'login' => $mt_account->login]) }}"></i>
                                </label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }}
                                        id="covered_mt_accounts"
                                        name="covered_mt_accounts[]" multiple
                                        class="form-control selectpicker ajax-api-selectpicker"
                                        data-live-search="true"
                                        data-abs-ajax-url="{{ route('get-mt-accounts-by-server-id', ['server_id' => $mt_account->mtGroup->trading_server_id]) }}"
                                        title="{{ __('content.covered_mt_accounts') }}">

                                        @foreach ($covering_mt_account_ids as $sId => $sName)
                                            <option value="{{ $sId }}" selected>{{ $sName }}</option>
                                        @endforeach
                                    </select>

                                    @if ($errors->has('covered_mt_accounts'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('covered_mt_accounts') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('fifty_covered_symbol_ids') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="should_create_version">
                                    {{__('content.fifty_covered_symbol_ids')}}
                                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                    title="{{ __('content.fifty_covered_symbol_ids_description' , [ 'login' => $mt_account->login]) }}"></i>
                                </label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }}
                                        id="fifty_covered_symbol_ids"
                                        name="fifty_covered_symbol_ids[]" multiple
                                        class="form-control selectpicker ajax-api-selectpicker"
                                        data-live-search="true"
                                        data-abs-ajax-url="{{ route('get-symbols-by-name') }}"
                                        title="{{ __('content.fifty_covered_symbol_ids') }}">

                                        @foreach ($selected_fifty_covered_symbols as $sId => $sName)
                                            <option value="{{ $sId }}" selected>{{ $sName }}</option>
                                        @endforeach
                                    </select>

                                    @if ($errors->has('fifty_covered_symbol_ids'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('fifty_covered_symbol_ids') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('excluded_symbol_ids') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="should_create_version">
                                    {{__('content.excluded_symbol_ids')}}
                                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                    title="{{ __('content.excluded_symbol_ids_description' , [ 'login' => $mt_account->login]) }}"></i>
                                </label>

                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }}
                                        id="excluded_symbol_ids"
                                        name="excluded_symbol_ids[]" multiple
                                        class="form-control selectpicker ajax-api-selectpicker"
                                        data-live-search="true"
                                        data-abs-ajax-url="{{ route('get-symbols-by-name') }}"
                                        title="{{ __('content.excluded_symbol_ids') }}">

                                        @foreach ($selected_excluded_symbols as $sId => $sName)
                                            <option value="{{ $sId }}" selected>{{ $sName }}</option>
                                        @endforeach
                                    </select>

                                    @if ($errors->has('excluded_symbol_ids'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('excluded_symbol_ids') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>

                    @if (!$readonly && $has_covering)
                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

@endsection
