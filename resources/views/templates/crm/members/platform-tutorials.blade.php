@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.resources') }}">

        @slot('prepend')
            @include('templates.crm.partials.view-resources-tabs')
        @endslot

        @if (count($all_platform_tutorials) > 0)
            @foreach ($all_platform_tutorials as $tutorial)
                @php
                    $path_link = 'https://www.youtube.com/embed/' . $tutorial->link;
                @endphp

                @if ($loop->index % 4 == 0)
                    <div class="row mb-xl-2">
                @endif

                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                    <a class="videos-viewer-modal" href="#videos-viewer-modal" data-toggle='modal'
                        data-asset-url="{{ $path_link }}">
                        <div class="bg-image d-flex justify-content-center"
                            style="background:linear-gradient(to right, #2d30338c, #2d30338c),url('{{ asset('storage/platform-tutorials/' . $tutorial->thumbnail) }}');background-size: cover;flex-direction: column;">
                            <div class="text-white text-center">
                                <i class="las la-4x la-play-circle text-white"></i>
                            </div>
                        </div>
                        <p class="text-dark my-1 text-normal">{{ $tutorial->title }}</p>
                    </a>
                </div>

                @if (($loop->index + 1) % 4 == 0 || $loop->last)
                    </div>
                @endif
            @endforeach
        @else
            {{ __('content.no_data_available') }}
        @endif

    </x-page-card>

@endsection
