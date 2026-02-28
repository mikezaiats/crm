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
                <form class="form-horizontal" action="{{ route('site-banking-details.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->beneficiary_bank ?? '' }}" name="beneficiary_bank"
                                placeholder="{{ __('content.beneficiary_bank') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->beneficiary_name ?? '' }}" name="beneficiary_name"
                                placeholder="{{ __('content.beneficiary_name') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->beneficiary_account_number ?? '' }}"
                                name="beneficiary_account_number"
                                placeholder="{{ __('content.beneficiary_account_number') }}  / {{ __('content.iban') }}"
                                class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->currency ?? '' }}" name="currency"
                                placeholder="{{ __('content.currency') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('site-banking-details.index') }}">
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
            <h4 class="card-title">{{ __('content.banking_details_list') }}</h4>
            <div class="heading-elements">
                @can('create-bank_trans_specs')
                    <a class="btn btn-dark" href="{{ route('bank-trans-specs.index') }}">
                        <i class="la la-bank"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.bank_transfer_specs') }}</span>
                    </a>
                @endcan

                @can('create-site_banking_detail')
                    <a class="btn btn-success" href="{{ route('site-banking-details.create') }}"><i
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
                                <th>{{ __('content.beneficiary_bank') }}</th>
                                <th>{{ __('content.beneficiary_name') }}</th>
                                <th>{{ __('content.account_number') }} / {{ __('content.iban') }}</th>
                                <th>{{ __('content.swift_code') }}</th>
                                <th>{{ __('content.currency') }}</th>
                                <th>{{ __('content.types') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($siteBankingDetails) > 0)
                                @php $counter = ($siteBankingDetails->currentpage()-1) * $siteBankingDetails->perpage() + 1; @endphp
                                @foreach ($siteBankingDetails as $detail)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $detail->beneficiary_bank ?? '-' }}</td>
                                        <td>{{ $detail->beneficiary_name  ?? '-'}}</td>
                                        <td>{{ $detail->beneficiary_account_number ?? '-' }}</td>
                                        <td>{{ $detail->swift_code ?? '-' }}</td>
                                        <td>{{ $detail->currency_id ? $detail->currency->code : '-' }}</td>
                                        <td>{{ $detail->type ?? '-' }}</td>
                                        <td>{{ $detail->created_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('site-banking-details.show', $detail->id) }}">{{ __('content.show') }}
                                                    </a>
                                                    @can('delete-site_banking_detail')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('site-banking-details.destroy', $detail->id) }}"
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
                                    <td colspan="8">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $siteBankingDetails])
                </div>
            </div>
        </div>
    </div>

@endsection
