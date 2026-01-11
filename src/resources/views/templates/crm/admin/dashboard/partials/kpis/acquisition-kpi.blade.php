@php
    $month = request()->month ?? date('Y-m');
@endphp

<div class="card">
    <div class="card-header">
        <h4 class="card-title mb-xl-0 mb-2">{{ __('content.acquisition_kpis') }}</h4>
        <div class="heading-elements md-pos">
            <form class="form-horizontal" method="GET">
                <div class="form-group row mb-0 d-inline-block">
                    <div class="col-xl-12 col-lg-12 col-md-12 mb-1 mb-sm-0">
                        <div class="input-group custom-selectpicker-tab">
                            <div class="input-group-prepend">
                                <span class="input-group-text input-group-text-sm"
                                    id="month">{{ __('content.month') }}</span>
                            </div>
                            <input type="month" class="form-control form-control-sm" name="month"
                                aria-describedby="month" value="{{ $month }}">
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-0 d-inline-block" style="vertical-align: top;">
                    <div class="col-xl-12 col-lg-12 col-md-12">
                        <button name="submit" type="submit" value="1" class="btn btn-outline-dark btn-sm">
                            <i class="la la-search"></i> {{ __('content.generate') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card-content">
        <div class="card-body min-height-100">
            <div class="d-block" id="kpi-acquisition"></div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        let base_url = $('meta[name=base-url]').attr("content");
        var month = $("input[name=month]").val();

        $.ajax({
            type: "get",
            data: {
                month: month,
            },
            dataType: 'json',
            url: base_url + '/api/get-acquisition-kpi-data',
            beforeSend: function() {
                $('#kpi-acquisition').block({
                    message: '<div class="las la-circle-notch la-3x spinner text-secondary"></div>',
                    overlayCSS: {
                        backgroundColor: '#FFF',
                        cursor: 'wait',
                    },
                    css: {
                        border: 0,
                        padding: 0,
                        backgroundColor: 'none'
                    }
                });
            },
            success: function(data) {
                if (data) {
                    $('#kpi-acquisition').html(data.view)
                }
            }
        });

    });
</script>
