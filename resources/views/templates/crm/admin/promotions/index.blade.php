@extends('templates.crm.layout')
@section('content')

@php
        $access_view_manage_apps = auth()->user()->can('view-manage_application');
@endphp

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.promotions') }}</h4>
            <div class="heading-elements">
                @can('create-promotion')
                    <a class="btn btn-success" href="{{ route('promotion.create') }}"><i class="la la-plus"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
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
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.entity') }}</th>
                                <th>{{ __('content.enabled_by_default') }}</th>
                                <th>{{ __('content.retail_only') }}</th>
                                <th>{{ __('content.mt_account_limit') }}</th>
                                <th>{{ __('content.not_traded') }}</th>
                                <th>{{ __('content.after_deposit') }}</th>
                                <th>{{ __('content.enrolled') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($promotions) > 0)
                                @php $counter = ($promotions->currentpage()-1) * $promotions->perpage() + 1; @endphp
                                @foreach ($promotions as $promotion)

                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $promotion->name ?? '-' }}</td>
                                        <td>{{ $promotion->regulationEntity?->name ?? '-' }}</td>
                                        <td>{{ $promotion->enabled_by_default ?  __('content.yes') : __('content.no') }}</td>
                                        <td>{{ $promotion->isRetailOnly() ? __('content.yes') : __('content.no') }}</td>
                                        <td>{{ $promotion->isMtAccountLimit() ? __('content.yes') : __('content.no') }}</td>
                                        <td>{{ $promotion->isNotTraded() ? __('content.yes') : __('content.no') }}</td>
                                        <td>{{ $promotion->isAfterDeposit() ? __('content.yes') : __('content.no') }}</td>
                                        <td>
                                            @if($access_view_manage_apps)
                                                <a target="_blank" class="border-dashed" href="{{ route('manage-applications.index', [
                                                    'promotion_id' => $promotion->id
                                                ]) }}">
                                            @endif
                                            {{ trans_choice('content.users_count', $promotion->applications_count) }}
                                            @if($access_view_manage_apps)
                                                </a>
                                            @endif
                                        </td>
                                        <td>{{ $promotion->created_at ?? '-' }}</td>
                                        <td>{{ $promotion->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('promotion.show', $promotion->id) }}">{{ __('content.show') }}
                                                    </a>
                                                    @can('delete-account_type')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('promotion.destroy', $promotion->id) }}"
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
                                    <td colspan="12">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $promotions])
                </div>
            </div>
        </div>
    </div>

@endsection
