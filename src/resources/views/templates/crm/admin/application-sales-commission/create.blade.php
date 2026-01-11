@extends('templates.crm.layout')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.create') }} {{ __('content.sales_commissions') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" id="ib-offer" action="{{ route('application-sales-commissions.store') }}"
                      method="POST">
                    @csrf
                    <div class="form-group row {{ $errors->has('application_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="application_id">{{__('content.user_name')}}</label>
                        <div class="col-md-9">
                            <select {{ $readonly ?? '' }} id="application_id" name="application_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.user_name')}}" title="{{__('content.referral')}}">
                                <option value="">{{ __('content.user_name') }}</option>
                                @foreach($applications as $app)
                                    <option value="{{$app->application_id}}"
                                        @if(old('application_id') == $app->application_id)
                                            selected
                                        @endif>
                                        {{ $app->name }}
                                    </option>
                                @endforeach
                            </select>
                            @if ($errors->has('application_id'))
                                <span class="help-block">
                                        <strong>{{ $errors->first('application_id') }}</strong>
                                    </span>
                            @endif
                        </div>
                    </div>
                    <div class="form-group row @error('sales_commissions') has-error @enderror ">
                            <label class="col-md-3 label-control"
                                   for="trading_platform">{{__('content.sales_commissions')}}</label>
                            <div class="col-md-9">
                                <input value="{{old('sales_commissions')}}" type="number" min="1" max="100" class="form-control"
                                       id="sales_commissions" name="sales_commissions">
                                @error('sales_commissions')
                                <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit"
                                        class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
