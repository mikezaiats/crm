@if ($multiSteps && current_affiliate_config_key('id_wise', 'cyprus'))
    <div id='proof_of_identity' class="setup-content">
        <div class="form-group row offset-md-3">
            <div class="col-xl-12 col-lg-12 col-md-12">
                <div id="idwise-mount"></div>
            </div>
        </div>
    </div>

    @php
        if (isset($this->upload_type)) {
            $config = match ($this->upload_type) {
                'upload' => 'employee_document_upload_journey_cyprus',
                default => 'cyprus_journey_id',
            };
        } else {
            $config = 'cyprus_journey_id';
        }
    @endphp

    @if (isset($this->upload_type))
        <script>
            let idwise = IDWise.initialize({
                locale: '{{ locale() == 'fa' ? 'fa-AF' : locale() }}',
                clientKey: '{{ config('idwise.cyprus_client_key') }}',
            }).then((idwise) => {
                idwise.startJourney({
                    mount: '#idwise-mount',
                    journeyDefinitionId: '{{ config("idwise.$config") }}',
                    referenceNo: "{{ auth()->user()?->application_id }}",
                    eventHandlers: {
                        onFinished: function(details) {
                            @this.set('docs_uploaded', true);
                        }
                    }
                });
            }).catch(() => {
                console.error('IDWise initialization failed');
            });
        </script>
    @endif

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
                        <li>{{ __('content.proof_doc_accept_content_cy_2') }}</li>
                        <li>{{ __('content.proof_doc_accept_content_cy_3') }}</li>
                        <li>{{ __('content.proof_doc_accept_content_9') }}</li>
                        <li>{{ __('content.proof_doc_accept_content_11') }}</li>
                        <li>{{ __('content.proof_doc_accept_content_12') }}</li>
                        <li>{{ __('content.proof_doc_accept_content_14') }}</li>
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
            <label class="col-md-3 label-control">{{ __('content.document') }}</label>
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
                    <li>{{ __('content.passport') }}</li>
                    <li>{{ __('content.drivers') }}</li>
                    <li>{{ __('content.id_card') }}</li>
                    <li>{{ __('content.residence_permit') }}</li>
                </ul>
            </div>
            <div class="col-md-5">
                <p><b>{{ __('content.id_doc_content_1') }}</b></p>
                <ul class="mb-0">
                    <li>{{ __('content.id_doc_content_2') }}</li>
                    <li>{{ __('content.id_doc_content_3') }}</li>
                    <li>{{ __('content.id_doc_content_5') }}</li>
                    <li>{{ __('content.id_doc_content_6') }}</li>
                </ul>
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control">
                {{ __('content.document_type') }}
            </label>

            <div class="col-md-9">
                <div class="custom-control custom-radio custom-control-inline">
                    <input class="custom-control-input" type="radio" wire:model.blur="document_type"
                        id="document_type_id_card" value="id_card">
                    <label class="custom-control-label" for="document_type_id_card">
                        {{ __('content.id_card') }}
                    </label>
                </div>

                <div class="custom-control custom-radio custom-control-inline">
                    <input class="custom-control-input" type="radio" wire:model.blur="document_type"
                        id="document_type_passport" value="passport">
                    <label class="custom-control-label" for="document_type_passport">
                        {{ __('content.passport') }}
                    </label>
                </div>

                <div class="custom-control custom-radio custom-control-inline">
                    <input class="custom-control-input" type="radio" wire:model.blur="document_type"
                        id="document_type_drivers_license" value="drivers_license">
                    <label class="custom-control-label" for="document_type_drivers_license">
                        {{ __('content.drivers_license') }}
                    </label>
                </div>

                <div class="custom-control custom-radio custom-control-inline">
                    <input class="custom-control-input" type="radio" wire:model.blur="document_type"
                        id="document_type_residence_permit" value="residence_permit">
                    <label class="custom-control-label" for="document_type_residence_permit">
                        {{ __('content.residence_permit') }}
                    </label>
                </div>
            </div>
        </div>

        <div @if ($document_type != 'id_card') style="display: none" @endif>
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
                                $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                $path_src = asset('/storage/user-documents/' . $path);
                            @endphp
                            <div class="input-group-append">
                                @if (strtolower($path_extention) == 'pdf')
                                    <x-button type="button" class='pdf-viewer-modal ' href='#pdf-viewer-modal'
                                        data-toggle='modal' data-asset-url="{{ $path_src }}">
                                        <i class="las la-cloud-download-alt"></i>
                                    </x-button>
                                @else
                                    <x-button type="button" class='img-viewer-modal ' href='#img-viewer-modal'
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
                    </div>
                    @if ($errors->has('front_id'))
                        <span class="help-block">
                            <strong>{{ $errors->first('front_id') }}</strong>
                        </span>
                    @endif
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
                                $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                $path_src = asset('/storage/user-documents/' . $path);
                            @endphp
                            <div class="input-group-append">
                                @if (strtolower($path_extention) == 'pdf')
                                    <x-button type="button" class='pdf-viewer-modal ' href='#pdf-viewer-modal'
                                        data-toggle='modal' data-asset-url="{{ $path_src }}">
                                        <i class="las la-cloud-download-alt"></i>
                                    </x-button>
                                @else
                                    <x-button type="button" class='img-viewer-modal ' href='#img-viewer-modal'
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
                    </div>
                    @if ($errors->has('back_id'))
                        <span class="help-block">
                            <strong>{{ $errors->first('back_id') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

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
        </div>

        <div @if ($document_type != 'passport') style="display: none" @endif>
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
                                $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                $path_src = asset('/storage/user-documents/' . $path);
                            @endphp
                            <div class="input-group-append">
                                @if (strtolower($path_extention) == 'pdf')
                                    <x-button type="button" class='pdf-viewer-modal ' href='#pdf-viewer-modal'
                                        data-toggle='modal' data-asset-url="{{ $path_src }}">
                                        <i class="las la-cloud-download-alt"></i>
                                    </x-button>
                                @else
                                    <x-button type="button" class='img-viewer-modal ' href='#img-viewer-modal'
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
                    </div>
                    @if ($errors->has('passport'))
                        <span class="help-block">
                            <strong>{{ $errors->first('passport') }}</strong>
                        </span>
                    @endif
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
                                $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                $path_src = asset('/storage/user-documents/' . $path);
                            @endphp
                            <div class="input-group-append">
                                @if (strtolower($path_extention) == 'pdf')
                                    <x-button type="button" class='pdf-viewer-modal ' href='#pdf-viewer-modal'
                                        data-toggle='modal' data-asset-url="{{ $path_src }}">
                                        <i class="las la-cloud-download-alt"></i>
                                    </x-button>
                                @else
                                    <x-button type="button" class='img-viewer-modal ' href='#img-viewer-modal'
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
                    </div>
                    @if ($errors->has('optional_passport'))
                        <span class="help-block">
                            <strong>{{ $errors->first('optional_passport') }}</strong>
                        </span>
                    @endif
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

            <div class="form-group row {{ $errors->has('expiration_date_passport') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="expiration_date_passport">
                    {{ __('content.expiration_date_passport') }}
                </label>
                <div class="col-md-9 col-12">
                    <input type="date" class="form-control @error('expiration_date_passport') is-invalid @enderror"
                        wire:model.blur="expiration_date_passport" wire:key="item-expiration_date_passport"
                        placeholder="{{ __('content.expiration_date_passport') }}">
                    @error('expiration_date_passport')
                        <div class="help-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div @if ($document_type != 'drivers_license') style="display: none" @endif>
            <div class="form-group row {{ $errors->has('drivers_1') ? ' is-invalid' : '' }}">
                <label class="col-md-3 label-control">{{ __('content.drivers_1') }}</label>
                <div class="col-md-9">
                    <div class="input-group {{ $errors->has('drivers_1') ? 'is-invalid' : '' }}">
                        <div class="custom-file p-2" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                            x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                            <input type="file" id="drivers_1" name="drivers_1" wire:model.blur="drivers_1"
                                class="custom-file-input animated">
                            <label class="custom-file-label" for="drivers_1">
                                <div style="display: none" x-show="state==2">
                                    <i class="las la-check text-success"></i>
                                    <span class="text-success">{{ __('content.document_uploaded') }}</span>
                                </div>
                                <div style="display: none" x-show="state==3">
                                    <i class="las la-times text-danger"></i>
                                    <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                                </div>
                                <div x-show="state == 0" wire:ignore class="choose_file">
                                    {{ __('content.choose_file') }}</div>
                                <div style="display: none" x-show="state==1" wire:ignore
                                    class="spinner-border spinner-border-sm text-info"></div>
                            </label>
                        </div>
                        @if ($user_identity_documents && array_key_exists('drivers_1', $user_identity_documents))
                            @php
                                $path = $user_identity_documents['drivers_1'];
                                $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                $path_src = asset('/storage/user-documents/' . $path);
                            @endphp
                            <div class="input-group-append">
                                @if (strtolower($path_extention) == 'pdf')
                                    <x-button type="button" class='pdf-viewer-modal ' href='#pdf-viewer-modal'
                                        data-toggle='modal' data-asset-url="{{ $path_src }}">
                                        <i class="las la-cloud-download-alt"></i>
                                    </x-button>
                                @else
                                    <x-button type="button" class='img-viewer-modal ' href='#img-viewer-modal'
                                        data-toggle='modal' data-asset-url="{{ $path_src }}">
                                        <i class="las la-cloud-download-alt"></i>
                                    </x-button>
                                @endif
                                @can('delete-user_document')
                                    <x-button type="button" class='confirmation_dialog d-flex align-items-center'
                                        outlined color="dark" data-toggle='modal'
                                        data-url="{{ route('user-documents.destroy', $path) }}" data-method="DELETE">
                                        <i class="las la-times"></i>
                                    </x-button>
                                @endcan
                            </div>
                        @endif
                    </div>
                    @if ($errors->has('drivers_1'))
                        <span class="help-block">
                            <strong>{{ $errors->first('drivers_1') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('drivers_2') ? ' is-invalid' : '' }}">
                <label class="col-md-3 label-control">{{ __('content.drivers_2') }}</label>
                <div class="col-md-9">
                    <div class="input-group {{ $errors->has('drivers_2') ? 'is-invalid' : '' }}">
                        <div class="custom-file p-2" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                            x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                            <input type="file" id="drivers_2" name="drivers_2" wire:model.blur="drivers_2"
                                class="custom-file-input animated">
                            <label class="custom-file-label" for="drivers_2">
                                <div style="display: none" x-show="state==2">
                                    <i class="las la-check text-success"></i>
                                    <span class="text-success">{{ __('content.document_uploaded') }}</span>
                                </div>
                                <div style="display: none" x-show="state==3">
                                    <i class="las la-times text-danger"></i>
                                    <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                                </div>
                                <div x-show="state == 0" wire:ignore class="choose_file">
                                    {{ __('content.choose_file') }}</div>
                                <div style="display: none" x-show="state==1" wire:ignore
                                    class="spinner-border spinner-border-sm text-info"></div>
                            </label>
                        </div>
                        @if ($user_identity_documents && array_key_exists('drivers_2', $user_identity_documents))
                            @php
                                $path = $user_identity_documents['drivers_2'];
                                $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                $path_src = asset('/storage/user-documents/' . $path);
                            @endphp
                            <div class="input-group-append">
                                @if (strtolower($path_extention) == 'pdf')
                                    <x-button type="button" class='pdf-viewer-modal ' href='#pdf-viewer-modal'
                                        data-toggle='modal' data-asset-url="{{ $path_src }}">
                                        <i class="las la-cloud-download-alt"></i>
                                    </x-button>
                                @else
                                    <x-button type="button" class='img-viewer-modal ' href='#img-viewer-modal'
                                        data-toggle='modal' data-asset-url="{{ $path_src }}">
                                        <i class="las la-cloud-download-alt"></i>
                                    </x-button>
                                @endif
                                @can('delete-user_document')
                                    <x-button type="button" class='confirmation_dialog d-flex align-items-center'
                                        outlined color="dark" data-toggle='modal'
                                        data-url="{{ route('user-documents.destroy', $path) }}" data-method="DELETE">
                                        <i class="las la-times"></i>
                                    </x-button>
                                @endcan
                            </div>
                        @endif

                    </div>
                    @if ($errors->has('drivers_2'))
                        <span class="help-block">
                            <strong>{{ $errors->first('drivers_2') }}</strong>
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div @if ($document_type != 'residence_permit') style="display: none" @endif>
            <div class="form-group row {{ $errors->has('residence_permit') ? ' is-invalid' : '' }}">
                <label class="col-md-3 label-control">{{ __('content.residence_permit') }}</label>
                <div class="col-md-9">
                    <div class="input-group {{ $errors->has('residence_permit') ? 'is-invalid' : '' }}">
                        <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                            x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                            <input type="file" id="residence_permit" name="residence_permit"
                                wire:model.blur="residence_permit" class="custom-file-input animated">
                            <label class="custom-file-label" for="residence_permit">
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
                            (isset($user_documents) && array_key_exists('residence_permit', $user_documents)) ||
                                (isset($user_identity_documents) && array_key_exists('residence_permit', $user_identity_documents)))
                            @php
                                $path =
                                    $user_identity_documents['residence_permit'] ?? $user_documents['residence_permit'];
                                $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                $path_src = asset('/storage/user-documents/' . $path);
                            @endphp
                            <div class="input-group-append">
                                @if (strtolower($path_extention) == 'pdf')
                                    <x-button type="button" class='pdf-viewer-modal ' href='#pdf-viewer-modal'
                                        data-toggle='modal' data-asset-url="{{ $path_src }}">
                                        <i class="las la-cloud-download-alt"></i>
                                    </x-button>
                                @else
                                    <x-button type="button" class='img-viewer-modal ' href='#img-viewer-modal'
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
                    </div>
                    @if ($errors->has('residence_permit'))
                        <span class="help-block">
                            <strong>{{ $errors->first('residence_permit') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-3 label-control" for="residence_permit_number">
                    {{ __('content.residence_permit_number') }}
                </label>
                <div class="col-md-9">
                    <input type="text" class="form-control @error('residence_permit_number') is-invalid @enderror"
                        wire:model.blur="residence_permit_number"
                        placeholder="{{ __('content.residence_permit_number') }}">
                    @error('residence_permit_number')
                        <div class="help-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-3 label-control" for="residence_permit_expiry_date">
                    {{ __('content.residence_permit_expiry_date') }}
                </label>
                <div class="col-md-9">
                    <input type="date"
                        class="form-control @error('residence_permit_expiry_date') is-invalid @enderror"
                        wire:model.blur="residence_permit_expiry_date"
                        placeholder="{{ __('content.residence_permit_expiry_date') }}">
                    @error('residence_permit_expiry_date')
                        <div class="help-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        @if (isset($show_residence) && $show_residence)
            <div class="form-group row mt-4">
                <div class="offset-md-3 col-md-9">
                    <label class="font-weight-bold text-uppercase">{{ __('content.proof_of_residence') }}</label>
                </div>
            </div>

            <div class="form-group row">
                <div class="offset-md-3 col-md-4">
                    <p><b>{{ __('content.proof_doc_accept_content_1') }}</b></p>
                    <ul class="mb-0 mb-md-1">
                        <li>{{ __('content.proof_doc_accept_content_cy_2') }}</li>
                        <li>{{ __('content.proof_doc_accept_content_cy_3') }}</li>
                        <li>{{ __('content.proof_doc_accept_content_9') }}</li>
                        <li>{{ __('content.proof_doc_accept_content_11') }}</li>
                        <li>{{ __('content.proof_doc_accept_content_12') }}</li>
                        <li>{{ __('content.proof_doc_accept_content_14') }}</li>
                    </ul>
                </div>

                <div class="col-md-4">
                    <p><b>{{ __('content.id_doc_content_1') }}</b></p>
                    <ul class="mb-0">
                        <li>{{ __('content.id_doc_content_2') }}</li>
                        <li>{{ __('content.proof_doc_not_accept_content_1') }}</li>
                        <li>{!! __('content.proof_doc_not_accept_content_2') !!}</li>
                    </ul>
                </div>
            </div>

            <div class="form-group row {{ $errors->has('residence') ? ' is-invalid' : '' }}">
                <label class="col-md-3 label-control">{{ __('content.document') }}</label>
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
                                $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                $path_src = asset('/storage/user-documents/' . $path);
                            @endphp
                            <div class="input-group-append">
                                @if (strtolower($path_extention) == 'pdf')
                                    <x-button type="button" class='pdf-viewer-modal ' href='#pdf-viewer-modal'
                                        data-toggle='modal' data-asset-url="{{ $path_src }}">
                                        <i class="las la-cloud-download-alt"></i>
                                    </x-button>
                                @else
                                    <x-button type="button" class='img-viewer-modal ' href='#img-viewer-modal'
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
                    </div>
                    @if ($errors->has('residence'))
                        <span class="help-block">
                            <strong>{{ $errors->first('residence') }}</strong>
                        </span>
                    @endif
                </div>
            </div>
        @endif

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
