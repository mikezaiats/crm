@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_exchanger') }} @else {{__('content.edit_exchanger') }}  @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('exchanger.update', $exchanger->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-group row {{ $errors->has('application_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="application_id">{{__('content.agent') }}  </label>
                        <div class="col-md-9">
                            <select {{ $readonly ?? '' }} name="application_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.agent') }}" title="{{ __('content.agent') }}">
                                <option value="">{{ __('content.agent') }}</option>
                                @foreach ($applications as $id => $name)
                                    <option
                                    @if(old('application_id') == $id)
                                        selected
                                    @elseif ( $exchanger->application_id ==  $id)
                                        selected
                                    @endif
                                    value="{{ $id }}">{{ $name }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('application_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('application_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('alias') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="alias">{{__('content.alias')}}</label>
                        <div class="col-md-9">
                            <input {{ $readonly ?? '' }} type="text" id="alias" name="alias" value="{{ (old('alias')) ?: $exchanger->alias }}" class="form-control">
                            @if ($errors->has('alias'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('alias') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('contact_details') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="contact_details">{{__('content.contact_details')}}</label>
                        <div class="col-md-9">
                            <input {{ $readonly ?? '' }} type="text" id="contact_details" name="contact_details" value="{{ (old('contact_details')) ?: $exchanger->contact_details }}" class="form-control">
                            @if ($errors->has('contact_details'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('contact_details') }}</strong>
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
