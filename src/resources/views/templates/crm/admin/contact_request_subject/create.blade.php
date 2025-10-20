@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.create_new_contact_request_subject')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('contact-request-subjects.store') }}" method="POST">
                                {{ csrf_field() }}

                                <div class="form-group row {{ $errors->has('subject') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="subject">{{__('content.subject')}}</label>
                                    <div class="col-md-9">
                                        <input type="text" id="subject" name="subject" value="{{ old('subject')}}" class="form-control">
                                        @if ($errors->has('subject'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('subject') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('types') ? ' has-error' : '' }}" id="types">
                                    <label class="col-md-3 label-control" for="types">{{ __('content.types') }}</label>
                                    <div class="col-md-9">
                                        <select id="types" name="types[]" class="form-control selectpicker" multiple data-live-search="true" data-live-search-placeholder="{{ __('content.types') }}" title="{{ __('content.types') }}">
                                            <option value="">{{ __('content.types') }}</option>
                                            @foreach ($types as $type)
                                                <option @if (old('types') && in_array($type, old('types'))) selected @endif value="{{ $type }}">{{ $type }}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('type'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('type') }}</strong>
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
