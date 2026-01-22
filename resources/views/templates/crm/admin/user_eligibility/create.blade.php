@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.create_user_eligibility')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form id="create-user-eligibility" class="form-horizontal"
                                action="{{ route('user-eligibilities.store') }}" method="POST">
                                {{ csrf_field() }}

                                <div class="form-body">
                                    <div class="form-group row {{ $errors->has('user_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="user_id">{{__('content.user_name')}}</label>
                                        <div class="col-md-9">
                                            <select id="user_id" name="user_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.user_name')}}" title="{{__('content.user_name')}}">
                                                <option value=''>{{__('content.user_name')}}</option>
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

                                    @foreach (range(1,$eleigibility_ques_count) as $num)
                                        @include('templates.crm.admin.user_eligibility.elig_fields')
                                    @endforeach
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
            </div>
        </div>
    </section>

@endsection
