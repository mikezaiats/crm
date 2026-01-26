@extends('templates.crm.layout')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">
                @can('view-manage_application')
                    <a target="_blank"
                        href="{{ route('manage-applications.show', $application->id) }}"
                        class="btn btn-dark btn-sm mr-1"
                        data-placement="top"
                        data-title="tooltip"
                        title="{{ __('content.user_profile') }}">
                        <i class="las las la-long-arrow-alt-left la-2x text-white"></i>
                    </a>
                @endcan
                {{ __('content.idwise_portal') }}
            </h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="setup-content">
                    <div class="form-group row">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <div id="idwise-mount"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
		var applicationId = @json($application->id);
        var localeSetting = @json(locale() === 'fa' ? 'fa-AF' : locale());
        var iso = @json("{$application?->affiliateWebsite?->iso}");
        var isLocalEnv = @json(is_local_env());
        var clientKey = @json(affiliate_config_key('idwise_client_key', $application?->affiliateWebsite?->iso ?? 'global'));
        var journeyDefinitionId = @json(affiliate_config_key('idwise_employee_upload_journey', $application?->affiliateWebsite?->iso));

        IDWise.initialize({
            locale: localeSetting,
            clientKey: clientKey
        }).then((idwise) => {
            idwise.startJourney({
                mount: '#idwise-mount',
                journeyDefinitionId: journeyDefinitionId,
                referenceNo: applicationId,
                eventHandlers: {
                    onFinished: function (details) {
                        window.location.href = "{{ route('manage-applications.show', [$application->id, 'application-information']) }}";
                    },
                    onJourneyCancelled: function () {
                        window.location.href = "{{ route('manage-applications.show', [$application->id, 'application-information']) }}";
                    },
                }
            })
        }).catch(error => {
            console.error('IDWise initialization failed:', error);
            alert('An error occurred while initializing the document upload process. Please try again.');
        });
    </script>
@endsection

@section('footer')
    <script src="https://releases.idwise.com/websdk/latest/idwise.min.js"></script>
@endsection
