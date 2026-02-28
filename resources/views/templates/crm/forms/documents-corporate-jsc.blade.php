    <div class="form-group row">
        <div class="offset-md-3 col-md-9">
            <label class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.company_documents') }}</label>
        </div>
    </div>

    @if ($jo_parent_docs)
        <div class="form-group row {{ $errors->has('jo_parent_register_certificate') ? ' has-error' : '' }}">
            <label for="company_documents[jo_parent_register_certificate]"
                class="col-md-3 label-control">{{ __('content.jo_parent_register_certificate') }}</label>
            <div class="input-group col-9">
                <div class="custom-file">
                    <input type="file" id="jo_parent_register_certificate" name="jo_parent_register_certificate"
                        wire:model="jo_parent_register_certificate" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[jo_parent_register_certificate]">
                            <div wire:loading.remove wire:target="jo_parent_register_certificate" class="choose_file">
                                {{ $jo_parent_register_certificate ? $jo_parent_register_certificate->getClientOriginalName() : __('content.choose_file') }}
                            </div>
                            <div wire:loading wire:target="jo_parent_register_certificate" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
                    </label>
                </div>
                @if ($all_company_documents && array_key_exists('jo_parent_register_certificate', $all_company_documents))
                    @php
                        $path = $all_company_documents['jo_parent_register_certificate'];
                        $path_extension = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extension) == 'pdf')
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
                <div class="custom-file">
                    <input type="file" id="jo_parent_concern_certificate" name="jo_parent_concern_certificate"
                        wire:model="jo_parent_concern_certificate" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[concern_certificate]">
                            <div wire:loading.remove wire:target="jo_parent_concern_certificate" class="choose_file">
                                {{ $jo_parent_concern_certificate ? $jo_parent_concern_certificate->getClientOriginalName() : __('content.choose_file') }}
                            </div>
                            <div wire:loading wire:target="jo_parent_concern_certificate" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
</label>
                </div>
                @if ($all_company_documents && array_key_exists('jo_parent_concern_certificate', $all_company_documents))
                    @php
                        $path = $all_company_documents['jo_parent_concern_certificate'];
                        $path_extension = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extension) == 'pdf')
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
                <div class="custom-file">
                    <input type="file" id="jo_parent_incorporation_certificate"
                        name="jo_parent_incorporation_certificate"
                        wire:model="jo_parent_incorporation_certificate" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[jo_parent_concern_certificate]">
                            <div wire:loading.remove wire:target="jo_parent_incorporation_certificate" class="choose_file">
                                {{ $jo_parent_incorporation_certificate ? $jo_parent_incorporation_certificate->getClientOriginalName() : __('content.choose_file') }}
                            </div>
                            <div wire:loading wire:target="jo_parent_incorporation_certificate" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
</label>
                </div>
                @if ($all_company_documents && array_key_exists('jo_parent_incorporation_certificate', $all_company_documents))
                    @php
                        $path = $all_company_documents['jo_parent_incorporation_certificate'];
                        $path_extension = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extension) == 'pdf')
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
                <div class="custom-file">
                    <input type="file" id="jo_parent_profession_license" name="jo_parent_profession_license"
                        wire:model="jo_parent_profession_license" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[jo_parent_profession_license]">
                            <div wire:loading.remove wire:target="jo_parent_profession_license" class="choose_file">
                                {{ $jo_parent_profession_license ? $jo_parent_profession_license->getClientOriginalName() : __('content.choose_file') }}
                            </div>
                            <div wire:loading wire:target="jo_parent_profession_license" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
</label>
                </div>
                @if ($all_company_documents && array_key_exists('jo_parent_profession_license', $all_company_documents))
                    @php
                        $path = $all_company_documents['jo_parent_profession_license'];
                        $path_extension = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extension) == 'pdf')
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
                <div class="custom-file">
                    <input type="file" id="jo_parent_authorized_dealers" name="jo_parent_authorized_dealers"
                        wire:model="jo_parent_authorized_dealers" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[jo_parent_authorized_dealers]">
                            <div wire:loading.remove wire:target="jo_parent_authorized_dealers" class="choose_file">
                                {{ $jo_parent_authorized_dealers ? $jo_parent_authorized_dealers->getClientOriginalName() : __('content.choose_file') }}
                            </div>
                            <div wire:loading wire:target="jo_parent_authorized_dealers" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
