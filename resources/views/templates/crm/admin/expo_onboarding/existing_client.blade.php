<form action="{{ route('expo-onboarding.index') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}" method="GET" class="form-horizontal">
    <div class="form-body">

        <input type="hidden" name="type" value="existing">

        <div class="form-group row">
            <label for="email" class="label-control col-md-3">
                {{ __('content.email') }}
            </label>
            <div class="col-lg-6 col-md-9">
                <input type="email" id="email" name="email" class="form-control" placeholder="{{ __('content.email') }}" value="{{ $request->email }}">
            </div>
        </div>

        <div class="form-group row">
            <label for="phone" class="label-control col-md-3">
                {{ __('content.phone') }}
            </label>
            <div class="col-lg-6 col-md-9">
                <div class="input-group">
                    <input type="text" id="post_code" name="post_code" class="form-control rounded-start-pill" placeholder="{{ __('content.post_code') }}" value="{{ $request->post_code }}" style="max-width: 125px;">
                    <input type="text" id="phone" name="phone" class="form-control rounded-end-pill" placeholder="{{ __('content.phone') }}" value="{{ $request->phone }}">
                </div>
            </div>
        </div>

        @if (Session::has('validation_msg'))
            <div class="form-group row">
                <div class="offset-md-3 col-6">
                    <div class="alert alert-info alert-icon-left alert-arrow-left alert-dismissible mb-0" role="alert">
                        <span class="alert-icon"><i class="las la-check text-white"></i></span>
                        <p class="mb-0">{!! session('validation_msg') !!}</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
    <div class="form-actions">
        <div class="row">
            <div class="offset-md-3 col-md-3">
                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                    {{ __('content.check') }}
                </button>
            </div>
        </div>
    </div>
</form>

