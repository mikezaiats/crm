@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <a data-action="collapse">
            <div class="card-header">
                <h4 class="card-title">{{ __('content.search_filter') }}</h4>
                <div class="heading-elements">
                    <ul class="list-inline mb-0">
                        <li><i class="la la-plus"></i></li>
                    </ul>
                </div>
            </div>
        </a>
        <div class="card-content card-filters collapse {{ collapsed_filter() }}">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('third-party-logs.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="oauth_client_id"
                                    id="oauth_client_id"
                                    data-live-search-placeholder="{{ __('content.oauth_client') }}"
                                    class="form-control selectpicker"
                                    title="{{ __('content.oauth_client') }}"
                                    data-live-search="true">
                                <option value="">{{ __('content.oauth_client') }}</option>
                                @foreach($oauthClients as $client)
                                    <option
                                        value="{{$client->id}}"
                                        @selected(old('oauth_client_id' , $request->oauth_client_id) == $client->id)>
                                        {{$client->name}}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="method"
                                    id="method"
                                    class="form-control selectpicker"
                                    title="{{ __('content.method') }}"
                                    data-live-search="true">
                                <option value="">{{ __('content.method') }}</option>
                                @foreach($methods as $method)
                                    <option
                                        value="{{strtoupper($method)}}"
                                        @selected($request->get('method') == strtoupper($method))>
                                        {{strtoupper($method)}}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('ip_address') ?? '' }}"
                                   name="ip_address" placeholder="{{ __('content.ip_address') }}"
                                   class="form-control"/>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('url') ?? '' }}"
                                   name="url" placeholder="{{ __('content.url') }}"
                                   class="form-control"/>
                        </div>


                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('response_status') ?? '' }}"
                                   name="response_status" placeholder="{{ __('content.response_status') }}"
                                   class="form-control"/>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="date" value="{{ $request->get('created_at') ?? '' }}"
                                   name="created_at" placeholder="{{ __('content.created_at') }}"
                                   class="form-control"/>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                               href="{{ route('third-party-logs.index') }}">
                                <i class="la la-reply"></i> {{ __('content.reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.third_party_logs') }}</h4>
            <div class="heading-elements">
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>{{__('content.oauth_client')}}</th>
                            <th>{{__('content.method')}}</th>
                            <th>{{__('content.url')}}</th>
                            <th>{{__('content.ip_address')}}</th>
                            <th>{{__('content.response_status')}}</th>
                            <th>{{__('content.created_at')}}</th>
                            <th>{{__('content.actions') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if (count($logs) > 0)
                            @php $counter = ($logs->currentpage()-1) * $logs->perpage() + 1; @endphp
                            @foreach ($logs as $log)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $log->oauthClient?->name ?? '-' }}</td>
                                    <td>{!! $log->method_badge ?? '-' !!}</td>
                                    <td>{{ $log->url ?? '-'  }}</td>
                                    <td>{{ $log->ip_address ?? '-'  }}</td>
                                    <td>{!! $log->response_code_badge ?? '-' !!}</td>
                                    <td>{{ $log->created_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                               aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="{{ route('third-party-logs.show', $log->id) }}">
                                                    {{ __('content.show') }}
                                                </a>
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="8">{{ __('content.no_data_available') }}</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $logs])
                </div>
            </div>
        </div>
    </div>

@endsection
