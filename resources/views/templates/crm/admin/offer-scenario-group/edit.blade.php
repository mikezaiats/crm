@extends('templates.crm.layout')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.offer_scenario_group')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('offer-scenario-groups.update', $offer_scenario_group->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">

                        @csrf
                        @method('PUT')

                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="name" name="name" value="{{ old('name') ?? ($offer_scenario_group->name) }}" class="form-control" placeholder="{{ __('content.name') }}">
                                </div>
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('applications') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="applications">{{__('content.user_name')}}</label>
                            <div class="col-md-9">
                                <select id="applications" multiple name="applications[]" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.user_name')}}" title="{{__('content.user_name')}}">
                                    <option value="">{{ __('content.user_name') }}</option>
                                    @foreach($applications as $app)
                                        <option value="{{$app->id}}"
                                                @if(in_array($app->id ,$offer_scenario_group_applications)) selected @endif>
                                            @foreach($app->user as $user)
                                                {{ $loop->first ? '' : ', ' }}
                                                {{ $user->first_name }} {{ $user->last_name ?? '' }}
                                            @endforeach
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('applications'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('applications') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="description">{{ __('content.description') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">

                                    <textarea rows="5" id="description" name="description" class="form-control">{{ old('description') ?? ($offer_scenario_group->description) }}</textarea>

                                </div>
                                @if ($errors->has('description'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('description') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if($default_terms)
                            <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                                <span class="col-md-3"></span>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox"
                                           class="custom-control-input all2"
                                           id="terms_id_{{$default_terms->id}}"
                                           name="terms_id"
                                           value="{{$default_terms->id}}"
                                           @if(old('terms_id') || $offer_scenario_group->terms_id == $default_terms->id) checked @endif>
                                    <label class="custom-control-label" for="terms_id_{{$default_terms->id}}">{{ __('content.default_terms') }}</label>
                                </div>
                            </div>
                        @endif

                        <div class="form-group row {{ $errors->has('custom_terms') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="custom_terms">{{ __('content.custom_terms') }}</label>
                            <div class="col-md-9">
                                <textarea id="custom_terms" name="custom_terms" class="form-control wysiwyg-no-tool" rows="5">
                                    @if(old('custom_terms'))
                                        {{old('custom_terms')}}
                                    @else
                                        {{$offer_scenario_group->custom_terms }}
                                    @endif
                                </textarea>
                                @if ($errors->has('custom_terms'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('custom_terms') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div clas="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
