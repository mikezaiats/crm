<div wire:ignore.self class="modal fade overflow-auto" id="add_holder_form" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content map-w-100">
            <div class="modal-header">
                <div class="modal-title">
                    <h5 class="mb-0">{{ __('content.add') }} {{ __('content.shareholders_and_directors') }}
                    </h5>
                </div>
                <x-button type="button" class="close" wire:click="toggle" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </x-button>
            </div>
            <div class="modal-body mt-2">
                <form wire:submit.prevent class="form-horizontal" enctype="multipart/form-data">
                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('new_holder_name') ? ' has-error' : '' }}">
                            <label for="name" class="col-md-3 label-control">{{ __('content.name') }}</label>
                            <div class="col-md-9">
                                <input wire:ignore type="text" name="name" class="form-control"
                                    placeholder="{{ __('content.name') }}" wire:model.blur="new_holder_name" />
                                @if ($errors->has('new_holder_name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('new_holder_name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('new_holder_email') ? ' has-error' : '' }}">
                            <label for="email" class="col-md-3 label-control">{{ __('content.email') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="email" class="form-control"
                                    placeholder="{{ __('content.email_address') }}"
                                    wire:model.blur="new_holder_email" />
                                @if ($errors->has('new_holder_email'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('new_holder_email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('new_holder_post_code') || $errors->has('new_holder_phone') ? ' has-error' : '' }}">
                            <label for="phone"
                                class="col-md-3 label-control">{{ __('content.phone_number') }}</label>
                            <div class="col-3 {{ $errors->has('new_holder_post_code') ? ' has-error' : '' }}">
                                <input type="text" class="form-control" name="post_code"
                                    placeholder="{{ __('content.post_code') }}" wire:model.blur="new_holder_post_code">
                                @if ($errors->has('new_holder_post_code'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('new_holder_post_code') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div
                                class="col-9 col-md-6 {{ $errors->has('new_holder_post_code') || $errors->has('new_holder_phone') ? ' has-error' : '' }}">
                                <input type=" text" class="form-control" name="phone"
                                    placeholder="{{ __('content.phone_number') }}" wire:model.blur="new_holder_phone">
                                @if ($errors->has('new_holder_phone'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('new_holder_phone') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('new_holder_gender_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control"
                                for="new_holder_gender_id">{{ __('content.gender') }}</label>
                            <div class="col-md-6">
                                @foreach ($genders as $gender)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input id="new_holder_gender_id{{ $gender['name'] }}"
                                            class="custom-control-input" type="radio" name="new_holder_gender_id"
                                            value="{{ $gender['id'] }}" wire:model.blur="new_holder_gender_id" />
                                        <label class="custom-control-label"
                                            for="new_holder_gender_id{{ $gender['name'] }}">
                                            {{ $gender['name'] }}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('new_holder_gender_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('new_holder_gender_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('new_holder_birthdate') ? ' has-error' : '' }}">
                            <label for="birthdate" class="col-md-3 label-control">{{ __('content.birthdate') }}</label>
                            <div class="col-md-9">
                                <input type="date" name="birthdate" class="form-control"
                                    wire:model.blur="new_holder_birthdate"
                                    placeholder="{{ __('content.birthdate') }}" />
                                @if ($errors->has('new_holder_birthdate'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('new_holder_birthdate') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('new_holder_citizenship_id') ? ' has-error' : '' }}">
                            <label for="new_holder_citizenship_id"
                                class="col-md-3 label-control">{{ __('content.citizenship') }}</label>
                            <div class="col-md-9" wire:ignore>
                                <select class="form-control selectpicker" wire:model.blur="new_holder_citizenship_id"
                                    name="new_holder_citizenship_id" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.citizenship') }}"
                                    title="{{ __('content.citizenship') }}">
                                    <option value=''>{{ __('content.citizenship') }}</option>
                                    @foreach ($nationalities as $n_id => $n_name)
                                        <option value="{{ $n_id }}">{{ $n_name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('new_holder_citizenship_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('new_holder_citizenship_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('new_holder_country_id') ? ' has-error' : '' }}">
                            <label for="new_holder_country_id"
                                class="col-md-3 label-control">{{ __('content.country') }}</label>
                            <div class="col-md-9" wire:ignore>
                                <select class="form-control selectpicker" wire:model.blur="new_holder_country_id"
                                    name="new_holder_country_id" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.country') }}"
                                    title="{{ __('content.country') }}">
                                    <option value=''>{{ __('content.country') }}</option>
                                    @foreach ($countries as $countryId => $countryName)
                                        <option value="{{ $countryId }}"> {{ $countryName }} </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('new_holder_country_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('new_holder_country_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('new_holder_address') ? ' has-error' : '' }}">
                            <label for="address" class="col-md-3 label-control">{{ __('content.address') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="address" class="form-control"
                                    placeholder="{{ __('content.address') }}" wire:model.blur="new_holder_address" />
                                @if ($errors->has('new_holder_address'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('new_holder_address') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('new_holder_percentage_shareholding') ? 'has-error' : '' }}">
                            <label for="new_holder_percentage_shareholding"
                                class="col-md-3 label-control">{{ __('content.percentage_shareholding') }}</label>
                            <div class="col-md-9">
                                <div id="new_holder_percentage_shareholding" class="input-group">
                                    <input type="text" wire:model.blur="new_holder_percentage_shareholding"
                                        placeholder="{{ __('content.percentage_shareholding') }}"
                                        class="form-control">
                                    <div class="input-group-append">
                                        <div class="input-group-text">
                                            <label for="has_deposited" class="text-capitalize mb-0 ml-sm">%</label>
                                        </div>
                                    </div>
                                </div>
                                @if ($errors->has('new_holder_percentage_shareholding'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('new_holder_percentage_shareholding') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                <label
                                    class="font-weight-bold mb-0 text-uppercase">{{ __('content.shareholder_documents') }}</label>
                            </div>
                        </div>

                        @if (isset($seychel_holder_docs_section))
                            @if ($seychel_holder_docs)
                                <div
                                    class="form-group row {{ $errors->has('new_holder_documents.id_card_1') ? ' has-error' : '' }}">
                                    <label for="new_holder_documents[id_card_1]"
                                        class="col-md-3 label-control">{{ __('content.id_card_1') }}</label>
                                    <div class="input-group col-9">
                                        <div class="custom-file" x-data="{ state: 0 }"
                                            x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                            x-on:livewire-upload-error="state=3">
                                            <input type="file" id="front_id" name="front_id"
                                                wire:model.blur="new_holder_documents.id_card_1"
                                                class="custom-file-input animated">
                                            <label class="custom-file-label" for="new_holder_documents[id_card_1]">
                                                <div style="display: none" x-show="state==2">
                                                    <i class="las la-check text-success"></i>
                                                    <span
                                                        class="text-success">{{ __('content.document_uploaded') }}</span>
                                                </div>
                                                <div style="display: none" x-show="state==3">
                                                    <i class="las la-times text-danger"></i>
                                                    <span
                                                        class="text-danger">{{ __('content.failed_to_upload') }}</span>
                                                </div>
                                                <div x-show="state == 0" wire:ignore class="choose_file">
                                                    {{ __('content.choose_file') }}</div>
                                                <div style="display: none" x-show="state==1" wire:ignore
                                                    class="spinner-border spinner-border-sm text-info"></div>
                                            </label>
                                        </div>
                                        @if (!blank($new_holder_documents_container) && array_key_exists('id_card_1', $new_holder_documents_container))
                                            @php
                                                $path = $new_holder_documents_container['id_card_1']['path'] ?? '';
                                                $file_name = $new_holder_documents_container['id_card_1']['file_name'] ?? '';
                                                $path_extention = substr($path, -3);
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
                                                    <x-button type="button"
                                                        class='confirmation_dialog d-flex align-items-center' disabled
                                                        outlined color="dark" data-toggle='modal'
                                                        data-url="{{ route('destroy-documents', $file_name) }}"
                                                        data-method="DELETE">
                                                        <i class="las la-times"></i>
                                                    </x-button>
                                                @endcan
                                            </div>
                                        @endif
                                        @if ($errors->has('new_holder_documents.id_card_1'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('new_holder_documents.id_card_1') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div
                                    class="form-group row {{ $errors->has('new_holder_documents.id_card_2') ? ' has-error' : '' }}">
                                    <label for="new_holder_documents[id_card_2]"
                                        class="col-md-3 label-control">{{ __('content.id_card_2') }}</label>
                                    <div class="input-group col-9">
                                        <div class="custom-file" x-data="{ state: 0 }"
                                            x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                            x-on:livewire-upload-error="state=3">
                                            <input type="file" id="back_id" name="back_id"
                                                wire:model.blur="new_holder_documents.id_card_2"
                                                class="custom-file-input animated">
                                            <label class="custom-file-label" for="new_holder_documents[id_card_2]">
                                                <div style="display: none" x-show="state==2">
                                                    <i class="las la-check text-success"></i>
                                                    <span
                                                        class="text-success">{{ __('content.document_uploaded') }}</span>
                                                </div>
                                                <div style="display: none" x-show="state==3">
                                                    <i class="las la-times text-danger"></i>
                                                    <span
                                                        class="text-danger">{{ __('content.failed_to_upload') }}</span>
                                                </div>
                                                <div x-show="state == 0" wire:ignore class="choose_file">
                                                    {{ __('content.choose_file') }}</div>
                                                <div style="display: none" x-show="state==1" wire:ignore
                                                    class="spinner-border spinner-border-sm text-info"></div>
                                            </label>
                                        </div>

                                        @if ($new_holder_documents_container && array_key_exists('id_card_2', $new_holder_documents_container))
                                            @php
                                                $path = $new_holder_documents_container['id_card_2']['path'];
                                                $file_name = $new_holder_documents_container['id_card_2']['file_name'];
                                                $path_extention = substr($path, -3);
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
                                                    <x-button type="button"
                                                        class='confirmation_dialog d-flex align-items-center' disabled
                                                        outlined color="dark" data-toggle='modal'
                                                        data-url="{{ route('destroy-documents', $file_name) }}"
                                                        data-method="DELETE">
                                                        <i class="las la-times"></i>
                                                    </x-button>
                                                @endcan
                                            </div>
                                        @endif

                                        @if ($errors->has('new_holder_documents.id_card_2'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('new_holder_documents.id_card_2') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @elseif(!$seychel_holder_docs)
                                <div class="form-group row {{ $errors->has('new_holder_documents.passport') ? ' has-error' : '' }}">
                                    <label for="new_holder_passport"
                                        class="col-md-3 label-control">
                                        {{ __('content.proof_of_identification') }}
                                        <i class="la la-question-circle text-info" data-title="tooltip"
                                            data-placement="top"
                                            title="{{ __('content.accepted_identification') }}"></i>
                                    </label>
                                    <div class="input-group col-9">
                                        <div class="custom-file"
                                             x-data="{ state: 0 }"
                                            x-on:livewire-upload-start="state=1"
                                             x-on:livewire-upload-finish="state=2"
                                            x-on:livewire-upload-error="state=3"
                                             x-on:reset-upload.window="state = 0"
                                        >
                                            <input type="file" id="new_holder_passport" name="passport"
                                                wire:model.blur="new_holder_documents.passport"
                                                class="custom-file-input animated">
                                            <label class="custom-file-label" for="new_holder_documents[passport]">
                                                <div style="display: none" x-show="state==2">
                                                    <i class="las la-check text-success"></i>
                                                    <span
                                                        class="text-success">{{ __('content.document_uploaded') }}</span>
                                                </div>
                                                <div style="display: none" x-show="state==3">
                                                    <i class="las la-times text-danger"></i>
                                                    <span
                                                        class="text-danger">{{ __('content.failed_to_upload') }}</span>
                                                </div>
                                                <div x-show="state == 0" wire:ignore class="choose_file">
                                                    {{ __('content.choose_file') }}</div>
                                                <div style="display: none" x-show="state==1" wire:ignore
                                                    class="spinner-border spinner-border-sm text-info"></div>
                                            </label>
                                        </div>
                                        @if ($new_holder_documents_container && array_key_exists('passport', $new_holder_documents_container))
                                            @php
                                                $path = $new_holder_documents_container['passport']['path'];
                                                $file_name = $new_holder_documents_container['passport']['file_name'];
                                                $path_extention = substr($path, -3);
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
                                                    <x-button type="button"
                                                        class='confirmation_dialog d-flex align-items-center' disabled
                                                        outlined color="dark" data-toggle='modal'
                                                        data-url="{{ route('destroy-documents', $file_name) }}"
                                                        data-method="DELETE">
                                                        <i class="las la-times"></i>
                                                    </x-button>
                                                @endcan
                                            </div>
                                        @endif
                                        @if ($errors->has('new_holder_documents.passport'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('new_holder_documents.passport') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('new_holder_documents.back_of_the_proof_of_identification_holders') ? ' has-error' : '' }}">
                                    <label for="new_holder_documents[back_of_the_proof_of_identification_holders]"
                                        class="col-md-3 label-control">{{ __('content.back_of_the_proof_of_identification') }}
                                    </label>
                                    <div class="input-group col-9">
                                        <div class="custom-file" x-data="{ state: 0 }"
                                            x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                            x-on:livewire-upload-error="state=3"
                                            x-on:reset-upload.window="state = 0"
                                        >
                                            <input type="file" id="back_of_the_proof_of_identification_holders"
                                                name="back_of_the_proof_of_identification_holders"
                                                wire:model.blur="new_holder_documents.back_of_the_proof_of_identification_holders"
                                                class="custom-file-input animated">
                                            <label class="custom-file-label"
                                                for="new_holder_documents[back_of_the_proof_of_identification_holders]">
                                                <div style="display: none" x-show="state==2">
                                                    <i class="las la-check text-success"></i>
                                                    <span
                                                        class="text-success">{{ __('content.document_uploaded') }}</span>
                                                </div>
                                                <div style="display: none" x-show="state==3">
                                                    <i class="las la-times text-danger"></i>
                                                    <span
                                                        class="text-danger">{{ __('content.failed_to_upload') }}</span>
                                                </div>
                                                <div x-show="state == 0" wire:ignore class="choose_file">
                                                    {{ __('content.choose_file') }}</div>
                                                <div style="display: none" x-show="state==1" wire:ignore
                                                    class="spinner-border spinner-border-sm text-info"></div>
                                            </label>
                                        </div>
                                        @if ($new_holder_documents_container && array_key_exists('back_of_the_proof_of_identification_holders', $new_holder_documents_container))
                                            @php
                                                $path = $new_holder_documents_container['back_of_the_proof_of_identification_holders']['path'];
                                                $file_name = $new_holder_documents_container['back_of_the_proof_of_identification_holders']['file_name'];
                                                $path_extention = substr($path, -3);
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
                                                    <x-button type="button"
                                                        class='confirmation_dialog d-flex align-items-center' disabled
                                                        outlined color="dark" data-toggle='modal'
                                                        data-url="{{ route('destroy-documents', $file_name) }}"
                                                        data-method="DELETE">
                                                        <i class="las la-times"></i>
                                                    </x-button>
                                                @endcan
                                            </div>
                                        @endif
                                        @if ($errors->has('new_holder_documents.back_of_the_proof_of_identification_holders'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('new_holder_documents.back_of_the_proof_of_identification_holders') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif
                                @if ($user->can('access-global-regulation') && !empty($showHolderModal))
                                    <div wire:key="proof-residence-new_holder">
                                        @include('templates.crm.forms.proof-of-residence-types-corporate', ['scope' => 'new_holder'])
                                    </div>
                                @else
                                    <div class="form-group row {{ $errors->has('new_holder_documents.utility_bill') ? 'has-error' : '' }}">
                                        <label class="col-md-3 label-control">
                                            {{ __('content.proof_of_residence') }}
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
                                                    <input type="file" id="utility_bill" name="utility_bill"
                                                           wire:model.blur='new_holder_documents.utility_bill' class="custom-file-input animated">
                                                    <label class="custom-file-label" for="utility_bill">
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

                                                @if ($new_holder_documents_container && array_key_exists('utility_bill', $new_holder_documents_container))
                                                    @php
														$path = $new_holder_documents_container['utility_bill']['path'];
														$file_name = $new_holder_documents_container['utility_bill']['file_name'];
														$path_src = asset('/storage/user-documents/' . $path);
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
																<x-button type="button"
																		  class='confirmation_dialog d-flex align-items-center' disabled outlined
																		  color="dark" data-toggle='modal'
																		  data-url="{{ route('destroy-documents', ['path' => $file_name]) }}"
																		  data-method="DELETE">
																	<i class="las la-times"></i>
																</x-button>
                                                        @endcan
                                                    </div>
                                                @endif
                                            </div>
                                            @if ($errors->has('new_holder_documents.utility_bill'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('new_holder_documents.utility_bill') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                        @else
                            <div class="form-group row {{ $errors->has('new_holder_documents.id_card_1') ? ' has-error' : '' }}">
                                <label for="new_holder_documents[id_card_1]"
                                    class="col-md-3 label-control">{{ __('content.id_card_1') }}</label>
                                <div class="input-group col-9">
                                    <div class="custom-file" x-data="{ state: 0 }"
                                        x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                        x-on:livewire-upload-error="state=3">
                                        <input type="file" id="front_id" name="front_id"
                                            wire:model.blur="new_holder_documents.id_card_1"
                                            class="custom-file-input animated">
                                        <label class="custom-file-label" for="new_holder_documents[id_card_1]">
                                            <div style="display: none" x-show="state==2">
                                                <i class="las la-check text-success"></i>
                                                <span
                                                    class="text-success">{{ __('content.document_uploaded') }}</span>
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
                                    @if ($new_holder_documents_container && array_key_exists('id_card_1', $new_holder_documents_container))
                                        @php
                                            $path = $new_holder_documents_container['id_card_1']['path'];
                                            $file_name = $new_holder_documents_container['id_card_1']['file_name'];
                                            $path_extention = substr($path, -3);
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
                                                <x-button type="button"
                                                    class='confirmation_dialog d-flex align-items-center' disabled outlined
                                                    color="dark" data-toggle='modal'
                                                    data-url="{{ route('destroy-documents', $file_name) }}"
                                                    data-method="DELETE">
                                                    <i class="las la-times text-danger"></i>
                                                </x-button>
                                            @endcan
                                        </div>
                                    @endif
                                    @if ($errors->has('new_holder_documents.id_card_1'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('new_holder_documents.id_card_1') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('new_holder_documents.id_card_2') ? ' has-error' : '' }}">
                                <label for="new_holder_documents[id_card_2]"
                                    class="col-md-3 label-control">{{ __('content.id_card_2') }}</label>
                                <div class="input-group col-9">
                                    <div class="custom-file" x-data="{ state: 0 }"
                                        x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                        x-on:livewire-upload-error="state=3">
                                        <input type="file" id="back_id" name="back_id"
                                            wire:model.blur="new_holder_documents.id_card_2"
                                            class="custom-file-input animated">
                                        <label class="custom-file-label" for="new_holder_documents[id_card_2]">
                                            <div style="display: none" x-show="state==2">
                                                <i class="las la-check text-success"></i>
                                                <span
                                                    class="text-success">{{ __('content.document_uploaded') }}</span>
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
                                    @if ($new_holder_documents_container && array_key_exists('id_card_2', $new_holder_documents_container))
                                        @php
                                            $path = $new_holder_documents_container['id_card_2']['path'];
                                            $file_name = $new_holder_documents_container['id_card_2']['file_name'];
                                            $path_extention = substr($path, -3);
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
                                                <x-button type="button"
                                                    class='confirmation_dialog d-flex align-items-center' disabled outlined
                                                    color="dark" data-toggle='modal'
                                                    data-url="{{ route('destroy-documents', $file_name) }}"
                                                    data-method="DELETE">
                                                    <i class="las la-times"></i>
                                                </x-button>
                                            @endcan
                                        </div>
                                    @endif
                                    @if ($errors->has('new_holder_documents.id_card_2'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('new_holder_documents.id_card_2') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('new_holder_documents.utility_bill') ? ' has-error' : '' }}">
                                <label for="new_holder_documents[utility_bill]"
                                       class="col-md-3 label-control">{{ __('content.proof_of_residence') }}</label>
                                <div class="input-group col-9">
                                    <div class="custom-file">
                                        <div class="custom-file" x-data="{ state: 0 }"
                                             x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                             x-on:livewire-upload-error="state=3">
                                            <input type="file" id="utility_bill" name="utility_bill"
                                                   wire:model.blur="new_holder_documents.utility_bill"
                                                   class="custom-file-input animated">
                                            <label class="custom-file-label" for="new_holder_documents[utility_bill]">
                                                <div style="display: none" x-show="state==2">
                                                    <i class="las la-check text-success"></i>
                                                    <span
                                                        class="text-success">{{ __('content.document_uploaded') }}</span>
                                                </div>
                                                <div style="display: none" x-show="state==3">
                                                    <i class="las la-times text-danger"></i>
                                                    <span
                                                        class="text-danger">{{ __('content.failed_to_upload') }}</span>
                                                </div>
                                                <div x-show="state == 0" wire:ignore class="choose_file">
                                                    {{ __('content.choose_file') }}</div>
                                                <div style="display: none" x-show="state==1" wire:ignore
                                                     class="spinner-border spinner-border-sm text-info"></div>
                                            </label>
                                        </div>
                                    </div>
                                    @if ($new_holder_documents_container && array_key_exists('utility_bill', $new_holder_documents_container))
                                        @php
                                            $path = $new_holder_documents_container['utility_bill']['path'];
                                            $file_name = $new_holder_documents_container['utility_bill']['file_name'];
                                            $path_src = asset('/storage/user-documents/' . $path);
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
                                                <x-button type="button"
                                                    class='confirmation_dialog d-flex align-items-center' disabled outlined
                                                    color="dark" data-toggle='modal'
                                                    data-url="{{ route('destroy-documents', ['path' => $file_name]) }}"
                                                    data-method="DELETE">
                                                    <i class="las la-times"></i>
                                                </x-button>
                                            @endcan
                                        </div>
                                    @endif
                                    @if ($errors->has('new_holder_documents.utility_bill'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('new_holder_documents.utility_bill') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-3">
                                @if ($is_edit_holder)
                                    <x-button wire:click="updateHolder"
                                        class="btn-loading">{{ __('content.update') }}</x-button>
                                @else
                                    <x-button wire:click="addHolder"
                                        class="btn-loading">{{ __('content.create') }}</x-button>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="delete-holder-modal" tabindex="-1" role="dialog" aria-labelledby="confirmModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmModalLabel">{{ __('content.confirm') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-0">{{ __('content.ingot_popup_modal_message') }}</p>
            </div>
            <div class="modal-footer">
                <x-button type="button" data-dismiss="modal" aria-label="Close"
                    color="danger">{{ __('no') }}</x-button>
                <x-button wire:click="deleteHolder" type="button" color="success">{{ __('yes') }}</x-button>
            </div>
        </div>
    </div>
</div>

<form wire:submit.prevent class="form-horizontal mb-5">
    <div class="form-body">
        <div class="form-group row">
            @if ($multiSteps && !is_mobile_user())
                <div class="col-md-3 text-end label-control">
                    <img class="img-fluid white-filter icon3"
                        src="{{ asset_local('templates/crm/default/imgs/shareholders_and_directors.png') }}"
                        alt="{{ __('content.shareholders_and_directors') }}">
                </div>
            @endif
            <div class=" col-md-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                <label class="h5 font-weight-bold mb-0 text-uppercase">
                    {{ __('content.shareholders_and_directors') }}
                </label>
            </div>
        </div>

        <div class="form-group row">
            <div class="col-md-9 col-12 offset-md-3">
                @error('company_holders_owners')
                    <div class="alert alert-danger alert-icon-left mb-1" role="alert">
                        <span class="alert-icon"><i class="la la-exclamation-circle text-danger"></i></span>
                        <p class="mb-0">
                            {{ __('content.holder_at_least_1') }}
                        </p>
                    </div>
                @enderror

                <a wire:click="toggle" class="font-weight-bold float-lg-right mb-1">
                    <i class="las la-plus"></i>{{ __('content.add') }}
                    {{ __('content.shareholders_and_directors') }}
                </a>

                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.email') }}</th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($company_holders_owners as $company_holder)
                                @php
                                    $company_holder = $company_holder->user_id
                                        ? $company_holder->user
                                        : $company_holder;
                                @endphp
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $company_holder->name ?? ($company_holder->first_name . ' ' . $company_holder->last_name ?? '-') }}
                                    </td>
                                    <td>{{ $company_holder->email ?? '-' }}</td>
                                    <td>{{ $company_holder->country->name ?? '-' }}</td>
                                    <td>{{ $company_holder->created_at }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav{{ $company_holder->id }}" data-boundary="window"
                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                            </a>
                                            <span aria-labelledby="ActionNav{{ $company_holder->id }}"
                                                class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    wire:click="editHolder({{ $company_holder->application_id ? $company_holder->companyHolder->id : $company_holder->id }})">
                                                    {{ __('content.show') }}
                                                </a>
                                                <a class="dropdown-item"
                                                    wire:click="deleteToggle({{ $company_holder->application_id ? $company_holder->companyHolder->id : $company_holder->id }})">
                                                    {{ __('content.delete') }}
                                                </a>
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</form>
