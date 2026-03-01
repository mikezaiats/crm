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
                <form class="form-horizontal" action="{{ route('app-payment-banks.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->name ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->account_number ?? '' }}" name="account_number"
                                placeholder="{{ __('content.account_number') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->iban ?? '' }}" name="iban"
                                placeholder="{{ __('content.iban') }} / {{ __('content.routing') }}"
                                class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="country_id" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}"
                                title="{{ __('content.country') }}">
                                <option selected disabled value=''>{{ __('content.country') }}</option>

                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}"
                                        @if (old('country_id') == $country->id) selected
                                    @elseif($request->country_id == $country->id)
                                    selected @endif>
                                        {{ $country->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->bank_name ?? '' }}" name="bank_name"
                                placeholder="{{ __('content.bank_name') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->beneficiary_name ?? '' }}" name="beneficiary_name"
                                placeholder="{{ __('content.beneficiary_name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select class="form-control selectpicker" name="payment_gateway"
                            data-live-search="true" data-live-search-placeholder="{{ __('content.payment_gateway') }}">
                                <option value="">{{ __('content.payment_gateway') }}</option>
                                @foreach ($payment_gateways as $payment_gateway_id => $payment_gateway_name)
                                    <option value="{{ $payment_gateway_id }}"
                                        {{ $request->payment_gateway == $payment_gateway_id ? 'selected' : '' }}>
                                        {{ $payment_gateway_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('app-payment-banks.index') }}">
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
            <h4 class="card-title">{{ __('content.application_banks') }}</h4>
            <div class="heading-elements">
                @can('export-app_payment_bank')
                    <a class="btn btn-warning text-white @if (count($app_payment_banks) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('app-payment-banks.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan

                @can('create-app_payment_bank')
                    <a class="btn btn-success" href="{{ route('app-payment-banks.create') }}"><i class="la la-plus"></i>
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
                                <th>{{ __('content.app_id') }}</th>
                                <th>{{ __('content.user_name') }}</th>
                                <th>{{ __('content.gateway') }}</th>
                                <th>{{ __('content.account_number') }}</th>
                                <th>{{ __('content.iban') }} / {{ __('content.routing') }}</th>
                                <th>{{ __('content.bank_name') }}</th>
                                <th>{{ __('content.beneficiary_name') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($app_payment_banks) > 0)
                                @php $counter = ($app_payment_banks->currentpage()-1)* $app_payment_banks->perpage() + 1; @endphp
                                @foreach ($app_payment_banks as $app_payment_bank)
                                    <tr>
                                        <td>{{ $counter++ }} </td>
                                        <td>{{ $app_payment_bank->application->appIdentifierId() ?? '-' }} </td>
                                        <td>{{ $app_payment_bank->application->mainUser->full_name ?? '-' }}</td>
                                        <td>{{ $app_payment_bank->paymentGateway->name ?? '-' }}</td>
                                        <td>{{ $app_payment_bank->account_number ?? '-' }}</td>
                                        <td>{{ $app_payment_bank->iban ?? '-' }}</td>
                                        <td>{{ $app_payment_bank->bank_name ?? '-' }}</td>
                                        <td>{{ $app_payment_bank->beneficiary_name ?? '-' }}</td>
                                        <td>{{ $app_payment_bank->created_at ?? '-' }}</td>
                                        <td>{{ $app_payment_bank->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('app-payment-banks.show', $app_payment_bank->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>
                                                    @can('delete-app_payment_bank')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('app-payment-banks.destroy', $app_payment_bank->id) }}"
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
                                    <td colspan="10">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $app_payment_banks])
                </div>
            </div>
        </div>
    </div>

@endsection
