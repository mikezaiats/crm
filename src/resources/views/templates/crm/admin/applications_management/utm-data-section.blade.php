<div class="card">
    <div class="card-header">
        <h4 class="card-title">{{ __('content.utm_data') }}</h4>
        <div class="heading-elements">
            @if($utm_data && auth()->user()->can('edit-application_utm_data'))
                <a class="btn btn-dark" href="{{ route('application-utm-data.show', $utm_data->id) }}">
                    <i class="la la-pen"></i> <span class="d-lg-inline-block d-none">{{ __('content.edit') }}</span>
                </a>
            @elseif(auth()->user()->can('create-application_utm_data'))
                <a class="btn btn-success" href="{{ route('application-utm-data.create', ['app_id' => $application->id]) }}">
                    <i class="la la-plus"></i> <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
                </a>
            @endif
        </div>
    </div>
    <div class="card-content">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('content.key') }}</th>
                            <th>{{ __('content.value') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $utm_data = $utm_data->utm_data ?? null;
                        @endphp
                        @if ($utm_data && is_array($utm_data))
                            @foreach ($utm_data as $key => $value)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ str_replace('_', ' ', $key) }}</td>
                                    @if($key == 'referer')
                                        <td>
                                            <a href="{{ $value }}" target="_blank">
                                                {{ $value }} <i class="la la-lg la-external-link"></i>
                                            </a>
                                        </td>
                                    @else
                                        <td>{{ $value }}</td>
                                    @endif
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="3">{{ __('content.no_data_available') }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
