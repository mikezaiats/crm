<div class="modal fade fixed w-full h-full mx-auto hidden z-30" id="language-modal" tabindex="-1" role="dialog" aria-labelledby="languageModal" aria-hidden="true">
    <div class="modal-dialog lg:max-w-sm lg:mx-auto mx-4  bg-white rounded" role="document"
        style="box-shadow: 0px 0px 5px 3px #00000024;">
        <div class="modal-content">
            <div class="modal-header flex flex-row justify-between border-b">
                <h5 class="modal-title p-4" id="languageModal">{{ __('content.Language') }}</h5>
                <button type="button" class="btn-close pe-3" data-bs-dismiss="modal" aria-label="Close">
                    <i class="las la-times"></i>
                </button>
            </div>
            <div class="modal-body py-3">
                <ul class="list-inline mb-0 text-center leading-10">
                    @php $site_langs = site_langs(); @endphp
                    @foreach ($site_langs as $localeCode => $localeName)
                        @php $url = LaravelLocalization::getLocalizedURL($localeCode) @endphp
                        <li>
                            <a class="text-capitalize" rel="alternate" hreflang="{{ $localeCode }}"
                                href="{{ $url }}">
                                {{ $localeName }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="modal fade fixed w-full h-full  mx-auto hidden z-30" id="video-viewer-modal" tabindex="-1" role="dialog" aria-labelledby="imgViewerModal" aria-hidden="true">
    <div class="modal-dialog lg:max-w-4xl lg:mx-auto mx-4  bg-white rounded" role="document"
        style="box-shadow: 0px 0px 5px 3px #00000024;">
        <div class="modal-content">
            <div class="modal-header flex flex-row justify-between border-b">
                <h5 class="modal-title p-4" id="imgViewerModal">&nbsp;</h5>
                <button type="button" class="btn-close pe-3" data-bs-dismiss="modal" aria-label="Close">
                    <i class="las la-times"></i>
                </button>
            </div>
            <div class="modal-body p-3">
                <iframe width="100%" height="450" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>

<div class="modal fade fixed w-full h-full  mx-auto hidden z-30" id="img-viewer-modal" tabindex="-1" role="dialog" aria-labelledby="imgViewerModal" aria-hidden="true">
    <div class="modal-dialog lg:max-w-7xl lg:mx-auto mx-4  bg-white rounded" role="document"
        style="box-shadow: 0px 0px 5px 3px #00000024;">
        <div class="modal-content">
            <div class="modal-header flex flex-row justify-between border-b">
                <h5 class="modal-title p-4" id="imgViewerModal">&nbsp;</h5>
                <button type="button" class="btn-close pe-3" data-bs-dismiss="modal" aria-label="Close">
                    <i class="las la-times"></i>
                </button>
            </div>
            <div class="modal-body p-3">
                <img class="img-fluid w-100" alt="image viewer" />
            </div>
        </div>
    </div>
</div>

<div class="modal fade fixed w-full h-full mx-auto hidden z-30" id="corporate-events" tabindex="-1" role="dialog" aria-labelledby="corporateEvents" aria-hidden="true">
    <div class="modal-dialog lg:max-w-sm lg:mx-auto mx-4  bg-white rounded" role="document"
        style="box-shadow: 0px 0px 5px 3px #00000024;">
        <div class="modal-content">
            <div class="modal-header flex flex-row justify-between border-b">
                <h5 class="modal-title p-4" id="corporateEvents">{{ __('content.Language') }}</h5>
                <button type="button" class="btn-close pe-3" data-bs-dismiss="modal" aria-label="Close">
                    <i class="las la-times"></i>
                </button>
            </div>
            <div class="modal-body py-3">
                <p><b>{{ __('content.company_name') }}: </b><span class="company"></span></p>
                <p class="text-capitalize"><b>{{ __('content.market') }}: </b><span class="market"></span></p>
                <p><b>{{ __('content.created_at') }}: </b><span class="date"></span></p>
                <p class="none"><b>{{ __('content.note') }}: </b><span class="notes"></span></p>
            </div>
        </div>
    </div>
</div>

<div class="modal fade hidden" id="entity-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-lg modal-dialog" role="dialog">
        <div class="modal-content map-w-100">
            <div class="modal-header border-bottom-0">
                <button type="button" class="btn-close xs-small" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-5">
                <div class="row">
                    <div class="offset-xl-2 col-xl-8 offset-lg-1 col-lg-10 col-md-12 col-12">
                        <div class="text-center mb-4">
                            <h4 class="text-danger fw-bold text-uppercase">{{ __('content.please_note') }}</h4>
                        </div>
                        <p class="mb-0 fw-bold text-justify">{!! __('content.entity_redirect_entity_note') !!}</p>
                        <div class="text-center mt-4">
                            <button class="btn btn-md btn-outline-danger"
                                data-bs-dismiss="modal">{{ __('content.cancel') }}</button>
                            <a class="btn btn-md btn-success" href="">{{ __('content.continue') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
