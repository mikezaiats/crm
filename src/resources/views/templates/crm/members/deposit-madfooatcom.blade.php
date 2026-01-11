@extends('templates.crm.members.deposit-layout')
@section('form-content')

    <div class="row">
        <div class="col-12">
            <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0" role="alert">
                <span class="alert-icon"><i class="las la-question text-white"></i></span>
                <p class="font-weight-bold">{{ __('content.madfooatcom_steps') }}</p>
                <ul>
                    <li>{{ __('content.madfooatcom_step_1') }}</li>
                    <li>{{ __('content.madfooatcom_step_2') }}</li>
                    <li>{{ __('content.madfooatcom_step_3') }}</li>
                    <li>{{ __('content.madfooatcom_step_4') }}</li>
                </ul>
            </div>
        </div>
    </div>

@endsection
