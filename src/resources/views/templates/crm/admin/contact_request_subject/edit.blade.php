@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset($readonly) {{__('content.show_contact_request_subject') }} @else {{__('content.edit_contact_request_subject') }}  @endisset</h4>
                        <div class="heading-elements">
                            <x-language-translatable-switcher :model="$contactRequest"/>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form  class="form-horizontal" action="{{ route('contact-request-subjects.update', $contactRequest->id) }}" method="POST">
                                <div class="form-body">
                                    {{ csrf_field() }}
                                    {{ method_field('PUT') }}
                                    <input name="locale" type="hidden" value="{{ $contactRequest->locale }}">

                                    @if(in_array('subject', $translatable_fields) || $contactRequest->locale == 'en')
                                        <div class="form-group row {{ $errors->has('subject') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="subject">{{__('content.subject')}}</label>
                                            <div class="col-md-9">
                                                <input {{ $readonly ?? '' }} type="text" id="subject" name="subject" value="{{ (old('subject')) ?: $contactRequest->subject }}" class="form-control">
                                                @if ($errors->has('subject'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('subject') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('types', $translatable_fields) || $contactRequest->locale == 'en')
                                        <div class="form-group row {{ $errors->has('types') ? ' has-error' : '' }}" id="types">
                                            <label class="col-md-3 label-control" for="types">{{ __('content.types') }}</label>
                                            <div class="col-md-9">
                                                <select {{ $readonly ?? '' }} id="types" name="types[]" class="form-control selectpicker" multiple data-live-search="true" data-live-search-placeholder="{{ __('content.types') }}" title="{{ __('content.types') }}">
                                                    <option value="">{{ __('content.types') }}</option>
                                                    @foreach ($types as $type)
                                                        <option @if (old('types') && in_array($type, old('types'))) selected @elseif(in_array($type, $contactRequest->types)) selected @endif value="{{ $type }}">{{ $type }}</option>
                                                    @endforeach
                                                </select>
                                                @if ($errors->has('type'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('type') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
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
