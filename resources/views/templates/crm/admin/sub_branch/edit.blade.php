@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show') }} @else {{__('content.edit') }} @endisset  {{__('content.sub_branch') }} </h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$subBranch"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="sub_branches" class="form-horizontal"
                      action="{{ route('sub-branches.update', $subBranch->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field("PUT") }}
                    <input name="locale" type="hidden" value="{{ $subBranch->locale }}">
                    <div class="form-body">

                        @if(in_array('name', $translatable_fields) || $subBranch->locale == 'en')
                            <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="name" name="name"
                                        value="{{ old('name') ?? $subBranch->name }}" class="form-control">
                                    @if ($errors->has('name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('branch_id', $translatable_fields) || $subBranch->locale == 'en')
                            <div class="form-group row {{ !$errors->has('branch_id') ?: ' has-error' }}">
                                <label class="col-md-3 label-control"
                                    for="department">{{__('content.main_branches')}}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="branch_id" name="branch_id" class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{__('content.main_branches')}}"
                                            title="{{__('content.main_branches')}}">
                                        <option value="">{{ __('content.main_branches') }}</option>
                                        @foreach($branches as $branch)
                                            <option
                                                value="{{$branch->id}}" {{ selected("branch_id", $branch->id, $subBranch)}}>{{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('branch_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('branch_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('lat', $translatable_fields) || in_array('lng', $translatable_fields) || $subBranch->locale == 'en')
                            <div class="form-group row">
                                <label class="col-md-3 label-control">{{__('content.map')}}</label>
                                <div class="col-md-9">
                                    <div id="map"></div>
                                    <input type="hidden" id="lat" name="lat"
                                        value="{{old("lat") ?? $subBranch->coordinates->latitude}}">
                                    <input type="hidden" id="lng" name="lng"
                                        value="{{old("lng") ?? $subBranch->coordinates->longitude}}">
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
                            @section("scripts")
                                <script src="{{asset_local("templates/pub/js/google_maps.js")}}"></script>
                                <script src="https://maps.googleapis.com/maps/api/js?key={{env("GOOGLE_MAPS_KEY")}}&callback=initMap&libraries=places&v=weekly" async></script>
                            @endsection
                        @endif
                    </div>

                    @if(!$readonly)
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

