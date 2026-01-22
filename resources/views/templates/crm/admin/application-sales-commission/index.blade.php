@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.sales_commissions')}}</h4>
            <div class="heading-elements">
                <a class="btn btn-success" href="{{ route('application-sales-commissions.create') }}">
                    <i class="la la-plus"></i> <span class="d-lg-inline-block d-none">{{__('content.create')}}</span>
                </a>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('content.application') }}</th>
                            <th>{{ __('content.sales_commissions') }}</th>
                            <th>{{ __('content.action') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($sales_commission as $sales)
                            <tr>
                                <td>{{ $loop->index +1  }}</td>
                                <td>{{ $sales->application->mainUser->full_name  ?? '-'}}</td>
                                <td>{{ $sales->sales_commissions .'%'  ?? '-'}}</td>
                                <td>
                                    <div class="dropdown">
                                        <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                           aria-haspopup="true" aria-expanded="true">
                                            <i class="la la-ellipsis-v la-2x align-middle"></i>
                                        </a>
                                        <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                       href="{{ route('application-sales-commissions.show', $sales->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-application_sales_commission')
                                                <a class="confirmation_dialog dropdown-item"
                                                   data-url="{{ route('application-sales-commissions.destroy', $sales->id) }}"
                                                   data-method="DELETE">
                                                            {{ __('content.delete') }}
                                                        </a>
                                            @endcan
                                                </span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">{{ __('content.no_data_available') }}</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $sales_commission])
                </div>
            </div>
        </div>
    </div>

@endsection
