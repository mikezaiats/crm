@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show') }} @else {{__('content.edit') }} @endisset {{__('content.company_type')}}</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$company_type"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('company-types.update', $company_type->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}
                        <input name="locale" type="hidden" value="{{ $company_type->locale }}">

                        <div class="form-group row @error('type') has-error @enderror">
                            <label class="col-md-3 label-control" for="type">{{ __('content.type') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="type" name="type" value="{{ old('type') ?? ($company_type->type) }}" class="form-control" placeholder="{{ __('content.type') }}">
                                </div>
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
                                        <option value="{{$key}}" @if(in_array($key ,$enabled_websites)) selected @endif>{{$value}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('websites'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('websites') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>


                        @if (!$readonly)
                            <div class="form-actions">
                                <div class="row">
                                    <div class="offset-md-3 col-md-9">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection


