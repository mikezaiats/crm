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
                <form class="form-horizontal" action="{{ route('payment-method-reports.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->name ?? '' }}" name="name" placeholder="{{ __('content.payment_method') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="country" class="form-control selectpicker"  data-live-search="true" title="{{ __('content.country') }}">
                                <option value="">{{ __('content.country') }}</option>
                                @foreach ($all_countries as $country_id => $country_name)
                                    <option value="{{ $country_id }}" @if ($request->country == $country_id) selected @endif>
                                        {{ $country_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="currency" class="form-control selectpicker" data-live-search="true" title="{{ __('content.currency') }}">
                                <option value="">{{ __('content.currency') }}</option>

                                @foreach ($all_currencies as $currency_id => $currency_code)
                                    <option value="{{ $currency_id }}" @if ($request->currency == $currency_id) selected @endif>
                                        {{ $currency_code }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('payment-method-reports.index') }}">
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
            <h4 class="card-title">{{ __('content.payment_method_report') }}</h4>
            <div class="heading-elements">
                @can('export-payment_method_report')
                    <a class="btn btn-warning text-white @if (count($methods) == '0') disabled @endif"
                        href="{{ route('payment-method-reports.export') }}">
                        <i class="la la-download"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.export') }}</span></a>
                @endcan
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover w-100" style="overflow-x: scroll;">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.icon') }}</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.min_deposit') }}</th>
                                <th>{{ __('content.max_deposit') }}</th>
                                <th>{{ __('content.deposit_type') }}</th>
                                <th>{{ __('content.deposit_execution_period') }}</th>
                                <th>{{ __('content.withdrawal_execution_period') }}</th>
                                <th>{{ __('content.deposit_fees') }}</th>
                                <th>{{ __('content.withdrawal_fees') }}</th>
                                <th>{{ __('content.active_on') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $counter = ($methods->currentpage()-1) * $methods->perpage() + 1; @endphp
                            @forelse ($methods as $method)
                                @php
                                    $method_websites = json_decode($method->websites) ?? [];
                                    $method_websites = is_array($method_websites) ? $method_websites : [$method_websites];
                                    $websites_list = [];
                                @endphp
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td><img class="icon4" src="{{ asset('storage/payments/' . $method->icon) }}"/></td>
                                    <td>{{ $method->name }}</td>
                                    <td>{{ $method->min_deposit ? $method->min_deposit . ' USD' : '-' }}</td>
                                    <td>{{ $method->max_deposit ? $method->max_deposit . ' USD' : '-' }}</td>
                                    <td>{{ $method::EXECUTION_TYPES[$method->deposit_type] ?? 'NULL' }}</td>
                                    <td>{{ $method->deposit_execution_period ?? 'NULL' }}</td>
                                    <td>{{ $method->withdrawal_execution_period ?? 'NULL' }}</td>
                                    <td>{{ $method->deposit_fees ?? 'NULL' }}</td>
                                    <td>{{ $method->withdrawal_fees ?? 'NULL' }}</td>
                                    <td>
                                        @forelse ($method_websites as $site_id)
                                            @if (array_key_exists($site_id, $affiliate_websites))
                                                @php $websites_list[] = $affiliate_websites[$site_id] @endphp
                                            @endif
                                        @empty
                                            <span class="text-danger">{{ __('content.status_inactive') }}</span>
                                        @endforelse
                                        {!! implode(',<br/>', $websites_list) !!}
                                    </td>
                                    <td>
                                        @if (count($method_websites) > 0)
                                            <a class="btn btn-sm btn-outline-dark" data-toggle="collapse"
                                                href="#collapse_{{ $method->id }}" role="button" aria-expanded="false"
                                                aria-controls="collapse_{{ $method->id }}">
                                                {{ __('content.countries') }}
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                @if (count($method_websites) > 0)
                                    @php
                                        $d_method_countries = json_decode($method->countries) ?? [];
                                        $d_method_countries = is_array($d_method_countries) ? $d_method_countries : [$d_method_countries];
                                        $w_method_countries = json_decode($method->countries_withdraw) ?? [];
                                        $w_method_countries = is_array($w_method_countries) ? $w_method_countries : [$w_method_countries];
                                        $d_country_list = $w_country_list = [];
                                    @endphp
                                    <tr class="collapse" id="collapse_{{ $method->id }}">
                                        <td></td>
                                        <td colspan="6">
                                            <b>{{ __('content.authorized_regions') }}
                                                ({{ __('content.deposit') }}):</b>
                                            @forelse ($d_method_countries as $d_country_id)
                                                @if ($d_country_id == 'all')
                                                    {{ __('content.all_countries') }}
                                                @else
                                                    @if (array_key_exists($d_country_id, $all_countries))
                                                        @php $d_country_list[] = $all_countries[$d_country_id] @endphp
                                                    @endif
                                                @endif
                                            @empty
                                                -
                                            @endforelse
                                            {{ implode(', ', (array) $d_country_list) }}
                                        </td>

                                        <td colspan="5">
                                            <b>{{ __('content.authorized_regions') }}
                                                ({{ __('content.withdraw') }}):</b>
                                            @forelse ($w_method_countries as $w_country_id)
                                                @if ($w_country_id == 'all')
                                                    {{ __('content.all_countries') }}
                                                @else
                                                    @if (array_key_exists($w_country_id, $all_countries))
                                                        @php $w_country_list[] = $all_countries[$w_country_id] @endphp
                                                    @endif
                                                @endif
                                            @empty
                                                -
                                            @endforelse
                                            {{ implode(', ', (array) $w_country_list) }}
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="12">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $methods])
                </div>
            </div>
        </div>
    </div>

@endsection
