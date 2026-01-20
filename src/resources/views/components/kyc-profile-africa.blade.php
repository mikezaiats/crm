<div>
    @if($multiSteps)
        @include('components.kyc-profile-wizard-header', [
            'currentStep' => $currentStep
        ])
    @endif
    <form wire:submit.prevent="" class="form-horizontal">
        @if($multiSteps)
            @include("templates.crm.forms.$form-form")
        @else
            @foreach ($forms as $form)
                @include("templates.crm.forms.$form-form")
            @endforeach
        @endif

        @if ($app_verification)
            <div class="form-actions">
                <div class="form-group row mt-3 mb-0">
                    @if($currentStep != 0 && $multiSteps==true)
                        <div class="col-md-3 offset-md-3  col-6">
                            <x-button color="danger" outlined class="lg-mb-0" wire:click="back">
                                {{ __('content.back') }}
                            </x-button>
                        </div>
                    @endif

                    @php
                        $show_next_button = true;
                        if ($this->form == 'africa-terms-and-conditions' && $stop_application_message || $show_open_account_message) {
                            $show_next_button = false;
                        }
                    @endphp

                    @if($show_next_button && ($currentStep == $totalStep || $multiSteps==false))
                        <div @if ($multiSteps==false) class="offset-6 col-6 text-right" @else class="col-md-3 offset-md-3  col-6 text-right" @endif>
                            <x-button class="btn lg:btn-lg" wire:click="submit" >
                                {{ __('content.submit') }}
                            </x-button>
                        </div>
                    @else
                        @if(current_affiliate_config_key('id_wise', 'africa'))
                            @if(!in_array($this->form, ['africa-documents' ,'upload-options']) || ($this->form == 'africa-documents' && $this->docs_uploaded || $this->docs_saved))
                                <div
                                    @if ($currentStep == 0)
                                        class="col-6 offset-6 text-right"
                                    @else
                                        class="col-md-3 offset-md-3  col-6 text-right"
                                    @endif>

                                    @if($show_next_button)
                                        <x-button class="btn lg:btn-lg"  wire:click="next" >
                                            {{ __('content.next') }}
                                        </x-button>
                                    @endif
                                </div>
                            @endif
                        @else
                            @if($show_next_button)
                                <div @if ($currentStep == 0) class="col-6 offset-6 text-right" @else class="col-md-3 offset-md-3  col-6 text-right" @endif>
                                    <x-button class="btn lg:btn-lg"  wire:click="next" >
                                        {{ __('content.next') }}
                                    </x-button>
                                </div>
                            @endif
                        @endif
                    @endif
                </div>
            </div>
        @endif
    </form>
</div>
