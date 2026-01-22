@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"> {{ __('content.create') }} {{ __('content.city') }}
                        </h4>
                    </div>

                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('cities.store') }}" method="POST"
                                  enctype="multipart/form-data">
                                <div class="form-body">
                                    {{ csrf_field() }}

                                    <div class="form-group row {{ $errors->has('province_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control"
                                               for="deposit_fees">{{ __('content.province') }}</label>
                                        <div class="col-md-9">
                                            <select name="province_id" id="province_id"
                                                    class="form-control selectpicker"
                                                    data-live-search="true" data-live-search-placeholder="{{ __('content.province') }}"
                                                    title="{{ __('content.province') }}">
                                                <option value="">{{ __('content.province') }}</option>
                                                @foreach ($provinces as $id => $name)
                                                    <option value="{{$id}}"
                                                            @if (old('country_id') == $id)
                                                            selected
                                                        @endif>{{$name}}</option>
                                                @endforeach
                                            </select>

                                            @error('province_id')
                                            <span class="help-block">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror

                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control"
                                               for="name">{{ __('content.name') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="name" name="name" value="{{ (old('name'))}}"
                                                   class="form-control"/>
                                            @if ($errors->has('name'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('name') }}</strong>
                                                </span>
                                            @endif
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
