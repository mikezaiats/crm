<div>
    @if($multiSteps)
        @include('components.kyc-profile-wizard-header', [
            'currentStep' => $currentStep
        ])
    @endif
    <div id='user-profile-information' class="form-horizontal">
        @if($multiSteps)
            @include("templates.crm.forms.$form-form")
        @else
            @foreach ($forms as $form) 
                @php
                    $form = str_replace('_', '-', $form);
                    $form = $form == 'profile-information' ? 'personal-information' : $form;
                @endphp
                @if (View::exists("templates.crm.forms.{$form}-form"))
                    @include("templates.crm.forms.{$form}-form")
                @endif
            @endforeach
        @endif

        <form wire:submit.prevent="" class="form-horizontal">
            <div class="form-actions">
                <div class="form-group row mt-3 mb-0">
                    @if($currentStep != 0 && $multiSteps==true)
                        <div class="col-md-3 offset-md-3  col-6">
                            <x-button color="danger" outlined class="lg-mb-0" wire:click="back">
                                {{ __('content.back') }}
                            </x-button>
                        </div>
                    @endif

                    @if($currentStep == $totalStep || $multiSteps==false)
                        <div @if ($multiSteps==false) class="offset-6 col-6 text-right" @else class="col-md-3 offset-md-3  col-6 text-right" @endif>
                            @if(current_affiliate_config_key('id_wise', $user->application->affiliateWebsite?->iso))
                                @if($this->form != 'documents' || ($this->form == 'documents' && ($this->docs_uploaded || $this->docs_saved)))
                                    <x-button class="btn"  wire:click="submit" >
                                        {{ __('content.submit') }}
                                    </x-button>
                                @endif
                            @else
                                <x-button  wire:click="submit">
                                    {{ __('content.submit') }}
                                </x-button>
                            @endif
                        </div>
                    @else
                        @if (current_affiliate_config_key('id_wise', $user->application->affiliateWebsite?->iso))
                            @if (!in_array($this->form, ['documents', 'upload-options']) ||
                                    (($this->form == 'documents' && $this->docs_uploaded) || $this->docs_saved))
                                <div @if ($currentStep == 0) class="col-6 offset-6 text-right" @else class="col-md-3 offset-md-3  col-6 text-right" @endif>
                                    <x-button  wire:click="next">
                                        {{ __('content.next') }}
                                    </x-button>
                                </div>
                            @endif
                        @else
                            <div
                                @if ($currentStep == 0) class="col-6 offset-6 text-right" @else class="col-md-3 offset-md-3  col-6 text-right" @endif>
                                <x-button  wire:click="next">
                                    {{ __('content.next') }}
                                </x-button>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>
