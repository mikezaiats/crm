@php
    $scope = $scope ?? 'main';
    $data = data_get($this, $scope, []);

    $documents = match ($scope) {
        'main' => $user_documents ?? [],
        'new_holder' => $new_holder_documents_container ?? [],
        default => [],
    };
@endphp

@if(filled($proof_of_residence_types) && count($proof_of_residence_types) > 1)
    <div class="form-group row mt-3">
        <div class="offset-md-3 col-xl-9 col-lg-9 col-12">
            <label class="font-weight-bold text-uppercase">{{ __('content.proof_of_residence') }}</label>
        </div>
    </div>

    <div class="form-group row">
        <div class="col-md-9 offset-3">
            @foreach ($proof_of_residence_types as $type)
               @php
                   $proofOfResidenceType = $scope . '_' . $type;
               @endphp

                <div class="custom-control custom-radio custom-control-inline">
                    <input
                        class="custom-control-input
                        @error($scope.'.proof_of_residence_type') is-invalid @enderror"
                           type="radio" wire:model.blur="{{ $scope }}.proof_of_residence_type" id="{{ $proofOfResidenceType }}" value="{{ $type }}">
                    <label class="custom-control-label" for="{{ $proofOfResidenceType }}">{{ __('content.' . $type) }}</label>
                </div>
            @endforeach
        </div>
        @error($scope.'.proof_of_residence_type')
        <div class="col-md-9 offset-3 help-block">{{ $message }} </div>
        @enderror
    </div>
@endif

<div class="form-group row offset-md-3">
</div>

@if (filled($data['proof_of_residence_type']) && $data['proof_of_residence_type'] === 'proof_of_residence')
    <div class="form-group row offset-md-3">
        <div class="col-xl-12 col-lg-12 col-md-12">
            <label class="font-weight-bold text-uppercase">{{ __('content.proof_of_residence') }}</label>
        </div>

        <div class="col-xl-6 col-lg-6 col-md-12 mb-1 mb-lg-0">
            <p><b>{{ __('content.proof_doc_accept_content_1') }}</b></p>
            <ul class="mb-0 mb-md-1">
                <li>{{ __('content.seych_proof_doc_accept_content_2') }}</li>
                <li>{{ __('content.seych_proof_doc_accept_content_3') }}</li>
                <li>{{ __('content.seych_proof_doc_accept_content_6') }}</li>
                <li>{{ __('content.seych_proof_doc_accept_content_8') }}</li>
            </ul>
        </div>
        <div class="col-xl-6 col-lg-6 col-12">
            <p><b>{{ __('content.id_doc_content_1') }}</b></p>
            <ul class="mb-0">
                <li>{{ __('content.id_doc_content_2') }}</li>
                <li>{{ __('content.proof_doc_not_accept_content_1') }}</li>
                <li>{!! __('content.seych_proof_doc_not_accept_content_2') !!}</li>
            </ul>
        </div>
    </div>

    <div class="form-group row {{ $errors->has($scope.'.utility_bills') ? 'has-error' : '' }}">
        <label class="col-md-3 label-control">
            {{ __('content.utility_bill_doc') }}
        </label>

        <div class="col-md-9">
            <div class="input-group">
                <div class="custom-file"
                     x-data="{ state: 0 }"
                     x-on:livewire-upload-start="state=1"
                     x-on:livewire-upload-finish="state=2"
                     x-on:livewire-upload-error="state=3"
                     x-on:reset-upload.window="state = 0"
                >
                    <input type="file" id="utility_bills" name="utility_bills"
                           wire:model.blur="{{ $scope }}.utility_bills" class="custom-file-input animated">
                    <label class="custom-file-label" for="utility_bills">
                        <div style="display: none" x-show="state==2">
                            <i class="las la-check text-success"></i>
                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                        </div>
                        <div style="display: none" x-show="state==3">
                            <i class="las la-times"></i>
                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                        </div>
                        <div x-show="state == 0" wire:ignore class="choose_file">
                            {{ __('content.choose_file') }}</div>
                        <div style="display: none" x-show="state==1" wire:ignore
                             class="spinner-border spinner-border-sm text-info"></div>
                    </label>
                </div>

                @if ($documents && array_key_exists('utility_bill', $documents))
                    @php
                        $path = $documents['utility_bill']['path'];
                        $file_name = $documents['utility_bill']['file_name'];
                        $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extention) == 'pdf')
                            <x-button type="button" class='pdf-viewer-modal'
                                      href='#pdf-viewer-modal' data-toggle='modal'
                                      data-asset-url="{{ $path }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @else
                            <x-button type="button" class='img-viewer-modal'
                                      href='#img-viewer-modal' data-toggle='modal'
                                      data-asset-url="{{ $path }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @endif
                        @can('delete-user_document')
                            <x-button type="button" class='confirmation_dialog d-flex align-items-center'
                                      outlined color="primary" data-toggle='modal'
                                      data-url="{{ route('user-documents.destroy', $path) }}"
                                      data-method="DELETE">
                                <i class="las la-times"></i>
                            </x-button>
                        @endcan
                    </div>
                @endif
            </div>
            @if ($errors->has($scope.'.utility_bills'))
                <span class="help-block">
                                    <strong>{{ $errors->first('utility_bills') }}</strong>
                                </span>
            @endif
        </div>
    </div>

