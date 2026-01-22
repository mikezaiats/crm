@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.api_key_access_event') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="edit-app-relations" class="form-horizontal">
                    <div class="form-body">
                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="api_key">{{ __('content.api_key') }}</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" disabled
                                    value="{{ $api_access_event->apiKey->name ?? '-' }}" />
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="ip_address">{{ __('content.ip_address') }}</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" disabled
                                    value="{{ $api_access_event->ip_address ?? '-' }}" />
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="url">{{ __('content.url') }}</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" disabled
                                    value="{{ $api_access_event->url ?? '-' }}" />
                            </div>
                        </div>

                        @if ($api_access_event->request && count($api_access_event->request) > 0)
                            <div class="form-group row">
                                <label class="col-md-3 label-control" for="url">{{ __('content.request') }}</label>
                                <div class="col-md-9">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <td class="w-25">{{ __('content.key') }}</td>
                                                <td>{{ __('content.value') }}</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($api_access_event->request as $r_key => $r_value)
                                                <tr>
                                                    <td>{{ $r_key }}</td>
                                                    <td>{{ $r_value }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
