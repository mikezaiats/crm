@if($company_info->companyDocuments)
        <div class="form-group row">
            <div class="offset-md-3 col-md-9">
                <div class="row">
                    <div class="col-12">
                <span class="font-weight-bold mb-1 d-block text-uppercase">
                    {{ __('content.company_documents') }}
                </span>
                    </div>
                    @foreach($company_info->companyDocuments as $doc)
                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12 mb-2">
                            @php
                                $d_path = $doc->path;
                                $d_path_extension = pathinfo($d_path, PATHINFO_EXTENSION);
                                $d_path_src = asset("/storage/company-documents/". $d_path);
                            @endphp
                            @if ($d_path_extension == "pdf" || $d_path_extension == "PDF")
                                <a class='pdf-viewer-modal thumbnail' href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $d_path_src }}">
                                    <span class="bg-image" style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                </a>
                            @else
                                <a class='img-viewer-modal thumbnail' href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $d_path_src }}">
                                    <span  class="bg-image"style="background-image:url('{{ $d_path_src }}')"></span>
                                </a>
                            @endif
                            <div class="text-capitalize caption mt-1">
                                {{ __("content.$doc->type") }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

