@extends('templates.crm.layout')
@section('content')

    @foreach ($flag_type->flagTypeLogs as $log)
        <div class="card mb-1">
            <div class="card-content collapse show">
                <div class="card-body">
                    <div class="media-list media-bordered">
                        <div class="media p-0">
                            <div class="media-body break-word">
                                <p>{{ $log->title }}</p>
                                <p>{{ $log->comment }}</p>
                                <p>{{ $flag_type[$log->color] ?? "" }}</p>
                                @if ($log->attachment)
                                    @php
                                        $path = $log->attachment;
                                        $d_path_extension = pathinfo($path, PATHINFO_EXTENSION);
                                        $path_src = asset('/storage/flag-type/'. $path);
                                        $modal_type = strtolower($d_path_extension) == 'pdf' ? 'pdf' : 'img';
                                    @endphp
                                    <a class="{{ $modal_type }}-viewer-modal small"
                                        href="#{{ $modal_type }}-viewer-modal"
                                        data-toggle='modal' data-asset-url="{{ $path_src }}">
                                        <i class="la la-paperclip"></i> {{ __('content.attachment') }}
                                    </a>
                                @endif

                                <ul class="list-inline mb-0">
                                    <li class="mr-05 small">
                                        {{ $log->created_at->diffForHumans() }} - {{ __('content.by') }} {{$log->commenter?->full_name ?? __('content.system')}}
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
