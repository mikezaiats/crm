@extends('templates.crm.layout')
@section('content')

    <div class="row">
        <div class="col-xl-9 col-lg-8 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{__('content.campaign_leads_temporary')}}</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <form class="form-horizontal" action="{{ route('campaign-leads-temporary.update', $contact_leads->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-body">
                                @if ($contact_leads->campaign_name)
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control" for="campaign_name">{{__('content.campaign_name')}}</label>
                                        <div class="col-md-9">
                                            <input class="form-control" disabled value="{{ $contact_leads->campaign_name }}" />
                                        </div>
                                    </div>
                                @endif

                                <div class="form-group row">
                                    <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                    <div class="col-md-9">
                                        <input class="form-control" disabled value="{{  $contact_leads->name }}" />
                                    </div>
                                </div>

                                @if ($contact_leads->email)
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control" for="email">{{__('content.email')}}</label>
                                        <div class="col-md-9">
                                            <input class="form-control" disabled value="{{  $contact_leads->email }}" />
                                        </div>
                                    </div>
                                @endif

                                @if ($contact_leads->phone)
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control" for="phone">{{__('content.phone_number')}}</label>
                                        <div class="col-md-9">
                                            <input class="form-control" disabled value="{{ $contact_leads->phone }}" />
                                        </div>
                                    </div>
                                @endif

                                @if ($contact_leads->city)
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control" for="city">{{__('content.city')}}</label>
                                        <div class="col-md-9">
                                            <input class="form-control" disabled value="{{ $contact_leads->city }}" />
                                        </div>
                                    </div>
                                @endif

                                @if ($contact_leads->country_id)
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control" for="country_id">{{__('content.country')}}</label>
                                        <div class="col-md-9">
                                            <input class="form-control" disabled value="{{ $contact_leads->country->name }}" />
                                        </div>
                                    </div>
                                @endif

                                @if ($contact_leads->ip_address)
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control" for="ip_address">{{__('content.ip_address')}}</label>
                                        <div class="col-md-9">
                                            <input class="form-control" disabled value="{{ $contact_leads->ip_address }}" />
                                        </div>
                                    </div>
                                @endif

                                @if ($contact_leads->referral_id)
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control" for="referral_id">{{__('content.referral')}}</label>
                                        <div class="col-md-9">
                                            <input class="form-control" disabled value="{{ $contact_leads->referral_id }}" />
                                        </div>
                                    </div>
                                @endif

                                @if (isset($contact_leads->application_type))
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control" for="app_type">{{__('content.app_type')}}</label>
                                        <div class="col-md-9">
                                            <input class="form-control" disabled value="{{ $contact_leads::$app_types[$contact_leads->application_type] }}" />
                                        </div>
                                    </div>
                                @endif

                                @if ($referral_link)
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control" for="referral_link">{{__('content.referral_link')}}</label>
                                        <div class="col-md-9">
                                            <div class="input-group">
                                                <input type="text"  disabled class="form-control" value="{{ $referral_link }}">
                                                <div class="input-group-prepend">
                                                    <a title="{{ __('content.copy') }}" data-placement="top" data-title="tooltip"
                                                        data-clipboard-text="{{ $referral_link }}"
                                                        href="#" class="input-group-text bg-dark text-white copy-clipboard"><i class="las la-copy"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="form-group row">
                                    <label class="col-md-3 label-control" for="utm_data">{{__('content.utm_data')}}</label>
                                    <div class="col-md-9">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-bordered mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>{{ __('content.key') }}</th>
                                                        <th>{{ __('content.value') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if ($contact_leads->utm_data && is_array($contact_leads->utm_data))
                                                        @foreach ($contact_leads->utm_data as $key => $value)
                                                            <tr>
                                                                <td>{{ $loop->iteration }}</td>
                                                                <td>{{ str_replace('_', ' ', $key) }}</td>
                                                                <td>{{ $value }}</td>
                                                            </tr>
                                                        @endforeach
                                                    @else
                                                        <tr>
                                                            <td colspan="3">{{ __('content.no_data_available') }}</td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="status">{{__('content.status')}}</label>
                                    <div class="col-md-9">
                                        @foreach ($contact_leads::$statues as $statusId => $statusName)
                                            <div class="custom-control custom-radio custom-control">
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

        <div class="col-xl-3 col-lg-4 col-12">
            @include('templates.crm.partials.comments')
        </div>
    </div>

@endsection
