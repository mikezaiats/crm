@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_platform_numbering_rule') }} @else {{__('content.edit_platform_numbering_rule') }}  @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="edit-trading-platform" class="form-horizontal" action="{{ route('trading-platform-numberings.update', $numbering->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-group row {{ $errors->has('regulation_entity_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="regulation_entity_id">{{__('content.entity')}}</label>
                        <div class="col-md-9">
                            <select {{ $readonly ?? '' }} name="regulation_entity_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.entity')}}" title="{{__('content.entity')}}">
                                <option value="">{{__('content.entity')}}</option>
                                @foreach ($entities as $entity_id => $entity_name)
                                    <option @if (old('regulation_entity_id') == $entity_id)
                                        selected
                                    @elseif ($numbering->regulation_entity_id == $entity_id)
                                        selected
                                    @endif
                                    value="{{ $entity_id }}">{{ $entity_name }}</option>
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
                            <input {{ $readonly ?? '' }} type="number" id="minimum" name="minimum" value="{{ old('minimum') ?? $numbering->minimum }}" class="form-control">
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
                            <input {{ $readonly ?? '' }} type="number" id="maximum" name="maximum" value="{{ old('maximum') ?? $numbering->maximum }}" class="form-control">
                            @if ($errors->has('maximum'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('maximum') }}</strong>
                                </span>
                            @endif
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

@endsection