</label>
                </div>
                @if ($all_company_documents && array_key_exists('jo_parent_authorized_dealers', $all_company_documents))
                    @php
                        $path = $all_company_documents['jo_parent_authorized_dealers'];
                        $path_extension = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extension) == 'pdf')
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
                <div class="custom-file">
                    <input type="file" id="not_jo_parent_register_certificate"
                        name="not_jo_parent_register_certificate" wire:model="not_jo_parent_register_certificate"
                        class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[not_jo_parent_register_certificate]">
                            <div wire:loading.remove wire:target="not_jo_parent_register_certificate" class="choose_file">
                                {{ $not_jo_parent_register_certificate ? $not_jo_parent_register_certificate->getClientOriginalName() : __('content.choose_file') }}
                            </div>
                            <div wire:loading wire:target="not_jo_parent_register_certificate" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
</label>
                </div>
                @if ($all_company_documents && array_key_exists('not_jo_parent_register_certificate', $all_company_documents))
                    @php
                        $path = $all_company_documents['not_jo_parent_register_certificate'];
                        $path_extension = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extension) == 'pdf')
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
                <div class="custom-file">
                    <input type="file" id="not_jo_parent_concern_certificate"
                        name="not_jo_parent_concern_certificate" wire:model="not_jo_parent_concern_certificate"
                        class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[not_jo_parent_concern_certificate]">
                            <div wire:loading.remove wire:target="not_jo_parent_concern_certificate" class="choose_file">
                                {{ $not_jo_parent_concern_certificate ? $not_jo_parent_concern_certificate->getClientOriginalName() : __('content.choose_file') }}
                            </div>
                            <div wire:loading wire:target="not_jo_parent_concern_certificate" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
</label>
                </div>
                @if ($all_company_documents && array_key_exists('not_jo_parent_concern_certificate', $all_company_documents))
                    @php
                        $path = $all_company_documents['not_jo_parent_concern_certificate'];
                        $path_extension = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extension) == 'pdf')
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
                <div class="custom-file">
                    <input type="file" id="good_standing_certificate" name="good_standing_certificate"
                        wire:model="good_standing_certificate" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[good_standing_certificate]">
                            <div wire:loading.remove wire:target="good_standing_certificate" class="choose_file">
                                {{ $good_standing_certificate ? $good_standing_certificate->getClientOriginalName() : __('content.choose_file') }}
                            </div>
                            <div wire:loading wire:target="good_standing_certificate" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
</label>
                </div>
                @if ($all_company_documents && array_key_exists('good_standing_certificate', $all_company_documents))
                    @php
                        $path = $all_company_documents['good_standing_certificate'];
                        $path_extension = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extension) == 'pdf')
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
                <div class="custom-file">
                    <input type="file" id="not_jo_parent_incorporation_certificate"
                        name="not_jo_parent_incorporation_certificate"
                        wire:model="not_jo_parent_incorporation_certificate" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[not_jo_parent_incorporation_certificate]">
                            <div wire:loading.remove wire:target="not_jo_parent_incorporation_certificate" class="choose_file">
                                {{ $not_jo_parent_incorporation_certificate ? $not_jo_parent_incorporation_certificate->getClientOriginalName() : __('content.choose_file') }}
                            </div>
                            <div wire:loading wire:target="not_jo_parent_incorporation_certificate" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
