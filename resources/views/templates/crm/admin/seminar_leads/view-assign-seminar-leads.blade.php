@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.assign_seminar')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form id="edit-contacts" class="form-horizontal" action="{{ route('seminars-leads.save-assign', $seminar->id) }}" method="POST" enctype="multipart/form-data">
                                <div class="form-body">
                                    {{ csrf_field() }}
                                    {{ method_field('PUT') }}

                                    <div class="form-group row {{ $errors->has('account_manager') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="account_manager">{{__('content.account_manager')}}</label>
                                        <div class="col-md-9">
                                            <select id="account_manager" name="account_manager" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.account_manager')}}" title="{{__('content.account_manager')}}">
                                                <option value="">{{ __('content.account_manager') }}</option>
                                                @foreach($applications as $app)
                                                    <option value="{{$app->id}}" @if(old('account_manager') == $app->id || empty(old('account_manager')) && $seminar->account_manager == $app->id)  selected @endif>
                                                        {{$app->mainUser->getUserHolderName()}}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('account_manager'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('account_manager') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="form-actions">
                                        <div class="form-group row">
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
            </div>
        </div>
    </section>

@endsection
