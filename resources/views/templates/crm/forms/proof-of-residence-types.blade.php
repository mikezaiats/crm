<div class="form-group row mt-3">
    <div class="offset-md-3 col-xl-9 col-lg-9 col-12">
        <label class="font-weight-bold text-uppercase">{{ __('content.proof_of_residence') }}</label>
    </div>
</div>

@if(filled($proof_of_residence_types) && count($proof_of_residence_types) > 1)
    <div class="form-group row">
        <div class="col-md-9 offset-3">
            @foreach ($proof_of_residence_types as $type)
                <div class="custom-control custom-radio custom-control-inline">
                    <input class="custom-control-input @error('proof_of_residence_type') is-invalid @enderror"
                           type="radio" wire:model.live="proof_of_residence_type" id="{{ $type }}" value="{{ $type }}">
                    <label class="custom-control-label" for="{{ $type }}">{{ __('content.' . $type) }}</label>
                </div>
            @endforeach
        </div>
        @error('proof_of_residence_type')
        <div class="col-md-9 offset-3 help-block">{{ $message }} </div>
        @enderror
    </div>
@endif

@if (filled($proof_of_residence_type) && $proof_of_residence_type === 'proof_of_residence')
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

    <div class="form-group row @error('utility_bills') has-error @enderror">
        <label class="col-md-3 label-control">{{ __('content.utility_bill') }}</label>
        <div class="col-md-9 col-12">
            <div class="input-group {{ $errors->has('utility_bills') ? 'is-invalid' : '' }}">
                <div class="custom-file p-2" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                     x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                    <input type="file" id="utility_bills" name="utility_bills"
                           wire:model.blur="utility_bills" class="custom-file-input animated">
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
                @if ($errors->has('utility_bills'))
                    <span class="help-block">
                        <strong>{{ $errors->first('utility_bills') }}</strong>
                    </span>
                @endif
            </div>
        </div>
    </div>

    @if(blank($isAgent) || !$isAgent)
        <div class="form-group row @error('other_document') has-error @enderror">
            <label class="col-md-3 label-control">{{ __('content.additional_document') }}</label>
            <div class="col-md-9 col-12">
                <div class="input-group {{ $errors->has('other_document') ? 'is-invalid' : '' }}">
                    <div class="custom-file p-2" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                         x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                        <input type="file" id="other_document" name="other_document"
                               wire:model.blur="other_document" class="custom-file-input animated">
                        <label class="custom-file-label" for="other_document">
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
                    @if ($user_documents && array_key_exists('others', $user_documents))
                        @php
                            $path = $user_documents['others'];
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
                    @if ($errors->has('other_document'))
                        <span class="help-block">
                        <strong>{{ $errors->first('other_document') }}</strong>
                    </span>
                    @endif
                </div>
            </div>
        </div>
        @if ($user && in_array($user->userCitizenship?->country_code, ['TH']))
            <div class="form-group row @error('optional_utility_bills') has-error @enderror">
                <label class="col-md-3 label-control">{{ __('content.optional_utility_bills') }}</label>
                <div class="col-md-9 col-12">
                    <div class="input-group {{ $errors->has('optional_utility_bills') ? 'is-invalid' : '' }}">
                        <div class="custom-file p-2" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                            x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                            <input type="file" id="optional_utility_bills" name="optional_utility_bills"
                                wire:model.blur="optional_utility_bills" class="custom-file-input animated">
                            <label class="custom-file-label" for="optional_utility_bills">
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
                        @if ($user_documents && array_key_exists('optional_utility_bills', $user_documents))
                            @php
                                $path = $user_documents['optional_utility_bills'];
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
                        @if ($errors->has('optional_utility_bills'))
                            <span class="help-block">
                            <strong>{{ $errors->first('optional_utility_bills') }}</strong>
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    @endif
@elseif(filled($proof_of_residence_type) && $proof_of_residence_type === 'declaration_of_address')
    <div class="form-group row offset-md-3">
        <div class="col-xl-12 col-lg-12 col-md-12">
            <label class="font-weight-bold text-uppercase">{{ __('content.declaration_of_address') }}</label>
            <p>{{ __('content.declaration_of_address_note_1') }}</p>
            <p>{{ __('content.declaration_of_address_note_2') }}</p>
        </div>
    </div>

    <div class="form-group row @error('utility_bills') has-error @enderror">
        <label class="col-md-3 label-control">{{ __('content.utility_bill') }}</label>
        <div class="col-md-9 col-12">
            <div class="input-group {{ $errors->has('utility_bills') ? 'is-invalid' : '' }}">
                <div class="custom-file p-2" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                     x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                    <input type="file" id="utility_bills" name="utility_bills"
                           wire:model.blur="utility_bills" class="custom-file-input animated">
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
                @if ($errors->has('utility_bills'))
                    <span class="help-block">
                        <strong>{{ $errors->first('utility_bills') }}</strong>
                    </span>
                @endif
            </div>
        </div>
    </div>

    <div class="form-group row @error('name_as_per_id') has-error @enderror">
        <label class="col-md-3 label-control" for="names_as_per_id">
            {{ __('content.names_as_per_id') }}
        </label>
        <div class="col-md-9">
            <input type="text"
                   class="form-control @error('name_as_per_id') is-invalid @enderror"
                   wire:model.blur="name_as_per_id"
                   placeholder="{{ __('content.names_as_per_id') }}">
            @error('name_as_per_id')
            <div class="help-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-group row @error('residence_address') has-error @enderror">
        <label class="col-md-3 label-control" for="address">
            {{ __('content.address') }}
        </label>
        <div class="col-md-9">
            <input type="text" class="form-control @error('residence_address') is-invalid @enderror"
                   wire:model.blur="residence_address" placeholder="{{ __('content.address') }}">
            @error('residence_address')
            <div class="help-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-group row @error('apartment') has-error @enderror">
        <label class="col-md-3 label-control" for="apartment">
            {{ __('content.apartment') }}
        </label>
        <div class="col-md-9">
            <input type="text"
                   class="form-control @error('apartment') is-invalid @enderror"
                   wire:model.blur="apartment" placeholder="{{ __('content.apartment') }}">
            @error('apartment')
            <div class="help-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-group row  @error('street') has-error @enderror">
        <label class="col-md-3 label-control" for="street">
            {{ __('content.street') }}
        </label>
        <div class="col-md-9">
            <input type="text" class="form-control @error('street') is-invalid @enderror"
                   wire:model.blur="street" placeholder="{{ __('content.street') }}">
            @error('street')
            <div class="help-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-group row @error('town') has-error @enderror">
        <label class="col-md-3 label-control" for="town">
            {{ __('content.town') }}
        </label>
        <div class="col-md-9">
            <input type="text" class="form-control @error('town') is-invalid @enderror"
                   wire:model.blur="town" placeholder="{{ __('content.town') }}">
            @error('town')
            <div class="help-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    @php
        $countryModel = $countryModel ?? 'country';
    @endphp

    <div class="form-group row @error($countryModel) has-error @enderror">
        <label class="col-md-3 label-control" for="country">
            {{ __('content.country') }}
        </label>
        <div class="col-md-9">
            <input type="text" class="form-control @error($countryModel) is-invalid @enderror"
                   wire:model.blur="{{$countryModel}}" placeholder="{{ __('content.country') }}">
            @error($countryModel)
            <div class="help-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-group row @error('signature') has-error @enderror">
        <label class="col-md-3 label-control" for="signature">
            {{ __('content.signature/initials') }}
        </label>
        <div class="col-md-9">
            <input type="text" class="form-control @error('signature') is-invalid @enderror"
                   wire:model.blur="signature" placeholder="{{ __('content.signature/initials') }}">
            @error('signature')
            <div class="help-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    @if(!$multiSteps && filled($date))
        <div class="form-group row">
            <label class="col-md-3 label-control" for="date">
                {{ __('content.signed_at') }}
            </label>
            <div class="col-md-9">
                <label class="label-control" for="date">
                    {{ $date }}
                </label>
            </div>
        </div>
    @endif


    <div class="form-group row @error('address_confirm') has-error @enderror">
        <div class="col-md-9 offset-md-3">
            <div class="custom-control custom-checkbox custom-control-inline">
                <input id='address_confirm' value="1"
                       class="custom-control-input @error('address_confirm') is-invalid @enderror"
                       type="checkbox" wire:model.live="address_confirm"/>
                <label class="custom-control-label" for="address_confirm">
                    <p>
                        {!! __('content.global_address_confirm_1') !!}
                    </p>
                    <p>
                        {!! __('content.global_address_confirm_2') !!}
                    </p>
                </label>
            </div>

            @error('address_confirm')
            <div class="help-block">{{ $message }} </div>
            @enderror
        </div>
    </div>
@endif
