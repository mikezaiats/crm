<div class="col-12 col-xl-6">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.user_applications') }}</h4>
            <div class="heading-elements">
                <ul class="list-inline mb-0">
                    <li><a class="btn btn-sm btn-dark pull-right"
                            href="{{ route('manage-applications.assigned') }}">{{ __('content.recently_assigned') }}</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="card-content collapse show">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.account_type') }}</th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($assigned_apps) > 0)
                                @php $ref=1; @endphp
                                @foreach ($assigned_apps as $last_user)
                                    <tr class="pointer" onclick="redirect('{{ route('manage-applications.show', $last_user->mainUser->application_id) }}')">
                                        @php $last_user_name = $last_user->mainUser; @endphp
                                        <td>{{ $ref++ }}</td>
                                        <td>{{ $last_user_name->full_name ?? '-' }}
                                        <td>{{ $last_user->appType->display_name ?? '-' }}</td>
                                        <td>{{ $last_user_name->country->name  ?? '-' }}</td>
                                        <td>{{ $last_user->created_at ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="5">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
