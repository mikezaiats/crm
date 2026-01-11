<div class="collapse mt-1" id="collapse-{{ $id }}">
    <div class="card-body bg-light border-top">
        @if (empty($logs))
            <p class="text-muted mb-0 text-center py-2">
                <i class="la la-info-circle"></i> {{ __('content.no_additional_details') }}
            </p>
        @else
            <div class="row">
                @foreach ($logs as $key => $value)
                    @if (is_array($value))
                        <div class="col-md-6">
                            @if ($loop->index === 0)
                                <div class="d-flex align-items-center mb-1">
                                    <i class="la la-database text-info mr-2 font-medium-2"></i>
                                    <h6 class="mb-0 font-weight-bold text-uppercase">{{ __('content.data') }}</h6>
                                </div>
                            @endif

                            @if ($loop->index === 1)
                                <div class="d-flex align-items-center mb-1">
                                    <i class="la la-sync text-warning mr-2 font-medium-2"></i>
                                    <h6 class="mb-0 font-weight-bold text-uppercase">{{ __('content.updated_data') }}</h6>
                                </div>
                            @endif

                            <div class="bg-white rounded p-2 border">
                                <ul class="list-group list-group-flush mb-0">
                                    @foreach ((array) $value as $dataKey => $dataVal)
                                        <li class="list-group-item px-0">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <span class="text-capitalize font-weight-medium text-primary small">
                                                    <i class="la la-tag mr-05"></i>
                                                    {{ str_replace('_', ' ', $dataKey) }}
                                                </span>
                                                <span class="text-dark small flex-grow-1 ml-1 text-right">
                                                    @if (is_array($dataVal))
                                                        @foreach ($dataVal as $dVal)
                                                            @if (is_array($dVal))
                                                                <span class="badge badge-secondary">{{  implode_recursive(', ', $dVal) }}</span>
                                                            @else
                                                                <span class="badge badge-secondary">{{ $dVal }}</span>
                                                            @endif
                                                        @endforeach
                                                    @else
                                                        <span class="font-weight-normal">{{ $dataVal ?? 'NULL' }}</span>
                                                    @endif
                                                </span>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @else
                        <div class="col-12 mb-2">
                            <div class="alert alert-info mb-1 py-2">
                                <i class="la la-info-circle mr-05"></i>
                                <strong class="text-capitalize">{{ str_replace('_', ' ', $key) }}:</strong>
                                <span>{{ $value }}</span>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
</div>
