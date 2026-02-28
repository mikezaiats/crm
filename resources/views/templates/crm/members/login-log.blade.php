@extends('templates.crm.client-layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.login_log') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.user_name') }}</th>
                                <th>{{ __('content.browser') }}</th>
                                <th>{{ __('content.platform') }}</th>
                                <th>{{ __('content.ip_address') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($login_log) > 0)
                                @php $i=0; @endphp
                                @foreach ($login_log as $log)
                                    <tr>
                                        <td>{{ ++$i }}</td>
                                        <td>{{ $log->user->first_name }} {{ $log->user->last_name }}</td>
                                        <td>
                                            @if (strtolower($log->browser) == 'chrome')
                                                <i class="lab la-chrome"></i>
                                            @elseif (strtolower($log->browser) == 'firefox')
                                                <i class="lab la-firefox"></i>
                                            @elseif (strtolower($log->browser) == 'safari')
                                                <i class="lab la-safari"></i>
                                            @elseif (strtolower($log->browser) == 'opera')
                                                <i class="lab la-opera"></i>
                                            @elseif (strtolower($log->browser) == 'facebook')
                                                <i class="lab facebook-f"></i>
                                            @elseif (strtolower($log->browser) == 'yandex')
                                                <i class="lab la-yandex-international"></i>
                                            @else
                                                <i class="lab la-internet-explorer"></i>
                                            @endif
                                            {{ $log->browser }} {{ $log->version }}
                                        </td>
                                        <td>
                                            @if (strtolower($log->platform) == 'windows')
                                                <i class="lab la-windows"></i>
                                            @elseif (strtolower($log->platform) == 'chrome os')
                                                <i class="lab la-chrome"></i>
                                            @elseif (in_array(strtolower($log->platform), ['ios', 'mac']))
                                                <i class="lab la-apple"></i>
                                            @elseif (strtolower($log->platform) == 'android')
                                                <i class="lab la-android"></i>
                                            @elseif (strtolower($log->platform) == 'ubuntu')
                                                <i class="lab la-ubuntu"></i>
                                            @elseif (strtolower($log->platform) == 'fedora')
                                                <i class="lab la-fedora"></i>
                                            @elseif (strtolower($log->platform) == 'redhat')
                                                <i class="lab la-redhat"></i>
                                            @elseif (strtolower($log->platform) == 'suse')
                                                <i class="lab la-suse"></i>
                                            @elseif (strtolower($log->platform) == 'centos')
                                                <i class="lab la-centos"></i>
                                            @elseif (strtolower($log->platform) == 'gnu/linux')
                                                <i class="lab la-linux"></i>
                                            @endif
                                            {{ $log->platform }}
                                        </td>
                                        <td>{{ $log->ip_address }}</td>
                                        <td>{{ $log->created_at ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $login_log])
                </div>
            </div>
        </div>
    </div>

@endsection
