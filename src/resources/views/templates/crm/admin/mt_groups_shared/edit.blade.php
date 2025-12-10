@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.update_assign_shared_group')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('mt-groups-shared.update', $shared_group->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}

                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="application_id">{{__('content.username')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="application_id" class="form-control" value="{{ $shared_group->application->mainUser->full_name }}" disabled>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('mt_account_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="mt_account_id">{{__('content.mt_login')}}</label>
                            <div class="col-md-9">
                                <select id="mt_account_id" name="mt_account_id" value="{{ old('mt_account_id')}}"
                                        class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.mt_login')}}" title="{{__('content.mt_login')}}">
                                    <option value="">{{ __('content.mt_login') }}</option>
                                    @foreach($mt_accounts as $mt_account_id => $mt_login)
                                        <option @if (old('mt_account_id') == $mt_account_id || $mt_account_id == $shared_group->mt_account_id)
                                            selected
                                        @endif value="{{$mt_account_id}}">{{$mt_login}}</option>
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
                                <select id="mt_group_id" name="mt_group_id" value="{{ old('mt_group_id')}}" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.mt_group')}}" title="{{__('content.mt_group')}}">
                                    <option value="">{{ __('content.mt_group') }}</option>
                                    @foreach($mt_groups as $mt_group_id => $mt_group_name)
                                        <option @if (old('mt_group_id') == $mt_group_id || $mt_group_id == $shared_group->mt_group_id )
                                                    selected
                                            @endif value="{{$mt_group_id}}">
                                                {{$mt_group_name}}
                                        </option>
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
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
