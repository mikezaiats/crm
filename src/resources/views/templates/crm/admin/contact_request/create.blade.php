@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_contact_request')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal " action="{{ route('contact-requests.store') }}" method="POST">
                    {{ csrf_field() }}
                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="name" name="name" value="{{ old('name')}}" class="form-control">
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('contact_request_subject_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="contact_request_subject_id">{{__('content.subject')}}</label>
                            <div class="col-md-9">
                                <select id="subject" name="contact_request_subject_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.subject')}}" title="{{__('content.subject')}}">
                                    <option value="">{{ __('content.subject') }}</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{$subject->id}}" @if(old('contact_request_subject_id') == $subject->id) selected @endif>{{$subject->subject}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('contact_request_subject_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('contact_request_subject_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('email') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="email">{{__('content.email')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="email" name="email" value="{{ old('email')}}" class="form-control">
                                @if ($errors->has('email'))
                                    <span class="help-block">
                                        {{ $errors->first('email') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('phone') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="phone">{{__('content.phone_number')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="phone" name="phone" value="{{ old('phone')}}" class="form-control">
                                @if ($errors->has('phone'))
                                    <span class="help-block">
                                        {{ $errors->first('phone') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row {{ $errors->has('contact_time') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="contact_time">{{__('content.contact_time')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="contact_time" name="contact_time" value="{{ old('contact_time')}}"
                                    class="form-control">
                                @if ($errors->has('contact_time'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('contact_time') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>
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
