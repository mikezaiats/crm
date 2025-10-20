@extends('templates.crm.client-layout')
@section('content')

    <div class="card">
        <div class="min-guarantee-banner p-lg-3 p-2 min-h-450">
            <div class="vertical-align">
                <h1 class="mb-3 text-danger font-weight-bold">{!! __('content.min_for_guarantee_banner_1') !!}</h1>
                <h3 class="text-white">{{ __('content.min_for_guarantee_banner_2')}}</h3>
            </div>
        </div>

        <div class="card-body pg-lg-3 px-2 mt-1">
            <p class="mb-2"> {{ __('content.we_will_open_account_in_40_1')}}</p>
            <p class="h5 font-weight-bold text-danger">{{ __('content.a_great_deal')}}</p>

            <h5 class="font-weight-bold mt-2">{{ __('content.general_terms_and_conditions')}}</h5>
            <p class="mb-1">{{ __('content.terms_and_conditions_1') }} </p>
            <p class="mb-1">{{ __('content.terms_and_conditions_2') }} </p>
            <p class="mb-1">{{ __('content.terms_and_conditions_3') }} </p>
            <p class="mb-1">{{ __('content.terms_and_conditions_4') }} </p>
            <p class="mb-1">{{ __('content.terms_and_conditions_5') }} </p>
            <p class="mb-1">{{ __('content.terms_and_conditions_6') }} </p>
            <p class="mb-1">{{ __('content.terms_and_conditions_7') }} </p>
            <p class="mb-1">{{ __('content.terms_and_conditions_8') }} </p>
            <a class="read-more text-danger font-weight-bold" href="javascript:void(0)">{{ __('content.read_more')}}</a>

            <div class="list-items" style="display: none;">
                <h5 class="font-weight-bold mt-2">{{ __('content.additional_terms')}}</h5>
                <ul>
                    <li class="mb-1">{{ __('content.additional_terms_1')}}</li>
                    <li class="mb-1">{{ __('content.additional_terms_2')}}</li>
                    <li class="mb-1">{{ __('content.additional_terms_3')}}</li>
                    <li class="mb-1">{{ __('content.additional_terms_4')}}</li>
                    <li class="mb-1">{{ __('content.additional_terms_5')}}</li>
                    <li class="mb-1">{{ __('content.additional_terms_6')}}</li>
                    <li class="mb-1">{{ __('content.additional_terms_7')}}</li>
                    <li class="mb-1">{{ __('content.additional_terms_8')}}</li>
                    <li class="mb-1">{{ __('content.additional_terms_9')}}</li>
                    <li class="mb-1">{{ __('content.additional_terms_10')}}</li>
                    <li class="mb-1">{{ __('content.additional_terms_11')}}</li>
                    <li class="mb-1">{{ __('content.additional_terms_12')}}</li>
                    <li class="mb-1">{{ __('content.additional_terms_13')}}</li>
                </ul>
            </div>
        </div>
    </div>

    <script type="application/javascript">
        $(document).ready(function(){
            $(".read-more").click(function(){
                $(".list-items").show(500);
                $(".read-more").hide();
            });
        });
    </script>

@endsection
