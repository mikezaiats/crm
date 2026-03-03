@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.show_third_party_log')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead>
                        <tr>
                            <th class="w-20">{{ __('content.key') }}</th>
                            <th>{{ __('content.value') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <th>{{ __('content.id') }}</th>
                            <td>{{ $log->id }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('content.request_id') }}</th>
                            <td>{{ $log->request_id }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('content.created_at') }}</th>
                            <td>{{ $log->created_at ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('content.oauth_client') }}</th>
                            <td>{{ $log->oauthClient?->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('content.method') }}</th>
                            <td>{!! $log->method_badge !!}</td>
                        </tr>
                        <tr>
                            <th>{{ __('content.response_status') }}</th>
                            <td>{!! $log->response_code_badge !!}</td>
                        </tr>
                        <tr>
                            <th>{{ __('content.url') }}</th>
                            <td>{{ $log->url }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('content.ip_address') }}</th>
                            <td>{{ $log->ip_address }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('content.request_body') }}</th>
                            <td>{!! recursive_array_list_print($log->request_body) !!}</td>
                        </tr>
                        <tr>
                            <th>{{ __('content.request_headers') }}</th>
                            <td>{!! recursive_array_list_print($log->request_headers) !!}</td>
                        </tr>
                        <tr>
                            <th>{{ __('content.response') }}</th>
                            <td>{!! recursive_array_list_print($log->response) !!}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
