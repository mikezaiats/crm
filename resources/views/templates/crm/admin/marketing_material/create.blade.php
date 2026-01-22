@extends('templates.crm.layout')
@section('content')
    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.create_marketing_materials') }}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form id="create-marketing-material" class="form-horizontal" enctype="multipart/form-data"
                                action="{{ route('marketing-materials.store') }}" method="POST">
                                {{ csrf_field() }}

                                <div class="form-body">

                                    <div
                                        class="form-group row {{ $errors->has('material_category_id') ? ' has-error' : '' }}">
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
                                                        @if (old('material_category_id') == $key) selected @endif>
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

                                    <div
                                        class="form-group row {{ $errors->has('material_dimension_id') ? ' has-error' : '' }}">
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
                                                        @if (old('material_dimension_id') == $key) selected @endif>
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


                                    <div class="form-group row {{ $errors->has('file') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control"
                                            for="file">{{ __('content.image') }}</label>
                                        <div class="col-md-9">
                                            <div class="custom-file">
                                                <input type="file" id="file" name="file" accept=".jpeg,.png,.jpg,.gif"
                                                    value="{{ old('file') }}" class="custom-file-input" required>
                                                <label class="custom-file-label"
                                                    for="file">{{ __('content.choose_file') }}</label>
                                            </div>
                                            @if ($errors->has('file'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('file') }}</strong>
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
