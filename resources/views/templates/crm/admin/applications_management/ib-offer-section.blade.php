<div class="row" id="ib-offer">
    <div class="col-12">
        @php $can_create = true @endphp
        @if($application->mainUser->cannot('approved-completed'))
            <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible" role="alert">
                <span class="alert-icon"><i class="las la-exclamation text-white"></i></span>
                <p class="mb-0">{{ __('content.disable_offer_creation') }}</p>
            </div>
            @php $can_create = false @endphp
        @endif

        {{-- NEW COMMISSION SYSTEM OFFERS --}}
        @if($app_offers->count())
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ __('content.offers') }}</h4>
                    <div class="heading-elements">
                        <span class="font-size-xsmall font-weight-bold font-italic">New commission system</span>
                    </div>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{__('content.currency') }}</th>
                                    <th>{{__('content.trading_platform') }}</th>
                                    <th>{{__('content.offer_scenario') }}</th>
                                    <th>{{__('content.status')}}</th>
                                    <th>{{__('content.created_at')}}</th>
                                    <th>{{__('content.updated_at')}}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($app_offers as $offer)
                                    <tr>
                                        <td>{{ $loop->index +1  }}</td>
                                        <td>{{ $offer->currency->code ?? '-'}}</td>
                                        <td class="text-uppercase">{{ $offer->platform->name ?? '-'}}</td>
                                        <td>{{ $offer->scenario_groups  ?? '-'}}</td>
                                        <td>
                                            <div class="status badge
                                                @if($offer->status == \App\Models\AppOffer::STATUS_APPROVED)
                                                    badge-outline-success
                                                @elseif($offer->status == \App\Models\AppOffer::STATUS_PENDING)
                                                    badge-outline-warning
                                                @elseif($offer->status == \App\Models\AppOffer::STATUS_NOT_APPROVED)
                                                    badge-outline-danger
                                                @elseif($offer->status == \App\Models\AppOffer::STATUS_DEACTIVATED)
                                                    badge-info
                                                @else
                                                    badge-outline-secondary
                                                @endif">
                                                {{ $offer::$OFFER_STATUS[$offer->status] ?? '-' }}
                                            </div>
                                        </td>
                                        <td>{{ $offer->created_at ?? '-' }}</td>
                                        <td>{{ $offer->updated_at ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11">{{ __('content.no_data_available') }}</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @else
            {{-- START OLD OFFERS --}}
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ __('content.offer') }}</h4>
                    <div class="heading-elements">
                        @if ($can_create && auth()->user()?->can('create-ib_offer'))
                            <a class="btn btn-success" href="{{ route('ib-offers.create', ['app_id' => $application->id]) }}">
                                <i class="la la-plus"></i>
                                <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
                            </a>
                        @endif
                    </div>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('content.mt_login') }}</th>
                                    <th>{{ __('content.platform') }}</th>
                                    <th>{{ __('content.accounts_limit') }}</th>
                                    <th>{{ __('content.created_at') }}</th>
                                    <th>{{ __('content.updated_at') }}</th>
                                    <th>{{ __('content.action') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if (count($ib_offer) > 0)
                                    @php $counter = 1; @endphp
                                    @foreach ($ib_offer as $offer)
                                        <tr>
                                            <td>{{ $counter++ }}</td>
                                            <td>{{ $offer->mtAccount->login ?? '-' }}</td>
                                            <td class="text-uppercase">
                                                @if ($offer->offer_document)
                                                    {{ $offer->mtAccount->mtGroup->tradingPlatform->name ?? '-' }}
                                                @elseif($offer->offer_id)
                                                    {{ $offer->offer->tradingPlatform->name ?? '-' }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>{{ $offer->accounts_limit ?? '-' }}</td>
                                            <td>{{ $offer->created_at ?? '-' }}</td>
                                            <td>{{ $offer->updated_at ?? '-' }}</td>
                                            <td>
                                                <div class="dropdown">
                                                    <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                        <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                    </a>
                                                    <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                        @if ($offer->offer_document)
                                                            @can('view-ib_offer')
                                                                <a class="dropdown-item"
                                                                href="{{ route('ib-offers.show', $offer->id) }}">
                                                                        {{ __('content.show') }}
                                                                </a>
                                                            @endcan

                                                            @php
                                                                $path = $offer->offer_document;
                                                                $path_extension = pathinfo($path, PATHINFO_EXTENSION);
                                                                $path_src = asset('/storage/ib-offers/' . $path);
                                                            @endphp

                                                            @if (strtolower($path_extension) == 'pdf')
                                                                <a class='pdf-viewer-modal dropdown-item'
                                                                href='#pdf-viewer-modal' data-toggle='modal'
                                                                data-asset-url="{{ $path_src }}">
                                                                        {{ __('content.ib_offer') }}
                                                                </a>
                                                            @else
                                                                <a class='img-viewer-modal dropdown-item'
                                                                href='#img-viewer-modal' data-toggle='modal'
                                                                data-asset-url="{{ $path_src }}">
                                                                        {{ __('content.ib_offer') }}
                                                                </a>
                                                            @endif

                                                            @can('delete-ib_offer')
                                                                <a class="dropdown-item confirmation_dialog"
                                                                data-url="{{ route('ib-offers.destroy', $offer->id) }}"
                                                                data-method="DELETE">
                                                                    {{ __('content.delete') }}
                                                                </a>
                                                            @endcan

                                                        @elseif($offer->offer_id)
                                                            <a class="dropdown-item"
                                                            href="{{ route('manage-offers.show', $offer->offer_id) }}">
                                                                    {{ __('content.show') }}
                                                            </a>

                                                            @can('delete-offer')
                                                                <a class="dropdown-item confirmation_dialog"
                                                                data-url="{{ route('manage-offers.destroy', $offer->id) }}"
                                                                data-method="DELETE">
                                                                    {{ __('content.delete') }}
                                                                </a>
                                                            @endcan
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="7">{{ __('content.no_data_available') }}</td>
                                    </tr>
                                @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            {{-- END OLD OFFERS --}}

            {{-- START SHARED GROUPS --}}
            @if (count($shared_groups) > 0)
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.mt_shared_groups') }}</h4>
                        <div class="heading-elements">
                            @if ($can_create && auth()->user()?->can('create-mt_group_shared'))
                                <a class="btn btn-success" href="{{ route('mt-groups-shared.create', ['app_id' => $application->id]) }}">
                                    <i class="la la-plus"></i>
                                    <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('content.login') }}</th>
                                        <th>{{ __('content.mt_group') }}</th>
                                        <th>{{ __('content.created_at') }}</th>
                                        <th>{{ __('content.updated_at') }}</th>
                                        <th>{{ __('content.action') }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @if (count($shared_groups) > 0)
                                        @php $counter = 1; @endphp
                                            @foreach ($shared_groups as $group)
                                                <tr>
                                                    <td>{{ $counter++ }}</td>
                                                    <td>{{ $group->mtAccount->login ?? '-' }}</td>
                                                    <td>{{ $group->mtGroup->name ?? '-' }}</td>
                                                    <td>{{ $group->created_at ?? '-' }}</td>
                                                    <td>{{ $group->updated_at ?? '-' }}</td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                                aria-haspopup="true" aria-expanded="true">
                                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                            </a>
                                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                                @can('view-mt_group_shared')
                                                                    <a class="dropdown-item"
                                                                        href="{{ route('mt-groups-shared.show', $group->id) }}">
                                                                        {{ __('content.show') }}
                                                                    </a>
                                                                @endcan
                                                                @can('delete-mt_group_shared')
                                                                    <a class="dropdown-item confirmation_dialog"
                                                                        data-url="{{ route('mt-groups-shared.destroy', $group->id) }}"
                                                                        data-method="DELETE">
                                                                        {{ __('content.delete') }}
                                                                    </a>
                                                                @endcan
                                                            </span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="6">{{ __('content.no_data_available') }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            {{-- END SHARED GROUPS --}}
        @endif
        {{-- NEW COMMISSION SYSTEM OFFERS --}}
    </div>
</div>
