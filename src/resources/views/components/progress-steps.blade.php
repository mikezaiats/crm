@props(['items', 'currentStep'])

@php
    $items = json_decode($items, true);
    $currentStep = $currentStep ?? 0;
@endphp

<div class="steps-wrapper">
    <div class="line"></div>
    <div class="steps">
        @foreach ($items as $key => $step)
            <div class="step @if ($currentStep == $key) active @elseif($currentStep > $key) completed @endif">
                <div class="step-icon">
                    @if ($currentStep == $key)
                        <i class="la la-pencil"></i>
                    @elseif ($currentStep > $key)
                        <i class="la la-check"></i>
                    @else
                        <i class="la la-lock"></i>
                    @endif
                </div>
                <div class="step-name">{{ $step['name'] }}</div>
            </div>
        @endforeach
    </div>
</div>
