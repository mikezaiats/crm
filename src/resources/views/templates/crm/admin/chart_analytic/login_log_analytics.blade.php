<div class="card">
    <div class="card-header">
    <h4 class="card-title">{{ __('content.login_log_count') }}</h4>
    <div class="heading-elements">
        <ul class="list-inline mb-0">
            <li>
                <a class="charts active px-0" data-url="{{ route('charts.login-log') }}" data-canvas-id="login_log">
                    <i data-placement="top" data-title="tooltip"  title="{{ __('content.reload')}}" class="la la-redo-alt"></i>
                </a>
            </li>
        </ul>
    </div>
    </div>
    <div class="card-content collapse show">
        <div class="card-body">
            <div>
                <canvas class="chartjs" id="login_log" height="400"> </canvas>
            </div>
        </div>
    </div>
</div>
