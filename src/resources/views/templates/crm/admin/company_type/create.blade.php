@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create') }} {{__('content.company_type')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('company-types.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row @error('type') has-error @enderror">
                            <label class="col-md-3 label-control" for="type">{{__('content.type')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="type" name="type" value="{{ old('type')}}" class="form-control">
                                @error('type')
                                <span class="help-block">
                                        <strong>{{ $errors->first('type') }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="websites">{{__('content.affiliate_website')}}</label>
                            <div class="col-md-9">
                                <select multiple id="websites" name="websites[]" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.affiliate_website') }}" title="{{ __('content.affiliate_website') }}">
                                    @foreach($websites as $key => $value)
                                        <option value="{{$key}}" @if(old('websites') == $key) selected @endif>{{$value}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('websites'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('websites') }}</strong>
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
