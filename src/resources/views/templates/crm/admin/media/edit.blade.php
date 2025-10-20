@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.show_media') }}</h4>
        </div>

        <div class="card-content">
            <div class="card-body">
                <form id="edit-app-type" class="form-horizontal"
                      action="{{ route('media.update', $file->id) }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}
                    <div class="form-body">

                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
                            <div class="col-md-9">
                                <input type="text" id="name" name="name" value="{{ old('name') ?: $file->name }}"
                                       class="form-control">
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>


                        <div class="form-group row {{ $errors->has('path') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="path">{{__('content.attachment')}}</label>
                            <div class="input-group col-md-9">
                                <div class="custom-file">
                                    <input name="path" type="file"
                                           class="custom-file-input" id="path">
                                    <label class="custom-file-label mb-0"
                                           for="path">{{ __('content.attachment') }}</label>
                                </div>
                                @php
                                    $path = $file->path;
                                    $modal_type = strtolower(pathinfo($path, PATHINFO_EXTENSION)) == 'pdf' ? 'pdf' : 'img';
                                @endphp
                                <div class="input-group-append">
                                    <button type="button"
                                            class='btn btn-outline-secondary {{ $modal_type }}-viewer-modal'
                                            href='#{{ $modal_type }}-viewer-modal' data-toggle='modal'
                                            data-asset-url="{{ $path }}">
                                        <i class="las la-cloud-download-alt"></i>
                                    </button>

                                    <button type="button" title="{{ __('content.copy') }}" data-placement="top" data-title="tooltip"
                                     class='btn btn-outline-secondary copy-clipboard' data-clipboard-text="{{ $path }}"  href="#">
                                        <i class="las la-copy"></i>
                                     </button>
                                </div>

                                @if ($errors->has('path'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('path') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit"
                                        class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection



