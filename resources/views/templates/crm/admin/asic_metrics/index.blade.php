@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <a data-action="collapse">
            <div class="card-header">
                <h4 class="card-title">{{ __('content.search_filter') }}</h4>
                <div class="heading-elements">
                    <ul class="list-inline mb-0">
                        <li><i class="la la-plus"></i></li>
                    </ul>
                </div>
            </div>
        </a>
        <div class="card-content card-filters collapse {{ collapsed_filter() }}">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('asic-metrics.index') }}" method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-6 col-lg-6 col-md-6 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="start_date">
                                        {{ __('content.start_date') }}
                                    </span>
                                </div>
                                <input type="date" class="form-control" name="start_date"
                                    aria-describedby="start_date" value="{{ $request->start_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-6 col-lg-6 col-md-6 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="end_date"> {{ __('content.end_date') }}
                                        {{ __('content.to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="end_date"
                                    aria-describedby="end_date" value="{{ $request->end_date ?? '' }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('asic-metrics.index') }}">
                                <i class="la la-reply"></i> {{ __('content.reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.asic_metrics') }}</h4>
            <div class="heading-elements">

            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.metric') }}</th>
                                <th>{{ __('content.rate') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>{{ __('content.overall_onboarded') }}</td>
                                <td>{{ $overallOnboarded ?? '-' }} %</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>{{ __('content.tmd_rejection_rate') }}</td>
                                <td>{{ $tmdRejectionRate ?? '-' }} %</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>{{ __('content.cfd_first_attempt_pass_rate') }}</td>
                                <td>{{ $cfdFirstAttemptPassRate ?? '-' }} %</td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>{{ __('content.cfd_re_attempt_rate') }}</td>
                                <td>{{ $cfdReAttemptRate ?? '-' }} %</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>{{ __('content.cfd_second_attempt_pass_rate') }}</td>
                                <td>{{ $cfdSecondAttemptPassRate ?? '-' }} %</td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td>{{ __('content.cfd_rejection_rate') }}</td>
                                <td>{{ $cfdRejectionRate ?? '-' }}%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection