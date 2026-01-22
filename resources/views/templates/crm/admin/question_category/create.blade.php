@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create') }} {{__('content.question_category')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('question-categories.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row @error('name') has-error @enderror">
                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="name" name="name" value="{{ old('name')}}" class="form-control">
                                @error('name')
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="status">{{__('content.status')}}</label>
                            <div class="col-md-9">
                                @foreach($statuses as $status_id=>$status)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input id="status_{{ $status_id }}" class="custom-control-input" type="radio" name="status" value="{{ $status_id }}" @if ((old('status') && old('status') == $status_key)) checked @endif/>
                                        <label class="custom-control-label" for="status_{{ $status_id }}"> {{$status}}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('status'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('status') }}</strong>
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
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
