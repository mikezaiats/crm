<div wire:ignore.self class="modal fade overflow-auto" id="add_signatory_form" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content map-w-100">
            <div class="modal-header">
                <div class="modal-title">
                    <h5 class="mb-0">{{ __('content.add') }} {{ __('content.authorized_signatories') }}
                    </h5>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body mt-2">
                <form wire:submit.prevent class="form-horizontal" enctype="multipart/form-data">
                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('new_signatory_name') ? ' has-error' : '' }}">
                            <label for="name" class="col-md-3 label-control">{{ __('content.name') }}</label>
                            <div class="col-md-9">
                                <input wire:ignore type="text" name="name" class="form-control"
                                    placeholder="{{ __('content.name') }}" wire:model.blur="new_signatory_name" />
                                @if ($errors->has('new_signatory_name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('new_signatory_name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('new_signatory_occupation') ? ' has-error' : '' }}">
                            <label for="name" class="col-md-3 label-control">{{ __('content.occupation') }}</label>
                            <div class="col-md-9">
                                <input wire:ignore type="text" name="occupation" class="form-control"
                                    placeholder="{{ __('content.occupation') }}"
                                    wire:model.blur="new_signatory_occupation" />
                                @if ($errors->has('new_signatory_occupation'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('new_signatory_occupation') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('new_signatory_post_code') || $errors->has('new_signatory_phone') ? ' has-error' : '' }}">
                            <label for="phone"
                                class="col-md-3 label-control">{{ __('content.phone_number') }}</label>
                            <div class="col-3 {{ $errors->has('new_signatory_post_code') ? ' has-error' : '' }}">
                                <input type="text" class="form-control" name="post_code"
                                    placeholder="{{ __('content.post_code') }}"
                                    wire:model.blur="new_signatory_post_code">
                                @if ($errors->has('new_signatory_post_code'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('new_signatory_post_code') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="col-9 col-md-6 {{ $errors->has('new_signatory_post_code') || $errors->has('new_signatory_phone') ? ' has-error' : '' }}">
                                <input type="text" class="form-control" name="phone"
                                    placeholder="{{ __('content.phone_number') }}"
                                    wire:model.blur="new_signatory_phone">
                                @if ($errors->has('new_signatory_phone'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('new_signatory_phone') }}</strong>
                                    </span>
                                @endif
                            </div>

                        </div>

                        <div class="form-group row {{ $errors->has('new_signatory_email') ? ' has-error' : '' }}">
                            <label for="email" class="col-md-3 label-control">{{ __('content.email') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="email" class="form-control"
                                    placeholder="{{ __('content.email_address') }}"
                                    wire:model.blur="new_signatory_email" />
                                @if ($errors->has('new_signatory_email'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('new_signatory_email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('new_signatory_nationality_id') ? ' has-error' : '' }}">
                            <label for="new_signatory_citizenship_id"
                                class="col-md-3 label-control">{{ __('content.citizenship') }}</label>
                            <div class="col-md-9">
                                <select class="form-control selectpicker" wire:change="changeNationalityId('signatory')"
                                    wire:model.blur="new_signatory_nationality_id" name="new_signatory_nationality_id"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.citizenship') }}"
                                    title="{{ __('content.citizenship') }}">
                                    <option value=''>{{ __('content.citizenship') }}</option>
                                    @foreach ($nationalities as $n_id => $n_name)
                                        <option value="{{ $n_id }}">{{ $n_name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('new_signatory_nationality_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('new_signatory_nationality_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('new_signatory_identification') ? ' has-error' : '' }}">
                            <label for="new_signatory_identification" class="col-md-3 label-control">
                                @if ($jo_signatory_docs)
                                    {{ __('content.national_number') }}
                                @else
                                    {{ __('content.passport_number') }}
                                @endif
                            </label>
                            <div class="col-md-9">
                                <input type="text" name="new_signatory_identification" class="form-control"
                                    wire:model.blur="new_signatory_identification"
                                    placeholder="@if ($jo_signatory_docs) {{ __('content.national_number') }} @else {{ __('content.passport_number') }} @endif" />
                                @if ($errors->has('new_signatory_identification'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('new_signatory_identification') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('new_signatory_issue_date') ? ' has-error' : '' }}">
                            <label for="new_signatory_issue_date"
                                class="col-md-3 label-control">{{ __('content.issue_date') }}</label>
                            <div class="col-md-9">
                                <input type="date" name="issue_date" class="form-control"
                                    wire:model.blur="new_signatory_issue_date"
                                    placeholder="{{ __('content.issue_date') }}" />
                                @if ($errors->has('new_signatory_issue_date'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('new_signatory_issue_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('new_signatory_expiry_date') ? ' has-error' : '' }}">
                            <label for="new_signatory_expiry_date"
                                class="col-md-3 label-control">{{ __('content.expiry_date') }}</label>
                            <div class="col-md-9">
                                <input type="date" name="expiry_date" class="form-control"
                                    wire:model.blur="new_signatory_expiry_date"
                                    placeholder="{{ __('content.issue_date') }}" />
                                @if ($errors->has('new_signatory_expiry_date'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('new_signatory_expiry_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if ($show_signatory_docs_section)
                            <div class="form-group row">
                                <div class="offset-md-3 col-md-9">
                                    <label
                                        class="font-weight-bold mb-0 text-uppercase">{{ __('content.signatory_documents') }}</label>
                                </div>
                            </div>

                            @if ($jo_signatory_docs)
                                <div class="form-group row {{ $errors->has('new_signatory_documents.id_card_1') ? ' has-error' : '' }}">
                                    <label for="new_signatory_documents[id_card_1]"
                                        class="col-md-3 label-control">{{ __('content.id_card_1') }}</label>
                                    <div class="input-group col-9">
                                        <div class="custom-file" x-data="{ state: 0 }"
                                            x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                            x-on:livewire-upload-error="state=3">
                                            <input type="file" id="front_id" name="front_id"
                                                wire:model.blur="new_signatory_documents.id_card_1"
                                                class="custom-file-input animated">
                                            <label class="custom-file-label" for="new_signatory_documents[id_card_1]">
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
                                        @if ($new_signatory_documents_container && array_key_exists('id_card_1', $new_signatory_documents_container))
                                            @php
                                                $path = $new_signatory_documents_container['id_card_1']['path'];
                                                $file_name = $new_signatory_documents_container['id_card_1']['file_name'];
                                                $path_extension = substr($path, -3);
                                            @endphp
                                            <div class="input-group-append">
                                                @if (strtolower($path_extension) == 'pdf')
                                                    <x-button type="button" class='pdf-viewer-modal'
                                                        href='#pdf-viewer-modal' data-toggle='modal'
                                                        data-asset-url="{{ $path }}">
                                                        <i class="las la-cloud-download-alt"></i>
                                                    </x-button>
                                                @else
                                                    <x-button type="button"
                                                        class='btn btn-outline-secondary img-viewer-modal'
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
                                        @if ($errors->has('new_signatory_documents.id_card_1'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('new_signatory_documents.id_card_1') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('new_signatory_documents.id_card_2') ? ' has-error' : '' }}">
                                    <label for="new_signatory_documents[id_card_2]"
                                        class="col-md-3 label-control">{{ __('content.id_card_2') }}</label>
                                    <div class="input-group col-9">
                                        <div class="custom-file" x-data="{ state: 0 }"
                                            x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                            x-on:livewire-upload-error="state=3">
                                            <input type="file" id="back_id" name="back_id"
                                                wire:model.blur="new_signatory_documents.id_card_2"
                                                class="custom-file-input animated">
                                            <label class="custom-file-label" for="new_signatory_documents[id_card_2]">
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
                                        @if ($new_signatory_documents_container && array_key_exists('id_card_2', $new_signatory_documents_container))
                                            @php
                                                $path = $new_signatory_documents_container['id_card_2']['path'];
                                                $file_name = $new_signatory_documents_container['id_card_2']['file_name'];
                                                $path_extension = substr($path, -3);
                                            @endphp
                                            <div class="input-group-append">
                                                @if (strtolower($path_extension) == 'pdf')
                                                    <x-button type="button" class='pdf-viewer-modal'
                                                        href='#pdf-viewer-modal' data-toggle='modal'
                                                        data-asset-url="{{ $path }}">
                                                        <i class="las la-cloud-download-alt"></i>
                                                    </x-button>
                                                @else
                                                    <x-button type="button"
                                                        class='btn btn-outline-secondary img-viewer-modal'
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
                                        @if ($errors->has('new_signatory_documents.id_card_2'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('new_signatory_documents.id_card_2') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @elseif(!$jo_signatory_docs)
                                <div class="form-group row {{ $errors->has('new_signatory_documents.passport') ? ' has-error' : '' }}">
                                    <label for="new_signatory_documents[passport]"
                                        class="col-md-3 label-control">{{ __('content.passport') }}</label>
                                    <div class="input-group col-9">
                                        <div class="custom-file" x-data="{ state: 0 }"
                                            x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                            x-on:livewire-upload-error="state=3">
                                            <input type="file" id="passport" name="passport"
                                                wire:model.blur="new_signatory_documents.passport"
                                                class="custom-file-input animated">
                                            <label class="custom-file-label" for="new_signatory_documents[passport]">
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
                                        @if ($new_signatory_documents_container && array_key_exists('passport', $new_signatory_documents_container))
                                            @php
                                                $path = $new_signatory_documents_container['passport']['path'];
                                                $file_name = $new_signatory_documents_container['passport']['file_name'];
                                                $path_extension = substr($path, -3);
                                            @endphp
                                            <div class="input-group-append">
                                                @if (strtolower($path_extension) == 'pdf')
                                                    <x-button type="button" class='pdf-viewer-modal'
                                                        href='#pdf-viewer-modal' data-toggle='modal'
                                                        data-asset-url="{{ $path }}">
                                                        <i class="las la-cloud-download-alt"></i>
                                                    </x-button>
                                                @else
                                                    <x-button type="button"
                                                        class='btn btn-outline-secondary img-viewer-modal'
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
                                        @if ($errors->has('new_signatory_documents.passport'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('new_signatory_documents.passport') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <div class="form-group row {{ $errors->has('new_signatory_documents.utility_bill') ? ' has-error' : '' }}">
                                <label for="new_signatory_documents[utility_bill]"
                                    class="col-md-3 label-control">{{ __('content.proof_of_residence') }}</label>
                                <div class="input-group col-9">
                                    <div class="custom-file">
                                        <div class="custom-file" x-data="{ state: 0 }"
                                            x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                            x-on:livewire-upload-error="state=3">
                                            <input type="file" id="utility_bill" name="utility_bill"
                                                wire:model.blur="new_signatory_documents.utility_bill"
                                                class="custom-file-input animated">
                                            <label class="custom-file-label"
                                                for="new_signatory_documents[utility_bill]">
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
                                    @if ($new_signatory_documents_container && array_key_exists('utility_bill', $new_signatory_documents_container))
                                        @php
                                            $path = $new_signatory_documents_container['utility_bill']['path'];
                                            $file_name = $new_signatory_documents_container['utility_bill']['file_name'];
                                            $path_extension = substr($path, -3);
                                       @endphp
                                        <div class="input-group-append">
                                            @if (strtolower($path_extension) == 'pdf')
                                                <x-button type="button" class='pdf-viewer-modal'
                                                    href='#pdf-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ $path }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </x-button>
                                            @else
                                                <x-button type="button"
                                                    class='btn btn-outline-secondary img-viewer-modal'
                                                    href='#img-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ $path }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </x-button>
                                            @endif
                                            @can('delete-user_document')
                                                <x-button type="button"
                                                    class='confirmation_dialog d-flex align-items-center' disabled
                                                    color="danger" data-toggle='modal'
                                                    data-url="{{ route('destroy-documents', ['path' => $file_name]) }}"
                                                    data-method="DELETE">
                                                    <i class="las la-times"></i>
                                                </x-button>
                                            @endcan
                                        </div>
                                    @endif
                                    @if ($errors->has('new_signatory_documents.utility_bill'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('new_signatory_documents.utility_bill') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('new_signatory_documents.signatory_authorization') ? ' has-error' : '' }}">
                                <label for="new_signatory_documents[signatory_authorization]"
                                    class="col-md-3 label-control">{{ __('content.signatory_authorization') }}</label>
                                <div class="input-group col-9">
                                    <div class="custom-file">
                                        <div class="custom-file" x-data="{ state: 0 }"
                                            x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                            x-on:livewire-upload-error="state=3">
                                            <input type="file" id="signatory_authorization"
                                                name="signatory_authorization"
                                                wire:model.blur="new_signatory_documents.signatory_authorization"
                                                class="custom-file-input animated">
                                            <label class="custom-file-label"
                                                for="new_signatory_documents[signatory_authorization]">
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

                                    @if (
                                        $new_signatory_documents_container && array_key_exists('signatory_authorization', $new_signatory_documents_container))
                                        @php
                                            $path = $new_signatory_documents_container['signatory_authorization']['path'];
                                            $file_name = $new_signatory_documents_container['signatory_authorization']['file_name'];
                                            $path_extension = substr($path, -3);
                                        @endphp
                                        <div class="input-group-append">
                                            @if (strtolower($path_extension) == 'pdf')
                                                <x-button type="button" class='pdf-viewer-modal'
                                                    href='#pdf-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ $path }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </x-button>
                                            @else
                                                <x-button type="button"
                                                    class='btn btn-outline-secondary img-viewer-modal'
                                                    href='#img-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ $path }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </x-button>
                                            @endif
                                            @can('delete-user_document')
                                                <x-button type="button"
                                                    class='confirmation_dialog d-flex align-items-center' disabled
                                                    color="danger" data-toggle='modal'
                                                    data-url="{{ route('destroy-documents', ['path' => $file_name]) }}"
                                                    data-method="DELETE">
                                                    <i class="las la-times"></i>
                                                </x-button>
                                            @endcan
                                        </div>
                                    @endif
                                    @if ($errors->has('new_signatory_documents.signatory_authorization'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('new_signatory_documents.signatory_authorization') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-3">
                                    @if ($is_edit_signatory)
                                        <x-button wire:click="updateUser('signatory')" class="btn-loading">{{ __('content.update') }}
                                        </x-button>
                                    @else
                                        <x-button wire:click="addNewUser('signatory')" class="btn-loading">{{ __('content.create') }}
                                        </x-button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="delete-signatory-modal" tabindex="-1" role="dialog"
    aria-labelledby="confirmModalLabel" aria-hidden="true">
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
                <x-button type="button" color="danger" data-dismiss="modal" aria-label="Close">{{ __('no') }}
                </x-button>
                <x-button wire:click="deleteUser('signatory')" type="button" color="success">
                    {{ __('yes') }}
                </x-button>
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
                        src="{{ asset_local('templates/crm/default/imgs/signatories.png') }}"
                        alt="{{ __('content.authorized_signatories') }}">
                </div>
            @endif
            <div class=" col-md-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                <label class="h5 font-weight-bold mb-0 text-uppercase">
                    {{ __('content.authorized_signatories') }}
                </label>
            </div>
        </div>

        <div class="form-group row">
            <div class="col-md-9 col-12 offset-md-3">
                @error('company_signatories')
                    <div class="alert alert-danger alert-icon-left mb-1" role="alert">
                        <span class="alert-icon"><i class="la la-exclamation-circle text-danger"></i></span>
                        <p class="mb-0">
                            {{ __('content.signatory_at_least_1') }}
                        </p>
                    </div>
                @enderror

                <a wire:click="toggle('signatory')" class="font-weight-bold float-lg-right mb-1 add-new-item">
                    <i class="las la-plus"></i> {{ __('content.add') }}
                </a>

                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.email') }}</th>
                                <th>{{ __('content.occupation') }}</th>
                                <th>{{ __('content.nationality') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($company_signatories as $company_signatory)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $company_signatory->name ?? '-' }}</td>
                                    <td>{{ $company_signatory->email ?? '-' }}</td>
                                    <td>{{ $company_signatory->occupation ?? '-' }}</td>
                                    <td>{{ $company_signatory->country->name ?? '-' }}</td>
                                    <td>{{ $company_signatory->created_at }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav{{ $company_signatory->id }}" data-boundary="window"
                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                            </a>
                                            <span aria-labelledby="ActionNav{{ $company_signatory->id }}"
                                                class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    wire:click="editUser({{ $company_signatory->id }}, 'signatory')">
                                                    {{ __('content.show') }}
                                                </a>

                                                <a class="dropdown-item delete-exist-item"
                                                    wire:click="deleteToggle({{ $company_signatory->id }}, 'signatory')">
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
