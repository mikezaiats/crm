<div class="card bgi-card">
    <div class="card-body bgi ip-address">
        <ul class="list-inline mb-0 text-right custom-position">
            <li>
                <a class="charts active px-0" onclick="registeredIpAddress()">
                    <i data-placement="top" data-title="tooltip" title="{{ __('content.reload') }}" class="la la-redo-alt"></i>
                </a>
            </li>
        </ul>

        <h5>{{ __('content.reg_ip_address') }}</h5>
        <h6 id="registered-ip-score" class="font-weight-bold text-info"></h6>
    </div>
</div>

<script>
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');

    function registeredIpAddress() {
        $.ajax({
            type: "GET",
            dataType: 'json',
            data: {
                _token: _token,
            },
            url: base_url + '/api/fraud/registered-ip-address/{{ $applicationId }}',
            success: function(data) {
                $("#registered-ip-score").text(data.registeredIpAddress ?? 'Not Available')
            }
        });
    }
</script>