@if ($request->email || $request->phone)
    @if ($user)
        <div class="border-top"></div>

        <div class="card-body">
            <div class="table-responsive mb-2">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>{{ __('content.application_id') }}</th>
                            <th>{{ __('content.name') }}</th>
                            <th>{{ __('content.email') }}</th>
                            <th>{{ __('content.phone') }}</th>
                            <th>{{ __('content.country') }}</th>
                            <th>{{ __('content.app_type') }}</th>
                            <th>{{ __('content.entity') }}</th>
                            <th>{{ __('content.lead_source') }}</th>
                            <th>{{ __('content.status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $user->application->appIdentifierId() ?? '-' }}</td>
                            <td>{{ $user->getUserHolderName() ?? '-' }}</td>
                            <td>{{ $user->email ?? '-' }}</td>
                            <td>{{ $user->phone ?? '-' }}</td>
                            <td>{{ $user->country?->name ?? '-' }}</td>
                            <td>{{ $user->application->appType?->display_name ?? '-' }}</td>
                            <td>
                                <div class="status badge badge-light-{{ $user->application->affiliateWebsite?->getBadgeClass() ?? 'primary' }}">
                                    {{ $user->application->getRegulatedEntity() ?? '-' }}
                                </div>
                            </td>
                            <td>{{ $user->application->referral?->name ?? '-' }}</td>
                            <td>
                                <span class="status badge app-status {{ $user->application->getStatusBadge() }}"
                                    data-toggle="popover" data-placement="top" data-html="true" data-trigger="hover"
                                    title="{{ __('content.profile_completion') }} {{ $user->application->profile_strength_percentage }}%"
                                    data-content="@include('components.application-missing-information', [
                                        'application_strength' => $user->application->getAppProfileStrength(
                                            $user->application),
                                        'profile_strength_percentage' =>
                                            $user->application->profile_strength_percentage,
                                    ])">
                                    {{ __('content.' . $user->application->getStatus()) }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="row mb-2">
                <div class="col-lg-6 col-md-9">
                    <div class="card shadow-sm border rounded">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">{{ __('content.id_front') }}</h6>
                        </div>
                        <div class="card-body text-center">
                            @if (!empty($frontIdPath))
                                @php
                                    $front_ext = pathinfo($frontIdPath, PATHINFO_EXTENSION);
                                    $front_src = asset('/storage/user-documents/' . $frontIdPath);
                                @endphp

                                @if (strtolower($front_ext) == 'pdf')
                                    <a class="pdf-viewer-modal d-inline-block" href="#pdf-viewer-modal"
                                        data-toggle="modal" data-asset-url="{{ $front_src }}">
                                        <img src="{{ asset_local('templates/crm/default/imgs/pdf-icon.png') }}"  alt="Front ID PDF" class="img-fluid" style="max-height: 200px;">
                                    </a>
                                @else
                                    <a class="img-viewer-modal d-inline-block" href="#img-viewer-modal"
                                        data-toggle="modal" data-asset-url="{{ $front_src }}">
                                        <img src="{{ $front_src }}" alt="Front ID" class="img-fluid rounded" style="max-height: 200px;">
                                    </a>
                                @endif
                            @else
                                <p class="text-muted mb-0">{{ __('content.no_front_id_uploaded') }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-9">
                    <div class="card shadow-sm border rounded">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">{{ __('content.id_back') }}</h6>
                        </div>
                        <div class="card-body text-center">
                            @if (!empty($backIdPath))
                                @php
                                    $back_ext = pathinfo($backIdPath, PATHINFO_EXTENSION);
                                    $back_src = asset('/storage/user-documents/' . $backIdPath);
                                @endphp

                                @if (strtolower($back_ext) == 'pdf')
                                    <a class="pdf-viewer-modal d-inline-block" href="#pdf-viewer-modal"
                                        data-toggle="modal" data-asset-url="{{ $back_src }}">
                                        <img src="{{ asset_local('templates/crm/default/imgs/pdf-icon.png') }}"
                                            alt="Back ID PDF" class="img-fluid" style="max-height: 200px;">
                                    </a>
                                @else
                                    <a class="img-viewer-modal d-inline-block" href="#img-viewer-modal"
                                        data-toggle="modal" data-asset-url="{{ $back_src }}">
                                        <img src="{{ $back_src }}" alt="Back ID" class="img-fluid rounded"
                                            style="max-height: 200px;">
                                    </a>
                                @endif
                            @else
                                <p class="text-muted mb-0">{{ __('content.no_back_id_uploaded') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <form id="expo-onboarding" class="form-horizontal" enctype="multipart/form-data" action="{{ route('expo-onboarding.store') }}" method="POST">
                {{ method_field('POST') }}
                {{ csrf_field() }}

                <input type="hidden" id="application_id" name="application_id" value="{{ $user->application_id }}">

                @if ($isAgent)
                    <h5 class="fw-bold mb-1">{{ __('content.legal_agreements') }} <span class="text-danger">*</span></h5>

                    <div class="custom-control custom-checkbox mb-1 {{ $errors->has('existing.ib_offer_agent') ? 'has-error' : '' }}">
                        <input @if ($submitDisabled) disabled @endif class="custom-control-input" type="checkbox" id="existing_ib_offer_agent"  name="existing[ib_offer_agent]" value="1" @if (old('existing.ib_offer_agent')) checked @endif>
                        <label class="custom-control-label" for="existing_ib_offer_agent">
                            {{ __('content.accept_terms') }}
                            <a href="{{ isset($legalForms['expo-ib-offer-agent']) ? asset('storage/account-forms/' . $legalForms['expo-ib-offer-agent']) : '' }}"
                                target="_blank">
                                {{ __('content.expo_existing_ib_offer') }}
                            </a>
                        </label>
                    </div>
                @endif


            
                <div class="mt-2">
                    @if (!$submitDisabled)
                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                            {{ __('content.submit_application') }}
                        </button>
                    @endif
                </div>
            </form>
        </div>
    @else
        <div class="card-body text-center text-muted">
            <div class="alert alert-warning" role="alert">
               {{ __('content.no_record_found') }}
            </div>
        </div>
    @endif
@endif