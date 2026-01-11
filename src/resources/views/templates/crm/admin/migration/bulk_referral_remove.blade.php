@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.bulk_remove_referrals')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('migrate-remove-referrals.store') }}" method="POST">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row {{ $errors->has('app_ids') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="app_ids">
                                {{__('content.app_ids') }}
                                <i class="la la-question-circle text-info" data-title="tooltip"
                                data-placement="top" title="{{ __('content.bulk_referral_delete_tooltip') }}"></i>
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

                        <div class="form-group row {{ $errors->has('comment') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="comment">
                                {{__('content.comment') }}
                            </label>
                            <div class="col-md-9">
                                <input class="form-control" name="comment" id="comment" value="{{ old('comment')}}" placeholder="{{__('content.comment') }}"/>
                                @if ($errors->has('comment'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('comment') }}</strong>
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
