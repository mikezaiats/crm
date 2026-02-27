@if ($multiSteps && affiliate_config_key('idwise_enabled', 'jo'))
    <div id='proof_of_identity' class="setup-content">
        <div class="form-group row offset-md-3">
            <div class="col-xl-12 col-lg-12 col-md-12">
                <div id="idwise-mount"></div>
            </div>
        </div>
    </div>

    @php
        if (isset($this->upload_type)) {
            $configKey = match ($this->upload_type) {
                'upload' => 'idwise_employee_upload_journey',
                default => 'idwise_journey_id',
            };
        } else {
            $configKey = 'idwise_journey_id';
        }
    @endphp

    @if (isset($this->upload_type))
        @script
        <script>
            if (typeof IDWise !== 'undefined') {
                IDWise.initialize({
                    locale: '{{ locale() == 'fa' ? 'fa-AF' : locale() }}',
                    clientKey: '{{ affiliate_config_key('idwise_client_key', 'jo') }}',
                }).then((idwise) => {
                    idwise.startJourney({
                        mount: '#idwise-mount',
                        journeyDefinitionId: '{{ affiliate_config_key($configKey, 'jo') }}',
                        referenceNo: "{{ auth()->user()?->application_id }}",
                        eventHandlers: {
                            onFinished: function(details) {
                                $wire.set('docs_uploaded', true);
                            },
                            onJourneyCancelled: function() {
                                window.location.reload();
                            }
                        }
                    });
                }).catch(() => {
                    console.error('IDWise initialization failed');
                });
            }
        </script>
        @endscript
    @endif

    <!-- if user upload his docs or docs already saved show additional docs -->
    @if ($docs_uploaded || $docs_saved)
        <div class="form-group row offset-md-3">
            <div class="col-xl-12 col-lg-12 col-md-12">
                <label class="font-weight-bold text-uppercase">{{ __('content.proof_of_residence') }}</label>
            </div>
        </div>

        <div class="form-group row">
            <div class="col-md-9 offset-md-3 row">
                <div class="col-xl-6 col-lg-6 col-12">
                    <p><b>{{ __('content.proof_doc_accept_content_1') }}</b></p>
                    <ul class="mb-0 mb-md-1">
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
                    <p><b>{{ __('content.id_doc_content_1') }}</b></p>
                    <ul class="mb-0">
                        <li>{{ __('content.id_doc_content_2') }}</li>
                        <li>{{ __('content.proof_doc_not_accept_content_1') }}</li>
                        <li>{!! __('content.proof_doc_not_accept_content_2') !!}</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="form-group row {{ $errors->has('residence') ? ' is-invalid' : '' }}">
            <label class="col-md-3 label-control">{{ __('content.document') }}
                @if ($is_jordanian)
                    <span class="text-danger text-xs font-small-1">
                        ({{ __('content.optional') }})
                    </span>
                @endif
            </label>
            <div class="col-md-9">
                <div class="input-group {{ $errors->has('residence') ? 'is-invalid' : '' }}">
                    <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                        x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                        <input type="file" id="residence" name="residence" wire:model.blur="residence"
                            class="custom-file-input animated">
                        <label class="custom-file-label" for="residence">
                            <div style="display: none" x-show="state==2">
                                <i class="las la-check text-success"></i>
                                <span class="text-success">{{ __('content.document_uploaded') }}</span>
                            </div>
                            <div style="display: none" x-show="state==3">
                                <i class="las la-times text-danger"></i>
                                <span class="text-danger">{{ __('content.failed') }}</span>
                            </div>
                            <div x-show="state == 0" wire:ignore class="choose_file">{{ __('content.choose_file') }}
                            </div>
                            <div style="display: none" x-show="state==1" wire:ignore
                                class="spinner-border spinner-border-sm text-info"></div>
                        </label>
                    </div>

                    @if ($user_identity_documents && array_key_exists('utility_bill', $user_identity_documents))
                        @php
                            $path = $user_identity_documents['utility_bill'];
                            $path_extension = pathinfo($path, PATHINFO_EXTENSION);
                            $path_src = asset('/storage/user-documents/' . $path);
                        @endphp
                        <div class="input-group-append">
                            @if (strtolower($path_extension) == 'pdf')
                                <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                    data-toggle='modal' data-asset-url="{{ $path_src }}">
                                    <i class="las la-cloud-download-alt"></i>
                                </x-button>
                            @else
                                <x-button type="button" class='img-viewer-modal' href='#img-viewer-modal'
                                    data-toggle='modal' data-asset-url="{{ $path_src }}">
                                    <i class="las la-cloud-download-alt"></i>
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
                    @if ($errors->has('residence'))
                        <span class="help-block">
                            <strong>{{ $errors->first('residence') }}</strong>
                        </span>
                    @endif
                </div>
            </div>
        </div>
    @endif
