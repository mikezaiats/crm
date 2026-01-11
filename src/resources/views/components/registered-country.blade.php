<div class="card bgi-card">
    <div class="card-body bgi country">
        <ul class="list-inline mb-0 text-right custom-position">
            <li>
                <a class="charts active px-0" onclick="registeredCountry()">
                    <i data-placement="top" data-title="tooltip" title="{{ __('content.reload') }}" class="la la-redo-alt"></i>
                </a>
            </li>
        </ul>

        <h5 class="mb-0">{{ __('content.registered_country') }}</h5>
        <h6 id="registered-country-score" class="font-weight-bold mb-1"></h6>

        <h5 class="mb-0">{{ __('content.country_fraud_rating') }}</h5>
        <h6 id="country-risk-level" class="mb-0 font-weight-bold"></h6>
    </div>
</div>

<script>
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');

    function registeredCountry() {
        $.ajax({
            type: "GET",
            dataType: 'json',
            data: {
                _token: _token,
            },
            url: base_url + '/api/fraud/registered-country/{{ $applicationId }}',
            success: function(data) {
                $("#registered-country-score").text(data?.registeredCountry?.name);
                switch (data.registeredCountry?.risk_levels[0]?.risk_level) {
                    case '1':
                        $("#country-risk-level").text("Low");
                        $("#country-risk-level").css("color", "#83da56");
                        break;
                    case '2':
                        $("#country-risk-level").text("Medium");
                        $("#country-risk-level").css("color", "#ffd852")
                        break;
                    case '3':
                        $("#country-risk-level").text("High");
                        $("#country-risk-level").css("color", "#fd564f");
                        break;
                    case '4':
                        $("#country-risk-level").text("Very High");
                        $("#country-risk-level").css("color", "#f9302c");
                        break;
                    default:
                        $("#country-risk-level").text("Not Available");
                        $("#country-risk-level").css("color", "#dc3545");
                        break;
                }
            }
        });
    }
</script>
