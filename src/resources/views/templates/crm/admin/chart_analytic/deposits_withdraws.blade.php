<div class="card">
    <div class="card-header">
        <h4 class="card-title">{{ __('content.transactions_chart') }}</h4>
		<div class="heading-elements">
            <ul class="nav nav-pills nav-pills-rounded chart-action float-right btn-group" role="group">
                <li class="nav-item">
                    <a data-toggle="tab"
                        data-canvas-id="deposit_chart"
                        class="nav-link charts active"
                        data-url="{{ route('charts.daily-deposits') }}"
                        data-interval="daily"
                        data-limit="30"
                        >
                        {{ __('content.daily') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a data-toggle="tab"
                    data-canvas-id="deposit_chart"
                    class="nav-link charts"
                    data-url="{{ route('charts.daily-deposits') }}"
                    data-interval="monthly"
                    >
                    {{ __('content.monthly') }}</a>
                </li>
                <li class="nav-item">
                    <a data-toggle="tab"
                    data-canvas-id="deposit_chart"
                    class="nav-link charts"
                    data-url="{{ route('charts.daily-deposits') }}"
                    data-interval="yearly"
                    >
                    {{ __('content.yearly') }}</a>
                </li>
            </ul>
        </div>
    </div>

    <div class="card-content collapse show">
        <div class="card-body">
            <div>
                <canvas class="chartjs" id="deposit_chart" height="400"></canvas>
            </div>
        </div>
    </div>
</div>
