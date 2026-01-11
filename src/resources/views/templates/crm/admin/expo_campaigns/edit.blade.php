@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_expo_campaign') }} @else {{__('content.update_expo_campaign') }}  @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('expo-campaigns.update', $expoCampaign->id) }}" method="POST" enctype="multipart/form-data" id="expo_form">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}
                        <input type="hidden" name="date_now" value="{{ \Carbon\Carbon::now()->format('Y-m-d H:i:s') }}">

                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                            <div class="col-md-8">
                                <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ (old('name')??$expoCampaign->name)}}" class=" form-control">
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="slug">{{__('content.slug')}}</label>
                            <div class="col-md-8">
                                <input disabled="disabled" type="text" id="slug" name="slug" value="{{ $expoCampaign->slug }}" class="form-control">
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('start_date') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="start_date">{{__('content.start_date')}}</label>
                            <div class="col-md-8">
                                <div class="input-group date" id="start_date" data-target-input="start_date">
                                    <input class="form-control" name="start_date" type="date"
                                           value="{{ old('start_date', optional($expoCampaign->start_date)->format('Y-m-d')) }}"
                                    />
                                </div>
                                @if ($errors->has('start_date'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('start_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('end_date') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="end_date">{{__('content.end_date')}}</label>
                            <div class="col-md-8">
                                <input {{ $readonly ?? '' }} type="date" id="end_date" name="end_date" value="{{ old('end_date', optional($expoCampaign->end_date)->format('Y-m-d')) }}"
                                 class=" form-control">
                                @if ($errors->has('end_date'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('end_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('max_capacity_per_slot') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="max_capacity_per_slot">{{__('content.max_capacity_per_slot')}}</label>
                            <div class="col-md-8">
                                <input {{ $readonly ?? '' }} type="number" id="max_capacity_per_slot" name="max_capacity_per_slot" value="{{ (old('max_capacity_per_slot')??$expoCampaign->max_capacity_per_slot)}}" class=" form-control">
                                @if ($errors->has('max_capacity_per_slot'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('max_capacity_per_slot') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div id="inputs" class="slots_section">
                            @foreach($expoCampaign->slots as $i => $slot)
                                <div class="form-group row @error("slots.$i.date") has-error @enderror">
                                    @if($i == 0)
                                        <label class="col-md-3 label-control">{{ __('content.slots') }}</label>
                                    @else
                                        <div class="col-md-3"></div>
                                    @endif

                                    <div class="col-md-8">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <select class="form-control selectpicker slot-date" 
                                                        name="slots[{{ $i }}][date]" 
                                                        id="date_select_{{ $i }}">
                                                    <option value="">{{ __('content.select') }}</option>
                                                    <option value="{{ $slot->date->format('Y-m-d') }}" selected>{{ $slot->date->format('Y-m-d') }} </option>
                                                </select>
                                                @error("slots.$i.date")
                                                    <span class="help-block"><strong>{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <input type="time" name="slots[{{ $i }}][start_time]" class="form-control"
                                                    value="{{  $slot->start_time ? $slot->start_time->format('H:i') : '' }}">
                                                @error("slots.$i.start_time")
                                                    <span class="help-block"><strong>{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <input type="time" name="slots[{{ $i }}][end_time]" class="form-control"
                                                    value="{{ $slot->end_time ? $slot->end_time->format('H:i') : '' }}">
                                                @error("slots.$i.end_time")
                                                    <span class="help-block"><strong>{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    @if($i != 0)
                                        <a class="expo_dubai_remove_row">
                                            <i class="la la-3x la-trash text-danger d-inline-flex align-items-center"></i>
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="form-group row slots_section">
                        <div class="col-md-8 offset-3 d-flex justify-content-end">
                            <a target="#inputs" class="btn btn-success text-white expo_dubai_add_new_input">
                                <i class="la la-plus"></i>
                                <span class="d-lg-inline-block d-none">{{ __('content.add') }}</span>
                            </a>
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
