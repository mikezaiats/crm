<div id="id_wise_documents" class="setup-content form-horizontal">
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
            <div class="offset-md-3 col">
                <x-button type="button" class="text-uppercase d-flex align-items-center justify-content-center" block wire:click="uploadOptions('upload')" wire:loading.attr="disabled">
                    <span class="mr-1" style="min-width: 48px; min-height: 48px; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="las la-4x la-cloud" wire:loading.remove wire:target="uploadOptions('upload')"></i>
                        <span wire:loading wire:target="uploadOptions('upload')" class="spinner-border" style="width: 2rem; height: 2rem;"></span>
                    </span>
                    <span>{{ __('content.upload') }}</span>
                </x-button>
            </div>

            @if (!is_mobile_browser())
                <div class="col">
                    <x-button type="button" class="text-uppercase d-flex align-items-center justify-content-center" block wire:click="uploadOptions('scan_qr')" wire:loading.attr="disabled">
                        <span class="mr-1" style="min-width: 48px; min-height: 48px; display: inline-flex; align-items: center; justify-content: center;">
                            <i class="las la-4x la-qrcode" wire:loading.remove wire:target="uploadOptions('scan_qr')"></i>
                            <span wire:loading wire:target="uploadOptions('scan_qr')" class="spinner-border" style="width: 2rem; height: 2rem;"></span>
                        </span>
                        <span>{{ __('content.qr_scan') }}</span>
                    </x-button>
                </div>
            @endif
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
</div>
