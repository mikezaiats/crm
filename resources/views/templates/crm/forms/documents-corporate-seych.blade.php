<div class="form-group row">
    <div class="offset-md-3 col-md-9">
        <label class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.company_documents') }}</label>
    </div>
</div>

<div class="form-group row {{ $errors->has('certificate_of_incorporation') ? ' has-error' : '' }}">
    <label for="company_documents[certificate_of_incorporation]"
        class="col-md-3 label-control">{{ __('content.certificate_of_incorporation') }}</label>
    <div class="input-group col-9">
        <div class="custom-file">
            <input type="file" id="certificate_of_incorporation" name="certificate_of_incorporation"
                wire:model="certificate_of_incorporation" class="custom-file-input animated">
            <label class="custom-file-label" for="company_documents[certificate_of_incorporation]">
                @if ($certificate_of_incorporation)
                    <div>
                        <i class="las la-check text-success"></i>
                        <span class="text-success">{{ __('content.document_uploaded') }}</span>
                    </div>
                @else
                    <div wire:loading.remove wire:target="certificate_of_incorporation" class="choose_file">{{ __('content.choose_file') }}</div>
                    <div wire:loading wire:target="certificate_of_incorporation" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
                @endif
            </label>
        </div>

        @if ($all_company_documents && array_key_exists('certificate_of_incorporation', $all_company_documents))
            @php
                $path = $all_company_documents['certificate_of_incorporation'];
                $path_extension = substr($path, -3);
                $path_src = asset('/storage/company-documents/' . $path);
            @endphp
            <div class="input-group-append">
                @if (strtolower($path_extension) == 'pdf')
                    <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal' data-toggle='modal'
                        data-asset-url="{{ $path_src }}">
                        <i class="las la-cloud-download-alt"></i>
                    </x-button>
                @else
                    <x-button type="button" class='img-viewer-modal' href='#img-viewer-modal' data-toggle='modal'
                        data-asset-url="{{ $path_src }}">
                        <i class="las la-cloud-download-alt"></i>
                    </x-button>
                @endif
                @can('delete-company_document')
                    <x-button type="button" class='confirmation_dialog d-flex align-items-center' data-toggle='modal'
                        outlined color="dark" data-url="{{ route('destroy-documents', $path) }}" data-method="DELETE">
                        <i class="las la-times"></i>
                    </x-button>
                @endcan
            </div>
        @endif
        @if ($errors->has('certificate_of_incorporation'))
            <span class="help-block">
                <strong>{{ $errors->first('certificate_of_incorporation') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('memorandum_of_association') ? ' has-error' : '' }}">
    <label for="company_documents[memorandum_of_association]"
        class="col-md-3 label-control">{{ __('content.memorandum_of_association') }}</label>
    <div class="input-group col-9">
        <div class="custom-file">
            <input type="file" id="memorandum_of_association" name="memorandum_of_association"
                wire:model="memorandum_of_association" class="custom-file-input animated">
            <label class="custom-file-label" for="company_documents[memorandum_of_association]">
                @if ($memorandum_of_association)
                    <div>
                        <i class="las la-check text-success"></i>
                        <span class="text-success">{{ __('content.document_uploaded') }}</span>
                    </div>
                @else
                    <div wire:loading.remove wire:target="memorandum_of_association" class="choose_file">{{ __('content.choose_file') }}</div>
                    <div wire:loading wire:target="memorandum_of_association" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
                @endif
            </label>
        </div>
        @if ($all_company_documents && array_key_exists('memorandum_of_association', $all_company_documents))
            @php
                $path = $all_company_documents['memorandum_of_association'];
                $path_extension = substr($path, -3);
                $path_src = asset('/storage/company-documents/' . $path);
            @endphp
            <div class="input-group-append">
                @if (strtolower($path_extension) == 'pdf')
                    <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal' data-toggle='modal'
                        data-asset-url="{{ $path_src }}">
                        <i class="las la-cloud-download-alt"></i>
                    </x-button>
                @else
                    <x-button type="button" class='img-viewer-modal' href='#img-viewer-modal' data-toggle='modal'
                        data-asset-url="{{ $path_src }}">
                        <i class="las la-cloud-download-alt"></i>
                    </x-button>
                @endif
                @can('delete-company_document')
                    <x-button type="button" class='confirmation_dialog d-flex align-items-center' data-toggle='modal'
                        outlined color="dark" data-url="{{ route('destroy-documents', $path) }}" data-method="DELETE">
                        <i class="las la-times"></i>
                    </x-button>
                @endcan
            </div>
        @endif
        @if ($errors->has('memorandum_of_association'))
            <span class="help-block">
                <strong>{{ $errors->first('memorandum_of_association') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('articles_of_association') ? ' has-error' : '' }}">
    <label for="company_documents[articles_of_association]"
        class="col-md-3 label-control">{{ __('content.articles_of_association') }}</label>
    <div class="input-group col-9">
        <div class="custom-file">
            <input type="file" id="articles_of_association" name="articles_of_association"
                wire:model="articles_of_association" class="custom-file-input animated">
            <label class="custom-file-label" for="company_documents[articles_of_association]">
                @if ($articles_of_association)
                    <div>
                        <i class="las la-check text-success"></i>
                        <span class="text-success">{{ __('content.document_uploaded') }}</span>
                    </div>
                @else
                    <div wire:loading.remove wire:target="articles_of_association" class="choose_file">{{ __('content.choose_file') }}</div>
                    <div wire:loading wire:target="articles_of_association" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
                @endif
            </label>
        </div>
        @if ($all_company_documents && array_key_exists('articles_of_association', $all_company_documents))
            @php
                $path = $all_company_documents['articles_of_association'];
                $path_extension = substr($path, -3);
                $path_src = asset('/storage/company-documents/' . $path);
            @endphp
            <div class="input-group-append">
                @if (strtolower($path_extension) == 'pdf')
                    <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal' data-toggle='modal'
                        data-asset-url="{{ $path_src }}">
                        <i class="las la-cloud-download-alt"></i>
                    </x-button>
                @else
                    <x-button type="button" class='img-viewer-modal' href='#img-viewer-modal' data-toggle='modal'
                        data-asset-url="{{ $path_src }}">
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
        @if ($errors->has('articles_of_association'))
            <span class="help-block">
                <strong>{{ $errors->first('articles_of_association') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('certificate_of_good_standing') ? ' has-error' : '' }}">
    <label for="company_documents[certificate_of_good_standing]"
        class="col-md-3 label-control">{{ __('content.certificate_of_good_standing') }}</label>
    <div class="input-group col-9">
        <div class="custom-file">
            <input type="file" id="certificate_of_good_standing" name="certificate_of_good_standing"
                wire:model="certificate_of_good_standing" class="custom-file-input animated">
            <label class="custom-file-label" for="company_documents[certificate_of_good_standing]">
                @if ($certificate_of_good_standing)
                    <div>
                        <i class="las la-check text-success"></i>
                        <span class="text-success">{{ __('content.document_uploaded') }}</span>
                    </div>
                @else
                    <div wire:loading.remove wire:target="certificate_of_good_standing" class="choose_file">{{ __('content.choose_file') }}</div>
                    <div wire:loading wire:target="certificate_of_good_standing" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
                @endif
            </label>
        </div>
        @if ($all_company_documents && array_key_exists('certificate_of_good_standing', $all_company_documents))
            @php
                $path = $all_company_documents['certificate_of_good_standing'];
                $path_extension = substr($path, -3);
                $path_src = asset('/storage/company-documents/' . $path);
            @endphp
            <div class="input-group-append">
                @if (strtolower($path_extension) == 'pdf')
                    <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal' data-toggle='modal'
                        data-asset-url="{{ $path_src }}">
                        <i class="las la-cloud-download-alt"></i>
                    </x-button>
                @else
                    <x-button type="button" class='img-viewer-modal' href='#img-viewer-modal' data-toggle='modal'
                        data-asset-url="{{ $path_src }}">
                        <i class="las la-cloud-download-alt"></i>
                    </x-button>
                @endif
                @can('delete-company_documents')
                    <x-button type="button" class='confirmation_dialog d-flex align-items-center' outlined
                        color="dark" data-toggle='modal' data-url="{{ route('destroy-documents', $path) }}"
                        data-method="DELETE">
                        <i class="las la-times"></i>
                    </x-button>
                @endcan
            </div>
        @endif
        @if ($errors->has('certificate_of_good_standing'))
            <span class="help-block">
                <strong>{{ $errors->first('certificate_of_good_standing') }}</strong>
            </span>
        @endif
    </div>
