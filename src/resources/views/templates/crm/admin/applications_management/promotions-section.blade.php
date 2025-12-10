<div class="row" id="enabled-promotions">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">{{ __('content.promotions') }}</h4>
                <div class="heading-elements">
                    @can('enable-for-app-promotion')
                        <a class="btn btn-success text-white"
                           data-toggle="modal"
                           data-target="#enable-promotion-modal">
                            <i class="la la-plus"></i>
                            <span class="d-lg-inline-block d-none">{{ __('content.enable') }}</span>
                        </a>
                    @endcan
                </div>
            </div>
            <div class="card-content">
                <div class="card-body">
                    <h6 class="font-weight-bold text-uppercase text-secondary">{{ __('content.available_promotions') }}</h6>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('content.name') }}</th>
                                    <th>{{ __('content.enabled_at') }}</th>
                                    <th>{{ __('content.action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($app_promotions) > 0)
                                    @php $counter = 1; @endphp
                                    @foreach ($app_promotions as $promotion)
                                        <tr>
                                            <td>{{ $counter++ }}</td>
                                            <td>{{ $promotion->name ?? '-' }}</td>
                                            <td>{{ $promotion->pivot->created_at ?? '-' }}</td>
                                            <td>
                                                <div class="dropdown">
                                                    <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                        <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                    </a>
                                                    <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                            <a class="dropdown-item confirmation_dialog"
                                                                data-url="{{ route('promotion.disable-for-app', ['app_id' => $application->id, 'promotion_id' => $promotion->id]) }}"
                                                                data-method="GET">
                                                                    {{ __('content.disable') }}
                                                                </a>
                                                        </span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="5">
                                            {{ __('content.no_data_available') }}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    @if (!$app_enrolled_promotions->isEmpty())
                        <h6 class="font-weight-bold text-uppercase text-secondary mt-3">{{ __('content.enrolled_promotions') }}</h6>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('content.name') }}</th>
                                        <th>{{ __('content.group') }}</th>
                                        <th>{{ __('content.created_at') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (count($app_enrolled_promotions) > 0)
                                        @php $counter = 1; @endphp
                                        @foreach ($app_enrolled_promotions as $enrolled)
                                            <tr>
                                                <td>{{ $counter++ }}</td>
                                                <td>{{ $enrolled->promotion->name ?? '-' }}</td>
                                                <td>{{ $enrolled->mtGroup->name ?? '-' }}</td>
                                                <td>{{ $enrolled->created_at ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="4">
                                                {{ __('content.no_data_available') }}
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>