@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show') }} @else {{__('content.edit') }} @endisset {{__('content.business_sector')}}</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$sector"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('business-sectors.update', $sector->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}
                        <input name="locale" type="hidden" value="{{ $sector->locale }}">

                        @if(in_array('name', $translatable_fields) || $sector->locale == 'en')
                            <div class="form-group row @error('name') has-error @enderror">
                                <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
                                <div class="col-md-9">
                                    <div class="input-group">
                                        <input type="text" id="name" name="name" value="{{ old('name') ?? ($sector->name) }}" class="form-control" placeholder="{{ __('content.name') }}">
                                    </div>
                                    @error('name')
                                        <span class="help-block">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        @if(in_array('risk_rate', $translatable_fields) || $sector->locale == 'en')
                            <div class="form-group row @error('risk_rate') has-error @enderror">
                                <label class="col-md-3 label-control" for="risk_rate">{{ __('content.risk_rate') }}</label>
                                <div class="col-md-9">
                                    <div class="input-group">
                                        <select id="risk_rate" name="risk_rate" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.risk_rate')}}" title="{{__('content.risk_rate')}}">
                                            <option value="">{{ __('content.risk_rate') }}</option>
                                            @foreach($risk_rates as $rate)
                                                <option value="{{$rate}}"
                                                        @if(old('risk_rate') == $rate)
                                                        selected
                                                        @elseif(empty(old('risk_rate')) && $sector->risk_rate == $rate)
                                                        selected
                                                    @endif> {{ __('content.'.$rate) }}
                                                </option>
                                            @endforeach
                                        </select>

                                    </div>
                                    @error('risk_rate')
                                    <span class="help-block">
                                            <strong>{{ $errors->first('risk_rate') }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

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

@endsection


