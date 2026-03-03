@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.request_details') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="tab-content mt-1">
                    <div role="tabpanel" class="tab-pane active">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <tr>
                                    <td>{{ __('content.webhook_name') }}</td>
                                    <td>{{ $webhookLog->webhook_name }}</td>
                                </tr>
                                <tr>
                                    <td>{{ __('content.webhook_url') }}</td>
                                    <td>{{ $webhookLog->webhook_url }}</td>
                                </tr>
                                <tr>
                                    <td>{{ __('content.response') }}</td>
                                    <td>{{ $webhookLog->response }}</td>
                                </tr>
                                <tr>
                                    <td>{{ __('content.created_at_time') }}</td>
                                    <td>{{ $webhookLog->created_at ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
