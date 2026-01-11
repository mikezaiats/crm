<form id="id_wise_documents" wire:submit.prevent="" class="setup-content form-horizontal">
    <div class="form-body">
        <div class="form-group row">
            <div class="col-3 label-control">
                <img class="img-fluid white-filter icon3"
                    src="{{ asset_local('templates/crm/default/imgs/identification_information.png') }}"
                    alt="{{ __('content.profile_documents') }}">
            </div>
            <div class="col-9 align-self-center">
                <label class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.profile_documents') }}</label>
            </div>
        </div>

        <div class="form-group row">
            @if (!isset($this->affiliate_website_id) || (isset($this->affiliate_website_id) && $this->affiliate_website_id != 4))
                <div class="offset-md-3 col">
                    <x-button type="submit" class="text-uppercase" block wire:click="uploadOptions('upload')">
                        <span class="mr-1"><i class="las la-4x la-cloud align-middle"></i></span>
                        {{ __('content.upload') }}
                    </x-button>
                </div>
            @endif

            <div class="@if (isset($this->affiliate_website_id) && $this->affiliate_website_id === 4) offset-md-3 @endif col">
                <x-button type="submit" class="text-uppercase" block wire:click="uploadOptions('scan_qr')">
                    <span class="mr-1"><i class="las la-4x la-qrcode align-middle"></i></span>
                    {{ __('content.qr_scan') }}
                </x-button>
            </div>
        </div>

        @error('upload_type')
            <div class="form-group row">
                <div class="offset-md-3 col">
                    <div class="help-block alert alert-danger text-center">
                        {{ $message }}
                    </div>
                </div>
            </div>
        @enderror
    </div>
</form>
