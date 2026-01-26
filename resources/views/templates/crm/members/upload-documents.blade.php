@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    <div class="card border border-dark shadow-none">
        <div class="card-header">
            <h4 class="card-title"> {{ __('content.user_documents') }}</h4>
            <div>
                <ul class="list-inline mb-0">
                    @can('view-manage_application')
                        <li class="action-icon-3 bg-danger rounded text-center">
                            <a target="_blank"
                               href="{{ route('manage-applications.show', auth()->user()?->application_id) }}"
                               class="h-100 d-flex" data-placement="top" data-title="tooltip"
                               title="{{ __('content.user_profile') }}">
                                <i class="las las la-long-arrow-alt-left la-2x align-self-center w-100 text-white"></i>
                            </a>
                        </li>
                    @endcan
                </ul>
            </div>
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
    @php
        $user = auth()->user();
        $iso = $user->application->affiliateWebsite?->iso;
		$application_id = $user->application_id;
    @endphp

    <script>
        let idwise = IDWise.initialize({
            locale: '{{ locale() == 'fa' ? 'fa-AF' : locale() }}',
            clientKey: '{{ affiliate_config_key('idwise_client_key', $iso) }}'
        }).then((idwise) => {
            idwise.startJourney({
                mount: '#idwise-mount',
                journeyDefinitionId: '{{ affiliate_config_key('idwise_employee_upload_journey', $iso) }}',
                referenceNo: {{ $application_id }},
                eventHandlers: {
                    onFinished: function (details) {
                        window.location.href = '{{ route('profile-document') }}';
                    },
                    onJourneyCancelled: function() {
                        window.location.reload();
                    }
                }
            })
        }).catch(() => {});
    </script>
@endsection