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
                <form class="form-horizontal" action="{{ route('app-offers.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->application_id ?? '' }}" name="application_id"
                                placeholder="{{ __('content.app_id') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->name ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="status" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.status') }}" title="{{ __('content.status') }}"
                                data-actions-box="true">
                                <option value="">{{ __('content.status') }}</option>
                                @foreach ($app_offers_statuses as $key => $value)
                                    <option @if (!is_null($request->status) && $key == $request->status) selected @endif value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('app-offers.index') }}">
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
            <h4 class="card-title">{{ __('content.app_offers') }}</h4>
            <div class="heading-elements">
                @can('view-agent_categories')
                    <a class="btn btn-info" href="{{ route('agent-categories.index') }}">
                        <i class="las la-object-group"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.agent_categories') }}</span>
                    </a>
                @endcan
                @can('view-offer_term')
                    <a class="btn btn-danger" href="{{ route('offer-terms.index') }}">
                        <i class="las la-stamp"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.terms_and_conditions') }}</span>
                    </a>
                @endcan
                @can('view-offer_scenario')
                    <a class="btn btn-dark" href="{{ route('offer-scenarios.index') }}">
                        <i class="las la-puzzle-piece"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.offer_scenarios') }}</span>
                    </a>
                @endcan

                @can('export-app_offer')
                    <a class="btn btn-warning text-white @if (count($app_offers) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('app-offers.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan

                @can('create-app_offer')
                    <a class="btn btn-success" href="{{ route('app-offers.create') }}">
                        <i class="la la-plus"></i> <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
                    </a>
                @endcan
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.app_id') }}</th>
                                <th>{{ __('content.username') }}</th>
                                <th>{{ __('content.currency') }}</th>
                                <th>{{ __('content.offer_scenario') }}</th>
                                <th>{{ __('content.registered_users') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.commission_model') }}</th>
                                <th>{{ __('content.deduct_scalping') }}</th>
                                <th>{{ __('content.account_manager') }}</th>
                                <th>{{ __('content.created_by') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                @canany(['export-app_offer', 'edit-app_offer', 'delete-app_offer', 'change-deduct-scalping-app_offer', 'deactivate-app_offer' , 'view-tree-app_offer'])
                                    <th>{{ __('content.action') }}</th>
                                @endcan
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($app_offers as $offer)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $offer->application->appIdentifierId() }}</td>
                                    <td>
                                        @can('view-manage_application')
                                            <a target="_blank" class="border-dashed" href="{{ route('manage-applications.show', $offer->application_id) }}">
                                        @endcan
                                        {{ $offer->application?->mainUser?->full_name ?? '-' }}
                                        @can('view-manage_application')
                                            </a>
                                        @endcan
                                    </td>
                                    <td>{{ $offer->currency_code ?? '-' }}</td>
                                    <td>
                                        @if ($offer->scenario_groups)
                                            {!! implode('<br/>', explode(',', (string) $offer->scenario_groups)) !!}
                                        @else
                                            -
                                        @endif
                                    </td>

                                    @if($offer->application?->referralLinksConfig?->type == 1)
                                        <td>{{ trans_choice('content.clients_number', $offer->single_registered_users_count) }}</td>
                                    @else
                                        <td>{{ trans_choice('content.clients_number', $offer->multiple_registered_users_count) }}</td>
                                    @endif

                                    <td>
                                        <div class="status badge
                                            @if ($offer->status == $offer::STATUS_APPROVED)
                                                badge-outline-success
                                            @elseif($offer->status == $offer::STATUS_DEACTIVATED)
                                                badge-outline-danger
                                            @elseif(in_array($offer->status, [$offer::STATUS_INCOMPLETE, $offer::STATUS_PENDING]))
                                                badge-outline-warning

                                            @elseif($offer->status == $offer::STATUS_NOT_APPROVED)
                                                badge-outline-dark
                                            @else
                                                badge-outline-secondary @endif"
                                            >
                                                {{ $app_offers_statuses[$offer->status] ?? '-' }}
                                        </div>
                                    </td>
                                    <td>{{ isset($offer::$COMMISSION_MODELS[$offer->commission_model]) ? trans('content.' . $offer::$COMMISSION_MODELS[$offer->commission_model]) : null }}</td>
                                    <td>{{ $offer->deduct_scalping ? __('content.yes') : __('content.no') }}</td>
                                    <td>{{ $offer->application->getAccountManager()?->mainUser?->full_name ?? '-' }}</td>
                                    <td>{{ $offer->createdBy?->getUserHolderName() ?? '-' }}</td>
                                    <td>{{ $offer->created_at ?? '-' }}</td>
                                    <td>{{ $offer->updated_at ?? '-' }}</td>
                                    <td>
                                        @canany(['export-app_offer', 'edit-app_offer', 'delete-app_offer', 'change-deduct-scalping-app_offer', 'view-agent-category-app_offer', 'deactivate-app_offer' , 'view-tree-app_offer'])
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item" href="{{ route('app-offers.show', $offer->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('view-tree-app_offer')
                                                        <a class="dropdown-item"
                                                            href="{{ route('app-offers.view-tree', ['app_offer_id' => $offer->id]) }}">{{ __('content.app_offer_tree') }}</a>
                                                    @endcan

                                                    @can('send-offer-app_offer')
                                                        @if (in_array($offer->status, [$offer::STATUS_INCOMPLETE, $offer::STATUS_NOT_APPROVED, $offer::STATUS_DEACTIVATED]))
                                                            <a class="confirmation_dialog dropdown-item"
                                                                data-url="{{ route('app-offers.send-offer', $offer->id) }}"
                                                                data-method="POST">{{ __('content.send_offer') }}</a>
                                                        @endif
                                                    @endcan

                                                    @can('export-pdf-app_offer')
                                                        <a class="dropdown-item"
                                                           href="{{ route('app-offers.export-pdf',['id'=>$offer->id, 'client_type'=>'client']) }}">{{ __('content.export_for_client') }}</a>

                                                        <a class="dropdown-item"
                                                           href="{{ route('app-offers.export-pdf', ['id' => $offer->id]) }}">{{ __('content.full_offer_export') }}</a>
                                                    @endcan

                                                    @can('view-agent-category-app_offer')
                                                        <a class="dropdown-item"
                                                            href="{{ route('app-offers.view-agent-category', ['app_offer_id' => $offer->id]) }}">{{ __('content.agent_category') }}</a>
                                                    @endcan

                                                    @can('change-deduct-scalping-app_offer')
                                                        @php
                                                            $label = $offer->deduct_scalping ? __('content.prevent_deduct_scalping') : __('content.allow_deduct_scalping');
                                                            $value = $offer->deduct_scalping ? 0 : 1;
                                                        @endphp
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('app-offers.change-deduct-scalping', [$offer->id, $value]) }}"
                                                            data-method="POST">{{ $label }}</a>
                                                    @endcan

                                                    @can('deactivate-offer-app_offer')
                                                        @if (in_array($offer->status, [$offer::STATUS_APPROVED, $offer::STATUS_PENDING]))
                                                            <a class="dropdown-item confirmation_dialog_deactivate_offer btn btn-sm btn-outline-danger btn-loading"
                                                                data-url="{{ route('app-offers.deactivate-offer', $offer->id) }}"
                                                                data-method="POST">{{ __('content.deactivate_offer') }}</a>
                                                        @endif
                                                    @endcan

                                                    @can('delete-app_offer')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('app-offers.destroy', $offer->id) }}"
                                                            data-method="DELETE">{{ __('content.delete') }}</a>
                                                    @endcan
                                                </span>
                                            </div>
                                        @endcanany
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="14">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $app_offers])
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="confirmation-modal-deactivate-offer" tabindex="-1" role="dialog" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmModalLabel">{{ __('content.confirm') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="mb-1">{{ __('content.offer_deactivate_reason') }}</p>
                    <textarea rows="5" required type="text" name="comment" id="comment" class="form-control"
                        placeholder="{{ __('content.write_comment') }}">{{ old('comment') }}</textarea>
                    <span class="help-block"><strong id="comment-validation"></strong></span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal" aria-label="Close"
                        id="btn-no">{{ __('cancel') }}</button>
                    <button type="button" class="btn btn-success" id="btn-yes">{{ __('submit') }}</button>
                </div>
            </div>
        </div>
    </div>

@endsection
