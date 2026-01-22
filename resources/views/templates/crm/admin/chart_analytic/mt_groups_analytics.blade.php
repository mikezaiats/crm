<div class="card">
    <div class="card-header">
        <h4 class="card-title">{{ __('content.mt_accounts_chart_by_group') }}</h4>
        <div class="heading-elements">
            <div class="btn-group" role="group">
                <a class="charts active px-0"
                    data-url="{{ route('charts.mt-groups-analytics') }}"
                    data-canvas-id="mt_groups" >
                    <i data-placement="top" data-title="tooltip" class="la la-redo-alt" data-original-title="{{ __('content.reload') }}"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="card-content collapse show">
        <div class="card-body">
            <div>
                <canvas class="chartjs" id="mt_groups" height="400"></canvas>
            </div>
        </div>
    </div>
</div>
