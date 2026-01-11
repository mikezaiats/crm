@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.internal_requests') }}</h4>
            <div class="heading-elements">
                @can('create-internal_requests')
                    <a class="btn btn-success" href="{{ route('internal-requests.create') }}">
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
                                <th>{{ __('content.request_type') }}</th>
                                <th>{{ __('content.role') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($internal_requests) > 0)
                                @php $counter = ($internal_requests->currentpage()-1) * $internal_requests->perpage() + 1; @endphp
                                @foreach ($internal_requests as $request)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $request->orderType->name }}</td>
                                        <td>{{ $request->role->name ?? '-' }}</td>
                                        <td>
                                            @if ($request->status == \App\Models\InternalRequest::STATUS_ENABLED)
                                                <span class="badge badge-outline-success">{{ __('content.enabled') }}</span>
                                            @elseif($request->status == \App\Models\InternalRequest::STATUS_DISABLED)
                                                <span class="badge badge-outline-danger">{{ __('content.disabled') }}</span>
                                            @else
                                                <span class="badge badge-outline-secondary">{{ __('content.none') }}</span>
                                            @endif
                                        </td>

                                        <td>{{ $request->created_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('internal-requests.show', $request->id) }}">{{ __('content.show') }}
                                                    </a>
                                                    @can('delete-internal_requests')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('internal-requests.destroy', $request->id) }}"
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
                                    <td colspan="6">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $internal_requests])
                </div>
            </div>
        </div>
    </div>

@endsection
