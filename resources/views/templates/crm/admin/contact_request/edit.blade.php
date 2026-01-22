@extends('templates.crm.layout')
@section('content')

    <div class="row">
        <div class="col-xl-9 col-lg-8 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{__('content.contact_request')}}</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <form class="form-horizontal" action="{{ route('contact-requests.update', $contact_request->id) }}" method="POST">
                            {{ csrf_field() }}
                            {{ method_field('PUT') }}

                            <div class="form-body">
                                <div class="form-group row">
                                    <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                    <div class="col-md-9">
                                        <input class="form-control" disabled value="{{  $contact_request->name }}" />
                                    </div>
                                </div>

                                @if ($contact_request->email)
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control" for="email">{{__('content.email')}}</label>
                                        <div class="col-md-9">
                                            <input class="form-control" disabled value="{{  $contact_request->email }}" />
                                        </div>
                                    </div>
                                @endif

                                @if ($contact_request->phone)
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control" for="phone">{{__('content.phone_number')}}</label>
                                        <div class="col-md-9">
                                            <input class="form-control" disabled value="{{ $contact_request->phone }}" />
                                        </div>
                                    </div>
                                @endif

                                @if ($contact_request->country_id)
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control" for="phone">{{__('content.country')}}</label>
                                        <div class="col-md-9">
                                            <input class="form-control" disabled value="{{ $contact_request->country_id ? $contact_request->country->name : '-'}}" />
                                        </div>
                                    </div>
                                @endif

                                @if ($contact_request->message)
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control" for="phone">{{__('content.message')}}</label>
                                        <div class="col-md-9">
                                            <textarea rows="3" class="form-control" disabled>{{ $contact_request->message }}</textarea>
                                        </div>
                                    </div>
                                @endif

                                <div class="form-group row">
                                    <label class="col-md-3 label-control" for="contact_time">{{__('content.contact_time')}}</label>
                                    <div class="col-md-9">
                                        <input class="form-control" disabled value="{{ $item->contact_time ?? __('content.any_time') }}" />
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="status">{{__('content.status')}}</label>
                                    <div class="col-md-9">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }} id="status_1" class="custom-control-input" type="radio" name="status" value="1" {{ $contact_request->status == '1' ? "checked" : "" }}>
                                            <label class="custom-control-label" for="status_1"> {{__('content.contacted')}}</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }} id="status_0" class="custom-control-input" type="radio" name="status" value="0" {{ $contact_request->status == '0' ? "checked" : "" }}>
                                            <label class="custom-control-label" for="status_0"> {{__('content.not_contacted')}}</label>
                                        </div>
                                        @if ($errors->has('status'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('status') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @if (!$readonly)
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
        </div>
        <div class="col-xl-3 col-lg-4 col-12">
            @include('templates.crm.partials.comments')
        </div>
    </div>

@endsection
