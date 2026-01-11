@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.update_application_comment')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">

                <form class="form-horizontal" action="{{ route('comments.update', $comment->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    {{ method_field('PUT') }}
                    <input {{ $readonly ? 'disabled' : '' }} type="hidden" name="referrer" value="{{ ($referrer ?? '') }}" />

                    <div class="form-group row {{ $errors->has('comment') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="comment">{{__('content.comment')}}</label>
                        <div class="col-md-9">
                            <textarea {{ $readonly ? 'readonly' : '' }} rows="4" id="comment" name="comment"  class="form-control">{{ (old('comment')) ?: $comment->comment }}</textarea>
                            @if ($errors->has('comment'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('comment') }}</strong>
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

                                @php
                                    $path = $comment->attachment;
                                    $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                    $path_src = asset('/storage/comments/' . $path);
                                @endphp

                                @if ($comment->attachment)
                                    <div class="input-group-append">
                                        @if (strtolower($path_extention) == 'pdf')
                                            <button type="button" class='btn btn-outline-secondary pdf-viewer-modal'
                                                    href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </button>
                                        @else
                                            <button type="button" class='btn btn-outline-secondary img-viewer-modal'
                                                    href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </button>
                                        @endif
                                    </div>
                                @endif
                                @if ($errors->has('attachment'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('attachment') }}</strong>
                                    </span>
                                @endif
                        </div>
                    </div>


                    @if (!$readonly && !$is_approved_trans)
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
