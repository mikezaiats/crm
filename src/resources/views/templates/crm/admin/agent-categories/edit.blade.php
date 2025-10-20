@extends('templates.crm.layout')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.agent_category')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('agent-categories.update', $agent_category->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">

                        @csrf
                        @method('PUT')

                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="name" name="name" value="{{ old('name') ?? ($agent_category->name) }}" class="form-control" placeholder="{{ __('content.name') }}">
                                </div>
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('min_accounts') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="min_accounts">{{ __('content.min_accounts') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="min_accounts" name="min_accounts" value="{{ old('min_accounts') ?? ($agent_category->min_accounts) }}" class="form-control" placeholder="{{ __('content.min_accounts') }}">
                                </div>
                                @if ($errors->has('min_accounts'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('min_accounts') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('max_accounts') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="max_accounts">{{ __('content.max_accounts') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="max_accounts" name="max_accounts" value="{{ old('max_accounts') ?? ($agent_category->max_accounts) }}" class="form-control" placeholder="{{ __('content.max_accounts') }}">
                                </div>
                                @if ($errors->has('max_accounts'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('max_accounts') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