</div>


<div class="form-group row {{ $errors->has('board_resolution') ? ' has-error' : '' }}">
    <label for="company_documents[board_resolution]"
        class="col-md-3 label-control">{{ __('content.board_resolution') }}</label>
    <div class="input-group col-9">
        <div class="custom-file">
            <input type="file" id="board_resolution" name="board_resolution"
                wire:model="board_resolution" class="custom-file-input animated">
            <label class="custom-file-label" for="company_documents[board_resolution]">
                @if ($board_resolution)
                    <div>
                        <i class="las la-check text-success"></i>
                        <span class="text-success">{{ __('content.document_uploaded') }}</span>
                    </div>
                @else
                    <div wire:loading.remove wire:target="board_resolution" class="choose_file">{{ __('content.choose_file') }}</div>
                    <div wire:loading wire:target="board_resolution" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
                @endif
            </label>
        </div>
        @if ($all_company_documents && array_key_exists('board_resolution', $all_company_documents))
            @php
                $path = $all_company_documents['board_resolution'];
                $path_extension = substr($path, -3);
                $path_src = asset('/storage/company-documents/' . $path);
            @endphp
            <div class="input-group-append">
                @if (strtolower($path_extension) == 'pdf')
                    <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal' data-toggle='modal'
                        data-asset-url="{{ $path_src }}">
                        <i class="las la-cloud-download-alt"></i>
                    </x-button>
                @else
                    <x-button type="button" class='img-viewer-modal' href='#img-viewer-modal' data-toggle='modal'
                        data-asset-url="{{ $path_src }}">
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
        @if ($errors->has('board_resolution'))
            <span class="help-block">
                <strong>{{ $errors->first('board_resolution') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('list_of_directors') ? ' has-error' : '' }}">
    <label for="company_documents[list_of_directors]"
        class="col-md-3 label-control">{{ __('content.list_of_directors') }}</label>
    <div class="input-group col-9">
        <div class="custom-file">
            <input type="file" id="list_of_directors" name="list_of_directors"
                wire:model="list_of_directors" class="custom-file-input animated">
            <label class="custom-file-label" for="company_documents[list_of_directors]">
                @if ($list_of_directors)
                    <div>
                        <i class="las la-check text-success"></i>
                        <span class="text-success">{{ __('content.document_uploaded') }}</span>
                    </div>
                @else
                    <div wire:loading.remove wire:target="list_of_directors" class="choose_file">{{ __('content.choose_file') }}</div>
                    <div wire:loading wire:target="list_of_directors" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
                @endif
            </label>
        </div>
        @if ($all_company_documents && array_key_exists('list_of_directors', $all_company_documents))
            @php
                $path = $all_company_documents['list_of_directors'];
                $path_extension = substr($path, -3);
                $path_src = asset('/storage/company-documents/' . $path);
            @endphp
            <div class="input-group-append">
                @if (strtolower($path_extension) == 'pdf')
                    <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal' data-toggle='modal'
                        data-asset-url="{{ $path_src }}">
                        <i class="las la-cloud-download-alt"></i>
                    </x-button>
                @else
                    <x-button type="button" class='img-viewer-modal' href='#img-viewer-modal' data-toggle='modal'
                        data-asset-url="{{ $path_src }}">
                        <i class="las la-cloud-download-alt"></i>
                    </x-button>
                @endif
                @can('delete-company_document')
                    <x-button type="button" class='confirmation_dialog d-flex align-items-center' data-toggle='modal'
                        outlined color="dark" data-url="{{ route('destroy-documents', $path) }}" data-method="DELETE">
                        <i class="las la-times"></i>
                    </x-button>
                @endcan
            </div>
        @endif
        @if ($errors->has('list_of_directors'))
            <span class="help-block">
                <strong>{{ $errors->first('list_of_directors') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('company_objectives') ? ' has-error' : '' }}">
    <label for="company_documents[company_objectives]"
        class="col-md-3 label-control">{{ __('content.company_objectives') }}</label>
    <div class="input-group col-9">
        <div class="custom-file">
            <input type="file" id="company_objectives" name="company_objectives"
                wire:model="company_objectives" class="custom-file-input animated">
            <label class="custom-file-label" for="company_documents[company_objectives]">
                @if ($company_objectives)
                    <div>
                        <i class="las la-check text-success"></i>
                        <span class="text-success">{{ __('content.document_uploaded') }}</span>
                    </div>
                @else
                    <div wire:loading.remove wire:target="company_objectives" class="choose_file">{{ __('content.choose_file') }}</div>
                    <div wire:loading wire:target="company_objectives" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
                @endif
            </label>
        </div>
        @if ($all_company_documents && array_key_exists('company_objectives', $all_company_documents))
            @php
                $path = $all_company_documents['company_objectives'];
                $path_extension = substr($path, -3);
                $path_src = asset('/storage/company-documents/' . $path);
            @endphp
            <div class="input-group-append">
                @if (strtolower($path_extension) == 'pdf')
                    <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal' data-toggle='modal'
                        data-asset-url="{{ $path_src }}">
                        <i class="las la-cloud-download-alt"></i>
                    </x-button>
                @else
                    <x-button type="button" class='img-viewer-modal' href='#img-viewer-modal' data-toggle='modal'
                        data-asset-url="{{ $path_src }}">
                        <i class="las la-cloud-download-alt"></i>
                    </x-button>
                @endif
                @can('delete-company_document')
                    <x-button type="button" class='confirmation_dialog d-flex align-items-center' data-toggle='modal'
                        outlined color="dark" data-url="{{ route('destroy-documents', $path) }}" data-method="DELETE">
                        <i class="las la-times  la-2x"></i>
                    </x-button>
                @endcan
            </div>
        @endif
        @if ($errors->has('company_objectives'))
            <span class="help-block">
                <strong>{{ $errors->first('company_objectives') }}</strong>
            </span>
        @endif
    </div>
