@extends('templates.crm.client-layout')
@section('content')

    @can('approved-account')
        <x-page-card title="{{ __('content.uploaded_documents') }}">
            @if (count($user_documents) > 0)
                <div class="form-body">
                    <div class="row">
                        @foreach ($user_documents as $document)
                            <div class=" col-xl-3 col-lg-3 col-md-3 col-sm-6 col-xs-6 mb-2">
                                <a class='img-viewer-modal thumbnail'
                                    data-asset-url="{{ asset('storage/user-documents/' . $document->path) }}">
                                    <span class="bg-image"
                                        style="background-image:url({{ asset('storage/user-documents/' . $document->path) }})"></span>
                                </a>
                                <div class="text-capitalize caption mt-1">
                                    {{ __('content.' . $document->type) }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </x-page-card>
    @else
        <x-page-card title="">
            <div class="form-body text-center p-2 p-md-3 mt-1 mt-md-0">
                <div class="row">
                    <div class="col-12">
                        <h1 class="text-danger text-uppercase font-weight-bold">
                            {{ __('content.verify_your_documents') }}</h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <p>{{ __('content.verify_your_documents_description') }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <h4 class="font-weight-bold my-3">{{ __('content.verify_your_document_venifits_description') }}
                        </h4>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-md-2 col-sm-4 col-6">
                        <img class="mb-1 img-fluid" src="{{ asset_local('templates/crm/default/imgs/kycs-1.png') }}" />
                        <p class="font-weight-bold">{{ __('content.verify_your_document_venifits_contetn_1') }}</p>
                    </div>
                    <div class="col-md-2 col-sm-4 col-6">
                        <img class="mb-1 img-fluid" src="{{ asset_local('templates/crm/default/imgs/kycs-2.png') }}" />
                        <p class="font-weight-bold">{{ __('content.verify_your_document_venifits_contetn_2') }}</p>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-md-6 col-12 mt-2">
                        <a class="btn btn-danger btn-block" href="{{ route('upload-documents') }}">
                            @if (count($user_documents) > 0)
                                {{ __('content.update') }}
                            @else
                                {{ __('content.complete_verification') }}
                            @endif
                        </a>
                    </div>
                </div>
            </div>
        </x-page-card>
    @endcan

@endsection
