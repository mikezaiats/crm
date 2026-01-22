@php $day = request('day') ? request('day') : date('Y-m-d') @endphp
<div class="card m-0">
    <div class="card-content">
        <div class="heading-elements md-pos">
            <form class="form-horizontal" method="GET">
                <div class="form-group row mb-0 d-inline-block">
                    <div class="col-xl-12 col-lg-12 col-md-12 mb-1 mb-sm-0">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text input-group-text-sm"
                                    id="c">{{ __('content.from') }}</span>
                            </div>
                            <input type="date" class="form-control form-control-sm" name="day"
                                aria-describedby="date" value="<?= $day ?>">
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
        <div class="card-body p-0 pt-2">
            <div id="acquisition-daily-kpi"></div>
        </div>
    </div>
</div>
