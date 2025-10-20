<div>
    @if ($paginator->hasPages())
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center pagination-separate pagination-curved">
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                        <a class="page-link" aria-hidden="true">&lsaquo;</a>
                    </li>
                @else
                    <li class="page-item">
                        <a dusk="previousPage" class="page-link" wire:click="previousPage" wire:loading.attr="disabled" rel="prev" aria-label="@lang('pagination.previous')">&lsaquo;</a>
                    </li>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li class="page-item disabled" aria-disabled="true">
                            <a class="page-link">{{ $element }}</a>
                        </li>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="page-item active" wire:key="paginator-page-{{ $page }}" aria-current="page">
                                    <a class="page-link">{{ $page }}</a>
                                </li>
                            @else
                                <li class="page-item" wire:key="paginator-page-{{ $page }}">
                                    <a class="page-link" wire:click="gotoPage({{ $page }})">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a dusk="nextPage" class="page-link" wire:click="nextPage" wire:loading.attr="disabled" rel="next" aria-label="@lang('pagination.next')">&rsaquo;</a>
                    </li>
                @else
                    <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                        <a class="page-link" aria-hidden="true">&rsaquo;</a>
                    </li>
                @endif
            </ul>
        </nav>

        <div class="text-center small mb-1">
            {{__('content.showing_results_paginator', [
                'start' => ($paginator->currentPage() - 1) * $paginator->perPage() + 1,
                'end' => ($paginator->currentPage() - 1) * $paginator->perPage() + $paginator->count(),
                'total' => $paginator->total()
            ])}}
        </div>
    @endif
</div>
