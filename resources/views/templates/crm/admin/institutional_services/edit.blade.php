@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset($readonly) {{__('content.show_institutional_service') }} @else {{__('content.update_institutional_service') }}  @endisset</h4>
                        <div class="heading-elements">
                            <x-language-translatable-switcher :model="$service"/>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('institutional-services.update', $service->id) }}" method="POST">
                                {{ csrf_field() }}
                                {{ method_field('PUT') }}
                                <input name="locale" type="hidden" value="{{ $service->locale }}">

                                <div class="form-body">
                                    @if(in_array('type', $translatable_fields) || $service->locale == 'en')
                                        <div class="form-group row {{ $errors->has('type') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="type">{{__('content.type')}}</label>
                                            <div class="col-md-9">
                                            <input  {{ $readonly ?? '' }} type="text" name="type" class="form-control" value="{{ (old('type') ?? $service->type) }}" />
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