</div>


<div class="form-group row {{ $errors->has('proof_of_listing') ? ' has-error' : '' }}">
    <label for="company_documents[proof_of_listing]"
        class="col-md-3 label-control">{{ __('content.proof_of_listing') }}</label>
    <div class="input-group col-9">
        <div class="custom-file">
            <input type="file" id="proof_of_listing" name="proof_of_listing"
                wire:model="proof_of_listing" class="custom-file-input animated">
            <label class="custom-file-label" for="company_documents[proof_of_listing]">
                @if ($proof_of_listing)
                    <div>
                        <i class="las la-check text-success"></i>
                        <span class="text-success">{{ __('content.document_uploaded') }}</span>
                    </div>
                @else
                    <div wire:loading.remove wire:target="proof_of_listing" class="choose_file">{{ __('content.choose_file') }}</div>
                    <div wire:loading wire:target="proof_of_listing" style="display: none" class="spinner-border spinner-border-sm text-info"></div>
                @endif
            </label>
        </div>
        @if ($all_company_documents && array_key_exists('proof_of_listing', $all_company_documents))
            @php
                $path = $all_company_documents['proof_of_listing'];
                $path_extension = substr($path, -3);
                $path_src = asset('/storage/company-documents/' . $path);
            @endphp
            <div class="input-group-append">
                @if (strtolower($path_extension) == 'pdf')
                    <x-button type="button" class='pdf-viewer-modal' href='#pdf-viewer-modal' data-toggle='modal'
                        data-asset-url="{{ $path_src }}">
                        <i class="las la-cloud-download-alt"></i>
                    </x-button>
                @else
                    <x-button type="button" class='img-viewer-modal' href='#img-viewer-modal' data-toggle='modal'
                        data-asset-url="{{ $path_src }}">
                        <i class="las la-cloud-download-alt"></i>
                    </x-button>
                @endif
                @can('delete-company_document')
                    <x-button type="button" class='confirmation_dialog d-flex align-items-center' data-toggle='modal'
                        outlined color="dark" data-url="{{ route('destroy-documents', $path) }}" data-method="DELETE">
                        <i class="las la-times"></i>
                    </x-button>
                @endcan
            </div>
        @endif
        @if ($errors->has('proof_of_listing'))
            <span class="help-block">
                <strong>{{ $errors->first('proof_of_listing') }}</strong>
            </span>
        @endif
    </div>
</div>





