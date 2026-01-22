@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_ib_offers')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('ib-offers.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        <input type="hidden" name="referrer" value="{{ ($referrer ?? '') }}"/>

                        <div class="form-group row {{ $errors->has('application_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="application_id">{{__('content.user_name')}}</label>
                            <div class="col-md-9">
                                <select id="application_id" name="application_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.user_name')}}" title="{{__('content.user_name')}}">
                                    <option value="">{{ __('content.user_name') }} *</option>
                                    @foreach($applications as $app)
                                        <option value="{{$app->id}}"
                                            @if(old('application_id') == $app->id
                                            || empty(old('application_id')) && $selected_app_id == $app->id)
                                                selected
                                            @endif
                                            >
                                            @foreach($app->user as $user)
                                                {{ $loop->first ? '' : ', ' }}
                                                {{ $user->first_name }} {{ $user->last_name ?? '' }}
                                            @endforeach
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('application_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('application_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('mt_account_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="mt_account_id">{{__('content.mt_login')}}</label>
                            <div class="col-md-9">
                                <select id="mt_account_id" name="mt_account_id" value="{{ old('mt_account_id')}}"
                                    class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.mt_login')}}" title="{{__('content.mt_login')}}">
                                    <option value="">{{ __('content.mt_login') }}</option>
                                    @foreach($mt_accounts as $mt_account_id)
                                        <option @if (old('mt_account_id') == $mt_account_id->id) selected @endif value="{{$mt_account_id->id}}">{{$mt_account_id->login}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('mt_account_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('mt_account_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('offer_document') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="offer_document">{{__('content.offer_document') }} *</label>
                            <div class="col-md-9">
                                <div class="custom-file">
                                    <input type="file" id="offer_document" name="offer_document" value="{{ old('offer_document')}}" class="custom-file-input">
                                    <label class="custom-file-label" for="offer_document">{{ __('content.choose_file') }}</label>
                                </div>
                                @if ($errors->has('offer_document'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('offer_document') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('accounts_limit') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="accounts_limit">{{__('content.accounts_limit') }} *</label>
                            <div class="col-md-9">
                                <input type="text" id="accounts_limit" name="accounts_limit" value="{{ old('accounts_limit') ?? '999' }}" class="form-control">
                                @if ($errors->has('accounts_limit'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('accounts_limit') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
