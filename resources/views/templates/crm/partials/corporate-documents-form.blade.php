<div class="form-group row">
    @if (isset($multiSteps) && $multiSteps)
        <div class="col-3 label-control">
            <img class="img-fluid white-filter icon3"
                src="{{ asset_local('templates/crm/default/imgs/corporate_documents.png') }}"
                alt="{{ __('content.company_documents') }}">
        </div>
    @endif
    <div class="col-9 @if (isset($multiSteps) && !$multiSteps) offset-md-3 @endif align-self-center">
        <label class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.company_documents') }}</label>
    </div>
</div>

<div class="form-group row {{ $errors->has('certificate_of_incorporation') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control">
        {{ __('content.certificate_of_incorporation') }}
        <i class="la la-question-circle text-info small" data-title="tooltip" data-placement="top"
            data-original-title="{{ __('content.certificate_of_incorporation_doc_note') }}"></i>
    </label>
    <div class="col-md-9">
        <div class="input-group">
            <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                <input type="file" id="certificate_of_incorporation" name="certificate_of_incorporation"
                    wire:model.blur="certificate_of_incorporation" class="custom-file-input animated">
                @if ($user->can('approved-account') && auth()->user()?->can('access-user-account'))
                    <label class="custom-file-label"
                        for="certificate_of_incorporation">{{ __('content.choose_file') }}</label>
                @else
                    <label class="custom-file-label" for="certificate_of_incorporation">
                        <div style="display: none" x-show="state==2">
                            <i class="las la-check text-success"></i>
                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                        </div>
                        <div style="display: none" x-show="state==3">
                            <i class="las la-times text-danger"></i>
                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                        </div>
                        <div x-show="state == 0" wire:ignore class="choose_file">{{ __('content.choose_file') }}</div>
                        <div style="display: none" x-show="state==1" wire:ignore
                            class="spinner-border spinner-border-sm text-info"></div>
                    </label>
                @endif
            </div>
            @if ($user_documents && array_key_exists('certificate_of_incorporation', $user_documents))
                @php
                    $path = $user_documents['certificate_of_incorporation'];
                    $path_extension = substr($path, -3);
                    $path_src = asset('/storage/user-documents/' . $path);
                @endphp
                <div class="input-group-append">
                    @if ($path_extension == 'pdf' || $path_extension == 'PDF')
                        <x-button type="button" class='pdf-viewer-modal '
                            href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                            <i class="las la-cloud-download-alt"></i>
                        </x-button>
                    @else
                        <x-button type="button" class='img-viewer-modal '
                            href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                            <i class="las la-cloud-download-alt"></i>
                        </x-button>
                    @endif
                    @can('delete-user_document')
                        <x-button type="button" class='confirmation_dialog d-flex align-items-center' outlined
                            color="dark" data-toggle='modal' data-url="{{ route('user-documents.destroy', $path) }}"
                            data-method="DELETE">
                            <i class="las la-times"></i>
                        </x-button>
                    @endcan
                </div>
            @endif
        </div>
        @if ($errors->has('certificate_of_incorporation'))
            <span class="help-block">
                <strong>{{ $errors->first('certificate_of_incorporation') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('company_operational_document') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control">
        {{ __('content.company_operational_document') }}
        <i class="la la-question-circle text-info small" data-title="tooltip" data-placement="top"
            data-original-title="{{ __('content.company_operational_document_doc_note') }}"></i>
    </label>
    <div class="col-md-9">
        <div class="input-group">
            <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                <input type="file" id="company_operational_document" name="company_operational_document"
                    wire:model.blur="company_operational_document" class="custom-file-input animated">
                @if ($user->can('approved-account') && auth()->user()?->can('access-user-account'))
                    <label class="custom-file-label"
                        for="company_operational_document">{{ __('content.choose_file') }}</label>
                @else
                    <label class="custom-file-label" for="company_operational_document">
                        <div style="display: none" x-show="state==2">
                            <i class="las la-check text-success"></i>
                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                        </div>
                        <div style="display: none" x-show="state==3">
                            <i class="las la-times text-danger"></i>
                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                        </div>
                        <div x-show="state == 0" wire:ignore class="choose_file">{{ __('content.choose_file') }}</div>
                        <div style="display: none" x-show="state==1" wire:ignore
                            class="spinner-border spinner-border-sm text-info"></div>
                    </label>
                @endif
            </div>
            @if ($user_documents && array_key_exists('company_operational_document', $user_documents))
                @php
                    $path = $user_documents['company_operational_document'];
                    $path_extension = substr($path, -3);
                    $path_src = asset('/storage/user-documents/' . $path);
                @endphp
                <div class="input-group-append">
                    @if ($path_extension == 'pdf' || $path_extension == 'PDF')
                        <x-button type="button" class='pdf-viewer-modal '
                            href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                            <i class="las la-cloud-download-alt"></i>
                        </x-button>
                    @else
                        <x-button type="button" class='img-viewer-modal '
                            href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                            <i class="las la-cloud-download-alt"></i>
                        </x-button>
                    @endif
                    @can('delete-user_document')
                        <x-button type="button" class='confirmation_dialog d-flex align-items-center' outlined
                            color="dark" data-toggle='modal' data-url="{{ route('user-documents.destroy', $path) }}"
                            data-method="DELETE">
                            <i class="las la-times"></i>
                        </x-button>
                    @endcan
                </div>
            @endif
        </div>
        @if ($errors->has('company_operational_document'))
            <span class="help-block">
                <strong>{{ $errors->first('company_operational_document') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('company_proof_address') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control">
        {{ __('content.company_proof_address') }}
        <i class="la la-question-circle text-info small" data-title="tooltip" data-placement="top"
            data-original-title="{{ __('content.company_proof_address_doc_note') }}"></i>
    </label>
    <div class="col-md-9">
        <div class="input-group">
            <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                <input type="file" id="company_proof_address" name="company_proof_address"
                    wire:model.blur="company_proof_address" class="custom-file-input animated">
                @if ($user->can('approved-account') && auth()->user()?->can('access-user-account'))
                    <label class="custom-file-label"
                        for="company_proof_address">{{ __('content.choose_file') }}</label>
                @else
                    <label class="custom-file-label" for="company_proof_address">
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
                @endif
            </div>
            @if ($user_documents && array_key_exists('company_proof_address', $user_documents))
                @php
                    $path = $user_documents['company_proof_address'];
                    $path_extension = substr($path, -3);
                    $path_src = asset('/storage/user-documents/' . $path);
                @endphp
                <div class="input-group-append">
                    @if ($path_extension == 'pdf' || $path_extension == 'PDF')
                        <x-button type="button" class='pdf-viewer-modal '
                            href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                            <i class="las la-cloud-download-alt"></i>
                        </x-button>
                    @else
                        <x-button type="button" class='img-viewer-modal '
                            href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                            <i class="las la-cloud-download-alt"></i>
                        </x-button>
                    @endif
                    @can('delete-user_document')
                        <x-button type="button" class='confirmation_dialog d-flex align-items-center' outlined
                            color="dark" data-toggle='modal' data-url="{{ route('user-documents.destroy', $path) }}"
                            data-method="DELETE">
                            <i class="las la-times"></i>
                        </x-button>
                    @endcan
                </div>
            @endif
        </div>
        @if ($errors->has('company_proof_address'))
            <span class="help-block">
                <strong>{{ $errors->first('company_proof_address') }}</strong>
            </span>
        @endif
    </div>
</div>

@if (count($company_holders_owners) > 1)
    <div class="form-group row {{ $errors->has('company_authorization') ? ' has-error' : '' }}">
        <label class="col-md-3 label-control">
            {{ __('content.company_authorization') }}
            <i class="la la-question-circle text-info small" data-title="tooltip" data-placement="top"
                data-original-title="{{ __('content.company_authorization_doc_note') }}"></i>
        </label>
        <div class="col-md-9">
            <div class="input-group">
                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                    <input type="file" id="company_authorization" name="company_authorization"
                        wire:model.blur="company_authorization" class="custom-file-input animated">
                    @if ($user->can('approved-account') && auth()->user()?->can('access-user-account'))
                        <label class="custom-file-label"
                            for="company_authorization">{{ __('content.choose_file') }}</label>
                    @else
                        <label class="custom-file-label" for="company_authorization">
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
                    @endif
                </div>
                @if ($user_documents && array_key_exists('company_authorization', $user_documents))
                    @php
                        $path = $user_documents['company_authorization'];
                        $path_extension = substr($path, -3);
                        $path_src = asset('/storage/user-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if ($path_extension == 'pdf' || $path_extension == 'PDF')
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
                            <x-button type="button" class='confirmation_dialog d-flex align-items-center' outlined
                                color="dark" data-toggle='modal'
                                data-url="{{ route('user-documents.destroy', $path) }}" data-method="DELETE">
                                <i class="las la-times"></i>
                            </x-button>
                        @endcan
                    </div>
                @endif
            </div>
            @if ($errors->has('company_authorization'))
                <span class="help-block">
                    <strong>{{ $errors->first('company_authorization') }}</strong>
                </span>
            @endif
        </div>
    </div>
@endif

@if (isset($multiSteps) && !$multiSteps && $order_documents->isNotEmpty())
    <div class="order_documents setup-content mt-3">
        <div class="form-group row">
            <div class="col-9 offset-md-3 align-self-center">
                <label class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.order_documents') }}</label>
            </div>
        </div>

        <div class="form-group row">
            <div class="col-md-9 offset-md-3 row">
                @foreach ($order_documents as $document)
                    @if ($loop->first)
                        <div class="row">
                    @endif

                    <div class="col-xl-4 col-lg-4 col-md-6">
                        @php
                            $d_path = $document->path;
                            $d_path_extension = pathinfo($d_path, PATHINFO_EXTENSION);
                            $d_path_src = asset('/storage/user-documents/' . $d_path);
                        @endphp

                        @if ($d_path_extension == 'pdf' || $d_path_extension == 'PDF')
                            <a class='pdf-viewer-modal thumbnail' href='#pdf-viewer-modal'
                                data-user="{{ $user->id }}" data-toggle='modal'
                                data-asset-url="{{ $d_path_src }}">
                                <span class="bg-image"
                                    style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                            </a>
                        @else
                            <a class='img-viewer-modal thumbnail' href='#img-viewer-modal'
                                data-user="{{ $user->id }}" data-toggle='modal'
                                data-asset-url="{{ $d_path_src }}">
                                <span class="bg-image" style="background-image:url('{{ $d_path_src }}')"></span>
                            </a>
                        @endif
                        <div class="text-capitalize caption mt-1 small">
                            {{ $types[$document->type] ?? __('content.' . $document->type) }}
                        </div>
                    </div>

                    @if ($loop->last)
            </div>
@endif
@endforeach
</div>
</div>
</div>
@endif

@can('documents-activity-activity_log')
    <div class="form-group row">
        <div class="col-12 offset-md-3 col-md-9">
            <div class="w-100 d-flex">
                <a target="_blank" href="{{ route('activity-log.documents-activity', ['id' => $user?->id]) }}"
                    class="btn btn-outline-secondary">
                    {{ __('content.documents_history') }}
                </a>
            </div>
        </div>
    </div>
@endcan

@can(['approved-account', 'access-user-account', 'access-corporate-account'])
    <div class="form-group row">
        <div class="offset-md-3 col-md-9">
            <label class="font-weight-bold mb-0 text-uppercase">{{ __('content.main_contact_documents') }}</label>
        </div>
    </div>

    <div class="form-group row {{ $errors->has('id_card_1') ? ' has-error' : '' }}">
        <label class="col-md-3 label-control">
            {{ __('content.id_card_1') }}
            <i class="la la-question-circle text-info small" data-title="tooltip" data-placement="top"
                data-original-title="{{ __('content.id_card_1_doc_note') }}"></i>
        </label>
        <div class="col-md-9">
            <div class="input-group">
                <div class="custom-file">
                    <input type="file" id="id_card_1" name="id_card_1" value="{{ old('id_card_1') }}"
                        class="custom-file-input">
                    <label class="custom-file-label" for="id_card_1">{{ __('content.choose_file') }}</label>
                </div>
                @if ($user_documents && array_key_exists('id_card_1', $user_documents))
                    @php
                        $path = $user_documents['id_card_1'];
                        $path_extension = substr($path, -3);
                        $path_src = asset('/storage/user-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if ($path_extension == 'pdf' || $path_extension == 'PDF')
                            <x-button type="button" class='pdf-viewer-modal '
                                href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @else
                            <x-button type="button" class='img-viewer-modal '
                                href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @endif
                        @can('delete-user_document')
                            <x-button type="button"
                                class='confirmation_dialog d-flex align-items-center'
                                outlined color="dark"
                                data-toggle='modal' data-url="{{ route('user-documents.destroy', $path) }}"
                                data-method="DELETE">
                                <i class="las la-times"></i>
                            </x-button>
                        @endcan
                    </div>
                @endif
            </div>
            @if ($errors->has('id_card_1'))
                <span class="help-block">
                    <strong>{{ $errors->first('id_card_1') }}</strong>
                </span>
            @endif
        </div>
    </div>

    <div class="form-group row {{ $errors->has('id_card_2') ? ' has-error' : '' }}">
        <label class="col-md-3 label-control">
            {{ __('content.id_card_2') }}
            <i class="la la-question-circle text-info small" data-title="tooltip" data-placement="top"
                data-original-title="{{ __('content.id_card_2_doc_note') }}"></i>
        </label>
        <div class="col-md-9">
            <div class="input-group">
                <div class="custom-file">
                    <input type="file" id="id_card_2" name="id_card_2" value="{{ old('id_card_2') }}"
                        class="custom-file-input">
                    <label class="custom-file-label" for="id_card_2">{{ __('content.choose_file') }}</label>
                </div>
                @if ($user_documents && array_key_exists('id_card_2', $user_documents))
                    @php
                        $path = $user_documents['id_card_2'];
                        $path_extension = substr($path, -3);
                        $path_src = asset('/storage/user-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if ($path_extension == 'pdf' || $path_extension == 'PDF')
                            <x-button type="button" class='pdf-viewer-modal '
                                href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @else
                            <x-button type="button" class='img-viewer-modal '
                                href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @endif
                        @can('delete-user_document')
                            <x-button type="button"
                                class='confirmation_dialog d-flex align-items-center'
                                outlined color="dark"
                                data-toggle='modal' data-url="{{ route('user-documents.destroy', $path) }}"
                                data-method="DELETE">
                                <i class="las la-times"></i>
                            </x-button>
                        @endcan
                    </div>
                @endif
            </div>
            @if ($errors->has('id_card_2'))
                <span class="help-block">
                    <strong>{{ $errors->first('id_card_2') }}</strong>
                </span>
            @endif
        </div>
    </div>

    <div class="form-group row {{ $errors->has('utility_bill') ? ' has-error' : '' }}">
        <label class="col-md-3 label-control">
            {{ __('content.utility_bill') }}
            <i class="la la-question-circle text-info small" data-title="tooltip" data-placement="top"
                data-original-title="{{ __('content.utility_bill_doc_note') }}"></i>
        </label>
        <div class="col-md-9">
            <div class="input-group">
                <div class="custom-file">
                    <input type="file" id="utility_bill" name="utility_bill" value="{{ old('utility_bill') }}"
                        class="custom-file-input">
                    <label class="custom-file-label" for="utility_bill">{{ __('content.choose_file') }}</label>
                </div>
                @if ($user_documents && array_key_exists('utility_bill', $user_documents))
                    @php
                        $path = $user_documents['utility_bill'];
                        $path_extension = substr($path, -3);
                        $path_src = asset('/storage/user-documents/' . $path);
                    @endphp
                    <div class="input-group-append">
                        @if ($path_extension == 'pdf' || $path_extension == 'PDF')
                            <x-button type="button" class='pdf-viewer-modal '
                                href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @else
                            <x-button type="button" class='img-viewer-modal '
                                href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                <i class="las la-cloud-download-alt"></i>
                            </x-button>
                        @endif
                        @can('delete-user_document')
                            <x-button type="button"
                                class='confirmation_dialog d-flex align-items-center'
                                outlined color="dark"
                                data-toggle='modal' data-url="{{ route('user-documents.destroy', $path) }}"
                                data-method="DELETE">
                                <i class="las la-times"></i>
                            </x-button>
                        @endcan
                    </div>
                @endif
            </div>
            @if ($errors->has('utility_bill'))
                <span class="help-block">
                    <strong>{{ $errors->first('utility_bill') }}</strong>
                </span>
            @endif
        </div>
    </div>

    @foreach ($company_holders_owners as $holder)
        <div class="form-group row">
            <div class="offset-md-3 col-md-9">
                <label class="font-weight-bold mb-0 text-uppercase">{{ $holder->name }}</label>
            </div>
        </div>

        @foreach ($holder->userDocument as $doc)
            <div class="form-group row {{ $errors->has("holder_documents.$holder->id.$doc->type") ? ' has-error' : '' }}">
                <label class="col-md-3 label-control">
                    {{ __('content.' . $doc->type) }}
                    @php
                        $noteKey = 'content.' . $doc->type . '_doc_note';
                    @endphp
                    @if(__($noteKey) !== $noteKey)
                        <i class="la la-question-circle text-info small"
                        data-title="tooltip"
                        data-placement="top"
                        data-original-title="{{ __($noteKey) }}">
                        </i>
                    @endif
                </label>

                <div class="col-md-9">
                    <div class="input-group">
                        <div class="custom-file">
                            <input type="file" id="{{ $doc->type . $loop->index }}"
                                name="holder_documents[{{ $holder->id }}][{{ $doc->type }}]"
                                value="{{ old($doc->type . $loop->index) }}" class="custom-file-input">
                            <label class="custom-file-label"
                                for="{{ $doc->type . $loop->index }}">{{ __('content.choose_file') }}</label>
                        </div>
                        @php
                            $path = $doc->path;
                            $path_extension = pathinfo($path, PATHINFO_EXTENSION);
                            $path_src = asset('/storage/user-documents/' . $path);
                        @endphp
                        <div class="input-group-append">
                            @if (strtolower($path_extension) == 'pdf')
                                <x-button type="button" class='pdf-viewer-modal '
                                    href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                    <i class="las la-cloud-download-alt"></i>
                                </x-button>
                            @else
                                <x-button type="button" class='img-viewer-modal'
                                    href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                    <i class="las la-cloud-download-alt"></i>
                                </x-button>
                            @endif
                            @can('delete-user_document')
                                <x-button type="button"
                                    class='confirmation_dialog d-flex align-items-center'
                                    outlined color="dark"
                                    data-toggle='modal' data-url="{{ route('user-documents.destroy', $path) }}"
                                    data-method="DELETE">
                                    <i class="las la-times"></i>
                                </x-button>
                            @endcan
                        </div>
                    </div>

                    @if ($errors->has("holder_documents.$holder->id.$doc->type"))
                        <span class="help-block">
                            <strong>{{ $errors->first("holder_documents.$holder->id.$doc->type") }}</strong>
                        </span>
                    @endif
                </div>
            </div>
        @endforeach
    @endforeach

    <div class="form-group row">
        <div class="offset-md-3 col-md-9">
            <x-button class="btn-loading" type="submit">{{ __('content.upload') }}</x-button>
        </div>
    </div>
@endcan
