@extends('templates.crm.layout')

@section('header')
<style>
    /* Summary stat cards */
    .error-stats {
        display: flex;
        gap: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .error-stat-card {
        flex: 1;
        min-width: 140px;
        border-radius: 8px;
        padding: 16px 20px;
        position: relative;
        overflow: hidden;
        color: #fff;
    }
    .error-stat-card::after {
        content: '';
        position: absolute;
        top: -15px;
        right: -15px;
        width: 60px;
        height: 60px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        pointer-events: none;
    }
    .error-stat-card.stat-total { background: linear-gradient(135deg, #4a5568 0%, #718096 100%); }
    .error-stat-card.stat-error { background: linear-gradient(135deg, #cc0000 0%, #e74c3c 100%); }
    .error-stat-card.stat-critical { background: linear-gradient(135deg, #721c24 0%, #a71d2a 100%); }
    .error-stat-card.stat-warning { background: linear-gradient(135deg, #e67e22 0%, #f39c12 100%); }
    .error-stat-card.stat-alert { background: linear-gradient(135deg, #856404 0%, #d4a106 100%); }
    .error-stat-card.stat-emergency { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); }
    .error-stat-count {
        font-size: 26px;
        font-weight: 700;
        line-height: 1;
    }
    .error-stat-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.85;
        margin-top: 4px;
    }

    /* Table enhancements */
    .error-log-table {
        border-collapse: separate;
        border-spacing: 0;
    }
    .error-log-table thead th {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #8898aa;
        border-bottom: 2px solid #e9ecef;
        padding: 12px 14px;
        white-space: nowrap;
    }
    .error-log-table tbody tr {
        cursor: pointer;
        transition: background 0.12s;
        border-left: 3px solid transparent;
    }
    .error-log-table tbody tr:hover {
        background: #f8f9fb;
    }
    .error-log-table tbody tr.level-error { border-left-color: #e74c3c; }
    .error-log-table tbody tr.level-critical,
    .error-log-table tbody tr.level-emergency { border-left-color: #721c24; }
    .error-log-table tbody tr.level-warning { border-left-color: #f39c12; }
    .error-log-table tbody tr.level-alert { border-left-color: #d4a106; }
    .error-log-table tbody td {
        padding: 12px 14px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
        font-size: 13px;
    }

    /* Level badge */
    .error-level-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }
    .error-level-pill.pill-error { background: #fee2e2; color: #991b1b; }
    .error-level-pill.pill-critical,
    .error-level-pill.pill-emergency { background: #f8d7da; color: #721c24; }
    .error-level-pill.pill-warning { background: #fef3c7; color: #92400e; }
    .error-level-pill.pill-alert { background: #fff3cd; color: #856404; }

    /* Message cell */
    .error-msg-text {
        font-size: 13px;
        color: #2d3748;
        line-height: 1.4;
        max-width: 380px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Table name tag */
    .error-table-tag {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 4px;
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-size: 11.5px;
        background: #f1f5f9;
        color: #475569;
        white-space: nowrap;
    }

    /* File path */
    .error-file-ref {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-size: 11.5px;
        white-space: nowrap;
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
        display: inline-block;
    }
    .error-file-ref .file-name { color: #3b82f6; }
    .error-file-ref .file-line { color: #ef4444; font-weight: 600; }

    /* Time cell */
    .error-time {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-size: 12px;
        color: #6b7280;
        white-space: nowrap;
    }

    /* View button */
    .error-view-btn {
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        color: #64748b;
        background: #fff;
        transition: all 0.15s;
        font-size: 14px;
    }
    .error-view-btn:hover {
        background: #3b82f6;
        border-color: #3b82f6;
        color: #fff;
        text-decoration: none;
    }

    /* Empty state */
    .error-empty-state {
        padding: 60px 20px;
        text-align: center;
    }
    .error-empty-state .la {
        font-size: 48px;
        color: #cbd5e1;
        margin-bottom: 12px;
    }
    .error-empty-state p {
        color: #94a3b8;
        font-size: 14px;
        margin: 0;
    }

    /* Counter cell */
    .error-row-num {
        font-size: 12px;
        color: #94a3b8;
        font-weight: 500;
    }

    /* Dark mode */
    .dark-layout .error-log-table thead th {
        color: #6b7280;
        border-bottom-color: #2d3039;
    }
    .dark-layout .error-log-table tbody tr:hover {
        background: #22252a;
    }
    .dark-layout .error-log-table tbody td {
        border-bottom-color: #2d3039;
    }
    .dark-layout .error-msg-text {
        color: #d1d5db;
    }
    .dark-layout .error-table-tag {
        background: #2d3039;
        color: #9ca3af;
    }
    .dark-layout .error-time {
        color: #6b7280;
    }
    .dark-layout .error-level-pill.pill-error { background: #451a1a; color: #fca5a5; }
    .dark-layout .error-level-pill.pill-critical,
    .dark-layout .error-level-pill.pill-emergency { background: #3b1219; color: #fda4af; }
    .dark-layout .error-level-pill.pill-warning { background: #3b2e10; color: #fcd34d; }
    .dark-layout .error-level-pill.pill-alert { background: #3b3510; color: #fde68a; }
    .dark-layout .error-view-btn {
        background: #1a1d21;
        border-color: #2d3039;
        color: #6b7280;
    }
    .dark-layout .error-view-btn:hover {
        background: #3b82f6;
        border-color: #3b82f6;
        color: #fff;
    }
    .dark-layout .error-file-ref .file-name { color: #60a5fa; }
    .dark-layout .error-file-ref .file-line { color: #f87171; }
    .dark-layout .error-empty-state .la { color: #374151; }
    .dark-layout .error-empty-state p { color: #4b5563; }
    .dark-layout .error-row-num { color: #4b5563; }
</style>
@endsection

@section('content')

    {{-- Filters --}}
    <div class="card">
        <a data-action="collapse">
            <div class="card-header">
                <h4 class="card-title">{{ __('content.search_filter') }}</h4>
                <div class="heading-elements">
                    <ul class="list-inline mb-0">
                        <li><i class="la la-plus"></i></li>
                    </ul>
                </div>
            </div>
        </a>
        <div class="card-content card-filters collapse {{ collapsed_filter() }}">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('error-log-viewer.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-2 col-lg-3 col-md-4 mb-1">
                            <select name="date" class="form-control selectpicker">
                                @foreach ($availableDates as $date)
                                    <option value="{{ $date }}"
                                        @if ($selectedDate === $date) selected @endif>{{ $date }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-2 col-lg-3 col-md-4 mb-1">
                            <select name="level" class="form-control selectpicker">
                                <option value="">- {{ __('content.level') }} -</option>
                                @foreach ($levels as $level)
                                    <option value="{{ $level }}"
                                        @if ($request->get('level') === $level) selected @endif>{{ $level }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-2 col-lg-3 col-md-4 mb-1">
                            <select name="table_name" class="form-control selectpicker">
                                <option value="">- {{ __('content.table_name') }} -</option>
                                @foreach ($tableNames as $tableName)
                                    <option value="{{ $tableName }}"
                                        @if ($request->get('table_name') === $tableName) selected @endif>{{ $tableName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-2 col-lg-3 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('user_id') ?? '' }}" name="user_id"
                                placeholder="{{ __('content.user_id') }}" class="form-control" />
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('search') ?? '' }}" name="search"
                                placeholder="{{ __('content.search') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('error-log-viewer.index') }}">
                                <i class="la la-reply"></i> {{ __('content.reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Summary stats --}}
    @if ($total > 0)
        <div class="error-stats">
            <div class="error-stat-card stat-total">
                <div class="error-stat-count">{{ $total }}</div>
                <div class="error-stat-label">Total</div>
            </div>
            @if (($levelCounts['ERROR'] ?? 0) > 0)
                <div class="error-stat-card stat-error">
                    <div class="error-stat-count">{{ $levelCounts['ERROR'] }}</div>
                    <div class="error-stat-label">Errors</div>
                </div>
            @endif
            @if (($levelCounts['CRITICAL'] ?? 0) > 0)
                <div class="error-stat-card stat-critical">
                    <div class="error-stat-count">{{ $levelCounts['CRITICAL'] }}</div>
                    <div class="error-stat-label">Critical</div>
                </div>
            @endif
            @if (($levelCounts['WARNING'] ?? 0) > 0)
                <div class="error-stat-card stat-warning">
                    <div class="error-stat-count">{{ $levelCounts['WARNING'] }}</div>
                    <div class="error-stat-label">Warnings</div>
                </div>
            @endif
            @if (($levelCounts['ALERT'] ?? 0) > 0)
                <div class="error-stat-card stat-alert">
                    <div class="error-stat-count">{{ $levelCounts['ALERT'] }}</div>
                    <div class="error-stat-label">Alerts</div>
                </div>
            @endif
            @if (($levelCounts['EMERGENCY'] ?? 0) > 0)
                <div class="error-stat-card stat-emergency">
                    <div class="error-stat-count">{{ $levelCounts['EMERGENCY'] }}</div>
                    <div class="error-stat-label">Emergency</div>
                </div>
            @endif
        </div>
    @endif

    {{-- Error log table --}}
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Error Log Viewer
                @if ($selectedDate)
                    <small class="text-muted">({{ $selectedDate }})</small>
                @endif
            </h4>
        </div>
        <div class="card-content">
            <div class="card-body p-0">
                @if ($entries->count() > 0)
                    <div class="table-responsive">
                        <table class="table error-log-table mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">#</th>
                                    <th>{{ __('content.time') }}</th>
                                    <th>{{ __('content.level') }}</th>
                                    <th>{{ __('content.message') }}</th>
                                    <th>{{ __('content.table_name') }}</th>
                                    <th>{{ __('content.user_id') }}</th>
                                    <th>{{ __('content.file') }}</th>
                                    <th style="width: 50px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $counter = ($entries->currentpage()-1) * $entries->perpage() + 1; @endphp
                                @foreach ($entries as $key => $entry)
                                    @php
                                        $entryLevel = strtolower($entry['level'] ?? 'error');
                                        $entryIndex = ($entries->currentpage()-1) * $entries->perpage() + $key;
                                        $viewUrl = route('error-log-viewer.show', [$selectedDate, $entryIndex]);
                                        $timeOnly = isset($entry['timestamp']) ? \Carbon\Carbon::parse($entry['timestamp'])->format('H:i:s') : '-';
                                    @endphp
                                    <tr class="level-{{ $entryLevel }}" data-href="{{ $viewUrl }}">
                                        <td><span class="error-row-num">{{ $counter++ }}</span></td>
                                        <td><span class="error-time">{{ $timeOnly }}</span></td>
                                        <td>
                                            <span class="error-level-pill pill-{{ $entryLevel }}">
                                                {{ $entry['level'] ?? '-' }}
                                            </span>
                                        </td>
                                        <td><span class="error-msg-text" title="{{ $entry['message'] ?? '' }}">{{ Str::limit($entry['message'] ?? '-', 90) }}</span></td>
                                        <td>
                                            @if (isset($entry['table_name']))
                                                <span class="error-table-tag">{{ $entry['table_name'] }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>{{ $entry['user_id'] ?? '-' }}</td>
                                        <td>
                                            @if (isset($entry['file']))
                                                <span class="error-file-ref" title="{{ $entry['file'] }}:{{ $entry['line'] ?? '?' }}">
                                                    <span class="file-name">{{ Str::limit($entry['file'], 40) }}</span><span class="file-line">:{{ $entry['line'] ?? '?' }}</span>
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a class="error-view-btn" href="{{ $viewUrl }}" onclick="event.stopPropagation();">
                                                <i class="la la-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-2 py-1">
                        @include('templates.pub.paginator', ['model' => $entries])
                    </div>
                @else
                    <div class="error-empty-state">
                        <i class="la la-check-circle d-block"></i>
                        <p>{{ __('content.no_data_available') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    $(function() {
        $('.error-log-table tbody tr[data-href]').on('click', function() {
            window.location.href = $(this).data('href');
        });
    });
</script>
@endsection
