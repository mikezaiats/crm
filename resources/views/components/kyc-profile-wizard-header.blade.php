<div class="row">
    <div class="col-md-9 offset-md-3">
        <div class="stepper-wrapper mb-md-5 mb-3">
            @foreach ($stepsStatus as $index => $step)
                @php
                    $labelKey = preg_replace('/^(seych|africa)-/', '', $step['key']);
                    $labelKey = str_replace('-', '_', $labelKey);
                @endphp
        
                <div class="stepper-item
                    @if ($step['completed']) completed @endif
                    @if ($index === $currentStep) active @endif
                ">
                    <div class="link" wire:click="goToStep({{ $index }})">
                        <div class="stepper-circle" data-step="{{ $index + 1 }}"></div>
                        <div class="stepper-label">
                            {{ __('content.' . $labelKey) }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
