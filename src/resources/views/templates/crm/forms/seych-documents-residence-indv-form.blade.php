<form id="proof_of_residence" wire:submit.prevent="" class="form-horizontal">
    <div class="form-body">
        <div class="form-group row">
            @if ($multiSteps && !is_mobile_user())
                <div class="col-3 label-control">
                    <img class="img-fluid white-filter icon3"
                        src="{{ asset_local('templates/crm/default/imgs/identification_information.png') }}"
                        alt="{{ __('content.profile_documents') }}">
                </div>
            @endif
            <div class=" col-md-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                <label class="h5 font-weight-bold mb-0 text-uppercase">
                    {{ __('content.profile_documents') }}
                </label>
            </div>
        </div>

        <div class="form-group row offset-md-3">
            <div class="col-xl-12 col-lg-12 col-md-12">
                <label class="font-weight-bold text-uppercase">{{ __('content.proof_of_residence') }}</label>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 mb-1">
                <p><b>{{ __('content.proof_doc_accept_content_1') }}</b></p>
                <ul class="mb-0 mb-md-1">
                    <li>{{ __('content.seych_proof_doc_accept_content_2') }}</li>
                    <li>{{ __('content.seych_proof_doc_accept_content_3') }}</li>
                    <li>{{ __('content.seych_proof_doc_accept_content_6') }}</li>
                    <li>{{ __('content.seych_proof_doc_accept_content_8') }}</li>
                </ul>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12">
                <p><b>{{ __('content.id_doc_content_1') }}</b></p>
                <ul class="mb-0">
                    <li>{{ __('content.id_doc_content_2') }}</li>
                    <li>{{ __('content.proof_doc_not_accept_content_1') }}</li>
                    <li>{!! __('content.seych_proof_doc_not_accept_content_2') !!}</li>
                </ul>
            </div>
        </div>

        <div class="form-group row {{ $errors->has('utility_bills') ? ' has-error' : '' }}">
            <label class="col-md-3 label-control">{{ __('content.utility_bill') }}</label>
            <div class="col-md-9 col-12">
                <div class="input-group {{ $errors->has('utility_bills') ? 'is-invalid' : '' }}">
                    <div class="custom-file p-2" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                        x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                        <input type="file" id="utility_bills" name="utility_bills" wire:model.lazy="utility_bills"
                            class="custom-file-input animated">
                        <label class="custom-file-label" for="utility_bills">
                            <div style="display: none" x-show="state==2">
                                <i class="las la-check text-success"></i>
                                <span class="text-success">{{ __('content.document_uploaded') }}</span>
                            </div>
                            <div style="display: none" x-show="state==3">
                                <i class="las la-times text-danger"></i>
                                <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                            </div>
                            <div x-show="state == 0" wire:ignore class="choose_file">{{ __('content.choose_file') }}
                            </div>
                            <div style="display: none" x-show="state==1" wire:ignore
                                class="spinner-border spinner-border-sm text-info"></div>
                        </label>
                    </div>
                    @if ($user_documents && array_key_exists('utility_bill', $user_documents))
                        @php
                            $path = $user_documents['utility_bill'];
                            $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                            $path_src = asset('/storage/user-documents/' . $path);
                        @endphp
                        <div class="input-group-append">
                            @if (strtolower($path_extention) == 'pdf')
                                <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                    data-toggle='modal' data-asset-url="{{ $path_src }}">
                                    <i class="las la-cloud-download-alt"></i>
                                </x-button>
                            @else
                                <x-button type="button" class='img-viewer-modal' href='#img-viewer-modal'
                                    data-toggle='modal' data-asset-url="{{ $path_src }}">
                                    <i class="las la-cloud-download-alt la-x2"></i>
                                </x-button>
                            @endif
                            @can('delete-user_document')
                                <x-button type="button" class='confirmation_dialog d-flex align-items-center'
                                    color="dark" data-toggle='modal'
                                    data-url="{{ route('user-documents.destroy', $path) }}" data-method="DELETE">
                                    <i class="las la-times"></i>
                                </x-button>
                            @endcan
                        </div>
                    @endif
                    @if ($errors->has('utility_bills'))
                        <span class="help-block">
                            <strong>{{ $errors->first('utility_bills') }}</strong>
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</form>
