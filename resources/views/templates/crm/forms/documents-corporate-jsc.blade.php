    <div class="form-group row">
        <div class="offset-md-3 col-md-9">
            <label class="font-weight-bold mb-0 text-uppercase">{{ __('content.company_documents') }}</label>
        </div>
    </div>

    @if ($jo_parent_docs)

        <div class="form-group row {{ $errors->has('jo_parent_register_certificate') ? ' has-error' : '' }}">
            <label for="company_documents[jo_parent_register_certificate]"
                class="col-md-3 label-control">{{ __('content.jo_parent_register_certificate') }}</label>
            <div class="input-group col-9">
                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                    <input type="file" id="jo_parent_register_certificate" name="jo_parent_register_certificate"
                        wire:model.blur="jo_parent_register_certificate" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[jo_parent_register_certificate]">
                        <div style="display: none" x-show="state==2">
                            <i class="las la-check text-success"></i>
                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                        </div>
                        <div style="display: none" x-show="state==3">
                            <i class="las la-times"></i>
                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                        </div>
                        <div x-show="state == 0" wire:ignore class="choose_file">{{ __('content.choose_file') }}</div>
                        <div style="display: none" x-show="state==1" wire:ignore
                            class="spinner-border spinner-border-sm text-info"></div>
                    </label>
                </div>
                @if ($all_company_documents && array_key_exists('jo_parent_register_certificate', $all_company_documents))
                    @php
                        $path = $all_company_documents['jo_parent_register_certificate'];
                        $path_extention = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extention) == 'pdf')
                            <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @else
                            <x-button type="button" class=' img-viewer-modal' href='#img-viewer-modal'
                                data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @endif
                        @can('delete-company_document')
                            <x-button type="button" class='confirmation_dialog d-flex align-items-center' outlined
                                color="dark" data-toggle='modal' data-url="{{ route('destroy-documents', $path) }}"
                                data-method="DELETE">
                                <i class="las la-times"></i>
                            </x-button>
                        @endcan
                    </div>
                @endif
                @if ($errors->has('jo_parent_register_certificate'))
                    <span class="help-block">
                        <strong>{{ $errors->first('jo_parent_register_certificate') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row {{ $errors->has('jo_parent_concern_certificate') ? ' has-error' : '' }}">
            <label for="company_documents[jo_parent_concern_certificate]"
                class="col-md-3 label-control">{{ __('content.jo_parent_concern_certificate') }}</label>
            <div class="input-group col-9">
                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                    <input type="file" id="jo_parent_concern_certificate" name="jo_parent_concern_certificate"
                        wire:model.blur="jo_parent_concern_certificate" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[concern_certificate]">
                        <div style="display: none" x-show="state==2">
                            <i class="las la-check text-success"></i>
                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                        </div>
                        <div style="display: none" x-show="state==3">
                            <i class="las la-times"></i>
                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                        </div>
                        <div x-show="state == 0" wire:ignore class="choose_file">{{ __('content.choose_file') }}</div>
                        <div style="display: none" x-show="state==1" wire:ignore
                            class="spinner-border spinner-border-sm text-info"></div>
                    </label>
                </div>
                @if ($all_company_documents && array_key_exists('jo_parent_concern_certificate', $all_company_documents))
                    @php
                        $path = $all_company_documents['jo_parent_concern_certificate'];
                        $path_extention = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extention) == 'pdf')
                            <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @else
                            <x-button type="button" class=' img-viewer-modal' href='#img-viewer-modal'
                                data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @endif
                        @can('delete-company_document')
                            <x-button type="button" class='confirmation_dialog d-flex align-items-center' outlined
                                color="dark" data-toggle='modal' data-url="{{ route('destroy-documents', $path) }}"
                                data-method="DELETE">
                                <i class="las la-times"></i>
                            </x-button>
                        @endcan
                    </div>
                @endif
                @if ($errors->has('jo_parent_concern_certificate'))
                    <span class="help-block">
                        <strong>{{ $errors->first('jo_parent_concern_certificate') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row {{ $errors->has('jo_parent_incorporation_certificate') ? ' has-error' : '' }}">
            <label for="company_documents[jo_parent_incorporation_certificate]"
                class="col-md-3 label-control">{{ __('content.jo_parent_incorporation_certificate') }}</label>
            <div class="input-group col-9">
                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                    <input type="file" id="jo_parent_incorporation_certificate"
                        name="jo_parent_incorporation_certificate"
                        wire:model.blur="jo_parent_incorporation_certificate" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[jo_parent_concern_certificate]">
                        <div style="display: none" x-show="state==2">
                            <i class="las la-check text-success"></i>
                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                        </div>
                        <div style="display: none" x-show="state==3">
                            <i class="las la-times"></i>
                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                        </div>
                        <div x-show="state == 0" wire:ignore class="choose_file">{{ __('content.choose_file') }}
                        </div>
                        <div style="display: none" x-show="state==1" wire:ignore
                            class="spinner-border spinner-border-sm text-info"></div>
                    </label>
                </div>
                @if ($all_company_documents && array_key_exists('jo_parent_incorporation_certificate', $all_company_documents))
                    @php
                        $path = $all_company_documents['jo_parent_incorporation_certificate'];
                        $path_extention = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extention) == 'pdf')
                            <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @else
                            <x-button type="button" class=' img-viewer-modal' href='#img-viewer-modal'
                                data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @endif
                        @can('delete-company_document')
                            <x-button type="button" class='confirmation_dialog d-flex align-items-center' outlined
                                color="dark" data-toggle='modal' data-url="{{ route('destroy-documents', $path) }}"
                                data-method="DELETE">
                                <i class="las la-times"></i>
                            </x-button>
                        @endcan
                    </div>
                @endif
                @if ($errors->has('jo_parent_incorporation_certificate'))
                    <span class="help-block">
                        <strong>{{ $errors->first('company_documents.jo_parent_incorporation_certificate') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row {{ $errors->has('jo_parent_profession_license') ? ' has-error' : '' }}">
            <label for="company_documents[jo_parent_profession_license]"
                class="col-md-3 label-control">{{ __('content.jo_parent_profession_license') }}</label>
            <div class="input-group col-9">
                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                    <input type="file" id="jo_parent_profession_license" name="jo_parent_profession_license"
                        wire:model.blur="jo_parent_profession_license" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[jo_parent_profession_license]">
                        <div style="display: none" x-show="state==2">
                            <i class="las la-check text-success"></i>
                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                        </div>
                        <div style="display: none" x-show="state==3">
                            <i class="las la-times"></i>
                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                        </div>
                        <div x-show="state == 0" wire:ignore class="choose_file">{{ __('content.choose_file') }}
                        </div>
                        <div style="display: none" x-show="state==1" wire:ignore
                            class="spinner-border spinner-border-sm text-info"></div>
                    </label>
                </div>
                @if ($all_company_documents && array_key_exists('jo_parent_profession_license', $all_company_documents))
                    @php
                        $path = $all_company_documents['jo_parent_profession_license'];
                        $path_extention = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extention) == 'pdf')
                            <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @else
                            <x-button type="button" class=' img-viewer-modal' href='#img-viewer-modal'
                                data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @endif
                        @can('delete-company_document')
                            <x-button type="button" class='confirmation_dialog d-flex align-items-center' outlined
                                color="dark" data-toggle='modal' data-url="{{ route('destroy-documents', $path) }}"
                                data-method="DELETE">
                                <i class="las la-times"></i>
                            </x-button>
                        @endcan
                    </div>
                @endif
                @if ($errors->has('jo_parent_profession_license'))
                    <span class="help-block">
                        <strong>{{ $errors->first('jo_parent_profession_license') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row {{ $errors->has('jo_parent_authorized_dealers') ? ' has-error' : '' }}">
            <label for="company_documents[jo_parent_authorized_dealers]"
                class="col-md-3 label-control">{{ __('content.jo_parent_authorized_dealers') }}</label>
            <div class="input-group col-9">
                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                    <input type="file" id="jo_parent_authorized_dealers" name="jo_parent_authorized_dealers"
                        wire:model.blur="jo_parent_authorized_dealers" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[jo_parent_authorized_dealers]">
                        <div style="display: none" x-show="state==2">
                            <i class="las la-check text-success"></i>
                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                        </div>
                        <div style="display: none" x-show="state==3">
                            <i class="las la-times"></i>
                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                        </div>
                        <div x-show="state == 0" wire:ignore class="choose_file">{{ __('content.choose_file') }}
                        </div>
                        <div style="display: none" x-show="state==1" wire:ignore
                            class="spinner-border spinner-border-sm text-info"></div>
                    </label>
                </div>
                @if ($all_company_documents && array_key_exists('jo_parent_authorized_dealers', $all_company_documents))
                    @php
                        $path = $all_company_documents['jo_parent_authorized_dealers'];
                        $path_extention = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extention) == 'pdf')
                            <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @else
                            <x-button type="button" class=' img-viewer-modal' href='#img-viewer-modal'
                                data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @endif
                        @can('delete-company_document')
                            <x-button type="button" class='confirmation_dialog d-flex align-items-center' outlined
                                color="dark" data-toggle='modal' data-url="{{ route('destroy-documents', $path) }}"
                                data-method="DELETE">
                                <i class="las la-times"></i>
                            </x-button>
                        @endcan
                    </div>
                @endif
                @if ($errors->has('jo_parent_authorized_dealers'))
                    <span class="help-block">
                        <strong>{{ $errors->first('jo_parent_authorized_dealers') }}</strong>
                    </span>
                @endif
            </div>
        </div>
    @elseif($not_jo_parent_docs)
        <div class="form-group row {{ $errors->has('not_jo_parent_register_certificate') ? ' has-error' : '' }}">
            <label for="company_documents[not_jo_parent_register_certificate]"
                class="col-md-3 label-control">{{ __('content.not_jo_parent_register_certificate') }}</label>
            <div class="input-group col-9">
                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                    <input type="file" id="not_jo_parent_register_certificate"
                        name="not_jo_parent_register_certificate" wire:model.blur="not_jo_parent_register_certificate"
                        class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[not_jo_parent_register_certificate]">
                        <div style="display: none" x-show="state==2">
                            <i class="las la-check text-success"></i>
                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                        </div>
                        <div style="display: none" x-show="state==3">
                            <i class="las la-times"></i>
                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                        </div>
                        <div x-show="state == 0" wire:ignore class="choose_file">{{ __('content.choose_file') }}
                        </div>
                        <div style="display: none" x-show="state==1" wire:ignore
                            class="spinner-border spinner-border-sm text-info"></div>
                    </label>
                </div>
                @if ($all_company_documents && array_key_exists('not_jo_parent_register_certificate', $all_company_documents))
                    @php
                        $path = $all_company_documents['not_jo_parent_register_certificate'];
                        $path_extention = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extention) == 'pdf')
                            <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @else
                            <x-button type="button" class=' img-viewer-modal' href='#img-viewer-modal'
                                data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @endif
                        @can('delete-company_document')
                            <x-button type="button" class='confirmation_dialog d-flex align-items-center' outlined
                                color="dark" data-toggle='modal' data-url="{{ route('destroy-documents', $path) }}"
                                data-method="DELETE">
                                <i class="las la-times"></i>
                            </x-button>
                        @endcan
                    </div>
                @endif
                @if ($errors->has('not_jo_parent_register_certificate'))
                    <span class="help-block">
                        <strong>{{ $errors->first('not_jo_parent_register_certificate') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row {{ $errors->has('not_jo_parent_concern_certificate') ? ' has-error' : '' }}">
            <label for="company_documents[not_jo_parent_concern_certificate]"
                class="col-md-3 label-control">{{ __('content.not_jo_parent_concern_certificate') }}</label>
            <div class="input-group col-9">
                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                    <input type="file" id="not_jo_parent_concern_certificate"
                        name="not_jo_parent_concern_certificate" wire:model.blur="not_jo_parent_concern_certificate"
                        class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[not_jo_parent_concern_certificate]">
                        <div style="display: none" x-show="state==2">
                            <i class="las la-check text-success"></i>
                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                        </div>
                        <div style="display: none" x-show="state==3">
                            <i class="las la-times"></i>
                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                        </div>
                        <div x-show="state == 0" wire:ignore class="choose_file">{{ __('content.choose_file') }}
                        </div>
                        <div style="display: none" x-show="state==1" wire:ignore
                            class="spinner-border spinner-border-sm text-info"></div>
                    </label>
                </div>
                @if ($all_company_documents && array_key_exists('not_jo_parent_concern_certificate', $all_company_documents))
                    @php
                        $path = $all_company_documents['not_jo_parent_concern_certificate'];
                        $path_extention = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extention) == 'pdf')
                            <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @else
                            <x-button type="button" class=' img-viewer-modal' href='#img-viewer-modal'
                                data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @endif
                        @can('delete-company_document')
                            <x-button type="button" class='confirmation_dialog d-flex align-items-center' outlined
                                color="dark" data-toggle='modal' data-url="{{ route('destroy-documents', $path) }}"
                                data-method="DELETE">
                                <i class="las la-times"></i>
                            </x-button>
                        @endcan
                    </div>
                @endif
                @if ($errors->has('not_jo_parent_concern_certificate'))
                    <span class="help-block">
                        <strong>{{ $errors->first('not_jo_parent_concern_certificate') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row {{ $errors->has('good_standing_certificate') ? ' has-error' : '' }}">
            <label for="company_documents[good_standing_certificate]"
                class="col-md-3 label-control">{{ __('content.good_standing_certificate') }}</label>
            <div class="input-group col-9">
                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                    <input type="file" id="good_standing_certificate" name="good_standing_certificate"
                        wire:model.blur="good_standing_certificate" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[good_standing_certificate]">
                        <div style="display: none" x-show="state==2">
                            <i class="las la-check text-success"></i>
                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                        </div>
                        <div style="display: none" x-show="state==3">
                            <i class="las la-times"></i>
                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                        </div>
                        <div x-show="state == 0" wire:ignore class="choose_file">{{ __('content.choose_file') }}
                        </div>
                        <div style="display: none" x-show="state==1" wire:ignore
                            class="spinner-border spinner-border-sm text-info"></div>
                    </label>
                </div>
                @if ($all_company_documents && array_key_exists('good_standing_certificate', $all_company_documents))
                    @php
                        $path = $all_company_documents['good_standing_certificate'];
                        $path_extention = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extention) == 'pdf')
                            <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @else
                            <x-button type="button" class=' img-viewer-modal' href='#img-viewer-modal'
                                data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @endif
                        @can('delete-company_document')
                            <x-button type="button" class='confirmation_dialog d-flex align-items-center' outlined
                                color="dark" data-toggle='modal' data-url="{{ route('destroy-documents', $path) }}"
                                data-method="DELETE">
                                <i class="las la-times"></i>
                            </x-button>
                        @endcan
                    </div>
                @endif
                @if ($errors->has('good_standing_certificate'))
                    <span class="help-block">
                        <strong>{{ $errors->first('good_standing_certificate') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row {{ $errors->has('not_jo_parent_incorporation_certificate') ? ' has-error' : '' }}">
            <label for="company_documents[not_jo_parent_incorporation_certificate]"
                class="col-md-3 label-control">{{ __('content.not_jo_parent_incorporation_certificate') }}</label>
            <div class="input-group col-9">
                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                    <input type="file" id="not_jo_parent_incorporation_certificate"
                        name="not_jo_parent_incorporation_certificate"
                        wire:model.blur="not_jo_parent_incorporation_certificate" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[not_jo_parent_incorporation_certificate]">
                        <div style="display: none" x-show="state==2">
                            <i class="las la-check text-success"></i>
                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                        </div>
                        <div style="display: none" x-show="state==3">
                            <i class="las la-times"></i>
                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                        </div>
                        <div x-show="state == 0" wire:ignore class="choose_file">{{ __('content.choose_file') }}
                        </div>
                        <div style="display: none" x-show="state==1" wire:ignore
                            class="spinner-border spinner-border-sm text-info"></div>
                    </label>
                </div>
                @if ($all_company_documents && array_key_exists('not_jo_parent_incorporation_certificate', $all_company_documents))
                    @php
                        $path = $all_company_documents['not_jo_parent_incorporation_certificate'];
                        $path_extention = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extention) == 'pdf')
                            <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @else
                            <x-button type="button" class=' img-viewer-modal' href='#img-viewer-modal'
                                data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @endif
                        @can('delete-company_document')
                            <x-button type="button" class='confirmation_dialog d-flex align-items-center' outlined
                                color="dark" data-toggle='modal' data-url="{{ route('destroy-documents', $path) }}"
                                data-method="DELETE">
                                <i class="las la-times"></i>
                            </x-button>
                        @endcan
                    </div>
                @endif
                @if ($errors->has('not_jo_parent_incorporation_certificate'))
                    <span class="help-block">
                        <strong>{{ $errors->first('not_jo_parent_incorporation_certificate') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row {{ $errors->has('authorized_signatories') ? ' has-error' : '' }}">
            <label for="company_documents[authorized_signatories]"
                class="col-md-3 label-control">{{ __('content.authorized_signatories') }}</label>
            <div class="input-group col-9">
                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                    <input type="file" id="authorized_signatories" name="authorized_signatories"
                        wire:model.blur="authorized_signatories" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[authorized_signatories]">
                        <div style="display: none" x-show="state==2">
                            <i class="las la-check text-success"></i>
                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                        </div>
                        <div style="display: none" x-show="state==3">
                            <i class="las la-times"></i>
                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                        </div>
                        <div x-show="state == 0" wire:ignore class="choose_file">{{ __('content.choose_file') }}
                        </div>
                        <div style="display: none" x-show="state==1" wire:ignore
                            class="spinner-border spinner-border-sm text-info"></div>
                    </label>
                </div>
                @if ($all_company_documents && array_key_exists('authorized_signatories', $all_company_documents))
                    @php
                        $path = $all_company_documents['authorized_signatories'];
                        $path_extention = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extention) == 'pdf')
                            <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @else
                            <x-button type="button" class=' img-viewer-modal' href='#img-viewer-modal'
                                data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @endif
                        @can('delete-company_document')
                            <x-button type="button" class='confirmation_dialog d-flex align-items-center' outlined
                                color="dark" data-toggle='modal' data-url="{{ route('destroy-documents', $path) }}"
                                data-method="DELETE">
                                <i class="las la-times"></i>
                            </x-button>
                        @endcan
                    </div>
                @endif
                @if ($errors->has('authorized_signatories'))
                    <span class="help-block">
                        <strong>{{ $errors->first('authorized_signatories') }}</strong>
                    </span>
                @endif
            </div>
        </div>
    @elseif($subsidiary_docs)
        <div class="form-group row {{ $errors->has('subsidiary_register_certificate') ? ' has-error' : '' }}">
            <label for="company_documents[subsidiary_register_certificate]"
                class="col-md-3 label-control">{{ __('content.subsidiary_register_certificate') }}</label>
            <div class="input-group col-9">
                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                    <input type="file" id="subsidiary_register_certificate" name="subsidiary_register_certificate"
                        wire:model.blur="subsidiary_register_certificate" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[subsidiary_register_certificate]">
                        <div style="display: none" x-show="state==2">
                            <i class="las la-check text-success"></i>
                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                        </div>
                        <div style="display: none" x-show="state==3">
                            <i class="las la-times"></i>
                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                        </div>
                        <div x-show="state == 0" wire:ignore class="choose_file">{{ __('content.choose_file') }}
                        </div>
                        <div style="display: none" x-show="state==1" wire:ignore
                            class="spinner-border spinner-border-sm text-info"></div>
                    </label>
                </div>
                @if ($all_company_documents && array_key_exists('subsidiary_register_certificate', $all_company_documents))
                    @php
                        $path = $all_company_documents['subsidiary_register_certificate'];
                        $path_extention = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extention) == 'pdf')
                            <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @else
                            <x-button type="button" class=' img-viewer-modal' href='#img-viewer-modal'
                                data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @endif
                        @can('delete-company_document')
                            <x-button type="button" class='confirmation_dialog d-flex align-items-center' outlined
                                color="dark" data-toggle='modal' data-url="{{ route('destroy-documents', $path) }}"
                                data-method="DELETE">
                                <i class="las la-times"></i>
                            </x-button>
                        @endcan
                    </div>
                @endif
                @if ($errors->has('subsidiary_register_certificate'))
                    <span class="help-block">
                        <strong>{{ $errors->first('subsidiary_register_certificate') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row {{ $errors->has('parent_register_certificate') ? ' has-error' : '' }}">
            <label for="company_documents[parent_register_certificate]"
                class="col-md-3 label-control">{{ __('content.parent_register_certificate') }}</label>
            <div class="input-group col-9">
                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                    <input type="file" id="parent_register_certificate" name="parent_register_certificate"
                        wire:model.blur="parent_register_certificate" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[parent_register_certificate]">
                        <div style="display: none" x-show="state==2">
                            <i class="las la-check text-success"></i>
                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                        </div>
                        <div style="display: none" x-show="state==3">
                            <i class="las la-times"></i>
                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                        </div>
                        <div x-show="state == 0" wire:ignore class="choose_file">{{ __('content.choose_file') }}
                        </div>
                        <div style="display: none" x-show="state==1" wire:ignore
                            class="spinner-border spinner-border-sm text-info"></div>
                    </label>
                </div>
                @if ($all_company_documents && array_key_exists('parent_register_certificate', $all_company_documents))
                    @php
                        $path = $all_company_documents['parent_register_certificate'];
                        $path_extention = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extention) == 'pdf')
                            <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @else
                            <x-button type="button" class=' img-viewer-modal' href='#img-viewer-modal'
                                data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @endif
                        @can('delete-company_document')
                            <x-button type="button" class='confirmation_dialog d-flex align-items-center' outlined
                                color="dark" data-toggle='modal' data-url="{{ route('destroy-documents', $path) }}"
                                data-method="DELETE">
                                <i class="las la-times"></i>
                            </x-button>
                        @endcan
                    </div>
                @endif
                @if ($errors->has('parent_register_certificate'))
                    <span class="help-block">
                        <strong>{{ $errors->first('parent_register_certificate') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row {{ $errors->has('subsidiary_profession_license') ? ' has-error' : '' }}">
            <label for="company_documents[subsidiary_profession_license]"
                class="col-md-3 label-control">{{ __('content.subsidiary_profession_license') }}</label>
            <div class="input-group col-9">
                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                    <input type="file" id="subsidiary_profession_license" name="subsidiary_profession_license"
                        wire:model.blur="subsidiary_profession_license" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[subsidiary_profession_license]">
                        <div style="display: none" x-show="state==2">
                            <i class="las la-check text-success"></i>
                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                        </div>
                        <div style="display: none" x-show="state==3">
                            <i class="las la-times"></i>
                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                        </div>
                        <div x-show="state == 0" wire:ignore class="choose_file">{{ __('content.choose_file') }}
                        </div>
                        <div style="display: none" x-show="state==1" wire:ignore
                            class="spinner-border spinner-border-sm text-info"></div>
                    </label>
                </div>
                @if ($all_company_documents && array_key_exists('subsidiary_profession_license', $all_company_documents))
                    @php
                        $path = $all_company_documents['subsidiary_profession_license'];
                        $path_extention = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extention) == 'pdf')
                            <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @else
                            <x-button type="button" class=' img-viewer-modal' href='#img-viewer-modal'
                                data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @endif
                        @can('delete-company_document')
                            <x-button type="button" class='confirmation_dialog d-flex align-items-center' outlined
                                color="dark" data-toggle='modal' data-url="{{ route('destroy-documents', $path) }}"
                                data-method="DELETE">
                                <i class="las la-times"></i>
                            </x-button>
                        @endcan
                    </div>
                @endif
                @if ($errors->has('subsidiary_profession_license'))
                    <span class="help-block">
                        <strong>{{ $errors->first('subsidiary_profession_license') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row {{ $errors->has('subsidiary_authorized_dealers') ? ' has-error' : '' }}">
            <label for="company_documents[subsidiary_authorized_dealers]"
                class="col-md-3 label-control">{{ __('content.subsidiary_authorized_dealers') }}</label>
            <div class="input-group col-9">
                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                    <input type="file" id="subsidiary_authorized_dealers" name="subsidiary_authorized_dealers"
                        wire:model.blur="subsidiary_authorized_dealers" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[subsidiary_authorized_dealers]">
                        <div style="display: none" x-show="state==2">
                            <i class="las la-check text-success"></i>
                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                        </div>
                        <div style="display: none" x-show="state==3">
                            <i class="las la-times"></i>
                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                        </div>
                        <div x-show="state == 0" wire:ignore class="choose_file">{{ __('content.choose_file') }}
                        </div>
                        <div style="display: none" x-show="state==1" wire:ignore
                            class="spinner-border spinner-border-sm text-info"></div>
                    </label>
                </div>
                @if ($all_company_documents && array_key_exists('subsidiary_authorized_dealers', $all_company_documents))
                    @php
                        $path = $all_company_documents['subsidiary_authorized_dealers'];
                        $path_extention = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extention) == 'pdf')
                            <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @else
                            <x-button type="button" class=' img-viewer-modal' href='#img-viewer-modal'
                                data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @endif
                        @can('delete-company_document')
                            <x-button type="button" class='confirmation_dialog d-flex align-items-center' outlined
                                color="dark" data-toggle='modal' data-url="{{ route('destroy-documents', $path) }}"
                                data-method="DELETE">
                                <i class="las la-times"></i>
                            </x-button>
                        @endcan
                    </div>
                @endif
                @if ($errors->has('subsidiary_authorized_dealers'))
                    <span class="help-block">
                        <strong>{{ $errors->first('subsidiary_authorized_dealers') }}</strong>
                    </span>
                @endif
            </div>
        </div>

    @endif
