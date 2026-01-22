<div class="row row-eq-height">
    @php $display_vertical = count($currentMonthData) <= 10 ; @endphp
    <div class="@if ($display_vertical) col-md-8 @endif col-12">
        <div class="card w-100">
            <div class="card-header">
                <h4 class="card-title">{{ __('content.kpi_dashboard') }}</h4>
            </div>
            <div class="card-content collapse show">
                <div class="card-body">
                    <div>
                        <canvas class="chartjs" id="kpiDashboard" height="120"></canvas>
                        <script>
                            const chartData = {!! json_encode($chartData) !!};
                            const last6Months = {!! json_encode($last6Months) !!};
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="@if ($display_vertical ) col-md-4 @endif col-12">
        <div class="card w-100">
            <div class="card-header">
                <h4 class="card-title">{{ __('content.performance_current_month') }}</h4>
            </div>
            <div class="card-content collapse show">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th style="width: 30%">{{__('content.employee')}}</th>
                                <th style="width: 30%">{{__('content.first_time_deposits')}}</th>
                                <th style="width: 30%">{{__('content.avg_number_of_new_ftd')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($currentMonthData as $employee => $ftd)
                                <tr>
                                    <td>{{ ++$loop->index }}</td>
                                    <td>{{ $employee}} </td>
                                    <td>{{ $ftd }} </td>
                                    <td>{{ (($currentMonthFTDCount > 0) ? number_format(($ftd / $currentMonthFTDCount * 100 ), 1) : 0) }} % </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@guest
    <script>
        setTimeout(function () {
            location.reload();
        }, 300000);
    </script>
@endguest
