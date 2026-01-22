<div class="card">
    <div class="card-header">
        <h4 class="card-title">
            {{ __('content.' . strtolower($type)) }} {{ __('content.viewers') }}
        </h4>
    </div>
    <div class="card-body pt-0">
        <div class="card-overflow-height">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>{{ __('content.user_name') }}</th>
                            <th>{{ __('content.role') }}</th>
                            <th>{{ __('content.viewed_at') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($viewers as $viewer)
                            <tr>
                                <td>{{ $viewer->user?->full_name ?? '' }}</td>
                                <td>{{ $viewer->user?->role?->display_name ?? '-' }}</td>
                                <td>{{ $viewer->created_at->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">
                                    {{ __('content.no_data_available') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
