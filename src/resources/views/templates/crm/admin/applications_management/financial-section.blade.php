<div class="row" id="financial-information">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">{{ __('content.payment_gateway_details') }}</h4>
                <div class="heading-elements">
                    @can('create-app_payment_gateway')
                        <a class="btn btn-success"
                            href="{{ route('app-payment-gateways.create', ['app_id' => $application->id]) }}"><i
                                class="la la-plus"></i> <span
                                class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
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
                                    <th>{{ __('content.payment_gateway') }}</th>
                                    <th>{{ __('content.account_number') }}</th>
                                    <th>{{ __('content.created_at') }}</th>
                                    <th>{{ __('content.updated_at') }}</th>
                                    @canany(['view-app_payment_gateway', 'delete-app_payment_gateway' , 'view-order'])
                                        <th>{{ __('content.action') }}</th>
                                    @endcanany
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($app_payment_gateways) > 0)
                                    @php $counter = 1; @endphp
                                    @foreach ($app_payment_gateways as $app_payment_gateway)
                                        @if(get_class($app_payment_gateway) === 'App\Models\AppPaymentGateway')
                                            <tr>
                                                <td>{{ $counter++ }}</td>
                                                <td>{{ $app_payment_gateway->paymentGateway->name ?? '-' }}</td>
                                                <td>{{ string_mask($app_payment_gateway->account_number) ?? '-' }}</td>
                                                <td>{{ $app_payment_gateway->created_at ?? '-' }}</td>
                                                <td>{{ $app_payment_gateway->updated_at ?? '-' }}</td>
                                                @canany(['view-app_payment_gateway', 'delete-app_payment_gateway' , 'view-order'])
                                                    <td>
                                                        <div class="dropdown">
                                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                                aria-haspopup="true" aria-expanded="true">
                                                                <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                            </a>
                                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                                @can('view-app_payment_gateway')
                                                                    <a class="dropdown-item"
                                                                        href="{{ route('app-payment-gateways.show', $app_payment_gateway->id) }}">
                                                                        {{ __('content.show') }}
                                                                    </a>
                                                                @endcan

                                                                @can('delete-app_payment_gateway')
                                                                    <a class="dropdown-item confirmation_dialog"
                                                                        data-url="{{ route('app-payment-gateways.destroy', $app_payment_gateway->id) }}"
                                                                        data-method="DELETE">
                                                                        {{ __('content.delete') }}
                                                                    </a>
                                                                @endcan
                                                            </span>
                                                        </div>
                                                    </td>
                                                @endcanany
                                            </tr>
                                        @else
                                            <tr class="bg-success-light" >
                                                <td>{{ $counter++ }}</td>
                                                <td>{{ $app_payment_gateway->getPaymentGateway()->name ?? '-' }}</td>
                                                <td>{{ $app_payment_gateway->extra_data['data']['account_number'] ?? '-' }}</td>
                                                <td>{{ $app_payment_gateway->created_at ?? '-' }}</td>
                                                <td colspan="2">
                                                    {{ __('content.pending_to_be_approved_client') }}
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="@canany(['view-app_payment_gateway', 'delete-app_payment_gateway', 'view-order']) 6 @else 5 @endcanany">
                                            {{ __('content.no_data_available') }}
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row" id="bank-info">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">{{ __('content.banking_details') }}</h4>
                <div class="heading-elements">
                    @can('create-app_payment_bank')
                        <a class="btn btn-success"
                            href="{{ route('app-payment-banks.create', ['app_id' => $application->id]) }}"><i
                                class="la la-plus"></i> <span
                                class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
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
                                    <th>{{ __('content.payment_gateway') }}</th>
                                    <th>{{ __('content.bank_name') }}</th>
                                    <th>{{ __('content.account_number') }}</th>
                                    <th>{{ __('content.created_at') }}</th>
                                    <th>{{ __('content.updated_at') }}</th>
                                    @canany(['view-app_payment_bank', 'delete-app_payment_bank' ,'view-order'])
                                        <th>{{ __('content.action') }}</th>
                                    @endcanany
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($app_payment_banks) > 0)
                                    @php $counter = 1; @endphp
                                    @foreach ($app_payment_banks as $app_payment_bank)
                                        @if(get_class($app_payment_bank) === 'App\Models\AppPaymentBank')
                                            <tr>
                                                <td>{{ $counter++ }}</td>
                                                <td>{{ $app_payment_bank->paymentGateway->name ?? '-' }}</td>
                                                <td>
                                                    @if(!in_array($app_payment_bank->paymentGateway->slug ,$walletes))
                                                    @if($app_payment_bank->bank_name)
                                                        {{ $app_payment_bank->bank_name }}
                                                    @elseif($app_payment_bank->mobile_provider)
                                                        {{ $app_payment_bank->mobile_provider }}
                                                    @else
                                                        <span data-toggle="tooltip" title="{{__('content.please_update_your_bank_info')}}">
                                                            <i class="las la-exclamation-triangle text-danger" tooltip></i>
                                                            {{__("content.needs_update")}}
                                                        </span>
                                                    @endif
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>{{ string_mask($app_payment_bank->account_number) ?? '-' }}</td>
                                                <td>{{ $app_payment_bank->created_at ?? '-' }}</td>
                                                <td>{{ $app_payment_bank->updated_at ?? '-' }}</td>
                                                @canany(['view-app_payment_bank', 'delete-app_payment_bank', 'view-order'])
                                                    <td>
                                                        <div class="dropdown">
                                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                               aria-haspopup="true" aria-expanded="true">
                                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                                @can('view-app_payment_bank')
                                                                    <a class="dropdown-item"
                                                                       href="{{ route('app-payment-banks.show', $app_payment_bank->id) }}">
                                                                        {{ __('content.show') }}
                                                                    </a>
                                                                @endcan
                                                                @can('delete-app_payment_bank')
                                                                    <a class="dropdown-item confirmation_dialog"
                                                                       data-url="{{ route('app-payment-banks.destroy', $app_payment_bank->id) }}"
                                                                       data-method="DELETE">
                                                                        {{ __('content.delete') }}
                                                                    </a>
                                                                @endcan
                                                            </span>
                                                        </div>
                                                    </td>
                                                @endcanany
                                            </tr>
                                        @else
                                            <tr class="bg-success-light" >
                                                <td>{{ $counter++ }}</td>
                                                <td>{{ $app_payment_bank->getPaymentGateway()->name ?? '-' }}</td>
                                                <td>
                                                    @if(!in_array($app_payment_bank->getPaymentGateway()->slug ,$walletes))
                                                        @if(isset($app_payment_bank->extra_data['data']['bank_name']))
                                                            {{ $app_payment_bank->extra_data['data']['bank_name'] }}
                                                        @elseif(isset($app_payment_bank->extra_data['data']['mobile_provider']))
                                                            {{ $app_payment_bank->extra_data['data']['mobile_provider'] }}
                                                        @else
                                                            <span data-toggle="tooltip" title="{{__('content.please_update_your_bank_info')}}">
                                                            <i class="las la-exclamation-triangle text-danger" tooltip></i>
                                                            {{__("content.needs_update")}}
                                                        </span>
                                                        @endif
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>{{ $app_payment_bank->extra_data['data']['account_number'] ?? '-' }}</td>
                                                <td>{{ $app_payment_bank->created_at ?? '-' }}</td>
                                                <td colspan="2">
                                                    {{ __('content.pending_to_be_approved_client') }}
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="@canany(['view-app_payment_bank', 'delete-app_payment_bank', 'view-order']) 7 @else 6 @endcanany">
                                            {{ __('content.no_data_available') }}
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
