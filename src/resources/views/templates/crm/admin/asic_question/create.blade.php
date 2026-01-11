@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.create_new_ASIC_questions')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('asic-questions.store') }}" method="POST">
                                {{ csrf_field() }}

                                <div class="form-group row {{ $errors->has('question') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="question">{{__('content.question')}}</label>
                                    <div class="col-md-9">
                                        <input type="text" id="question" name="question" value="{{ old('question')}}" class="form-control col-md-7 col-xs-12">
                                        @if ($errors->has('question'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('question') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('note') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="note">{{__('content.note')}}</label>
                                    <div class="col-md-9">
                                        <textarea type="text" id="note" name="note" class="form-control col-md-7 col-xs-12" rows="4" placeholder="{{ __('content.note') }}">{{ old('note')  }}</textarea>
                                        @if ($errors->has('note'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('note') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('type') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="type">{{__('content.type')}}</label>
                                    <div class="col-md-9">
                                        @foreach($types as $type_id=>$type)
                                            <div class="custom-control custom-radio custom-control">
                                                <input id="type_{{ $type_id }}" class="custom-control-input" type="radio" name="type" value="{{ $type_id }}"
                                                       @if ((old('type') && old('type') == $type_id)) checked @endif/>
                                                <label class="custom-control-label" for="type_{{ $type_id }}"> {{ $type }}</label>
                                            </div>
                                        @endforeach
                                        @if ($errors->has('type'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('type') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('is_numeric') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="is_numeric">{{__('content.is_numeric')}}</label>
                                    <div class="col-md-9">
                                        <div class="custom-control custom-checkbox custom-control-inline">
                                            <input type="checkbox" value="1" class="custom-control-input" id="is_numeric" name="is_numeric" @if ((old('is_numeric') && old('is_numeric') == '1')) checked @endif >
                                            <label class="custom-control-label" for="is_numeric">{{__('content.numeric')}}</label>
                                        </div>
                                        @if ($errors->has('is_numeric'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('is_numeric') }}</strong>
                                            </span>
                                        @endif
                                     </div>
                                </div>

                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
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
