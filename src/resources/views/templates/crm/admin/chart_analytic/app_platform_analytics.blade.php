<div class="card">
    <div class="card-header">
        <h4 class="card-title">{{ __('content.logins_by_platform') }}</h4>
        <div class="heading-elements">
            <div class="btn-group" role="group">
                <a class="charts active px-0"
                    data-url="{{ route('charts.app-logins-platform') }}"
                    data-canvas-id="app_platform" >
                    <i data-placement="top" data-title="tooltip" class="la la-redo-alt" data-original-title="{{ __('content.reload') }}"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="card-content collapse show">
        <div class="card-body">
            <div>
                <canvas class="chartjs" id="app_platform" height="330"></canvas>
            </div>
        </div>
    </div>
</div>
