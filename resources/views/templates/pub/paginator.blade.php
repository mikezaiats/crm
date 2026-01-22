@php $paginationRange = 2; @endphp
@if($model instanceof \Illuminate\Pagination\LengthAwarePaginator)
    @if($model->total() > $model->count())
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center pagination-separate pagination-curved">
                <li class="page-item {{ $model->previousPageUrl()==null ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $model->appends(Request::except('page'))->previousPageUrl() ?? '#' }}"
                        aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                        <span class="sr-only">{{ __('content.previous') }}</span>
                    </a>
                </li>

                @if ($model->currentPage() > 1+ $paginationRange )
                    <li class="page-item">
                        <a class="page-link" href="{{ $model->appends(Request::except('page'))->url(1) ?? '#' }}">{{ 1 }}</a>
                    </li>
                    @if ($model->currentPage() > 1+$paginationRange+1 )
                        <li class="page-item disabled">
                            <span class="page-link">&hellip;</span>
                        </li>
                    @endif
                @endif

                @for ($i=-$paginationRange; $i <= $paginationRange; $i++)
                    @if ($model->currentPage()+$i > 0 && $model->currentPage()+$i <= $model->lastPage())
                        <li class="page-item {{ $i==0 ? 'active' : '' }}">
                            <a class="page-link" href="{{ $model->appends(Request::except('page'))->url($model->currentPage()+$i) }}">{{ $model->currentPage()+$i }}</a>
                        </li>
                    @endif
                @endfor

                @if ($model->currentPage() < $model->lastPage()-$paginationRange )
                    @if ($model->currentPage() < $model->lastPage()-$paginationRange-1 )
                        <li class="page-item disabled">
                            <span class="page-link">&hellip;</span>
                        </li>
                    @endif
                    <li class="page-item">
                        <a class="page-link"
                            href="{{ $model->appends(Request::except('page'))->url($model->lastPage()) ?? '#' }}">{{ $model->lastPage() }}</a>
                    </li>
                @endif

                <li class="page-item {{ $model->nextPageUrl()==null ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $model->appends(Request::except('page'))->nextPageUrl() ?? '#' }}" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                        <span class="sr-only">{{ __('content.next') }}</span>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="text-center small mb-1">
            {{__('content.showing_results_paginator', [
                'start' => ($model->currentPage() - 1) * $model->perPage() + 1,
                'end' => ($model->currentPage() - 1) * $model->perPage() + $model->count(),
                'total' => $model->total()
            ])}}
        </div>
    @endif
@endif
