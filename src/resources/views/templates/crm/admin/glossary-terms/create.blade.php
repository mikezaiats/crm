
@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.create_glossary_term')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('glossary-terms.store') }}" method="POST">
                                {{ csrf_field() }}
                                <div class="form-body">
                                    <div class="form-group row {{ $errors->has('term') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="term">{{__('content.term')}}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="term" name="term" value="{{ old('term')}}" class="form-control">
                                            @if ($errors->has('term'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('term') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('definition') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control"
                                               for="definition">{{__('content.definition')}}</label>
                                        <div class="col-md-9">
                                                <textarea rows="4" id="definition" name="definition" class="form-control">{{ old('definition') }}</textarea>
                                            @if ($errors->has('definition'))
                                                <span class="help-block">
                                                        <strong>{{ $errors->first('definition') }}</strong>
                                                    </span>
                                            @endif
                                        </div>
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
