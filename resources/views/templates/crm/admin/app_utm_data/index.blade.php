@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.utm_data') }}</h4>
            <div class="heading-elements">
                @can('create-application_utm_data')
                    <a class="btn btn-success" href="{{ route('application-utm-data.create') }}">
                        <i class="la la-plus"></i> <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
                    </a>
                @endcan
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.app_id') }}</th>
                                <th>{{ __('content.username') }}</th>
                                <th>{{ __('content.utm_medium') }}</th>
                                <th>{{ __('content.utm_source') }}</th>
                                <th>{{ __('content.utm_term') }}</th>
                                <th>{{ __('content.utm_content') }}</th>
                                <th>{{ __('content.utm_campaign') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($data) > 0)
                                @php $counter = ($data->currentpage()-1) * $data->perpage() + 1; @endphp
                                @foreach ($data as $d)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $d->application->appIdentifierId() ?? '-' }}</td>
                                        <td>{{ $d->application->mainUser->full_name ?? '-' }}</td>
                                        <td>{{ $d->medium ?? '-' }}</td>
                                        <td>{{ $d->source ?? '-' }}</td>
                                        <td>{{ $d->term ?? '-' }}</td>
                                        <td>{{ $d->content ?? '-' }}</td>
                                        <td>{{ $d->campaign ?? '-' }}</td>
                                        <td>{{ $d->created_at ?? '-' }}</td>
                                        <td>{{ $d->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('application-utm-data.show', $d->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-application_utm_data')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('application-utm-data.destroy', $d->id) }}"
                                                            data-method="DELETE">
                                                            {{ __('content.delete') }}
                                                        </a>
                                                    @endcan
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="11">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $data])
                </div>
            </div>
        </div>
    </div>

@endsection
