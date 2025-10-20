@extends('templates.crm.layout')
@section('content')

    <div class="row">
        @forelse($all_activities as $document)
             @php
                $d_path_src = $document['path'];
                $d_path_extension = pathinfo($d_path_src, PATHINFO_EXTENSION);
            @endphp

            @if ($document['type'])
                <div class="col-lg-2 col-md-3 mb-4">
                    <div class="card h-100">
                        @if ($d_path_extension == 'pdf' || $d_path_extension == 'PDF')
                            <a class='pdf-viewer-modal'
                                href='#pdf-viewer-modal'
                                data-toggle='modal'
                                data-asset-url="{{ $d_path_src }}">
                                <span class="bg-image" style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                            </a>
                        @else
                            <a class='img-viewer-modal'
                                href='#img-viewer-modal'
                                data-toggle='modal'
                                data-asset-url="{{ $d_path_src }}">
                                <span class="bg-image" style="background-image:url('{{ $d_path_src }}')"></span>
                            </a>
                        @endif

                        <div class="card-body">
                            <p>{{ __('content.' . $document['type']) ?? '-' }}</p>

                            @if (!empty($document['causer_name']) && $document['causer_name'] !== '-')
                                <p class="card-text">
                                    {{__('content.updated_by') }}
                                    <a class="card-link" target="_blank" href="{{ route('manage-applications.show', $document['causer']) }}">
                                        {{ $document['causer_name'] }}
                                    </a>
                                </p>
                            @endif
                        </div>

                        <div class="card-footer">
                            <small class="text-muted">
                                <span class="text-uppercase">{{ $document['event'] }}</span>
                                {{ \Carbon\Carbon::parse($document['created_at'])->format('Y-m-d H:i:s') }}
                            </small>
                        </div>
                    </div>
                </div>
            @endif
        @empty
            <div class="col-12">
                <div class="alert alert-secondary alert-icon-left alert-arrow-left" role="alert">
                    <span class="alert-icon"><i class="las la-exclamation text-white"></i></span>
                    <p class="mb-0">{{ __('content.no_data_available') }}</p>
                </div>
            </div>
        @endforelse
    </div>

@endsection
