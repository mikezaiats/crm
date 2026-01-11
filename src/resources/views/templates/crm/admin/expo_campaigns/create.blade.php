@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create') }} {{__('content.expo_campaign')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('expo-campaigns.store') }}" method="POST" id="expo_form">
                    {{ csrf_field() }}
                    <div class="form-body">
                        <input type="hidden" name="date_now" value="{{ \Carbon\Carbon::now()->format('Y-m-d H:i:s') }}">

                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.name') }}  </label>
                            <div class="col-md-8">
                                <input type="text" id="name" name="name" value="{{ old('name')}}" class="form-control" placeholder="{{__('content.name') }}">
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('start_date') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="start_date">{{ __('content.start_date') }}</label>
                            <div class="col-md-8">
                                <div class="input-group date" id="start_date" data-target-input="start_date">
                                    <input class="form-control" name="start_date" type="date"
                                            value="{{ old('start_date')}}" placeholder="{{ __('content.start_date') }}"/>
                                </div>
                                @if ($errors->has('start_date'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('start_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('end_date') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="end_date">{{ __('content.end_date') }}</label>
                            <div class="col-md-8">
                                <div class="input-group date" id="end_date" data-target-input="end_date">
                                    <input class="form-control" name="end_date" type="date"
                                            value="{{ old('end_date')}}" placeholder="{{ __('content.end_date') }}"/>
                                </div>
                                @if ($errors->has('end_date'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('end_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('max_capacity_per_slot') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="max_capacity_per_slot">{{__('content.max_capacity_per_slot') }}  </label>
                            <div class="col-md-8">
                                <input type="text" id="max_capacity_per_slot" name="max_capacity_per_slot" value="{{ old('max_capacity_per_slot')}}" class="form-control" placeholder="{{__('content.max_capacity_per_slot') }}">
                                @if ($errors->has('max_capacity_per_slot'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('max_capacity_per_slot') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div id='inputs' class="slots_section">
                            <div class="form-group mt-3 row @error('slots.0.date') has-error @enderror">
                                <label class="col-md-3 label-control">{{ __('content.slots') }}</label>
                                <div class="col-md-8">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <select class="form-control selectpicker slot-date" name="slots[0][date]" id="date_select_0">
                                                <option value="">{{ __('content.select') }}</option>
                                            </select>
                                            @error('slots.0.date')
                                                <span class="help-block"><strong>{{ $message }}</strong></span>
                                            @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <input type="time" name="slots[0][start_time]" class="form-control"
                                                value="{{ old('slots.0.start_time') }}" placeholder="{{ __('content.start_time') }}">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="time" name="slots[0][end_time]" class="form-control"
                                                value="{{ old('slots.0.end_time') }}" placeholder="{{ __('content.end_time') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if (old('slots'))
                                @foreach (old('slots') as $i => $slot)
                                    @if ($i != 0)
                                        <div class='form-group row'>
                                            <div class="col-md-8 offset-md-3">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <select class="form-control selectpicker slot-date" name="slots[{{ $i }}][date]" id="date_select_{{ $i }}">
                                                            <option value="">{{ __('content.select') }}</option>
                                                            <option value="{{ $slot['date'] }}" selected>{{ $slot['date'] }}</option>
                                                        </select>
                                                            @error("slots.$i.date")
                                                                <span class="help-block"><strong>{{ $message }}</strong></span>
                                                            @enderror
                                                    </div>
                                                    <div class="col-md-4">
                                                        <input type="time" name="slots[{{ $i }}][start_time]" class="form-control"
                                                            value="{{ $slot['start_time'] ?? '' }}">
                                                            @error("slots.$i.start_time")
                                                                <span class="help-block"><strong>{{ $message }}</strong></span>
                                                            @enderror   
                                                    </div>
                                                    <div class="col-md-4">
                                                        <input type="time" name="slots[{{ $i }}][end_time]" class="form-control"
                                                            value="{{ $slot['end_time'] ?? '' }}">
                                                            @error("slots.$i.end_time")
                                                                <span class="help-block"><strong>{{ $message }}</strong></span>
                                                            @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <a class="expo_dubai_remove_row">
                                                <i class="la la-3x la-trash text-danger d-inline-flex align-items-center"></i>
                                            </a>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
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