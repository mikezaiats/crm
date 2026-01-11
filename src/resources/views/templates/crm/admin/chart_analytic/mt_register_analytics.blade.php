<div class="card">
    <div class="card-header">
        <h4 class="card-title">{{ __('content.mt_accounts_chart_by_reg_date') }}</h4>
		<div class="heading-elements">
            <ul class="nav nav-pills nav-pills-rounded chart-action float-right btn-group" role="group">
                <li class="nav-item">
                    <a data-toggle="tab"
                        data-canvas-id="mt_accounts"
                        class="nav-link charts active"
                        data-interval="daily"
                        data-url="{{ route('charts.mt-accounts') }}"
                        data-limit="30">
                        {{ __('content.daily') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a data-toggle="tab"
                    data-canvas-id="mt_accounts"
                    class="nav-link charts"
                    data-interval="monthly"
                    data-url="{{ route('charts.mt-accounts') }}">
                    {{ __('content.monthly') }}</a>
                </li>
                <li class="nav-item">
                    <a data-toggle="tab"
                    data-canvas-id="mt_accounts"
                    class="nav-link charts"
                    data-interval="yearly"
                    data-url="{{ route('charts.mt-accounts') }}">
                    {{ __('content.yearly') }}</a>
                </li>
            </ul>
        </div>
    </div>
    <div class="card-content collapse show">
        <div class="card-body">
            <div>
                <canvas class="chartjs" id="mt_accounts" height="400"></canvas>
            </div>
        </div>
    </div>
</div>