@elseif(filled($data['proof_of_residence_type']) && $data['proof_of_residence_type'] === 'declaration_of_address')
    <div class="form-group row offset-md-3">
        <div class="col-xl-12 col-lg-12 col-md-12">
            <label class="font-weight-bold text-uppercase">{{ __('content.declaration_of_address') }}</label>
            <p>{{ __('content.declaration_of_address_note_1') }}</p>
            <p>{{ __('content.declaration_of_address_note_2') }}</p>
        </div>
    </div>

    <div class="form-group row @error($scope.'.utility_bills') has-error @enderror">
        <label class="col-md-3 label-control">{{ __('content.utility_bill') }}</label>
        <div class="col-md-9 col-12">
            <div class="input-group {{ $errors->has($scope.'.utility_bills') ? 'is-invalid' : '' }}">
                <div class="custom-file p-2" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                     x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3" x-on:reset-upload.window="state = 0">
                    <input type="file" id="utility_bills" name="utility_bills"
                           wire:model.blur="{{ $scope }}.utility_bills" class="custom-file-input animated">
                    <label class="custom-file-label" for="utility_bills">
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
                @if ($documents && array_key_exists('utility_bill', $documents))
                    @php
                        $path = $documents['utility_bill']['path'];
                        $file_name = $documents['utility_bill']['file_name'];
                        $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extention) == 'pdf')
                            <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                      data-toggle='modal' data-asset-url="{{ $path }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @else
                            <x-button type="button" class='img-viewer-modal' href='#img-viewer-modal'
                                      data-toggle='modal' data-asset-url="{{ $path }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @endif
                        @can('delete-user_document')
                            <x-button type="button" color="dark"
                                      class='confirmation_dialog d-flex align-items-center' data-toggle='modal'
                                      data-url="{{ route('user-documents.destroy', $path) }}" data-method="DELETE">
                                <i class="las la-times"></i>
                            </x-button>
                        @endcan
                    </div>
                @endif
                @if ($errors->has($scope.'.utility_bills'))
                    <span class="help-block">
                        <strong>{{ $errors->first('utility_bills') }}</strong>
                    </span>
                @endif
            </div>
        </div>
    </div>

    <div class="form-group row @error($scope.'.name_as_per_id') has-error @enderror">
        <label class="col-md-3 label-control" for="names_as_per_id">
            {{ __('content.names_as_per_id') }}
        </label>
        <div class="col-md-9">
            <input type="text"
                   class="form-control @error($scope.'.name_as_per_id') is-invalid @enderror"
                   wire:model.blur="{{ $scope }}.name_as_per_id"
                   placeholder="{{ __('content.names_as_per_id') }}">
            @error($scope.'.name_as_per_id')
            <div class="help-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-group row @error($scope.'.residence_address') has-error @enderror">
        <label class="col-md-3 label-control" for="address">
            {{ __('content.address') }}
        </label>
        <div class="col-md-9">
            <input type="text" class="form-control @error($scope.'.residence_address') is-invalid @enderror"
                   wire:model.blur="{{ $scope }}.residence_address" placeholder="{{ __('content.address') }}">
            @error($scope.'.residence_address')
            <div class="help-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-group row @error($scope.'.apartment') has-error @enderror">
        <label class="col-md-3 label-control" for="apartment">
            {{ __('content.apartment') }}
        </label>
        <div class="col-md-9">
            <input type="text"
                   class="form-control @error($scope.'.apartment') is-invalid @enderror"
                   wire:model.blur="{{ $scope }}.apartment" placeholder="{{ __('content.apartment') }}">
            @error($scope.'.apartment')
            <div class="help-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-group row  @error($scope.'.street') has-error @enderror">
        <label class="col-md-3 label-control" for="street">
            {{ __('content.street') }}
        </label>
        <div class="col-md-9">
            <input type="text" class="form-control @error($scope.'.street') is-invalid @enderror"
                   wire:model.blur="{{ $scope }}.street" placeholder="{{ __('content.street') }}">
            @error($scope.'.street')
            <div class="help-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-group row @error($scope.'.town') has-error @enderror">
        <label class="col-md-3 label-control" for="town">
            {{ __('content.town') }}
        </label>
        <div class="col-md-9">
            <input type="text" class="form-control @error($scope.'.town') is-invalid @enderror"
                   wire:model.blur="{{ $scope }}.town" placeholder="{{ __('content.town') }}">
            @error($scope.'.town')
            <div class="help-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-group row @error($scope.'.country') has-error @enderror">
        <label class="col-md-3 label-control" for="country">
            {{ __('content.country') }}
        </label>
        <div class="col-md-9">
            <input type="text" class="form-control @error($scope.'.country_declaration') is-invalid @enderror"
                   wire:model.blur="{{ $scope }}.country_declaration" placeholder="{{ __('content.country') }}">
            @error($scope.'.country_declaration')
            <div class="help-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-group row @error($scope.'.signature') has-error @enderror">
        <label class="col-md-3 label-control" for="signature">
            {{ __('content.signature/initials') }}
        </label>
        <div class="col-md-9">
            <input type="text" class="form-control @error($scope.'.signature') is-invalid @enderror"
                   wire:model.blur="{{ $scope }}.signature" placeholder="{{ __('content.signature/initials') }}">
            @error($scope.'.signature')
            <div class="help-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    @if(!$multiSteps && filled($data['date']))
        <div class="form-group row">
            <label class="col-md-3 label-control" for="date">
                {{ __('content.signed_at') }}
            </label>
            <div class="col-md-9">
                <label class="label-control" for="date">
                    {{ $data['date'] }}
                </label>
            </div>
        </div>
    @endif


    <div class="form-group row @error($scope.'.address_confirm') has-error @enderror">
        <div class="col-md-9 offset-md-3">
            <div class="custom-control custom-checkbox custom-control-inline">
                <input id="{{ $scope }}.address_confirm" value="1"
                       class="custom-control-input @error($scope.'.address_confirm') is-invalid @enderror"
                       type="checkbox" wire:model.blur="{{ $scope }}.address_confirm" />
                <label class="custom-control-label" for="{{ $scope }}.address_confirm">
                    <p>
                        {!! __('content.global_address_confirm_1') !!}
                    </p>
                    <p>
                        {!! __('content.global_address_confirm_2') !!}
                    </p>
                </label>
            </div>

            @error($scope.'.address_confirm')
            <div class="help-block">{{ $message }} </div>
            @enderror
        </div>
    </div>
@endif
