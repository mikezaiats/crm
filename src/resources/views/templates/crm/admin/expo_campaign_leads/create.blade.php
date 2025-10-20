@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create') }} {{__('content.expo_campaign_lead')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('expo-campaign-leads.store') }}" method="POST">
                    {{ csrf_field() }}

                    <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="name">{{__('content.name') }}  </label>
                        <div class="col-md-9">
                            <input type="text" id="name" name="name" value="{{ old('name')}}" class="form-control" placeholder="{{__('content.name') }}">
                            @if ($errors->has('name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('name') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('email') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="email">{{__('content.email') }}  </label>
                        <div class="col-md-9">
                            <input type="text" id="email" name="email" value="{{ old('email')}}" class="form-control" placeholder="{{__('content.email') }}">
                            @if ($errors->has('email'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('email') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('phone') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="phone">{{__('content.phone') }}  </label>
                        <div class="col-md-9">
                            <input type="text" id="phone" name="phone" value="{{ old('phone')}}" class="form-control" placeholder="{{__('content.phone') }}">
                            @if ($errors->has('phone'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('phone') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('expo_campaign_slot_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="expo_campaign_slot_id">{{__('content.expo_campaign_slot') }}  </label>
                        <div class="col-md-9">
                            <select id="expo_campaign_slot_id" name="expo_campaign_slot_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.expo_campaign_slot') }}" title="{{ __('content.expo_campaign_slot') }}">
                                <option value="">{{__('content.select') }}</option>
                                @foreach($expoCampaignSlots as $slot)
                                @php
                                    $data = $slot->date->format('Y-m-d') . ' (' . $slot->start_time?->format('H:i') . ' - ' . $slot->end_time?->format('H:i') . ')';
                                @endphp
                                    <option value="{{ $slot->id }}" @if(old('expo_campaign_slot_id')==$slot->id) selected @endif>{{ $slot->expoCampaign?->name . ' - ' . $data }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('expo_campaign_slot_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('expo_campaign_slot_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>


                    <div class="form-group row {{ $errors->has('should_notify_lead') ? ' has-error' : '' }}">
                        <div class="offset-md-3 col-md-9">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input font-weight-bold"
                                       name="should_notify_lead" id="should_notify_lead" @if (old('should_notify_lead')) checked @endif>
                                <label class="custom-control-label" for="should_notify_lead">
                                    {{__('content.should_notify_lead')}}
                                </label>
                            </div>
                            @if ($errors->has('should_notify_lead'))
                                <span class="help-block">
                            <strong>{{ $errors->first('should_notify_lead') }}</strong>
                        </span>
                            @endif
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