</label>
                </div>
                @if ($all_company_documents && array_key_exists('not_jo_parent_incorporation_certificate', $all_company_documents))
                    @php
                        $path = $all_company_documents['not_jo_parent_incorporation_certificate'];
                        $path_extension = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extension) == 'pdf')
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
                <div class="custom-file">
                    <input type="file" id="authorized_signatories" name="authorized_signatories"
                        wire:model="authorized_signatories" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[authorized_signatories]">
                            <div wire:loading.remove wire:target="authorized_signatories" class="choose_file">
                                {{ $authorized_signatories ? $authorized_signatories->getClientOriginalName() : __('content.choose_file') }}
                            </div>
                            <div wire:loading wire:target="authorized_signatories" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
</label>
                </div>
                @if ($all_company_documents && array_key_exists('authorized_signatories', $all_company_documents))
                    @php
                        $path = $all_company_documents['authorized_signatories'];
                        $path_extension = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extension) == 'pdf')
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
                <div class="custom-file">
                    <input type="file" id="subsidiary_register_certificate" name="subsidiary_register_certificate"
                        wire:model="subsidiary_register_certificate" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[subsidiary_register_certificate]">
                            <div wire:loading.remove wire:target="subsidiary_register_certificate" class="choose_file">
                                {{ $subsidiary_register_certificate ? $subsidiary_register_certificate->getClientOriginalName() : __('content.choose_file') }}
                            </div>
                            <div wire:loading wire:target="subsidiary_register_certificate" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
</label>
                </div>
                @if ($all_company_documents && array_key_exists('subsidiary_register_certificate', $all_company_documents))
                    @php
                        $path = $all_company_documents['subsidiary_register_certificate'];
                        $path_extension = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extension) == 'pdf')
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
                <div class="custom-file">
                    <input type="file" id="parent_register_certificate" name="parent_register_certificate"
                        wire:model="parent_register_certificate" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[parent_register_certificate]">
                            <div wire:loading.remove wire:target="parent_register_certificate" class="choose_file">
                                {{ $parent_register_certificate ? $parent_register_certificate->getClientOriginalName() : __('content.choose_file') }}
                            </div>
                            <div wire:loading wire:target="parent_register_certificate" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
</label>
                </div>
                @if ($all_company_documents && array_key_exists('parent_register_certificate', $all_company_documents))
                    @php
                        $path = $all_company_documents['parent_register_certificate'];
                        $path_extension = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extension) == 'pdf')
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
                <div class="custom-file">
                    <input type="file" id="subsidiary_profession_license" name="subsidiary_profession_license"
                        wire:model="subsidiary_profession_license" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[subsidiary_profession_license]">
                            <div wire:loading.remove wire:target="subsidiary_profession_license" class="choose_file">
                                {{ $subsidiary_profession_license ? $subsidiary_profession_license->getClientOriginalName() : __('content.choose_file') }}
                            </div>
                            <div wire:loading wire:target="subsidiary_profession_license" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
</label>
                </div>
                @if ($all_company_documents && array_key_exists('subsidiary_profession_license', $all_company_documents))
                    @php
                        $path = $all_company_documents['subsidiary_profession_license'];
                        $path_extension = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extension) == 'pdf')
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
                <div class="custom-file">
                    <input type="file" id="subsidiary_authorized_dealers" name="subsidiary_authorized_dealers"
                        wire:model="subsidiary_authorized_dealers" class="custom-file-input animated">
                    <label class="custom-file-label" for="company_documents[subsidiary_authorized_dealers]">
                            <div wire:loading.remove wire:target="subsidiary_authorized_dealers" class="choose_file">
                                {{ $subsidiary_authorized_dealers ? $subsidiary_authorized_dealers->getClientOriginalName() : __('content.choose_file') }}
                            </div>
                            <div wire:loading wire:target="subsidiary_authorized_dealers" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
</label>
                </div>
                @if ($all_company_documents && array_key_exists('subsidiary_authorized_dealers', $all_company_documents))
                    @php
                        $path = $all_company_documents['subsidiary_authorized_dealers'];
                        $path_extension = substr($path, -3);
                        $path_src = asset('/storage/company-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if (strtolower($path_extension) == 'pdf')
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
