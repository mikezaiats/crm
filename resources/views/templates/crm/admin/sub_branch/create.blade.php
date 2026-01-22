@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create') }} {{__('content.branch')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="sub_branches" class="form-horizontal" action="{{ route('sub-branches.store') }}" method="POST">
                    {{ csrf_field() }}

                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="name" name="name" value="{{ old('name')}}" class="form-control">
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ !$errors->has('branch_id') ?: ' has-error' }}">
                            <label class="col-md-3 label-control" for="department">{{__('content.main_branches')}}</label>
                            <div class="col-md-9">
                                <select id="branch_id" name="branch_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.main_branches')}}" title="{{__('content.main_branches')}}">
                                    <option value="">{{ __('content.main_branches') }}</option>
                                    @foreach($branches as $branch)
                                        <option value="{{$branch->id}}" {{ selected("branch_id", $branch->id)}}>{{ $branch->name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('branch_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('branch_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 label-control">{{__('content.map')}}</label>
                            <div class="col-md-9">
                                <div id="map"></div>
                                <input type="hidden" id="lat" name="lat" value="{{old("lat") ?? 0}}">
                                <input type="hidden" id="lng" name="lng" value="{{old("lng") ?? 0}}">
                                <div id="infowindow-content">
                                    <span id="place-name" class="title"></span><br/>
                                    <span id="place-address"></span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row" id="map-search-card">
                            <div class="col-md-12">
                                <input type="text" id="map-search-input" class="form-control" placeholder="Search Location ...">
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

@endsection

@section("scripts")
    <script src="{{asset_local("templates/pub/js/google_maps.js")}}"></script>
    <script
        src="https://maps.googleapis.com/maps/api/js?key={{env("GOOGLE_MAPS_KEY")}}&callback=initMap&libraries=places&v=weekly"
        async
    ></script>
@endsection
