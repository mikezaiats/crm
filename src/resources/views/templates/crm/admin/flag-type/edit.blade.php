@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.update_application_comment')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('flag-types.update', $flag_type->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    {{ method_field('PUT') }}
                    <input {{ $readonly ? 'disabled' : '' }} type="hidden" name="referrer" value="{{ ($referrer ?? '') }}" />

                    <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="comment">{{__('content.title')}}</label>
                        <div class="col-md-9">
                            <input type="text" {{ $readonly ? 'readonly' : '' }} rows="4" id="title" name="title"  class="form-control" value="{{ (old('title')) ?: $flag_type->title }}">
                            @if ($errors->has('title'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('title') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('comment') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="comment">{{__('content.comment')}}</label>
                        <div class="col-md-9">
                            <textarea {{ $readonly ? 'readonly' : '' }} rows="4" id="comment" name="comment"  class="form-control">{{ (old('comment')) ?: $flag_type->comment }}</textarea>
                            @if ($errors->has('comment'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('comment') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('color') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="comment">{{__('content.color')}}</label>
                        <div class="col-md-9">
                            <select class="form-control @error('color') is-invalid @enderror" name="color">
                                <option value="">{{__("content.color")}}</option>
                                @foreach($flag_type::COLORS as $key=> $color)
                                    <option value="{{ $key }}" {{ !is_null($flag_type->color) && $key == $flag_type->color ? 'selected' : '' }}>{{ __("content.$color") }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('color'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('color') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('attachment') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="attachment">{{__('content.attachment')}}</label>
                        <div class="input-group col-md-9">
                            <div class="custom-file">
                                <input {{ $readonly ? 'disabled' : '' }} name="attachment" type="file" class="custom-file-input" id="attachment" >
                                <label class="custom-file-label mb-0" for="attachment">{{ __('content.attachment') }}</label>
                            </div>
                            @if ($flag_type->attachment)
                                @php
                                    $path = $flag_type->attachment;
                                    $d_path_extension = pathinfo($path, PATHINFO_EXTENSION);
                                    $path_src = asset('/storage/flag-type/'. $path);
                                    $modal_type = strtolower($d_path_extension) == 'pdf' ? 'pdf' : 'img';
                                @endphp
                                <div class="input-group-append">
                                    <button type="button" class='btn btn-outline-secondary {{ $modal_type }}-viewer-modal'
                                            href='#{{ $modal_type }}-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                        <i class="las la-cloud-download-alt"></i>
                                    </button>
                                </div>
                            @endif
                            @if ($errors->has('attachment'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('attachment') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    @if ($user?->role_id == 11)
                        <div class="form-group row  {{ $errors->has('all_client') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="all_client">{{__('content.all_client')}}</label>
                            <div class="input-group col-md-9">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="all_client" name="all_client" value="1" {{ old('all_client' , $flag_type->all_client) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="all_client">{{ __('content.check_client') }}</label>
                                @if ($errors->has('all_client'))
                                    <span class="help-block">
                                        {{ $errors->first('all_client') }}
                                    </span>
                                @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (!$readonly)
                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

@endsection
