@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.resources') }}">
        @slot('prepend')
            @include('templates.crm.partials.view-resources-tabs')
        @endslot

        @forelse($webinars as $webinar)
            <div class="media d-xl-flex d-block">
                <div class="bg-image thumbnail w-20 rounded w-lg-100 mb-2 mb-xl-0 px-0"
                    style="background-image:url({{ asset('storage/webinars/' . $webinar->banner) }})"></div>
                <div class="media-body mx-lg-2 mx-0 w-80">
                    <h5 class="mt-0 font-weight-bold">{{ $webinar->title }}</h5>
                    <h6>{{ __('content.influencer') }}: {{ $webinar->influencer_name }}</h6>

                    <div class="mb-1">
                        {!! $webinar->description !!}
                    </div>
                    <div>
                        {!! $webinar->speaker_brief !!}
                    </div>

                    <x-button href="{{ route('webinar-details', $webinar->id) }}"
                        class="btn btn-outline-dark my-1">{{ __('content.details') }}</x-button>
                </div>
            </div>
            @if (!$loop->last)
                <hr class="mb-2">
            @endif
        @empty
            <div class="col-12 justify-content-center">
                <x-no-data img="templates/crm/client/imgs/resources.svg" title="{!! __('content.no_data_available') !!}"
                    subtitle="">
                </x-no-data>
            </div>
        @endforelse
    </x-page-card>


@endsection
