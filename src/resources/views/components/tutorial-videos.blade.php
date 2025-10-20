<div>
    <div class="heading-elements gap-x">
        @isset($get_videos)
            @php $path_link = 'https://www.youtube.com/embed/' . $get_videos->link; @endphp
            <a class="videos-viewer-modal" href="#videos-viewer-modal" data-toggle='modal' data-asset-url="{{$path_link}}">
                <img class="img-fluid video-icon" src="{{ asset_local('templates/crm/default/imgs/video-icon.png') }}">
            </a>
        @endisset
    </div>
</div>
