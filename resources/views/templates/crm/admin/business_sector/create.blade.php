@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create') }} {{__('content.business_sector')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('business-sectors.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row @error('name') has-error @enderror">
                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="name" name="name" value="{{ old('name')}}" class="form-control">
                                @error('name')
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row @error('risk_rate') has-error @enderror">
                            <label class="col-md-3 label-control" for="name">{{__('content.risk_rate')}}</label>
                            <div class="col-md-9">
                                <select name="risk_rate" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.risk_rate') }}" title="{{ __('content.risk_rate') }}">
                                    <option value="">{{ __('content.risk_rate') }}</option>
                                    @foreach($risk_rates as $risk_rate)
                                        <option @if(old('$risk_rate') == $risk_rate) selected @endif value="{{$risk_rate}}">{{ $risk_rate }}</option>
                                    @endforeach
                                </select>
                                @error('risk_rate')
                                <span class="help-block">
                                        <strong>{{ $errors->first('risk_rate') }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
