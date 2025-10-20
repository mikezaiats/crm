@php
    $items = [
        [
            'name' => 'Personal Information',
        ],
        [
            'name' => 'Personal Information',
        ],
        [
            'name' => 'Personal Information',
        ],
        [
            'name' => 'Personal Information',
        ],
    ];
    $items = json_encode($items);
@endphp

<x-progress-steps items="{!! $items !!}" currentStep="1"></x-progress-steps>
