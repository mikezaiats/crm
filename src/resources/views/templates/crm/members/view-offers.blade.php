@extends('templates.crm.client-layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title  d-inline-block">{{ __('content.offers') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body tab_style">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.offer') }}</th>
                                <th>{{ __('content.trading_platform') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($app_offers) > 0)
                                @foreach ($app_offers as $offer)
                                    @if($offer instanceof \App\Models\IbOffer)
                                        <tr>
                                            <td>{{ ++$loop->index }}</td>
                                            <td>{{ $offer->mtAccount->login ?? '-' }}</td>
                                            <td class="text-uppercase">{{ $offer->mtAccount->mtGroup->tradingPlatform->name ?? '-' }}</td>
                                            <td>
                                                <div class="status badge badge-outline-success">
                                                    {{ __('content.approved') }}
                                                </div>
                                            </td>
                                            <td>{{ $offer->created_at ?? '-' }}</td>
                                            <td>
                                                <div class="dropdown">
                                                    <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                        aria-haspopup="true" aria-expanded="true">
                                                        <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                    </a>
                                                    <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                        @php
                                                            $path = $offer->offer_document;
                                                            $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                                            $path_src = asset('/storage/ib-offers/' . $path);
                                                        @endphp
                                                        @if($path)
                                                            @if (strtolower($path_extention) == 'pdf')
                                                                <a class='pdf-viewer-modal dropdown-item'
                                                                    href='#pdf-viewer-modal' data-toggle='modal'
                                                                    data-asset-url="{{ $path_src }}">
                                                                        <i class="las la-file-signature"></i>
                                                                        {{ __('content.ib_offer') }}
                                                                </a>
                                                            @else
                                                                <a class='img-viewer-modal dropdown-item'
                                                                    href='#img-viewer-modal' data-toggle='modal'
                                                                    data-asset-url="{{ $path_src }}">
                                                                        <i class="las la-file-signature"></i>
                                                                        {{ __('content.ib_offer') }}
                                                                </a>
                                                            @endif
                                                        @else
                                                            <a class='dropdown-item' href='#'>
                                                                <i class="las la-file-signature"></i>
                                                                {{ __('content.doc_not_available') }}
                                                            </a>
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                    @else
                                        <tr>
                                            <td>{{ ++$loop->index }}</td>
                                            <td>{{ $offer->display_name ?? '-' }}</td>
                                            <td class="text-uppercase">{{ $offer->platformsNames() ?? '-' }}</td>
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
                                                    @php
                                                        if (isset($app_offers_statuses[$offer->status])) {
                                                            $status = $app_offers_statuses[$offer->status];
                                                        }else {
                                                            $status = '-';
                                                        }
                                                    @endphp
                                                        {{ $status }}
                                                </div>
                                            </td>

                                            <td>{{ $offer->created_at ?? '-' }}</td>
                                            <td>
                                                <div class="dropdown">
                                                    <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                        aria-haspopup="true" aria-expanded="true">
                                                        <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                    </a>
                                                    <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                        <a class="dropdown-item" href="{{ route('offer', $offer->id) }}">{{ __('content.show') }}</a>
                                                        <a class="dropdown-item"
                                                            href="{{ route('offer-export',['id' => $offer->id, 'client_type' => 'client']) }}">{{ __('content.export') }}</a>
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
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
    
@endsection
