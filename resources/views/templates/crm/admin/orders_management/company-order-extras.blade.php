<div class="form-group row">
    <div class="offset-md-3 col-md-9">
        <span class="font-weight-bold text-uppercase">
            {{__('content.mail_address')}}
        </span>
    </div>
</div>

@if($extras->mail_box)
<div class="form-group row">
    <label class="col-md-3 label-control" for="mail_box">{{ __('content.mail_box') }}</label>
    <div class="col-md-9">
        <input disabled type="text" name="mail_box" class="form-control" value="{{ $extras->mail_box }}" />
    </div>
</div>
@endif

@if($extras->mail_city)
<div class="form-group row">
    <label class="col-md-3 label-control" for="mail_city">{{ __('content.mail_city') }}</label>
    <div class="col-md-9">
        <input disabled type="text" name="mail_city" class="form-control" value="{{ $extras->mail_city }}" />
    </div>
</div>
@endif

@if($extras->postal_code)
<div class="form-group row">
    <label class="col-md-3 label-control" for="postal_code">{{ __('content.postal_code') }}</label>
    <div class="col-md-9">
        <input disabled type="text" name="postal_code" class="form-control" value="{{ $extras->postal_code }}" />
    </div>
</div>
@endif

@if($extras->company_email)
<div class="form-group row">
    <label class="col-md-3 label-control" for="company_email">{{ __('content.company') }} {{ __('content.email') }}</label>
    <div class="col-md-9">
        <input disabled type="text" name="company_email" class="form-control" value="{{ $extras->company_email }}" />
    </div>
</div>
@endif

@if($extras->website)
<div class="form-group row">
    <label class="col-md-3 label-control" for="website">{{ __('content.company') }} {{ __('content.website') }}</label>
    <div class="col-md-9">
        <input disabled type="text" name="website" class="form-control" value="{{ $extras->website }}" />
    </div>
</div>
@endif

@if($extras->company_mobile)
<div class="form-group row">
    <label class="col-md-3 label-control" for="company_mobile">{{ __('content.company') }} {{ __('content.mobile') }}</label>
    <div class="col-md-9">
        <input disabled type="text" name="company_mobile" class="form-control" value="{{ $extras->company_mobile }}" />
    </div>
</div>
@endif

@if($extras->company_telephone)
<div class="form-group row">
    <label class="col-md-3 label-control" for="company_telephone">{{ __('content.company') }} {{ __('content.telephone') }}</label>
    <div class="col-md-9">
        <input disabled type="text" name="company_telephone" class="form-control" value="{{ $extras->company_telephone }}" />
    </div>
</div>
@endif

@if($extras->company_fax)
<div class="form-group row">
    <label class="col-md-3 label-control" for="company_fax">{{ __('content.company') }} {{ __('content.fax') }}</label>
    <div class="col-md-9">
        <input disabled type="text" name="company_fax" class="form-control" value="{{ $extras->company_fax }}" />
    </div>
</div>
@endif

@if($extras->profession_license_number)
<div class="form-group row">
    <label class="col-md-3 label-control" for="profession_license_number">{{ __('content.profession_license_number') }}</label>
    <div class="col-md-9">
        <input disabled type="text" name="profession_license_number" class="form-control" value="{{ $extras->profession_license_number }}" />
    </div>
</div>
@endif

@if($extras->profession_license_issue_date)
<div class="form-group row">
    <label class="col-md-3 label-control" for="profession_license_issue_date">{{ __('content.profession_license_issue_date') }}</label>
    <div class="col-md-9">
        <input disabled type="date" name="profession_license_issue_date" class="form-control" value="{{ $extras->profession_license_issue_date }}" />
    </div>
</div>
@endif

@if($extras->profession_license_expiry_date)
<div class="form-group row">
    <label class="col-md-3 label-control" for="profession_license_expiry_date">{{ __('content.profession_license_expiry_date') }}</label>
    <div class="col-md-9">
        <input disabled type="date" name="profession_license_expiry_date" class="form-control" value="{{ $extras->profession_license_expiry_date }}" />
    </div>
</div>
@endif

@if($extras->capital)
<div class="form-group row">
    <label class="col-md-3 label-control" for="capital">{{ __('content.capital') }}</label>
    <div class="col-md-9">
        <input disabled type="text" name="capital" class="form-control" value="{{ $extras->capital }}" />
    </div>
</div>
@endif

@if($extras->company_objectives)
<div class="form-group row">
    <label class="col-md-3 label-control" for="company_objectives">{{ __('content.company_objectives') }}</label>
    <div class="col-md-9">
        <textarea cols="5" rows="5" disabled class="form-control" >{{ $extras->company_objectives }} </textarea>
    </div>
</div>
@endif

@if(isset($extras->list_in_stock_market))
<div class="form-group row">
    <label class="col-md-3 label-control" for="list_in_stock_market">{{ __('content.list_in_stock_market') }}</label>
    <div class="col-md-9">
        <input disabled type="text" name="list_in_stock_market" class="form-control" value="{{ $extras->list_in_stock_market ? __('content.yes') :  __('content.no') }}" />
    </div>
</div>
@endif

@if($extras->list_in_stock_market)
    <div class="form-group row">
        <label class="col-md-3 label-control" for="stock_market_name">{{ __('content.stock_market_name') }}</label>
        <div class="col-md-9">
            <input disabled type="text" name="stock_market_name" class="form-control" value="{{ $extras->stock_market_name }}" />
        </div>
    </div>
@endif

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

