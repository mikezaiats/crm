<div class="card border border-dark shadow-none">
    <div class="card-header">
        <h4 class="card-title">{{ __('content.affiliate_link_chart') }}</h4>
        <div class="heading-elements">
            <ul class="nav nav-pills nav-pills-rounded chart-action float-right btn-group" role="group">
                <li class="nav-item">
                    <a data-toggle="tab"
                        data-canvas-id="aff_links"
                        class="nav-link charts active"
                        data-interval="daily"
                        data-limit="30"
                        data-url="{{ route('charts.aff-links', ['application_id' => $application->id, 'add_views'=>'1']) }}"
                        >{{ __('content.daily') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a data-toggle="tab"
                    data-canvas-id="aff_links"
                    class="nav-link charts"
                    data-interval="monthly"
                    data-url="{{ route('charts.aff-links' ,['application_id' => $application->id, 'add_views'=>'1']) }}"
                    >{{ __('content.monthly') }}</a>
                </li>
                <li class="nav-item">
                    <a data-toggle="tab"
                    data-canvas-id="aff_links"
                    class="nav-link charts"
                    data-interval="yearly"
                    data-url="{{ route('charts.aff-links', ['application_id' => $application->id, 'add_views'=>'1']) }}"
                    >{{ __('content.yearly') }}</a>
                </li>
            </ul>
        </div>
    </div>
    <div class="card-content collapse show">
        <div class="card-body">
            <div class="chart-container">
                <div>
                    <canvas class="chartjs" id="aff_links" height="330"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
