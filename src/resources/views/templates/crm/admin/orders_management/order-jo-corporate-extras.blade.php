<div class="managers_section">
    <div class="form-group row">
        <div class="offset-md-3 col-md-9">
            <span class="font-weight-bold text-uppercase">
                {{__('content.managers_details')}}
            </span>
        </div>
    </div>

    @foreach($managers as $manager)
        <div class="form-group row">
            <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
            <div class="col-md-9">
                <input disabled type="text" name="name" class="form-control" value="{{ $manager->name }}" />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="occupation">{{ __('content.occupation') }}</label>
            <div class="col-md-9">
                <input disabled type="text" name="occupation" class="form-control" value="{{ $manager->occupation }}" />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="phone">{{ __('content.phone') }}</label>
            <div class="col-md-9">
                <input disabled type="text" name="phone" class="form-control" value="{{ $manager->phone }}" />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="email">{{ __('content.email') }}</label>
            <div class="col-md-9">
                <input disabled type="text" name="email" class="form-control" value="{{ $manager->email }}" />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="citizenship">{{ __('content.citizenship') }}</label>
            <div class="col-md-9">
                <input disabled type="text" name="citizenship" class="form-control" value="{{ $manager->country->name }}" />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="identification">{{ __('content.identification') }}</label>
            <div class="col-md-9">
                <input disabled type="text" name="identification" class="form-control" value="{{ $manager->identification }}" />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="issue_date">{{ __('content.issue_date') }}</label>
            <div class="col-md-9">
                <input disabled type="date" name="issue_date" class="form-control" value="{{ $manager->issue_date }}" />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="expiry_date">{{ __('content.expiry_date') }}</label>
            <div class="col-md-9">
                <input disabled type="date" name="expiry_date" class="form-control" value="{{ $manager->expiry_date }}" />
            </div>
        </div>


        <div class="form-group row">
                <div class="offset-md-3 col-md-9">
                    <div class="row">
                        <div class="col-12">
                            <span class="font-weight-bold mb-1 d-block text-uppercase">
                                {{ __('content.manager_documents') }}
                            </span>
                        </div>
                        @foreach($manager->managerDocument as $doc)
                            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12 mb-2">
                                @php
                                    $d_path = $doc->path;
                                    $d_path_extension = pathinfo($d_path, PATHINFO_EXTENSION);
                                    $d_path_src =  asset("/storage/manager-documents/". $d_path) ;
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
        <hr>
        @endforeach
</div>

<div class="signatories_section">
    <div class="form-group row">
        <div class="offset-md-3 col-md-9">
            <span class="font-weight-bold text-uppercase">
                {{__('content.signatories_details')}}
            </span>
        </div>
    </div>

    @foreach($signatories as $signatory)
        <div class="form-group row">
            <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
            <div class="col-md-9">
                <input disabled type="text" name="name" class="form-control" value="{{ $signatory->name }}" />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="occupation">{{ __('content.occupation') }}</label>
            <div class="col-md-9">
                <input disabled type="text" name="occupation" class="form-control" value="{{ $signatory->occupation }}" />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="phone">{{ __('content.phone') }}</label>
            <div class="col-md-9">
                <input disabled type="text" name="phone" class="form-control" value="{{ $signatory->phone }}" />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="email">{{ __('content.email') }}</label>
            <div class="col-md-9">
                <input disabled type="text" name="email" class="form-control" value="{{ $signatory->email }}" />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="citizenship">{{ __('content.citizenship') }}</label>
            <div class="col-md-9">
                <input disabled type="text" name="citizenship" class="form-control" value="{{ $signatory->country->name }}" />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="identification">{{ __('content.identification') }}</label>
            <div class="col-md-9">
                <input disabled type="text" name="identification" class="form-control" value="{{ $signatory->identification }}" />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="issue_date">{{ __('content.issue_date') }}</label>
            <div class="col-md-9">
                <input disabled type="date" name="issue_date" class="form-control" value="{{ $signatory->issue_date }}" />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="expiry_date">{{ __('content.expiry_date') }}</label>
            <div class="col-md-9">
                <input disabled type="date" name="expiry_date" class="form-control" value="{{ $signatory->expiry_date }}" />
            </div>
        </div>


        <div class="form-group row">
            <div class="offset-md-3 col-md-9">
                <div class="row">
                    <div class="col-12">
                        <span class="font-weight-bold mb-1 d-block text-uppercase">
                            {{ __('content.manager_documents') }}
                        </span>
                    </div>
                    @foreach($signatory->signatoryDocument as $doc)
                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12 mb-2">
                            @php
                                $d_path = $doc->path;
                                $d_path_extension = pathinfo($d_path, PATHINFO_EXTENSION);
                                $d_path_src = asset("/storage/signatory-documents/". $d_path);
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
        <hr>
    @endforeach
</div>

<div class="individuals_section">
    <div class="form-group row">
        <div class="offset-md-3 col-md-9">
            <span class="font-weight-bold text-uppercase">
                {{__('content.individuals_details')}}
            </span>
        </div>
    </div>

    @foreach($individuals as $individual)
        <div class="form-group row">
            <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
            <div class="col-md-9">
                <input disabled type="text" name="name" class="form-control" value="{{ $individual->name }}" />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="occupation">{{ __('content.occupation') }}</label>
            <div class="col-md-9">
                <input disabled type="text" name="occupation" class="form-control" value="{{ $individual->occupation }}" />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="phone">{{ __('content.phone') }}</label>
            <div class="col-md-9">
                <input disabled type="text" name="phone" class="form-control" value="{{ $individual->phone }}" />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="email">{{ __('content.email') }}</label>
            <div class="col-md-9">
                <input disabled type="text" name="email" class="form-control" value="{{ $individual->email }}" />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="citizenship">{{ __('content.citizenship') }}</label>
            <div class="col-md-9">
                <input disabled type="text" name="citizenship" class="form-control" value="{{ $individual->country->name }}" />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="identification">{{ __('content.identification') }}</label>
            <div class="col-md-9">
                <input disabled type="text" name="identification" class="form-control" value="{{ $individual->identification }}" />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="issue_date">{{ __('content.issue_date') }}</label>
            <div class="col-md-9">
                <input disabled type="date" name="issue_date" class="form-control" value="{{ $individual->issue_date }}" />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="expiry_date">{{ __('content.expiry_date') }}</label>
            <div class="col-md-9">
                <input disabled type="date" name="expiry_date" class="form-control" value="{{ $individual->expiry_date }}" />
            </div>
        </div>

        <div class="form-group row">
            <div class="offset-md-3 col-md-9">
                <div class="row">
                    <div class="col-12">
                        <span class="font-weight-bold mb-1 d-block text-uppercase">
                            {{ __('content.individual_documents') }}
                        </span>
                    </div>
                    @foreach($individual->individualDocument as $doc)
                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12 mb-2">
                            @php
                                $d_path = $doc->path;
                                $d_path_extension = pathinfo($d_path, PATHINFO_EXTENSION);
                                $d_path_src = asset("/storage/individual-documents/". $d_path);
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
        <hr>
    @endforeach
</div>

