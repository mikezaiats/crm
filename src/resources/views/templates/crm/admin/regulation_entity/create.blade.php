@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.create_regulation_entity')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('regulation-entities.store') }}" method="POST">
                                {{ csrf_field() }}

                                <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="name">{{__('content.name') }}  </label>
                                    <div class="col-md-9">
                                        <input name="name" id="name" class="form-control" value="{{ old('name') }}" />
                                        @if ($errors->has('name'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="description">{{__('content.description') }}  </label>
                                    <div class="col-md-9">
                                        <textarea id="description" name="description" class="form-control wysiwyg-no-tool" rows="5">{{ old('description') }}</textarea>
                                        @if ($errors->has('description'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('description') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('country_ids') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="name">{{__('content.countries') }} </label>
                                    <div class="col-md-9">
                                        <select name="country_ids[]" id="country_ids" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.countries')}}" title="{{__('content.countries')}}" multiple data-actions-box="true">
                                            <option value="">{{ __('content.countries') }}</option>
                                            @foreach ($countries as $country_key => $country_name)
                                                <option @if (old('country_ids') && in_array($country_key, old('country_ids'))) selected @endif  value="{{$country_key}}">{{$country_name}}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('country_ids'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('country_ids') }}</strong>
                                            </span>
                                        @endif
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
