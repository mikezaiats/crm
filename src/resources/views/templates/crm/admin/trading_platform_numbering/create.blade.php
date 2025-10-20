@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_platform_numbering_rule')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-platform-numberings" class="form-horizontal" action="{{ route('trading-platform-numberings.store') }}" method="POST">
                    {{ csrf_field() }}

                    <div class="form-group row {{ $errors->has('regulation_entity_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="regulation_entity_id">{{__('content.entity')}}</label>
                        <div class="col-md-9">
                            <select name="regulation_entity_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.entity')}}" title="{{__('content.entity')}}">
                                <option value="">{{__('content.entity')}}</option>
                                @foreach ($entities as $entity_id => $entity_name)
                                    <option @if (old('regulation_entity_id') == $entity_id) selected @endif value="{{ $entity_id }}">{{ $entity_name }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('regulation_entity_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('regulation_entity_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('minimum') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="name">{{__('content.minimum')}}</label>
                        <div class="col-md-9">
                            <input type="number" id="minimum" name="minimum" value="{{ old('minimum')}}" class="form-control">
                            @if ($errors->has('minimum'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('minimum') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('maximum') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="name">{{__('content.maximum')}}</label>
                        <div class="col-md-9">
                            <input type="number" id="maximum" name="maximum" value="{{ old('maximum')}}" class="form-control">
                            @if ($errors->has('maximum'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('maximum') }}</strong>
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

@endsection
