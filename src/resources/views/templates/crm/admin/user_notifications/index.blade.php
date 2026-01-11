@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.notifications') }}</h4>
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
                                <th>{{ __('content.title') }}</th>
                                <th>{{ __('content.message') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $counter = ($notifications->currentpage()-1) * $notifications->perpage() + 1; @endphp
                            @if (count($notifications) > 0)
                                @foreach ($notifications as $notification)
                                    <tr onclick="redirect('{{ route('read-notification-redirect', [$notification->id]) }}')"
                                        class="pointer @if ($notification->read_at) table-dark text-dark @endif">
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            @if ($notification->data['link'])
                                                <a class="border-dashed" target="_blank"
                                                    href="{{ $notification->data['link'] }}">
                                                    @if (!$notification->read_at)
                                                        *
                                                    @endif{{ $notification->data['title'] }}
                                                </a>
                                            @else
                                                @if (!$notification->read_at)
                                                    *
                                                @endif {{ $notification->data['title'] }}
                                            @endif
                                        </td>
                                        <td>{{ $notification->data['message'] }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="3">
                                        {{ __('content.no_data_available') }}
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $notifications])
                </div>
            </div>
        </div>
    </div>

@endsection
