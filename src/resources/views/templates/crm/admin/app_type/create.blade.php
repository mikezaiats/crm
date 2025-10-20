@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.create_application_types')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form id="create-app-type" class="form-horizontal" action="{{ route('app-types.store') }}" method="POST">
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
                                    <div class="form-group row {{ $errors->has('display_name') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="display_name">{{__('content.display_name')}}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="display_name" name="display_name" value="{{ old('display_name')}}" class="form-control">
                                            @if ($errors->has('display_name'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('display_name') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="description">{{__('content.description')}}</label>
                                        <div class="col-md-9">
                                            <textarea id="description" rows="4" name="description" class="form-control wysiwyg">{{ old('description')}}</textarea>
                                            @if ($errors->has('description'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('description') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                                        <div class="col-md-9">
                                            @foreach($all_websites as $website)
                                                <div class="custom-control custom-checkbox">
                                                    <input name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}"
                                                    @if (old('websites'))
                                                        @if (in_array($website->id, old('websites')))
                                                            checked
                                                        @endif
                                                    @else
                                                        checked
                                                    @endif
                                                    >
                                                    <label class="custom-control-label" for="websites_{{$website->id}}">{{$website->name}}</label>
                                                </div>
                                            @endforeach
                                            @if ($errors->has('websites'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('websites') }}</strong>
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
