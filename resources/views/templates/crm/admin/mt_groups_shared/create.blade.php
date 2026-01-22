@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.assign_shared_group')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('mt-groups-shared.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row {{ $errors->has('application_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="application_id">{{__('content.username')}}</label>
                            <div class="col-md-9">
                                <select id="application_id" name="application_id" value="{{ old('application_id')}}"
                                    class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.username')}}" title="{{__('content.username')}}">
                                    <option value="">{{ __('content.username') }}</option>
                                    @foreach($users as $user)
                                        <option @if (old('application_id') == $user->application_id) selected @endif value="{{$user->application_id}}">
                                            {{ $user->first_name }} {{ $user->last_name ?? '' }}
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
                                    @foreach($mt_accounts as $mt_account_id => $mt_asccount_login)
                                        <option @if (old('mt_account_id') == $mt_account_id) selected @endif value="{{$mt_account_id}}">{{$mt_asccount_login}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('mt_account_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('mt_account_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('mt_group_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="mt_group_id">{{__('content.mt_group')}}</label>
                            <div class="col-md-9">
                                <select id="mt_group_id" name="mt_group_id" value="{{ old('mt_group_id')}}" class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{__('content.mt_group')}}" title="{{__('content.mt_group')}}">
                                    <option value="">{{ __('content.mt_group') }}</option>
                                    @foreach($mt_groups as $mt_group_id => $mt_group_name)
                                        <option @if (old('mt_group_id') == $mt_group_id) selected @endif value="{{$mt_group_id}}">{{$mt_group_name}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('mt_group_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('mt_group_id') }}</strong>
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
