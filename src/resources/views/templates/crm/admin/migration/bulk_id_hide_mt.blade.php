@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.bulk_hide_mt_accounts')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('migrate-hide-id-accounts.store') }}" method="POST">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row {{ $errors->has('mt_ids') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="mt_ids">
                                {{__('content.mt_ids') }}
                            </label>
                            <div class="col-md-9">
                                <textarea class="form-control" name="mt_ids" id="mt_ids" rows="8" placeholder="{{__('content.comma_separated') }}">{{ old('mt_ids')}}</textarea>
                                @if ($errors->has('mt_ids'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('mt_ids') }}</strong>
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
