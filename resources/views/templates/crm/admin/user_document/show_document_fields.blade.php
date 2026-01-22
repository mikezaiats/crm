<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6 mb-2">

    @php
        $path = $user_document->path;
        $path_extention = substr($path, -3);
        $path_src = asset('/storage/user-documents/'. $path);
    @endphp
    @if ($path_extention == "pdf" || $path_extention == "PDF")
        <a class='pdf-viewer-modal thumbnail mb-1' href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
            <span class="bg-image" style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
        @can('delete-user_document')
            <a data-title="tooltip" data-placement="top" title="{{ __('content.remove') }}" class="trash-top-right confirmation_dialog" data-url="{{ route('user-documents.destroy', $user_document->id) }}" data-method="DELETE"><i class="las la-2x text-primary la-times-circle"></i></a>
        @endcan
        </a>
    @else
        <a class='img-viewer-modal thumbnail mb-1' href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
            <span  class="bg-image"style="background-image:url('{{ $path_src }}')"></span>
            @can('delete-user_document')
                <a data-title="tooltip" data-placement="top" title="{{ __('content.remove') }}" class="trash-top-right confirmation_dialog" data-url="{{ route('user-documents.destroy', $user_document->id) }}" data-method="DELETE"><i class="las la-2x text-primary la-times-circle"></i></a>
            @endcan
        </a>
    @endif
    <div class="text-capitalize caption">
        @if (array_key_exists($user_document->type, $user_document::$document_types))
            {{ $user_document::$document_types[$user_document->type] }}
        @else
            {{ $user_document->type }}
        @endif
    </div>
</div>
