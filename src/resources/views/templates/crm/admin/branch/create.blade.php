@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create') }} {{__('content.branch')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-api_keys" class="form-horizontal" action="{{ route('branches.store') }}" method="POST">
                    {{ csrf_field() }}

                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control"
                                   for="name">{{__('content.main_branch') }} {{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="name" name="name" value="{{ old('name')}}" class="form-control">
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                            <div class="col-md-9">
                                @foreach($websites as $website)
                                    <div class="custom-control custom-checkbox">
                                        <input name="websites[]" value="{{$website->id}}" type="checkbox"
                                               class="custom-control-input" id="websites_{{$website->id}}"
                                               @if (old('websites'))
                                               @if (in_array($website->id, old('websites')))
                                               checked
                                            @endif
                                            @endif
                                        >
                                        <label class="custom-control-label"
                                               for="websites_{{$website->id}}">{{$website->site_name}}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('websites'))
                                    <span class="help-block">
                                                    <strong>{{ $errors->first('websites') }}</strong>
                                                </span>
                                @endif
                            </div>
                        </div>

                        <hr>

                        <div class="form-group row {{ $errors->has('sub_branch_name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control"
                                   for="sub_branch_name">{{__('content.sub_branch') }} {{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="name" name="sub_branch_name" value="{{ old('sub_branch_name')}}"
                                       class="form-control">
                                @if ($errors->has('sub_branch_name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('sub_branch_name') }}</strong>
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

            <div class="form-group row" id="map-search-card">
                <div class="col-md-12">
                    <input type="text" id="map-search-input" class="form-control" placeholder="Search Location ...">
                </div>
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
