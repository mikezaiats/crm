@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"> {{ __('content.create') }} {{ __('content.province') }}
                        </h4>
                    </div>

                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('provinces.store') }}" method="POST" enctype="multipart/form-data">
                                <div class="form-body">
                                    {{ csrf_field() }}

                                    <div class="form-group row {{ $errors->has('country_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="deposit_fees">{{ __('content.country') }}</label>
                                        <div class="col-md-9">
                                            <select name="country_id" id="country_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}" title="{{ __('content.country') }}">
                                                <option value="">{{ __('content.country') }}</option>
                                                @foreach ($countries as $gw_key => $gw_name)
                                                    <option value="{{$gw_key}}"
                                                    @if (old('country_id') == $gw_key)
                                                        selected
                                                    @elseif ($state_id_selected == $gw_key)
                                                        selected
                                                    @endif>{{$gw_name}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('country_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('country_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('iso') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="iso">{{ __('content.iso') }}</label>
                                        <div class="col-md-9">
                                            <input  type="text" id="iso" name="iso" value="{{ (old('iso'))}}" class="form-control"/>
                                            @if ($errors->has('iso'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('iso') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
                                        <div class="col-md-9">
                                            <input  type="text" id="name" name="name" value="{{ (old('name'))}}" class="form-control"/>
                                            @if ($errors->has('name'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('name') }}</strong>
                                                </span>
                                            @endif
                                        </div>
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
            </div>
        </div>
    </section>

@endsection
