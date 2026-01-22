@extends('templates.crm.layout')
@section('content')

<div class="row">
    <div class="col-xl-12 col-lg-8 col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">{{__('content.webinar_leads')}}</h4>
            </div>
            <div class="card-content">
                <div class="card-body">
                    <form class="form-horizontal" action="{{ route('webinars-leads.update', $contact_leads->id) }}" method="POST">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}

                        <div class="form-body">
                            @if ($contact_leads->title)
                            <div class="form-group row">
                                <label class="col-md-3 label-control" for="title">{{__('content.title')}}</label>
                                <div class="col-md-9">
                                    <input class="form-control" disabled value="{{ $contact_leads->webinar->title }}" />
                                </div>
                            </div>
                            @endif

                            <div class="form-group row">
                                <label class="col-md-3 label-control" for="first_name">{{__('content.first_name')}}</label>
                                <div class="col-md-9">
                                    @if ($contact_leads->user_id)
                                    <input class="form-control" disabled value="{{  $contact_leads->user->first_name }}" />
                                    @endif
                                    @if ($contact_leads->guest_id)
                                    <input class="form-control" disabled value="{{  $contact_leads->webinarGuestUsers->first_name }}" />
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 label-control" for="last_name">{{__('content.last_name')}}</label>
                                <div class="col-md-9">
                                    @if ($contact_leads->user_id)
                                    <input class="form-control" disabled value="{{  $contact_leads->user->last_name }}" />
                                    @endif
                                    @if ($contact_leads->guest_id)
                                    <input class="form-control" disabled value="{{  $contact_leads->webinarGuestUsers->last_name }}" />
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 label-control" for="email">{{__('content.email')}}</label>
                                <div class="col-md-9">
                                    @if ($contact_leads->user_id)
                                    <input class="form-control" disabled value="{{  $contact_leads->user->email }}" />
                                    @endif
                                    @if ($contact_leads->guest_id)
                                    <input class="form-control" disabled value="{{  $contact_leads->webinarGuestUsers->email }}" />
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 label-control" for="phone">{{__('content.phone_number')}}</label>
                                <div class="col-md-9">
                                    @if ($contact_leads->user_id)
                                    <input class="form-control" disabled value="{{ $contact_leads->user->phone }}" />
                                    @endif
                                    @if ($contact_leads->guest_id)
                                    <input class="form-control" disabled value="{{  $contact_leads->webinarGuestUsers->mobile }}" />
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 label-control" for="city">{{__('content.city')}}</label>
                                <div class="col-md-9">
                                    @if ($contact_leads->user_id)
                                    <input class="form-control" disabled value="{{ $contact_leads->user->city }}" />
                                    @endif
                                    @if ($contact_leads->guest_id)
                                    <input class="form-control" disabled value="{{  $contact_leads->webinarGuestUsers->country->name}}" />
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="status">{{__('content.status')}}</label>
                                <div class="col-md-9">
                                    @foreach ($contact_leads::$statues as $statusId => $statusName)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} id="status_{{ $statusId  }}" class="custom-control-input" type="radio" name="status" value="{{ $statusId  }}" {{ $contact_leads->status == $statusId  ? "checked" : "" }}>
                                        <label class="custom-control-label" for="status_{{ $statusId  }}"> {{ $statusName }}</label>
                                    </div>
                                    @endforeach
                                    @if ($errors->has('status'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('status') }}</strong>
                                    </span>
                                    @endif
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
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
