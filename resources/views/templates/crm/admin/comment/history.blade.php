@extends('templates.crm.layout')
@section('content')

    @foreach ($comment->commentLog as $log)
        <div class="card mb-1">
            <div class="card-content collapse show">
                <div class="card-body">
                    <div class="media-list media-bordered">
                        <div class="media p-0">
                            <div class="media-body break-word">
                                <p>{{ $log->comment }}</p>

                                @if($log->attachment)
                                    @php
                                        $path = $log->attachment;
                                        $path_extension = substr($path, -3);
                                        $path_src = asset('/storage/comments/'. $path);
                                    @endphp

                                    @if ($path_extension == "pdf" || $path_extension == "PDF")
                                        <a class='pdf-viewer-modal' href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                            <p> <i class="las la-paperclip"></i>  {{ __('content.attachment') }}</p>
                                        </a>
                                    @else
                                        <a class='img-viewer-modal d-block' href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                            <p><i class="las la-paperclip"></i>  {{ __('content.attachment') }}</p>
                                        </a>
                                    @endif
                                @endif

                                <ul class="list-inline mb-0">
                                    <li class="mr-05 small">
                                        {{ $log->created_at->diffForHumans() }}
                                        -  {{ __('content.by') }} {{$log->commenter->full_name}}
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

@endsection
