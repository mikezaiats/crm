@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.bulk_delete_app_ids')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('migration-delete-id-applications.store') }}" method="POST">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                <div role="alert" class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0 py-1">
                                    <span class="alert-icon"><i class="las la-exclamation text-white"></i></span>
                                    <p class="mb-0">{{ __('content.bulk_delete_app_ids_note') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('app_ids') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="app_ids">
                                {{__('content.app_ids') }}
                            </label>
                            <div class="col-md-9">
                                <textarea class="form-control" name="app_ids" id="app_ids" rows="8" placeholder="{{__('content.comma_separated') }}">{{ old('app_ids')}}</textarea>
                                @if ($errors->has('app_ids'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('app_ids') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-7 col-8">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                    {{ __('content.request') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
