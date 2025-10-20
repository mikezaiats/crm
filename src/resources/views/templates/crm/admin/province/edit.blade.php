@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset ($readonly) {{ __('content.show') }} {{ __('content.province') }} @else {{ __('content.edit') }} {{ __('content.province') }} @endisset
                        </h4>
                    <div class="heading-elements">
                        <x-language-translatable-switcher :model="$state" />
                    </div>
                    </div>

                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('provinces.update', $state->id) }}" method="POST" enctype="multipart/form-data">
                                <div class="form-body">
                                    {{ csrf_field() }}
                                    {{ method_field('PUT') }}
                                <input name="locale" type="hidden" value="{{ $state->locale }}">
                                    <div class="form-group row {{ $errors->has('country_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="deposit_fees">{{ __('content.country') }}</label>
                                        <div class="col-md-9">
                                            <select name="country_id" id="country_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}" title="{{ __('content.country') }}">
                                                <option value="">{{ __('content.country') }}</option>
                                                @foreach ($countries as $gw_key => $gw_name)
                                                    <option value="{{$gw_key}}"
                                                    @if (old('country_id') == $gw_key)
                                                        selected
                                                    @elseif ($state->country_id == $gw_key)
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

                                    <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ (old('name')) ?: $state->name}}" class="form-control"/>
                                            @if ($errors->has('name'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('name') }}</strong>
                                                </span>
                                            @endif
                                        </div>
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
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
