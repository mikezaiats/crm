@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.create_membership_types')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('membership-types.store') }}" method="POST" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <div class="form-body">
                                    <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="name" name="name" value="{{ old('name')}}" class="form-control">
                                            @if ($errors->has('name'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('name') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('min_points') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="min_points">{{__('content.min_points')}}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="min_points" name="min_points" value="{{ old('min_points')}}" class="form-control">
                                            @if ($errors->has('min_points'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('min_points') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('max_points') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="max_points">{{__('content.max_points')}}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="max_points" name="max_points" value="{{ old('max_points')}}" class="form-control">
                                            @if ($errors->has('max_points'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('max_points') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('icon') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="icon">{{__('content.icon')}}</label>
                                        <div class="col-md-9">
                                            <div class="custom-file">
                                                <input type="file" id="icon" name="icon" value="{{ old('icon')}}" class="custom-file-input">
                                                <label class="custom-file-label" for="icon">{{ __('content.choose_file') }}</label>
                                            </div>
                                            @if ($errors->has('icon'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('icon') }}</strong>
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