@else
    <div id='proof_of_identity' class="setup-content">
        <div class="form-group row">
            @if ($multiSteps && !is_mobile_user())
                <div class="col-3 label-control">
                    <img class="img-fluid white-filter icon3"
                        src="{{ asset_local('templates/crm/default/imgs/personal_document.png') }}"
                        alt="{{ __('content.proof_of_identity') }}">
                </div>
            @endif

            <div class="col-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                <label class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.proof_of_identity') }}</label>
            </div>
        </div>

        <div class="form-group row">
            <div class="offset-md-3 col-md-9">
                <label class="font-weight-bold text-uppercase">{{ __('content.identity_document') }}</label>
            </div>
        </div>

        <div class="form-group row">
            <div class="offset-md-3 col-md-4">
                <p><b>{{ __('content.proof_doc_accept_content_1') }}</b></p>
                <ul class="mb-0 mb-md-1">
                    <li>{{ __('content.id_doc_accepted_2') }}</li>
                    @if (isset($citizenship_id) && $citizenship_id != $joCountryId)
                        <li>{{ __('content.valid_passport') }}</li>
                    @endif
                </ul>
            </div>
            <div class="col-md-5">
                <p><b>{{ __('content.id_doc_content_1') }}</b></p>
                <ul class="mb-0">
                    <li>{{ __('content.id_doc_content_2') }}</li>
                    <li>{{ __('content.id_doc_content_3') }}</li>
                    @if (isset($citizenship_id) && $citizenship_id == $joCountryId)
                        <li>{{ __('content.id_doc_content_4') }}</li>
                    @endif

                    @if (isset($citizenship_id) && $citizenship_id != $joCountryId)
                        <li>{{ __('content.id_doc_content_5') }}</li>
                    @endif
                </ul>
            </div>
        </div>

        @if (affiliate_config_key('idwise_enabled', 'jo'))
            <div class="form-group row">
                @if (
                    (isset($user_documents) && array_key_exists('id_card_1', $user_documents)) ||
                        (isset($user_identity_documents) && array_key_exists('id_card_1', $user_identity_documents)))
                    <div class="offset-xl-3 col-xl-4 col-lg-6 col-md-6 col-sm-6 col-xs-12 mb-1">
                        @php
                            $path_1 = $user_documents['id_card_1'] ?? $user_identity_documents['id_card_1'];
                            $path_src = asset('/storage/user-documents/' . $path_1);
                        @endphp

                        @if (strtolower(pathinfo($path_1, PATHINFO_EXTENSION)) == 'pdf')
                            <a class="pdf-viewer-modal thumbnail" href='#pdf-viewer-modal'
                                data-user="{{ $path_src }}" data-toggle='modal'
                                data-asset-url="{{ $path_src }}">
                                <span class="bg-image"
                                    style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                            </a>
                        @else
                            <a class="img-viewer-modal thumbnail" href='#img-viewer-modal'
                                data-user="{{ $path_src }}" data-toggle='modal'
                                data-asset-url="{{ $path_src }}">
                                <span class="bg-image" style="background-image:url('{{ $path_src }}')"></span>
                            </a>
                        @endif

                        <div class="text-capitalize caption mt-1">
                            <label>{{ __('content.id_front') }}</label>
                        </div>
                    </div>
                @endif

                @if (
                    (isset($user_documents) && array_key_exists('id_card_2', $user_documents)) ||
                        (isset($user_identity_documents) && array_key_exists('id_card_2', $user_identity_documents)))
                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-xs-12 mb-1">
                        @php
                            $path_2 = $user_documents['id_card_2'] ?? $user_identity_documents['id_card_2'];
                            $path_src = asset('/storage/user-documents/' . $path_2);
                        @endphp

                        @if (strtolower(pathinfo($path_2, PATHINFO_EXTENSION)) == 'pdf')
                            <a class="pdf-viewer-modal thumbnail" href='#pdf-viewer-modal'
                                data-user="{{ $path_src }}" data-toggle='modal'
                                data-asset-url="{{ $path_src }}">
                                <span class="bg-image"
                                    style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                            </a>
                        @else
                            <a class="img-viewer-modal thumbnail" href='#img-viewer-modal'
                                data-user="{{ $path_src }}" data-toggle='modal'
                                data-asset-url="{{ $path_src }}">
                                <span class="bg-image" style="background-image:url('{{ $path_src }}')"></span>
                            </a>
                        @endif

                        <div class="text-capitalize caption mt-1">
                            <label>{{ __('content.id_back') }}</label>
                        </div>
                    </div>
                @endif

                @if (
                    (isset($user_documents) && array_key_exists('passport', $user_documents)) ||
                        (isset($user_identity_documents) && array_key_exists('passport', $user_identity_documents)))
                    <div class="offset-xl-3 col col-xl-4 col-lg-6 col-md-6 col-sm-6 col-xs-12 mb-1">
                        @php
                            $path_2 = $user_documents['passport'] ?? $user_identity_documents['passport'];
                            $path_src = asset('/storage/user-documents/' . $path_2);
                        @endphp

                        @if (strtolower(pathinfo($path_2, PATHINFO_EXTENSION)) == 'pdf')
                            <a class="pdf-viewer-modal thumbnail" href='#pdf-viewer-modal'
                                data-user="{{ $path_src }}" data-toggle='modal'
                                data-asset-url="{{ $path_src }}">
                                <span class="bg-image"
                                    style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                            </a>
                        @else
                            <a class="img-viewer-modal thumbnail" href='#img-viewer-modal'
                                data-user="{{ $path_src }}" data-toggle='modal'
                                data-asset-url="{{ $path_src }}">
                                <span class="bg-image" style="background-image:url('{{ $path_src }}')"></span>
                            </a>
                        @endif

                        <div class="text-capitalize caption mt-1">
                            <label>{{ __('content.passport') }}</label>
                        </div>
                    </div>
                @endif

                @if (
                    (isset($user_documents) && array_key_exists('back_of_the_proof_of_identification', $user_documents)) ||
                        (isset($user_identity_documents) && array_key_exists('back_of_the_proof_of_identification', $user_identity_documents)))
                    <div class="offset-xl-3 col col-xl-4 col-lg-6 col-md-6 col-sm-6 col-xs-12 mb-1">
                        @php
                            $path_2 = $user_documents['back_of_the_proof_of_identification'] ?? $user_identity_documents['back_of_the_proof_of_identification'];
                            $path_src = asset('/storage/user-documents/' . $path_2);
                        @endphp

                        @if (strtolower(pathinfo($path_2, PATHINFO_EXTENSION)) == 'pdf')
                            <a class="pdf-viewer-modal thumbnail" href='#pdf-viewer-modal'
                                data-user="{{ $path_src }}" data-toggle='modal'
                                data-asset-url="{{ $path_src }}">
                                <span class="bg-image"
                                    style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                            </a>
                        @else
                            <a class="img-viewer-modal thumbnail" href='#img-viewer-modal'
                                data-user="{{ $path_src }}" data-toggle='modal'
                                data-asset-url="{{ $path_src }}">
                                <span class="bg-image" style="background-image:url('{{ $path_src }}')"></span>
                            </a>
                        @endif

                        <div class="text-capitalize caption mt-1">
                            <label>{{ __('content.back_of_the_proof_of_identification') }}</label>
                        </div>
                    </div>
                @endif

                @if (
                    (isset($user_documents) && array_key_exists('others', $user_documents)) ||
                        (isset($user_identity_documents) && array_key_exists('others', $user_identity_documents)))
                    <div class="offset-xl-3 col col-xl-4 col-lg-6 col-md-6 col-sm-6 col-xs-12 mb-1">
                        @php
                            $path_2 = $user_documents['others'] ?? $user_identity_documents['others'];
                            $path_src = asset('/storage/user-documents/' . $path_2);
                        @endphp

                        @if (strtolower(pathinfo($path_2, PATHINFO_EXTENSION)) == 'pdf')
                            <a class="pdf-viewer-modal thumbnail" href='#pdf-viewer-modal'
                                data-user="{{ $path_src }}" data-toggle='modal'
                                data-asset-url="{{ $path_src }}">
                                <span class="bg-image"
                                    style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                            </a>
                        @else
                            <a class="img-viewer-modal thumbnail" href='#img-viewer-modal'
                                data-user="{{ $path_src }}" data-toggle='modal'
                                data-asset-url="{{ $path_src }}">
                                <span class="bg-image" style="background-image:url('{{ $path_src }}')"></span>
                            </a>
                        @endif

                        <div class="text-capitalize caption mt-1">
                            <label>{{ __('content.other') }}</label>
                        </div>
                    </div>
                @endif
            </div>

            @if (isset($app_verification) && $app_verification && auth()->user()->can('id-wise-user_document'))
                <div class="form-group row">
                    <div class="offset-md-3 col-md-6">
                        <a class="btn btn-dark" target="__blank"
                            href="{{ route('manage-applications.upload-documents-verification', [
                                'application_id' => $user->application_id,
                            ]) }}">
                            {{ __('content.upload_documents') }}
                        </a>
                    </div>
                </div>
            @endif
        @else
            @if (isset($citizenship_id) && $citizenship_id != $joCountryId)
                <div class="form-group row {{ $errors->has('passport') ? ' is-invalid' : '' }}">
                    <label class="col-md-3 label-control">{{ __('content.passport_1') }}</label>
                    <div class="col-md-9">
                        <div class="input-group {{ $errors->has('passport') ? 'is-invalid' : '' }}">
                            <div class="custom-file p-2" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                <input type="file" id="passport" name="passport" wire:model.blur="passport"
                                    class="custom-file-input">
                                <label class="custom-file-label" for="passport">
                                    <div style="display: none" x-show="state==2">
                                        <i class="las la-check text-success"></i>
                                        <span class="text-success">{{ __('content.document_uploaded') }}</span>
                                    </div>
                                    <div style="display: none" x-show="state==3">
                                        <i class="las la-times text-danger"></i>
                                        <span class="text-danger">{{ __('content.failed') }}</span>
                                    </div>
                                    <div x-show="state == 0" wire:ignore class="choose_file">
                                        {{ __('content.choose_file') }}</div>
                                    <div style="display: none" x-show="state==1" wire:ignore
                                        class="spinner-border spinner-border-sm text-info"></div>
                                </label>
                            </div>
                            @if (
                                (isset($user_documents) && $user_documents && array_key_exists('passport', $user_documents)) ||
                                    (isset($user_identity_documents) &&
                                        $user_identity_documents &&
                                        array_key_exists('passport', $user_identity_documents)))
                                @php
                                    $path = $user_identity_documents['passport'] ?? $user_documents['passport'];
                                    $path_extension = pathinfo($path, PATHINFO_EXTENSION);
                                    $path_src = asset('/storage/user-documents/' . $path);
                                @endphp
                                <div class="input-group-append">
                                    @if (strtolower($path_extension) == 'pdf')
                                        <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                            data-toggle='modal' data-asset-url="{{ $path_src }}">
                                            <i class="las la-cloud-download-alt"></i>
                                        </x-button>
                                    @else
                                        <x-button type="button" class='img-viewer-modal' href='#img-viewer-modal'
                                            data-toggle='modal' data-asset-url="{{ $path_src }}">
                                            <i class="las la-cloud-download-alt"></i>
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
                            @if ($errors->has('passport'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('passport') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('optional_passport') ? ' is-invalid' : '' }}">
                    <label class="col-md-3 label-control">{{ __('content.passport_2') }}</label>
                    <div class="col-md-9">
                        <div class="input-group {{ $errors->has('optional_passport') ? 'is-invalid' : '' }}">
                            <div class="custom-file p-2" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                <input type="file" id="optional_passport" wire:model.blur="optional_passport"
                                    class="custom-file-input">
                                <label class="custom-file-label" for="optional_passport">
                                    <div style="display: none" x-show="state==2">
                                        <i class="las la-check text-success"></i>
                                        <span class="text-success">{{ __('content.document_uploaded') }}</span>
                                    </div>
                                    <div style="display: none" x-show="state==3">
                                        <i class="las la-times text-danger"></i>
                                        <span class="text-danger">{{ __('content.failed') }}</span>
                                    </div>
                                    <div x-show="state == 0" wire:ignore class="choose_file">
                                        {{ __('content.choose_file') }}</div>
                                    <div style="display: none" x-show="state==1" wire:ignore
                                        class="spinner-border spinner-border-sm text-info"></div>
                                </label>
                            </div>

                            @if (
                                (isset($user_documents) && array_key_exists('passport_2', $user_documents)) ||
                                    (isset($user_identity_documents) && array_key_exists('passport_2', $user_identity_documents)))
                                @php
                                    $path = $user_identity_documents['passport_2'] ?? $user_documents['passport_2'];
                                    $path_extension = pathinfo($path, PATHINFO_EXTENSION);
                                    $path_src = asset('/storage/user-documents/' . $path);
                                @endphp
                                <div class="input-group-append">
                                    @if (strtolower($path_extension) == 'pdf')
                                        <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                            data-toggle='modal' data-asset-url="{{ $path_src }}">
                                            <i class="las la-cloud-download-alt"></i>
                                        </x-button>
                                    @else
                                        <x-button type="button" class='img-viewer-modal' href='#img-viewer-modal'
                                            data-toggle='modal' data-asset-url="{{ $path_src }}">
                                            <i class="las la-cloud-download-alt"></i>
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
                            @if ($errors->has('optional_passport'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('optional_passport') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-md-3 label-control" for="passport_number">
                        {{ __('content.passport_number') }}
                    </label>
                    <div class="col-md-9">
                        <input type="text" class="form-control @error('passport_number') is-invalid @enderror"
                            wire:model.blur="passport_number" placeholder="{{ __('content.passport_number') }}">
                        @error('passport_number')
                            <div class="help-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group row">
                    <div class="offset-md-3 col-md-9">
                        <p class="mb-0 font-weight-bold">{{ __('content.or') }}</p>
                    </div>
                </div>
            @endif

            <div class="form-group row {{ $errors->has('front_id') ? ' is-invalid' : '' }}">
                <label class="col-md-3 label-control">{{ __('content.id_front') }}</label>
                <div class="col-md-9">
                    <div class="input-group {{ $errors->has('front_id') ? 'is-invalid' : '' }}">
                        <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                            x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                            <input type="file" id="front_id" name="front_id" wire:model.blur="front_id"
                                class="custom-file-input animated">
                            <label class="custom-file-label" for="front_id">
                                <div style="display: none" x-show="state==2">
                                    <i class="las la-check text-success"></i>
                                    <span class="text-success">{{ __('content.document_uploaded') }}</span>
                                </div>
                                <div style="display: none" x-show="state==3">
                                    <i class="las la-times text-danger"></i>
                                    <span class="text-danger">{{ __('content.failed') }}</span>
                                </div>
                                <div x-show="state == 0" wire:ignore class="choose_file">
                                    {{ __('content.choose_file') }}
                                </div>
                                <div style="display: none" x-show="state==1" wire:ignore
                                    class="spinner-border spinner-border-sm text-info"></div>
                            </label>
                        </div>
                        @if (
                            (isset($user_documents) && array_key_exists('id_card_1', $user_documents)) ||
                                (isset($user_identity_documents) && array_key_exists('id_card_1', $user_identity_documents)))
                            @php
                                $path = $user_identity_documents['id_card_1'] ?? $user_documents['id_card_1'];
                                $path_extension = pathinfo($path, PATHINFO_EXTENSION);
                                $path_src = asset('/storage/user-documents/' . $path);
                            @endphp
                            <div class="input-group-append">
                                @if (strtolower($path_extension) == 'pdf')
                                    <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                        data-toggle='modal' data-asset-url="{{ $path_src }}">
                                        <i class="las la-cloud-download-alt"></i>
                                    </x-button>
                                @else
                                    <x-button type="button" class='img-viewer-modal' href='#img-viewer-modal'
                                        data-toggle='modal' data-asset-url="{{ $path_src }}">
                                        <i class="las la-cloud-download-alt"></i>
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
                        @if ($errors->has('front_id'))
                            <span class="help-block">
                                <strong>{{ $errors->first('front_id') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="form-group row {{ $errors->has('back_id') ? ' is-invalid' : '' }}">
                <label class="col-md-3 label-control">{{ __('content.id_back') }}</label>
                <div class="col-md-9">
                    <div class="input-group {{ $errors->has('back_id') ? 'is-invalid' : '' }}">
                        <div class="custom-file p-2" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                            x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                            <input type="file" id="back_id" name="back_id" wire:model.blur="back_id"
                                class="custom-file-input animated">
                            <label class="custom-file-label" for="back_id">
                                <div style="display: none" x-show="state==2">
                                    <i class="las la-check text-success"></i>
                                    <span class="text-success">{{ __('content.document_uploaded') }}</span>
                                </div>
                                <div style="display: none" x-show="state==3">
                                    <i class="las la-times text-danger"></i>
                                    <span class="text-danger">{{ __('content.failed') }}</span>
                                </div>
                                <div x-show="state == 0" wire:ignore class="choose_file">
                                    {{ __('content.choose_file') }}
                                </div>
                                <div style="display: none" x-show="state==1" wire:ignore
                                    class="spinner-border spinner-border-sm text-info"></div>
                            </label>
                        </div>
                        @if (
                            (isset($user_documents) && array_key_exists('id_card_2', $user_documents)) ||
                                (isset($user_identity_documents) && array_key_exists('id_card_2', $user_identity_documents)))
                            @php
                                $path = $user_identity_documents['id_card_2'] ?? $user_documents['id_card_2'];
                                $path_extension = pathinfo($path, PATHINFO_EXTENSION);
                                $path_src = asset('/storage/user-documents/' . $path);
                            @endphp
                            <div class="input-group-append">
                                @if (strtolower($path_extension) == 'pdf')
                                    <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                        data-toggle='modal' data-asset-url="{{ $path_src }}">
                                        <i class="las la-cloud-download-alt"></i>
                                    </x-button>
                                @else
                                    <x-button type="button" class='img-viewer-modal' href='#img-viewer-modal'
                                        data-toggle='modal' data-asset-url="{{ $path_src }}">
                                        <i class="las la-cloud-download-alt"></i>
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
                        @if ($errors->has('back_id'))
                            <span class="help-block">
                                <strong>{{ $errors->first('back_id') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        @if (isset($citizenship_id) && $citizenship_id != $joCountryId)
            <div class="form-group row">
                <label class="col-md-3 label-control" for="serial_number">
                    {{ __('content.serial_number') }}
                </label>
                <div class="col-md-9">
                    <input type="text" class="form-control @error('serial_number') is-invalid @enderror"
                        wire:model.blur="serial_number" placeholder="{{ __('content.serial_number') }}">
                    @error('serial_number')
                        <div class="help-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        @endif

        <div class="form-group row">
            <label class="col-md-3 label-control" for="id_card_number">
                {{ __('content.id_card_number') }}
            </label>
            <div class="col-md-9">
                <input type="text" class="form-control @error('id_card_number') is-invalid @enderror"
                    wire:model.blur="id_card_number" placeholder="{{ __('content.id_card_number') }}">
                @error('id_card_number')
                    <div class="help-block">{{ $message }}</div>
                @enderror
            </div>
        </div>

        @if (isset($citizenship_id) && $citizenship_id == $joCountryId)
            <div class="form-group row">
                <label class="col-md-3 label-control" for="id_number">
                    {{ __('content.national_number') }}
                </label>
                <div class="col-md-9">
                    <input type="text" class="form-control @error('id_number') is-invalid @enderror"
                        wire:model.blur="id_number" placeholder="{{ __('content.national_number') }}">
                    @error('id_number')
                        <div class="help-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        @endif

        @if (!$multiSteps)
            <div class="form-group row {{ $errors->has('expiry_date') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="expiry_date">{{ __('content.expiry_date') }}</label>
                <div class="col-md-9">
                    <input type="date" class="form-control" placeholder="YYYY-MM-DD"
                        wire:model.blur="expiry_date" />
                    @if ($errors->has('expiry_date'))
                        <span class="help-block">
                            <strong>{{ $errors->first('expiry_date') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-3 label-control" for="place_of_issue">
                    {{ __('content.place_of_issue') }}
                </label>
                <div class="col-md-9">
                    <input type="text" class="form-control @error('place_of_issue') is-invalid @enderror"
                        wire:model.blur="place_of_issue" placeholder="{{ __('content.place_of_issue') }}">
                    @error('place_of_issue')
                        <div class="help-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-3 label-control" for="id_number">
                    {{ __('content.electrical_meter_number') }}
                </label>
                <div class="col-md-9">
                    <input type="text" class="form-control @error('electrical_meter_number') is-invalid @enderror"
                        wire:model.blur="electrical_meter_number"
                        placeholder="{{ __('content.electrical_meter_number') }}">
                    @error('electrical_meter_number')
                        <div class="help-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="form-group row">
                <label class="col-md-3 label-control" for="id_number">
                    {{ __('content.water_meter_number') }}
                </label>
                <div class="col-md-9">
                    <input type="text" class="form-control @error('water_meter_number') is-invalid @enderror"
                        wire:model.blur="water_meter_number" placeholder="{{ __('content.water_meter_number') }}">
                    @error('water_meter_number')
                        <div class="help-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        @endif

        <div class="form-group row offset-md-3">
            <div class="col-xl-12 col-lg-12 col-md-12">
                <label class="font-weight-bold text-uppercase">{{ __('content.proof_of_residence') }}</label>
            </div>
        </div>

        <div class="form-group row">
            <div class="col-md-9 offset-md-3 row">
                <div class="col-xl-6 col-lg-6 col-12">
                    <p><b>{{ __('content.proof_doc_accept_content_1') }}</b></p>
                    <ul class="mb-0 mb-md-1">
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
                    <p><b>{{ __('content.id_doc_content_1') }}</b></p>
                    <ul class="mb-0">
                        <li>{{ __('content.id_doc_content_2') }}</li>
                        <li>{{ __('content.proof_doc_not_accept_content_1') }}</li>
                        <li>{!! __('content.proof_doc_not_accept_content_2') !!}</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="form-group row {{ $errors->has('residence') ? ' is-invalid' : '' }}">
            <label class="col-md-3 label-control">{{ __('content.document') }}
                @if ($is_jordanian)
                    <span class="text-danger text-xs font-small-1">
                        ({{ __('content.optional') }})
                    </span>
                @endif
            </label>
            <div class="col-md-9">
                <div class="input-group {{ $errors->has('residence') ? 'is-invalid' : '' }}">
                    <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                        x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                        <input type="file" id="residence" name="residence" wire:model.blur="residence"
                            class="custom-file-input animated">
                        <label class="custom-file-label" for="residence">
                            <div style="display: none" x-show="state==2">
                                <i class="las la-check text-success"></i>
                                <span class="text-success">{{ __('content.document_uploaded') }}</span>
                            </div>
                            <div style="display: none" x-show="state==3">
                                <i class="las la-times text-danger"></i>
                                <span class="text-danger">{{ __('content.failed') }}</span>
                            </div>
                            <div x-show="state == 0" wire:ignore class="choose_file">
                                {{ __('content.choose_file') }}
                            </div>
                            <div style="display: none" x-show="state==1" wire:ignore
                                class="spinner-border spinner-border-sm text-info"></div>
                        </label>
                    </div>

                    @if (
                        (isset($user_documents) && array_key_exists('utility_bill', $user_documents)) ||
                            (isset($user_identity_documents) && array_key_exists('utility_bill', $user_identity_documents)))
                        @php
                            $path = $user_identity_documents['utility_bill'] ?? $user_documents['utility_bill'];
                            $path_extension = pathinfo($path, PATHINFO_EXTENSION);
                            $path_src = asset('/storage/user-documents/' . $path);
                        @endphp
                        <div class="input-group-append">
                            @if (strtolower($path_extension) == 'pdf')
                                <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                    data-toggle='modal' data-asset-url="{{ $path_src }}">
                                    <i class="las la-cloud-download-alt"></i>
                                </x-button>
                            @else
                                <x-button type="button" class='img-viewer-modal' href='#img-viewer-modal'
                                    data-toggle='modal' data-asset-url="{{ $path_src }}">
                                    <i class="las la-cloud-download-alt"></i>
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
                    @if ($errors->has('residence'))
                        <span class="help-block">
                            <strong>{{ $errors->first('residence') }}</strong>
                        </span>
                    @endif
                </div>
            </div>
        </div>

        @php $idwise_journey_id = $user?->userExtra?->idwise_journey_id; @endphp
        <div class="form-group row">
            <div class="col-12 offset-md-3 col-md-9">
                <div class="w-100 d-flex">
                    @php $documents_verification = $user?->userExtra?->documents_verification; @endphp
                    @if ($idwise_journey_id)
                        @can('id-wise-user_document')
                            <a target="_blank" href="{{ $user->generateIdwiseJourneysUrl() }}"
                                class="btn mr-1 btn-{{ $documents_verification == 'Approved' ? 'success' : ($documents_verification == 'Rejected' ? 'danger' : ($documents_verification == 'Incomplete' ? 'info' : 'warning')) }}">
                                {{ __('content.idwise_portal') }}
                                {{ __('content.idwise_no_portal', ['STATUS' => $documents_verification]) }}
                            </a>
                        @endcan
                    @endif

                    @can('documents-activity-activity_log')
                        <a target="_blank" href="{{ route('activity-log.documents-activity', ['id' => $user?->id]) }}"
                            class="btn btn-outline-secondary">
                            {{ __('content.documents_history') }}
                        </a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
@endif
