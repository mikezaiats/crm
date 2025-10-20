@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">
               {{__('content.add_flag_per')}}
            </h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('flag-per.store') }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('entity_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="entity_id">{{__('content.entity')}}</label>
                            <div class="col-md-9">
                                <select name="entity_id"
                                    class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.entity') }}" title="{{ __('content.entity') }}">
                                    <option value="">{{ __('content.entity') }}</option>
                                    @foreach ($entities as $entity)
                                        <option value="{{ $entity->id }}" @if(old('entity_id') == $entity->id)
                                                    selected @endif>{{ $entity->name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('entity_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('entity_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row {{ $errors->has('payment_gateway_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="payment_gateway_id">{{__('content.payment_type')}}</label>
                            <div class="col-md-9">
                                <select name="payment_gateway_id"
                                    class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.payment_type') }}" title="{{ __('content.payment_type') }}">
                                    <option value="">{{ __('content.payment_type') }}</option>
                                    @foreach ($paymentTypes as $type)
                                        <option value="{{ $type->id }}" @if(old('payment_gateway_id') == $type->id)
                                                    selected @endif>{{ $type->name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('payment_gateway_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('payment_gateway_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row {{ $errors->has('country_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="country_id">{{__('content.country')}}</label>
                            <div class="col-md-9">
                                <select name="country_id"
                                    class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}" title="{{ __('content.country') }}">
                                    <option value="">{{ __('content.country') }}</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->id }}" @if(old('country_id') == $country->id)
                                                    selected @endif>{{ $country->name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('country_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('country_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="title">{{__('content.title')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="title" name="title" value="{{ old('title')}}" class="form-control" />
                                @if ($errors->has('title'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('title') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row {{ $errors->has('comment') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="comment">{{__('content.comment')}}</label>
                            <div class="col-md-9">
                                <textarea id="comment" name="comment" class="form-control" rows="5">{{ old('comment')}}</textarea>
                                @if ($errors->has('comment'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('comment') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row {{ $errors->has('attachment') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="attachment">{{__('content.attachment')}}</label>
                            <div class="col-md-9">
                                <div class="custom-file">
                                    <input type="file" id="attachment" name="attachment" value="{{ old('attachment')}}" class="custom-file-input">
                                    <label class="custom-file-label" for="attachment">{{ __('content.choose_file') }}</label>
                                </div>
                            @if ($errors->has('attachment'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('attachment') }}</strong>
                                </span>
                            @endif
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.submit') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
