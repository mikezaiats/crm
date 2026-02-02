@extends('templates.site.external')
@section('content')

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8">
                <div class="card portfolio-card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-4 text-center mb-3 mb-md-0">
                                @if($portfolio->avatar_path)
                                    <img src="{{ asset('storage/uploads/' . $portfolio->avatar_path) }}" alt="{{ $portfolio->name }}" class="portfolio-avatar img-fluid rounded-circle">
                                @endif
                            </div>

                            <div class="col-12 col-md-8 text-center text-md-left">
                                <h1 class="font-weight-bold mb-1">{{ $portfolio->name }}</h1>

                                @if($portfolio->title)
                                    <h5 class="text-secondary mb-1">{{ $portfolio->title }}</h5>
                                @endif

                                @if($portfolio->location)
                                    <div class="text-muted mb-3">
                                        {{ $portfolio->location }}
                                    </div>
                                @endif

                                <div class="mb-2">
                                    <a href="{{ route('portfolio.vcard', $portfolio->id) }}" class="btn btn-secondary rounded-pill d-sm-none">
                                        Save to contacts
                                    </a>

                                    @if($portfolio->contact_info['affiliate_link'] ?? false)
                                        <a href="{{ $portfolio->contact_info['affiliate_link'] }}" class="btn btn-outline-secondary rounded-pill">
                                            Open an account
                                        </a>
                                    @endif
                                </div>

                                <div class="portfolio-actions d-flex flex-wrap justify-content-center justify-content-md-start">
                                    @if($portfolio->contact_info['phone'] ?? false)
                                        <a href="tel:{{ $portfolio->contact_info['phone'] }}"
                                            class="btn btn-secondary btn-icon rounded-circle"
                                            aria-label="Call">
                                            <i class="las la-phone"></i>
                                        </a>
                                    @endif

                                    @if($portfolio->contact_info['email'] ?? false)
                                        <a href="mailto:{{ $portfolio->contact_info['email'] }}"
                                            class="btn btn-secondary btn-icon rounded-circle"
                                            aria-label="Email">
                                            <i class="las la-envelope"></i>
                                        </a>
                                    @endif

                                    @if($portfolio->contact_info['whatsapp'] ?? false)
                                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $portfolio->contact_info['whatsapp']) }}"
                                            target="_blank" rel="noopener"
                                            class="btn btn-secondary btn-icon rounded-circle"
                                            aria-label="WhatsApp">
                                            <i class="lab la-whatsapp"></i>
                                        </a>
                                    @endif

                                    @if($portfolio->contact_info['linkedin'] ?? false)
                                        <a href="{{ $portfolio->contact_info['linkedin'] }}"
                                            target="_blank" rel="noopener"
                                            class="btn btn-secondary btn-icon rounded-circle"
                                            aria-label="LinkedIn">
                                            <i class="lab la-linkedin-in"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
