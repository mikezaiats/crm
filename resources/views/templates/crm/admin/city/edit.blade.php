@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset ($readOnly) {{ __('content.show') }} {{ __('content.city') }} @else {{ __('content.edit') }}  @endisset
                        </h4>
                        <div class="heading-elements">
                            <x-language-translatable-switcher :model="$city"/>
                        </div>
                    </div>

                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('cities.update', $city->id) }}" method="POST"
                                  enctype="multipart/form-data">
                                <div class="form-body">
                                    {{ csrf_field() }}
                                    {{ method_field('PUT') }}

                                    <input name="id" type="hidden" value="{{ $city->id }}">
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
                                                            @if ($id == $city->province->id) selected @endif>{{$name}}</option>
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
                                            <input {{ $readOnly ?? '' }} type="text" id="name" name="name"
                                                   value="{{ (old('name')) ?: $city->name}}" class="form-control"/>
                                            @if ($errors->has('name'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('name') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @if (!$readOnly)
                                    <div class="form-actions">
                                        <div class="row">
                                            <div class="offset-md-3 col-md-9">
                                                <button type="submit"
                                                        class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
