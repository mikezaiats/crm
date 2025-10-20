@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.assign_contact')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form id="edit-contacts" class="form-horizontal" action="{{ route('institutional-contact-requests.save-assign', $contact->id) }}" method="POST" enctype="multipart/form-data">
                                <div class="form-body">
                                    {{ csrf_field() }}
                                    {{ method_field('PUT') }}

                                    <div class="form-group row {{ $errors->has('assigned_user_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="assigned_user_id">{{__('content.account_manager')}}</label>
                                        <div class="col-md-9">
                                            <select id="assigned_user_id" name="assigned_user_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.account_manager')}}" title="{{__('content.account_manager')}}">
                                                <option value="">{{ __('content.account_manager') }}</option>
                                                @foreach($user_ids as $user_id)
                                                    <option value="{{$user_id->user->first()->id}}" @if(old('assigned_user_id') == $user_id->user->first()->id || empty(old('assigned_user_id')) && $contact->assigned_user_id == $user_id->user->first()->id)  selected @endif>{{$user_id->user->first()->first_name}} {{$user_id->user->first()->last_name}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('assigned_user_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('assigned_user_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="form-actions">
                                        <div class="form-group">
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
            </div>
        </div>
    </section>

@endsection
