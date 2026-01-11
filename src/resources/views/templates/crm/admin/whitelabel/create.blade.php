@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.whitelabel')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" enctype="multipart/form-data"
                      action="{{ route('whitelabels.store') }}" method="POST">
                    @csrf

                    <div class="form-body">

                        {{-- Name --}}
                        <div class="form-group row @error('name') has-error @enderror">
                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="name" name="name" placeholder="{{__('content.name')}}"
                                       value="{{ (old('name')) }}" class="form-control">
                                @error('name')
                                <span class="help-block">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                @enderror
                            </div>
                        </div>

                              {{-- Users --}}
                        <div class="form-group row @error('user_id') has-error @enderror">
                            <label class="col-md-3 label-control" for="users_ids">{{__('content.users')}}</label>
                            <div class="col-md-9">
                                <select id="user_id" name="user_id[]"
                                        ajax-name="user_id"
                                        class="form-control ajax-selectpicker"
                                        data-live-search="true" data-live-search-placeholder="{{__('content.users')}}"
                                        title="{{__('content.users')}}" multiple>

                                    @if(Session::get('users'))
                                        <option value="{{Session::get('users')->id}}" selected>
                                            {{ Session::get('users')->first_name . ' ' . Session::get('users')->last_name }}
                                        </option>
                                    @endif
                                </select>
                                @error('user_id')
                                <span class="help-block">
                                        <strong>{{ $message}}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                    </div>

                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit"
                                        class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
