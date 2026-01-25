
<div>
    @if($multiSteps)
        @include('components.kyc-profile-wizard-header', [
            'currentStep' => $currentStep
        ])
    @endif
    <div id='user-profile-information' class="form-horizontal">
        @if ($multiSteps)
            @include("templates.crm.forms.$form-form")
        @else
            @foreach ($forms as $form)
                @include("templates.crm.forms.$form-form")
            @endforeach
        @endif

        <div class="form-horizontal">
            @if ($app_verification)
                <div class="form-actions">
                    <div class="form-group row mt-3 mb-0">
                        @if ($currentStep != 0 && $multiSteps == true)
                            <div class="col-md-3 offset-md-3  col-6">
                                <x-button type="button" color="danger" outlined wire:click="back">
                                    {{ __('content.back') }}
                                </x-button>
                            </div>
                        @endif

                        @if ($currentStep == $totalStep || $multiSteps == false)
                            <div @if ($multiSteps == false) class="offset-6 col-6 text-right" @else class="col-md-3 offset-md-3  col-6 text-right" @endif>
                                <x-button type="button" wire:click="submit">
                                    {{ __('content.submit') }}
                                </x-button>
                            </div>
                        @else
                            @if (affiliate_config_key('idwise_enabled', $user->application->affiliateWebsite?->iso))
                                @if (!in_array($this->form, ['seych-documents', 'upload-options']) || (($this->form == 'seych-documents' && $this->docs_uploaded) || $this->docs_saved))
                                    <div @if ($currentStep == 0) class="col-6 offset-6 text-right" @else class="col-md-3 offset-md-3  col-6 text-right" @endif>
                                        <x-button type="button" wire:click="next">
                                            {{ __('content.next') }}
                                        </x-button>
                                    </div>
                                @endif
                            @else
                                <div
                                    @if ($currentStep == 0) class="col-6 offset-6 text-right" @else class="col-md-3 offset-md-3  col-6 text-right" @endif>
                                    <x-button type="button" wire:click="next">
                                        {{ __('content.next') }}
                                    </x-button>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
