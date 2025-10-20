@php $period = request('period') ? request('period') : date('Y-m') @endphp
@php $quarter = request('quarter') ? request('quarter') : 'all' @endphp

<div class="card">
    <div class="card-header">
        <h4 class="card-title mb-xl-0 mb-2">{{ __('content.team_kpis') }}</h4>
        <div class="heading-elements md-pos">
            <form class="form-horizontal" method="GET">
                <div class="form-group row mb-0 d-inline-block">
                    <div class="col-xl-12 col-lg-12 col-md-12 mb-1 mb-sm-0">
                        <div class="input-group custom-selectpicker-tab">
                            <div class="input-group-prepend">
                                <span class="input-group-text input-group-text-sm"
                                    id="quarter">{{ __('content.quarter') }}</span>
                            </div>
                            <select id="retention_kpi_quarter" name="quarter" class="form-control selectpicker "
                                title="{{ __('content.quarter') }}">
                                <option @if ($quarter == 'all') {{ 'selected' }} @endif
                                    value="{{ 'all' }}">{{ __('content.all') }}</option>
                                <option @if ($quarter == 1) {{ 'selected' }} @endif
                                    value="{{ 1 }}">{{ __('content.quarter_1') }}</option>
                                <option @if ($quarter == 2) {{ 'selected' }} @endif
                                    value="{{ 2 }}">{{ __('content.quarter_2') }}</option>
                                <option @if ($quarter == 3) {{ 'selected' }} @endif
                                    value="{{ 3 }}">{{ __('content.quarter_3') }}</option>
                                <option @if ($quarter == 4) {{ 'selected' }} @endif
                                    value="{{ 4 }}">{{ __('content.quarter_4') }}</option>
                            </select>
                            <div class="input-group-prepend">
                                <span class="input-group-text input-group-text-sm"
                                    id="period">{{ __('content.from') }}</span>
                            </div>
                            <input type="month" class="form-control form-control-sm" name="period"
                                aria-describedby="month" value="<?= $period ?>">
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-0 d-inline-block" style="vertical-align: top;">
                    <div class="col-xl-12 col-lg-12 col-md-12">
                        <x-button name="submit" outlined size="sm" color="dark" type="submit" value="1">
                            <i class="la la-search"></i> {{ __('content.generate') }}
                        </x-button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card-content">
        <div class="card-body">
            <div id="retention-kpi"></div>
        </div>
    </div>
</div>
