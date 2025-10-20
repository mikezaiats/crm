@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_user')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-user" class="form-horizontal" action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="form-body">

                        <div class="form-group row {{ $errors->has('user_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="user_id">{{__('content.assign_to')}}</label>
                            <div class="col-md-9">
                                <select id="user_id" name="user_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.assign_to')}}" title="{{__('content.assign_to')}}">
                                    <option value=''>{{ __('content.assign_to') }}</option>
                                    @foreach($users as $user)
                                        <option value="{{$user->id}}" @if(old('user_id') == $user->id) selected @endif>
                                            {{ $user->first_name }} {{ $user->last_name ?? '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('user_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('user_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        @include('templates.crm.admin.user.user_fields', ['errors' => $errors])
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
