@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly){{__('content.show') }} {{__('content.whitelabel') }} @else {{__('content.update') }} {{__('content.whitelabel') }}  @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" enctype="multipart/form-data"
                      action="{{ route('whitelabels.update', $whitelabel->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-body">

                        {{-- Name --}}
                        <div class="form-group row @error('name') has-error @enderror">
                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="name" name="name"
                                       value="{{ (old('name' ,  $whitelabel->name)) }}" class="form-control">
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

                                    @foreach($whitelabel->users as $whitelabelUser)
                                        <option value="{{$whitelabelUser->user->id}}" selected>
                                            {{ $whitelabelUser->user->first_name . ' ' . $whitelabelUser->user->last_name }}
                                        </option>
                                    @endforeach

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
                    @if (!$readonly)
                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit"
                                            class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

@endsection
