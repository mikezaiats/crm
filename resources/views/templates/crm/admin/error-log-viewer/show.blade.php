@extends('templates.crm.layout')

@php
    $level = $entry['level'] ?? 'ERROR';
    $levelConfig = match($level) {
        'CRITICAL', 'EMERGENCY' => ['icon' => 'la-skull-crossbones', 'gradient' => 'linear-gradient(135deg, #721c24 0%, #a71d2a 100%)'],
        'ALERT' => ['icon' => 'la-bell', 'gradient' => 'linear-gradient(135deg, #856404 0%, #d4a106 100%)'],
        'WARNING' => ['icon' => 'la-exclamation-triangle', 'gradient' => 'linear-gradient(135deg, #e67e22 0%, #f39c12 100%)'],
        default => ['icon' => 'la-times-circle', 'gradient' => 'linear-gradient(135deg, #cc0000 0%, #e74c3c 100%)'],
    };
@endphp

@section('header')
<style>
    .error-detail-header {
        background: {{ $levelConfig['gradient'] }};
        border-radius: 8px 8px 0 0;
        padding: 24px 28px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .error-detail-header::before {
        content: '';
        position: absolute;
        top: -20px;
        right: -20px;
        width: 120px;
        height: 120px;
        background: rgba(255,255,255,0.08);
        border-radius: 50%;
        pointer-events: none;
    }
    .error-detail-header .error-level-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255,255,255,0.2);
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        backdrop-filter: blur(4px);
    }
    .error-detail-header .error-message {
        font-size: 17px;
        font-weight: 500;
        margin-top: 14px;
        line-height: 1.5;
        word-break: break-word;
    }
    .error-detail-header .error-timestamp {
        font-size: 13px;
        opacity: 0.8;
        margin-top: 8px;
    }
    .error-detail-card {
        border: none;
        border-radius: 8px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        overflow: hidden;
        background: #fff;
    }
    .error-meta-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 0;
    }
    .error-meta-item {
        padding: 16px 24px;
        border-bottom: 1px solid #f0f0f0;
        border-right: 1px solid #f0f0f0;
    }
    .error-meta-item:hover {
        background: #fafbfc;
    }
    .error-meta-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #8898aa;
        margin-bottom: 6px;
    }
    .error-meta-value {
        font-size: 14px;
        font-weight: 500;
        color: #2d3748;
        word-break: break-all;
    }
    .error-meta-value .la {
        margin-right: 4px;
        color: #8898aa;
    }
    .error-section {
        border-top: 2px solid #f0f0f0;
    }
    .error-section-header {
        padding: 14px 24px;
        background: #f8f9fb;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #4a5568;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        user-select: none;
        transition: background 0.15s;
    }
    .error-section-header:hover {
        background: #edf0f5;
    }
    .error-section-header .la {
        margin-right: 8px;
        font-size: 16px;
    }
    .error-section-header .toggle-icon {
        transition: transform 0.2s;
    }
    .error-section-header.collapsed .toggle-icon {
        transform: rotate(-90deg);
    }
    .error-file-origin {
        padding: 18px 24px;
        background: #1e1e2e;
        color: #cdd6f4;
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .error-file-origin .file-path {
        color: #89b4fa;
    }
    .error-file-origin .file-line {
        color: #f38ba8;
        font-weight: 600;
    }
    .error-trace-list {
        list-style: none;
        padding: 0;
        margin: 0;
        background: #1e1e2e;
    }
    .error-trace-list li {
        padding: 10px 24px 10px 48px;
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-size: 12.5px;
        color: #a6adc8;
        border-top: 1px solid rgba(255,255,255,0.04);
        position: relative;
        transition: background 0.15s;
    }
    .error-trace-list li:hover {
        background: rgba(255,255,255,0.04);
    }
    .error-trace-list li::before {
        content: attr(data-index);
        position: absolute;
        left: 16px;
        color: #585b70;
        font-size: 11px;
        font-weight: 600;
        min-width: 20px;
        text-align: right;
    }
    .error-trace-list .trace-file {
        color: #89b4fa;
    }
    .error-trace-list .trace-line {
        color: #f38ba8;
    }
    .error-request-pre {
        background: #1e1e2e;
        color: #cdd6f4;
        padding: 18px 24px;
        margin: 0;
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-size: 13px;
        line-height: 1.6;
        white-space: pre-wrap;
        word-break: break-word;
        border: none;
        border-radius: 0;
    }
    .error-request-pre .json-key { color: #89b4fa; }
    .error-request-pre .json-string { color: #a6e3a1; }
    .error-request-pre .json-number { color: #fab387; }
    .error-request-pre .json-bool { color: #cba6f7; }
    .error-request-pre .json-null { color: #585b70; font-style: italic; }
    .error-debug-pre {
        background: #fffbeb;
        border: 1px solid #fde68a;
        color: #92400e;
        padding: 18px 24px;
        margin: 0;
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-size: 13px;
        line-height: 1.6;
        white-space: pre-wrap;
        word-break: break-word;
        border-radius: 0;
    }
    .error-back-btn {
        border-radius: 6px;
        padding: 6px 18px;
        font-size: 13px;
        font-weight: 500;
        border: 1px solid rgba(255,255,255,0.3);
        color: #fff;
        background: rgba(255,255,255,0.1);
        transition: all 0.15s;
        text-decoration: none;
    }
    .error-back-btn:hover {
        background: rgba(255,255,255,0.2);
        color: #fff;
        text-decoration: none;
    }
    .error-empty-trace {
        padding: 24px;
        text-align: center;
        color: #a0aec0;
        font-size: 13px;
        font-style: italic;
        background: #f8f9fb;
    }

    /* Dark mode overrides */
    .dark-layout .error-detail-card {
        background: #1a1d21;
        box-shadow: 0 2px 12px rgba(0,0,0,0.3);
    }
    .dark-layout .error-meta-item {
        border-bottom-color: #2d3039;
        border-right-color: #2d3039;
    }
    .dark-layout .error-meta-item:hover {
        background: #22252a;
    }
    .dark-layout .error-meta-label {
        color: #6b7280;
    }
    .dark-layout .error-meta-value {
        color: #d1d5db;
    }
    .dark-layout .error-meta-value .la {
        color: #6b7280;
    }
    .dark-layout .error-section {
        border-top-color: #2d3039;
    }
    .dark-layout .error-section-header {
        background: #1e2127;
        color: #9ca3af;
    }
    .dark-layout .error-section-header:hover {
        background: #252830;
    }
    .dark-layout .error-file-origin {
        background: #13151a;
    }
    .dark-layout .error-trace-list {
        background: #13151a;
    }
    .dark-layout .error-trace-list li {
        border-top-color: rgba(255,255,255,0.03);
    }
    .dark-layout .error-trace-list li:hover {
        background: rgba(255,255,255,0.03);
    }
    .dark-layout .error-request-pre {
        background: #13151a;
    }
    .dark-layout .error-debug-pre {
        background: #2a2518;
        border-color: #4a3f20;
        color: #e5c07b;
    }
    .dark-layout .error-empty-trace {
        background: #1e2127;
        color: #6b7280;
    }
    .dark-layout .error-back-btn {
        border-color: rgba(255,255,255,0.2);
    }
</style>
@endsection

@section('content')

    <div class="error-detail-card">
        {{-- Header --}}
        <div class="error-detail-header">
            <div class="d-flex align-items-center justify-content-between" style="position: relative; z-index: 1;">
                <span class="error-level-badge">
                    <i class="la {{ $levelConfig['icon'] }}"></i>
                    {{ $level }}
                </span>
                <a class="error-back-btn" href="{{ route('error-log-viewer.index', ['date' => $date]) }}">
                    <i class="la la-arrow-left"></i> {{ __('content.back') }}
                </a>
            </div>
            <div class="error-message">{{ $entry['message'] ?? 'Unknown error' }}</div>
            <div class="error-timestamp">
                <i class="la la-clock"></i> {{ $entry['timestamp'] ?? '-' }}
            </div>
        </div>

        {{-- Meta grid --}}
        <div class="error-meta-grid">
            @if (isset($entry['table_name']))
                <div class="error-meta-item">
                    <div class="error-meta-label">{{ __('content.table_name') }}</div>
                    <div class="error-meta-value"><i class="la la-database"></i>{{ $entry['table_name'] }}</div>
                </div>
            @endif
            @if (isset($entry['user_id']))
                <div class="error-meta-item">
                    <div class="error-meta-label">{{ __('content.user_id') }}</div>
                    <div class="error-meta-value"><i class="la la-user"></i>{{ $entry['user_id'] }}</div>
                </div>
            @endif
            @if (isset($entry['application_id']))
                <div class="error-meta-item">
                    <div class="error-meta-label">{{ __('content.application_id') }}</div>
                    <div class="error-meta-value"><i class="la la-file-alt"></i>{{ $entry['application_id'] }}</div>
                </div>
            @endif
            @if (isset($entry['ip_address']))
                <div class="error-meta-item">
                    <div class="error-meta-label">{{ __('content.ip_address') }}</div>
                    <div class="error-meta-value"><i class="la la-globe"></i>{{ $entry['ip_address'] }}</div>
                </div>
            @endif
            @if (isset($entry['url']))
                <div class="error-meta-item">
                    <div class="error-meta-label">{{ __('content.url') }}</div>
                    <div class="error-meta-value"><i class="la la-link"></i>{{ $entry['url'] }}</div>
                </div>
            @endif
        </div>

        {{-- File origin --}}
        @if (isset($entry['file']))
            <div class="error-section">
                <div class="error-file-origin">
                    <i class="la la-file-code" style="font-size: 18px; color: #89b4fa;"></i>
                    <span>
                        <span class="file-path">{{ $entry['file'] }}</span><span class="file-line">:{{ $entry['line'] ?? '?' }}</span>
                    </span>
                </div>
            </div>
        @endif

        {{-- Stack trace --}}
        @if (!empty($entry['trace']))
            <div class="error-section">
                <div class="error-section-header" data-toggle="collapse" data-target="#trace-section">
                    <span><i class="la la-layer-group"></i> Stack Trace ({{ count($entry['trace']) }} frames)</span>
                    <i class="la la-angle-down toggle-icon"></i>
                </div>
                <div id="trace-section" class="collapse show">
                    <ul class="error-trace-list">
                        @foreach ($entry['trace'] as $i => $frame)
                            @php
                                $parts = preg_match('/^(.+):(\d+)$/', $frame, $m) ? [$m[1], $m[2]] : [$frame, null];
                            @endphp
                            <li data-index="#{{ $i }}">
                                <span class="trace-file">{{ $parts[0] }}</span>@if($parts[1])<span class="trace-line">:{{ $parts[1] }}</span>@endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @elseif (!isset($entry['file']))
            <div class="error-section">
                <div class="error-section-header">
                    <span><i class="la la-layer-group"></i> Stack Trace</span>
                </div>
                <div class="error-empty-trace">No stack trace available for this entry</div>
            </div>
        @endif

        {{-- Request data --}}
        @if (!empty($entry['request']))
            <div class="error-section">
                <div class="error-section-header" data-toggle="collapse" data-target="#request-section">
                    <span><i class="la la-exchange-alt"></i> Request Data</span>
                    <i class="la la-angle-down toggle-icon"></i>
                </div>
                <div id="request-section" class="collapse show">
                    @if (is_array($entry['request']))
                        <pre class="error-request-pre" id="request-json"></pre>
                    @else
                        <pre class="error-request-pre">{{ $entry['request'] }}</pre>
                    @endif
                </div>
            </div>
        @endif

        {{-- Debug --}}
        @if (isset($entry['debug']))
            <div class="error-section">
                <div class="error-section-header" data-toggle="collapse" data-target="#debug-section">
                    <span><i class="la la-bug"></i> Debug Info</span>
                    <i class="la la-angle-down toggle-icon"></i>
                </div>
                <div id="debug-section" class="collapse show">
                    <pre class="error-debug-pre">{{ is_array($entry['debug']) ? json_encode($entry['debug'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : $entry['debug'] }}</pre>
                </div>
            </div>
        @endif
    </div>

@endsection

@section('scripts')
<script>
    $(function() {
        $('.error-section-header[data-toggle="collapse"]').on('click', function() {
            $(this).toggleClass('collapsed');
        });

        @if (!empty($entry['request']) && is_array($entry['request']))
            var requestData = @json($entry['request']);
            var jsonStr = JSON.stringify(requestData, null, 2);
            var highlighted = jsonStr
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                .replace(/"([^"]+)"(\s*:)/g, '<span class="json-key">"$1"</span>$2')
                .replace(/:\s*"([^"]*)"/g, ': <span class="json-string">"$1"</span>')
                .replace(/:\s*(\d+\.?\d*)/g, ': <span class="json-number">$1</span>')
                .replace(/:\s*(true|false)/g, ': <span class="json-bool">$1</span>')
                .replace(/:\s*(null)/g, ': <span class="json-null">$1</span>');
            $('#request-json').html(highlighted);
        @endif
    });
</script>
@endsection
