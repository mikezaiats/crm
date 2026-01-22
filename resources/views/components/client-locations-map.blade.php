@section('header')
    <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/jvectormap.css') }}">
@endsection

<div class="card">
    <div class="card-header">
        <h4 class="card-title">{{ __('content.locations_relating_to_client') }}</h4>
        <div class="heading-elements">
            <ul class="list-inline mb-0">
                <li>
                    <a class="charts active px-0" onclick="clientLocationsMap()" data-canvas-id="deposit-transactions">
                        <i data-placement="top" data-title="tooltip" title="{{ __('content.reload') }}" class="la la-redo-alt"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="card-content">
        <div class="card-body">
            <div class="height-300 world-map-markers"></div>
        </div>
    </div>
</div>

<script>
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');

    function clientLocationsMap() {
        $.ajax({
            type: "GET",
            dataType: 'json',
            data: {
                _token: _token,
            },
            url: base_url + '/api/fraud/client-locations-map/{{ $applicationId }}',
            success: function(data) {
                var visitorData = data.clientLocations;

                // Destroy existing map first
                $('.world-map-markers').empty();

                // Initialize new map
                $('.world-map-markers').vectorMap({
                    map: 'world_mill',
                    zoomOnScroll: false,
                    backgroundColor: 'transparent',
                    regionStyle: {
                        initial: {
                            fill: '#eee',
                        },
                    },
                    borderWidth: 1,
                    markerStyle: {
                        initial: {
                            fill: '#cd222a',
                            stroke: '#cd222a'
                        }
                    },
                    markers: visitorData
                });
            }
        });
    }

</script>

@section('footer')
    <script defer src="{{ asset_local('templates/pub/js/jvectormap.js') }}"></script>
    <script defer src="{{ asset_local('templates/pub/js/jvectormap-world-mill.js') }}"></script>
@endsection
