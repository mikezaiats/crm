<div class="form-group row">
    <div class="offset-md-3 col-md-9">
        <label class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.company_documents') }}</label>
    </div>
</div>

@foreach ($company_docs as $company_doc)
    <div class="form-group row @error($company_doc) has-error @enderror">
        <label for="company_documents[{{ $company_doc }}]"
            class="col-md-3 label-control">{{ __("content.$company_doc") }}</label>
        <div class="input-group col-9">
            <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                <input type="file" id="{{ $company_doc }}" name="{{ $company_doc }}"
                    wire:model.blur="{{ $company_doc }}" class="custom-file-input animated">
                <label class="custom-file-label" for="company_documents[{{ $company_doc }}]">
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
            </div>

            @if ($all_company_documents && array_key_exists($company_doc, $all_company_documents))
                @php
                    $path = $all_company_documents[$company_doc];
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
                            href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                            <i class="las la-cloud-download-alt"></i>
                        </x-button>
                    @endif
                    @can('delete-company_document')
                        <x-button type="button" class='confirmation_dialog d-flex align-items-center' outlined outlined
                            color="dark" data-toggle='modal' data-url="{{ route('destroy-documents', $path) }}"
                            data-method="DELETE">
                            <i class="las la-times"></i>
                        </x-button>
                    @endcan
                </div>
            @endif
            @error($company_doc)
                <span class="help-block">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
@endforeach
