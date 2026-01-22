@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_expo_campaign_lead') }} @else {{__('content.update_expo_campaign_lead') }}  @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('expo-campaign-leads.update', $expoCampaignLead->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}

                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ (old('name')??$expoCampaignLead->name)}}" class=" form-control">
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('first_name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('email') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="email">{{__('content.email')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="email" name="email" value="{{ (old('email')??$expoCampaignLead->email)}}" class=" form-control">
                                @if ($errors->has('email'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('phone') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="phone">{{__('content.phone')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="phone" name="phone" value="{{ (old('phone')??$expoCampaignLead->phone)}}" class=" form-control">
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
                                <select {{ $readonly ?? '' }} id="expo_campaign_slot_id" name="expo_campaign_slot_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.expo_campaign_slot') }}" title="{{ __('content.expo_campaign_slot') }}">
                                    <option value="">{{__('content.select') }}</option>
                                    @foreach($expoCampaignSlots as $slot)
                                    @php
                                        $data = $slot->date->format('Y-m-d') . ' (' . $slot->start_time->format('H:i') . ' - ' . $slot->end_time->format('H:i') . ')';
                                    @endphp
                                        <option value="{{$slot->id}}"
                                            @if (old('expo_campaign_slot_id') == $slot->id)
                                                selected
                                            @elseif($expoCampaignLead->expo_campaign_slot_id == $slot->id)
                                                selected
                                            @endif>
                                            {{ $slot->expoCampaign->name . ' - ' . $data }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('expo_campaign_slot_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('expo_campaign_slot_id') }}</strong>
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

@endsection
