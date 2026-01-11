@extends('templates.crm.layout')
@section('content')
    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.show_marketing_materials') }}</h4>
                        <div class="heading-elements">
                            <x-language-translatable-switcher :model="$data" />
                        </div>
                    </div>

                    <div class="card-content">
                        <div class="card-body">
                            <form id="edit-app-type" class="form-horizontal"
                                action="{{ route('marketing-materials.update', $data->id) }}" method="POST"
                                enctype="multipart/form-data">
                                {{ csrf_field() }}
                                {{ method_field('PUT') }}
                                <input name="locale" type="hidden" value="{{ $data->locale }}">

                                <div class="form-body">
                                    @if (in_array('material_category_id', $translatable_fields) || $data->locale == 'en')
                                        <div class="form-group row {{ $errors->has('material_category_id') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control"
                                                for="material_category_id">{{ __('content.material_category') }}</label>
                                            <div class="col-md-9">
                                                <select id="material_category_id" name="material_category_id"
                                                    class="form-control selectpicker" required
                                                    data-live-search="true" data-live-search-placeholder="{{ __('content.material_category') }}"
                                                    title="{{ __('content.material_category') }}">
                                                    <option value="">{{ __('content.material_category') }}</option>
                                                    @foreach ($categories as $key => $value)
                                                        <option value="{{ $key }}"
                                                            @if ($data->material_category_id == $key) selected @endif>
                                                            {{ $value }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @if ($errors->has('material_category_id'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('material_category_id') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if (in_array('material_dimension_id', $translatable_fields) || $data->locale == 'en')
                                        <div class="form-group row {{ $errors->has('material_dimension_id') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control"
                                                for="material_dimension_id">{{ __('content.material_dimension') }}</label>
                                            <div class="col-md-9">
                                                <select id="material_dimension_id" name="material_dimension_id"
                                                    class="form-control selectpicker" required
                                                    data-live-search="true" data-live-search-placeholder="{{ __('content.material_dimension') }}"
                                                    title="{{ __('content.material_dimension') }}">
                                                    <option value="">{{ __('content.material_dimension') }}</option>
                                                    @foreach ($dimensions as $key => $value)
                                                        <option value="{{ $key }}"
                                                            @if ($data->material_dimension_id == $key) selected @endif>
                                                            {{ $value }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @if ($errors->has('material_dimension_id'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('material_dimension_id') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if (in_array('file', $translatable_fields) || $data->locale == 'en')
                                        <div class="form-group row {{ $errors->has('file') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control"
                                                for="file">{{ __('content.image') }}</label>
                                            <div class="col-md-9">
                                                <div class="custom-file">
                                                    <input type="file" id="file" name="file" accept=".jpeg,.png,.jpg,.gif"
                                                        value="{{ old('file') }}" class="custom-file-input">
                                                    <label class="custom-file-label"
                                                        for="file">{{ __('content.choose_file') }}</label>
                                                </div>

                                                @if ($data->file)
                                                    <img src="{{ asset('storage/marketing-materials/' . $data->file) }}" class="thumbnail icon mt-1"/>
                                                @endif

                                                @if ($errors->has('file'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('file') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                @if (!$readonly)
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
