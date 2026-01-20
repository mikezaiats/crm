@if ($user->can('access-africa-regulation'))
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

            <div class="form-group row mt-3">
                <div class="offset-md-3 col-xl-9 col-lg-9 col-12">
                    <label class="font-weight-bold text-uppercase">{{ __('content.proof_of_residence') }}</label>
                    <p>{{ __('content.proof_doc_kenya_note_1') }}</p>
                </div>
            </div>

            @if(filled($proof_of_residence_types) && count($proof_of_residence_types) > 1)
                <div class="form-group row">
                    <div class="col-md-9 offset-3">
                        @foreach ($proof_of_residence_types as $type)
                            <div class="custom-control custom-radio custom-control-inline">
                                <input class="custom-control-input @error('proof_of_residence_type') is-invalid @enderror"
                                    type="radio" wire:model.blur="proof_of_residence_type" id="{{ $type }}" value="{{ $type }}">
                                <label class="custom-control-label" for="{{ $type }}">{{ __('content.' . $type) }}</label>
                            </div>
                        @endforeach
                    </div>
                    @error('proof_of_residence_type')
                    <div class="col-md-9 offset-3 help-block">{{ $message }} </div>
                    @enderror
                </div>
            @endif

            @if ($show_kra)
                <div class="form-group row {{ $errors->has('kra') ? ' is-invalid' : '' }}">
                    <label class="col-md-3 label-control">{{ __('content.kra') }}</label>
                    <div class="col-md-9">
                        <div class="input-group {{ $errors->has('kra') ? 'is-invalid' : '' }}">
                            <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                <input type="file" id="kra" name="kra" wire:model.blur="kra"
                                    class="custom-file-input animated">
                                <label class="custom-file-label" for="kra">
                                    <div style="display: none" x-show="state==2">
                                        <i class="las la-check text-success"></i>
                                        <span class="text-success">{{ __('content.document_uploaded') }}</span>
                                    </div>
                                    <div style="display: none" x-show="state==3">
                                        <i class="las la-times"></i>
                                        <span class="text-danger">{{ __('content.failed') }}</span>
                                    </div>
                                    <div x-show="state == 0" wire:ignore class="choose_file">
                                        {{ __('content.choose_file') }}
                                    </div>
                                    <div style="display: none" x-show="state==1" wire:ignore
                                        class="spinner-border spinner-border-sm text-info"></div>
                                </label>
                            </div>

                            @if ($user_documents && array_key_exists('kra', $user_documents))
                                @php
                                    $path = $user_documents['kra'];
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
                                            outlined color="dark" data-toggle='modal'
                                            data-url="{{ route('user-documents.destroy', $path) }}" data-method="DELETE">
                                            <i class="las la-times"></i>
                                        </x-button>
                                    @endcan
                                </div>
                            @endif
                            @if ($errors->has('kra'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('kra') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @elseif($show_affidavit)
                <div class="form-group row @error('name_as_per_id') has-error @enderror">
                    <label class="col-md-3 label-control" for="names_as_per_id">
                        {{ __('content.names_as_per_id') }}
                    </label>
                    <div class="col-md-9">
                        <input type="text" class="form-control @error('name_as_per_id') is-invalid @enderror"
                            wire:model.blur="name_as_per_id" placeholder="{{ __('content.names_as_per_id') }}">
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
                        <input type="text" class="form-control @error('apartment') is-invalid @enderror"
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

                <div class="form-group row @error('extra_country') has-error @enderror">
                    <label class="col-md-3 label-control" for="extra_country">
                        {{ __('content.country') }}
                    </label>
                    <div class="col-md-9">
                        <input type="text" class="form-control @error('extra_country') is-invalid @enderror"
                            wire:model.blur="extra_country" placeholder="{{ __('content.country') }}">
                        @error('extra_country')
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

                <div class="form-group row @error('date') has-error @enderror">
                    <label class="col-md-3 label-control" for="date">{{ __('content.created_at') }}</label>
                    <div class="col-md-9">
                        <input type="date" class="form-control" placeholder="YYYY-MM-DD"
                            wire:model.blur="date" />
                        @if ($errors->has('date'))
                            <span class="help-block">
                                <strong>{{ $errors->first('date') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row @error('address_confirm') has-error @enderror">
                    <div class="col-md-9 offset-md-3">
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <input id='address_confirm' value="1"
                                class="custom-control-input @error('address_confirm') is-invalid @enderror"
                                type="checkbox" wire:model.blur="address_confirm" />
                            <label class="custom-control-label" for="address_confirm">
                                <p>
                                    {!! __('content.kenya_address_confirm_1') !!}
                                </p>
                                <p class="font-weight-bold">
                                    {!! __('content.kenya_address_confirm_2') !!}
                                </p>
                            </label>
                        </div>

                        @error('address_confirm')
                            <div class="help-block">{{ __('validation.required') }} </div>
                        @enderror
                    </div>
                </div>
            @endif
        </div>
    </form>
@else
    @if($user->can('access-global-regulation'))
        @include('templates.crm.forms.proof-of-residence-types', [
            'isAgent' => true,
            'countryModel' => 'declaration_country'
        ])
    @else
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
                    <div class="col-xl-6 col-lg-6 col-md-12 mb-1 mb-lg-0">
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

                <div class="form-group row {{ $errors->has('utility_bills') ? ' has-error' : '' }}">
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
                                        <i class="las la-times"></i>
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
                                        <x-button type="button" class='confirmation_dialog d-flex align-items-center'
                                                  outlined color="dark" data-toggle='modal'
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
    @endif
@endif
