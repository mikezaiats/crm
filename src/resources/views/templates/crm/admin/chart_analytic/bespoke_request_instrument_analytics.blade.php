<div class="card">
    <div class="card-header">
        <h4 class="card-title">{{ __('content.user_request_by_instrument') }}</h4>
        <div class="heading-elements">
            <div class="btn-group" role="group">
                <a class="charts active px-0"
                    data-url="{{ route('charts.market-reports-instrument-requests') }}"
                    data-canvas-id="order_by_instrument" >
                    <i data-placement="top" data-title="tooltip" class="la la-redo-alt" data-original-title="{{ __('content.reload') }}"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="card-content collapse show">
        <div class="card-body">
            <div>
                <canvas class="chartjs" id="order_by_instrument" height="400"></canvas>
            </div>
        </div>
    </div>
</div>
