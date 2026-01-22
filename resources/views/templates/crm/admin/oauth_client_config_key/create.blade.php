@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.oauth_client_config_key')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form id="create-oauth-client-config-key" class="form-horizontal"
                                  action="{{ route('oauth-client-config-keys.store') }}" method="POST">
                                {{ csrf_field() }}

                                <div class="form-body">
                                    <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="name" name="name" value="{{ old('name')}}"
                                                   class="form-control">
                                            @if ($errors->has('name'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('name') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('slug') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="slug">{{__('content.slug')}}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="slug" name="slug" value="{{ old('slug')}}"
                                                   class="form-control">
                                            @if ($errors->has('slug'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('slug') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row @error('group') has-error @enderror">
                                        <label
                                            class="col-md-3 label-control">{{__('content.group') }} </label>
                                        <div class="col-md-9">
                                            <select name="group" id="group"
                                                    class="form-control selectpicker"
                                                    data-live-search="true"
                                                    data-live-search-placeholder="{{ __('content.group') }}"
                                                    title="{{ __('content.group') }}">
                                                <option value="">{{ __('content.select') }}</option>
                                                @foreach($groups as $value => $name)
                                                    <option value="{{ $value }}"
                                                        @selected($value == old('group'))>{{ ucwords($name) }}</option>
                                                @endforeach
                                            </select>

                                            @error('group')
                                                <span class="help-block">
                                                 <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row @error('type') has-error @enderror">
                                        <label
                                            class="col-md-3 label-control">{{__('content.input_type') }} </label>
                                        <div class="col-md-9">
                                            <select name="type" id="type"
                                                    class="form-control selectpicker"
                                                    data-live-search="true"
                                                    data-live-search-placeholder="{{ __('content.input_type') }}"
                                                    title="{{ __('content.input_type') }}">
                                                <option value="">{{ __('content.select') }}</option>
                                                @foreach($input_types as $value => $name)
                                                    <option value="{{ $value }}"
                                                        @selected($value == old('type'))>{{ str($name)->headline() }}</option>
                                                @endforeach
                                            </select>

                                            @error('type')
                                            <span class="help-block">
                                                 <strong>{{ $message }}</strong>
                                         </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <div class="row">
                                        <div class="offset-md-3 col-md-9">
                                            <button type="submit"
                                                    class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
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
