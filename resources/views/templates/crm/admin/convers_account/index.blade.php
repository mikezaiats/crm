@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.convers_accounts') }}</h4>
            <div class="heading-elements">
                @can('create-app_relation')
                    <a class="btn btn-success" href="{{ route('convers-accounts.create') }}">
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
                                <th>{{ __('content.manager') }}</th>
                                <th>{{ __('content.phone_number') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($conversAccounts) > 0)
                                @php
                                    $counter = ($conversAccounts->currentpage()-1) * $conversAccounts->perpage() + 1;
                                    $access_view_manage_apps = auth()->user()->can('view-manage_application');
                                @endphp
                                @foreach ($conversAccounts as $conversAccount)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            @if($access_view_manage_apps)
                                                <a target="_blank" class="border-dashed" href="{{ route('manage-applications.show', $conversAccount->application_id) }}">
                                            @endif
                                                {{ $conversAccount->application->mainUser->fullname }}
                                            @if($access_view_manage_apps)
                                                </a>
                                            @endif
                                        </td>
                                        <td>{{ $conversAccount->phone_number }}</td>
                                        <td>{{ $conversAccount->created_at ?? '-' }}</td>
                                        <td>{{ $conversAccount->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('convers-accounts.edit', $conversAccount->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>
                                                    @can('delete-cellxpert-default-rules')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('convers-accounts.destroy', $conversAccount->id) }}"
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
                                    <td colspan="9">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $conversAccounts])
                </div>
            </div>
        </div>
    </div>

@endsection
