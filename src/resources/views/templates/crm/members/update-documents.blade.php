@extends('templates.crm.client-layout')
@section('content')

    @php
        $iso = auth()->user()?->application?->affiliateWebsite?->iso;
        $id_wise = current_affiliate_config_key('id_wise', $iso);
    @endphp

    <x-page-card title="{{ __('content.my_account') }}">

        @slot('prepend')
            @include('templates.crm.partials.view-profile-tabs')
        @endslot

        <div class="timeline-card border-grey border-lighten-2 mb-0">
            @if ($user->application->appType->name == 'corporate')
                @include('templates.crm.forms.documents-corp-form')
            @else
                <form class="form-horizontal" enctype="multipart/form-data" action="{{ route('store-personal-documents') }}"
                    method="POST">
                    <div class="form-body mx-auto">
                        {{ method_field('PUT') }}
                        {{ csrf_field() }}

                        <div class="form-group row">
                            <div class="col-xl-12 col-lg-12 col-md-12">
                                <h4 class="font-weight-bold text-uppercase">{{ __('content.identity_document') }}</h4>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-xl-6 col-lg-6 col-12">
                                <h5 class="font-weight-bold">{{ __('content.proof_doc_accept_content_1') }}</h5>
                                <ul class="mb-0 px-1 mb-md-1">
                                    <li>{{ __('content.id_doc_accepted_2') }}</li>
                                    @if (
                                        !$user->can('access-jsc-regulation') ||
                                            ($user->can('access-jsc-regulation') && $user->userCitizenship && $user->userCitizenship->country_code != 'JO'))
                                        <li>{{ __('content.id_doc_accepted_1') }}</li>
                                        <li>{{ __('content.id_doc_accepted_3') }}</li>
                                    @endif
                                </ul>
                            </div>

                            <div class="col-xl-6 col-lg-6 col-12">
                                <h5 class="font-weight-bold">{{ __('content.id_doc_content_1') }}</h5>
                                <ul class="mb-0 px-1">
                                    <li>{{ __('content.id_doc_content_2') }}</li>
                                    <li>{{ __('content.id_doc_content_3') }}</li>
                                    <li>{{ __('content.id_doc_content_4') }}</li>
                                </ul>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-xl-6 col-lg-6 col-md-6 text-center mb-md-0 mb-2">
                                <div class="p-4 card-border rounded upload-card">
                                    @if ($user_documents && array_key_exists('id_card_1', $user_documents))
                                        @php
                                            $path = $user_documents['id_card_1'];
                                            $path_extention = substr($path, -3);
                                            $path_src = asset('/storage/user-documents/' . $path);
                                        @endphp
                                        @if ($path_extention == 'pdf' || $path_extention == 'PDF')
                                            <a class='pdf-viewer-modal' href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <div><i class="las la-eye la-5x text-primary primary-filter"></i></div>
                                                <div class="font-weight-bold text-capitalize text-primary">
                                                    {{ __('content.show_uploaded_document') }}</div>
                                            </a>
                                        @else
                                            <a class='img-viewer-modal' href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <div><i class="las la-eye la-5x text-primary primary-filter"></i></div>
                                                <div class="font-weight-bold text-capitalize text-primary">
                                                    {{ __('content.show_uploaded_document') }}</div>
                                            </a>
                                        @endif
                                    @else
                                        <i class="las la-cloud-upload-alt la-5x"></i>
                                    @endif

                                    @if (!$id_wise)
                                        <p class="font-weight-bold text-capitalize text-primary mt-2">
                                            <a href="#" onclick="event.preventDefault()" class="upload-document"
                                                data-file="front_id">
                                                {{ __('content.upload_front_doc') }}
                                            </a>
                                        </p>
                                    @endif
                                    <p class="small"> {{ __('content.note_file_of_type') }}</p>
                                    <input type="file" name="front_id" class="d-none custom-uploader">
                                    <span class="upload-document-label text-success"></span>
                                    @if ($errors->has('front_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('front_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="col-xl-6 col-lg-6 col-md-6 text-center">
                                <div class="p-4 card-border rounded upload-card">
                                    @if ($user_documents && array_key_exists('id_card_2', $user_documents))
                                        @php
                                            $path = $user_documents['id_card_2'];
                                            $path_extention = substr($path, -3);
                                            $path_src = asset('/storage/user-documents/' . $path);
                                        @endphp
                                        @if ($path_extention == 'pdf' || $path_extention == 'PDF')
                                            <a class='pdf-viewer-modal' href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <div><i class="las la-eye la-5x text-primary primary-filter"></i></div>
                                                <div class="font-weight-bold text-capitalize text-primary">
                                                    {{ __('content.show_uploaded_document') }}</div>
                                            </a>
                                        @else
                                            <a class='img-viewer-modal' href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <div><i class="las la-eye la-5x text-primary primary-filter"></i></div>
                                                <div class="font-weight-bold text-capitalize text-primary">
                                                    {{ __('content.show_uploaded_document') }}</div>
                                            </a>
                                        @endif
                                    @else
                                        <i class="las la-cloud-upload-alt la-5x"></i>
                                    @endif
                                    @if (!$id_wise)
                                        <p class="font-weight-bold text-capitalize text-primary mt-2">
                                            <a href="#" onclick="event.preventDefault()" class="upload-document"
                                                data-file="back_id">
                                                {{ __('content.upload_back_doc') }}
                                            </a>
                                        </p>
                                    @endif
                                    <p class="small"> {{ __('content.note_file_of_type') }}</p>
                                    <input type="file" name="back_id" class="d-none custom-uploader">
                                    <span class="upload-document-label text-success"></span>
                                    @if ($errors->has('back_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('back_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if ($id_wise)
                            <x-button target="__blank" href="{{ route('upload-documents') }}">
                                {{ __('content.upload_documents') }}
                            </x-button>
                        @endif

                        <hr class="mt-4" />

                        <div class="row mb-1">
                            <div class="col-xl-12 col-lg-12 col-md-12">
                                <h4 class="font-weight-bold text-uppercase">{{ __('content.proof_of_residence') }}</h4>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-xl-6 col-lg-6 col-md-12 mb-1 mb-lg-0">
                                <h5 class="font-weight-bold">{{ __('content.proof_doc_accept_content_1') }}</h5>
                                <ul class="mb-0 px-1 mb-md-1">
                                    <li>{{ __('content.proof_doc_accept_content_2') }}</li>
                                    <li>{{ __('content.proof_doc_accept_content_3') }}</li>
                                    <li>{{ __('content.proof_doc_accept_content_6') }}</li>
                                    <li>{{ __('content.proof_doc_accept_content_7') }}</li>
                                    @if ($user && $user->country && in_array($user->country->country_code, ['VN']))
                                        <li>{{ __('content.valid_national_identity_card') }}</li>
                                        <li>{{ __('content.drivers') }}</li>
                                    @endif
                                </ul>
                            </div>

                            <div class="col-xl-6 col-lg-6 col-12">
                                <h5 class="font-weight-bold">{{ __('content.id_doc_content_1') }}</h5>
                                <ul class="mb-0 px-1">
                                    <li>{{ __('content.id_doc_content_2') }}</li>
                                    <li>{{ __('content.proof_doc_not_accept_content_1') }}</li>
                                    <li>{!! __('content.proof_doc_not_accept_content_2') !!}</li>
                                </ul>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-xl-6 col-lg-6 col-md-6 text-center">
                                <div class="p-4 card-border rounded upload-card">
                                    @if ($user_documents && array_key_exists('utility_bill', $user_documents))
                                        @php
                                            $path = $user_documents['utility_bill'];
                                            $path_extention = substr($path, -3);
                                            $path_src = asset('/storage/user-documents/' . $path);
                                        @endphp
                                        @if ($path_extention == 'pdf' || $path_extention == 'PDF')
                                            <a class='pdf-viewer-modal' href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <div><i class="las la-eye la-5x text-primary primary-filter"></i></div>
                                                <div class="font-weight-bold text-capitalize text-primary">
                                                    {{ __('content.show_uploaded_document') }}</div>
                                            </a>
                                        @else
                                            <a class='img-viewer-modal' href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <div><i class="las la-eye la-5x text-primary primary-filter"></i></div>
                                                <div class="font-weight-bold text-capitalize text-primary">
                                                    {{ __('content.show_uploaded_document') }}</div>
                                            </a>
                                        @endif
                                    @else
                                        <i class="las la-cloud-upload-alt la-5x"></i>
                                    @endif
                                    <p class="font-weight-bold text-capitalize text-primary mt-2">
                                        <a href="#" onclick="event.preventDefault()" class="upload-document"
                                            data-file="residence">
                                            {{ __('content.upload_residence_doc') }}
                                        </a>
                                    </p>
                                    <p class="small"> {{ __('content.note_file_of_type') }}</p>
                                    <input type="file" name="residence" class="d-none custom-uploader">
                                    <span class="upload-document-label text-success"></span>
                                    @if ($errors->has('residence'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('residence') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- <hr class="mt-4" /> --}}

                        <div class="form-group row">
                            <div class="col-xl-12 col-lg-12 col-md-12">
                                <x-button type="submit">
                                    @can('approved-account')
                                        {{ __('content.request') }}
                                    @else
                                        {{ __('content.update') }}
                                    @endcan
                                </x-button>
                            </div>
                        </div>
                    </div>
                </form>
            @endif
        </div>

    </x-page-card>

@endsection
