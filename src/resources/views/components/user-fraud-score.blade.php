@php 
    $user = json_decode($user); 
    $username = $user->first_name . ' ' . ($user->last_name ?? '');
@endphp

@if ($showFlags)
    <div class="card statistics-card" id="user-fraud-score">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.fraud_risk_score') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
@endif

    <div class="d-lg-flex justify-center mb-2 mb-lg-0 text-center text-lg-left align-items-center">
        <div class="mr-1">
            @if ($user->profile_pic)
                <img src="{{ asset('storage/users/' . $user->profile_pic) }}" class="custom-avatar">
            @else
                <i class="las la-user-alt la-5x custom-avatar @if ($user->application->disabled_application && $showFlags) border-danger @endif" @if ($user->application->disabled_application) 
                    data-placement="top" data-title="tooltip" title="{{ __('content.disabled_application') }}" @endif>
                </i>
            @endif
        </div>

        <div>
            <h5>
                @can('view-manage_application')
                    <a target="_blank" class="border-dashed" href="{{ route('manage-applications.show', $user->application_id) }}">
                @endcan
                    {{ Str::limit($username, 25) }}
                @can('view-manage_application')
                    </a>
                @endcan
            </h5>
            <h6 class="text-center text-lg-left small">INGOT-{{ $user->application_id }}</h6>

            <div class="slide-container d-inline-block">
                <div class="mb-2 d-flex">
                    <span style="width: 17%">
                        <div style="width:16px;height:16px;background:#83da56; border-radius:50%"></div>
                    </span>
                    <span style="width: 18%">
                        <div style="width:16px;height:16px;background:#bffd72; border-radius:50%"></div>
                    </span>
                    <span style="width: 18%">
                        <div style="width:16px;height:16px;background:#ffd852; border-radius:50%"></div>
                    </span>
                    <span style="width: 18%">
                        <div style="width:16px;height:16px;background:#fc9049; border-radius:50%"></div>
                    </span>
                    <span style="width: 19%">
                        <div style="width:16px;height:16px;background:#fd564f; border-radius:50%"></div>
                    </span>
                    <span>
                        <div style="width:16px;height:16px;background:#f9302c; border-radius:50%"></div>
                    </span>
                </div>
                <div class="relative">
                    <div class="connector"></div>
                    <input type="range" min="1" max="6" value="1" disabled class="custom-slider slider" id="myRange">
                </div>
            </div>

            <div style="margin-top: 6px">
                <span id="freeze-badge" style="display: none" class="badge badge-danger x-small  @if ($user->application->disabled_application) d-inline-block @endif">
                    {{ __('content.freeze') }}
                </span>

                <span id="flagged-badge" style="display: none" class="badge badge-danger x-small  @if ($user->application->last_flag_type) d-inline-block @endif">
                    {{ __('content.has_flagged') }}
                </span>
            </div>
        </div>
    </div>

@if ($showFlags)
            <div class="mt-1">
                <ul class="list-inline fraud-score-list small text-secondary">
                    {{-- Filled by JS --}}
                </ul>
            </div>
            <div class="card-actions text-md-right text-center mt-2">
                <a class="btn btn-sm btn-dark" href="/fraud-dashboard/{{ $user->application_id }}">{{ __('content.read_more') }}</a>
            </div>
        </div>
    </div>
</div>
@endif

<script>
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');
    var applicationId = "{{ $applicationId }}";
    var block_element;
    $(document).ready(function() {
        @if($showFlags)
            block_element = $("#user-fraud-score");
        @else
            block_element = $("#fraud-management-banner");
        @endif

        loadFraudScore();
    });

    function loadFraudScore() {
        $('.fraud-score-list li').remove();

        $.ajax({
            type: "GET",
            dataType: 'json',
            data: {
                _token: _token,
            },
            url: `${base_url}/api/fraud/user-fraud-score/${applicationId}`,
            beforeSend: function () {
                block_element.block({
                    message: '<div class="las la-circle-notch la-3x spinner text-secondary"></div>',
                    overlayCSS: {
                        backgroundColor: '#FFF',
                        cursor: 'wait',
                    },
                    css: {
                        border: 0,
                        padding: 0,
                        backgroundColor: 'none'
                    }
                });
            },
            success: function(data) {
                $(".custom-slider").val(data.fraudScore);
                var fraudList = "";
                for (var i = 0; i < data.fraudIndicators.length; i++) {
                    var parentList = $('.fraud-score-list');
                    var fraudIndicator = data.fraudIndicators[i];
                    if (fraudIndicator.effect) {
                        fraudList += `<li>- ${fraudIndicator.name}</li>`;
                    }
                }
                parentList.html(fraudList);
                block_element.unblock();
            },
            error: function () {
                block_element.unblock();
            }
        });
    }
</script>
