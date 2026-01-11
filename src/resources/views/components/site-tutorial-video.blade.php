<div>
    @if($get_videos)
        @php $path_link = 'https://www.youtube.com/embed/' . $get_videos['open-individual-account']; @endphp
        <div class="w-60 m-5 border p-3 shadow-lg rounded bg-white site-tutorial-video shake">
            <button class="tutorial-cookie mx-1 text-lg"><i class="las la-times la-xs relative bottom-1"></i></button>

            <div class="flex">
                <a class="me-3 video-viewer-modal" href='#video-viewer-modal' data-toggle='modal' data-video-url="{{$path_link}}">
                    <i class="las la-play-circle la-3x"></i>
                </a>
                <p class="text-sm mb-0">{{ __('content.site_tutorial_videos') }}</p>
            </div>
        </div>
    @endif
</div>


