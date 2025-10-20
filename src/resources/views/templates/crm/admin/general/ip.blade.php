@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.key') }}</th>
                                <th>{{ __('content.value') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $counter = 1 @endphp
                            @foreach ($data as $d)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $d }}</td>
                                    <td>{{ $request->server->get($d) ?? '-' }}</td>
                                </tr>
                            @endforeach
                            <tr>
                                <td>{{ $counter }}</td>
                                <td>ADJUSTED_SENDER_IP</td>
                                <td>{{ remote_ip_address() ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
