@extends('templates.crm.layout')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.edit')}}</h4>
            <div class="heading-elements"></div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('application-sales-commissions.update', $sales->id) }}"  method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="application_id" id="application_id" value="{{ old('application_id') ?? $sales->application_id }}"/>


                        <div class="form-group row {{ $errors->has('application_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control"
                                   for="application_id">{{__('content.user_name')}}</label>
                            <div class="col-md-9">
                                <input type="text" readonly  value="{{ $sales->application->mainUser->first_name . ' ' . $sales->application->mainUser->last_name }}" class="form-control"/>

                                @if ($errors->has('application_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('application_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row @error('sales_commissions') has-error @enderror">
                            <label class="col-md-3 label-control" for="name">{{__('content.sales_commissions')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="sales_commissions" name="sales_commissions" value="{{ old('sales_commissions') ?? $sales->sales_commissions }}" class="form-control">
                                @error('sales_commissions')
                                    <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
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
@endsection
