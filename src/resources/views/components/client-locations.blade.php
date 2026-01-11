<div class="card bgi-card">
    <div class="card-body bgi location">
        <ul class="list-inline mb-0 text-right custom-position">
            <li>
                <a class="charts active px-0" onclick="clientLocations()">
                    <i data-placement="top" data-title="tooltip" title="{{ __('content.reload') }}"  class="la la-redo-alt"></i>
                </a>
            </li>
        </ul>
        <h5>{{ __('content.client_locations') }}</h5>
        <h6 id="client-locations-score" class="mb-0 font-weight-bold text-danger"></h6>
    </div>
</div>

<script>
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');

    function clientLocations() {
        $.ajax({
            type: "GET",
            dataType: 'json',
            data: {
                _token: _token,
            },
            url: base_url + '/api/fraud/client-locations/{{ $applicationId }}',
            success: function(data) {
                $('#client-locations-score').text(data.clientLocations);
            }
        });
    }
</script>
