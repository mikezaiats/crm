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
                <form class="form-horizontal" action="{{ route('bank-trans-specs.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="country" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}">
                                <option value="">{{ __('content.country') }}</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}" @if ($request->get('country') != '' && $request->get('country') == $country->id) selected @endif>
                                        {{ $country->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="account_number" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.account_number') }}">
                                <option value="">{{ __('content.account_number') }}</option>
                                @foreach ($statuses as $key => $status)
                                    <option value="{{ $key }}" @if ($request->get('account_number') != '' && $request->get('account_number') == $key) selected @endif>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="swift_code" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.swift_code') }}">
                                <option value="">{{ __('content.swift_code') }}</option>
                                @foreach ($statuses as $key => $status)
                                    <option value="{{ $key }}" @if ($request->get('swift_code') != '' && $request->get('swift_code') == $key) selected @endif>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="iban" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.iban') }}">
                                <option value="">{{ __('content.iban') }}</option>
                                @foreach ($statuses as $key => $status)
                                    <option value="{{ $key }}" @if ($request->get('iban') != '' && $request->get('iban') == $key) selected @endif>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="routing" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.routing') }}">
                                <option value="">{{ __('content.routing') }}</option>
                                @foreach ($statuses as $key => $status)
                                    <option value="{{ $key }}" @if ($request->get('routing') != '' && $request->get('routing') == $key) selected @endif>
                                        {{ $status }}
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
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('bank-trans-specs.index') }}">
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
            <h4 class="card-title">{{ __('content.bank_transfer_specs') }}</h4>
            <div class="heading-elements">
                @can('create-bank_trans_specs')
                    <a class="btn btn-success" href="{{ route('bank-trans-specs.create') }}"><i class="la la-plus"></i>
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
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.account_number') }}</th>
                                <th>{{ __('content.swift_code') }}</th>
                                <th>{{ __('content.bsb_code') }}</th>
                                <th>{{ __('content.iban') }}</th>
                                <th>{{ __('content.routing') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $counter = ($countries_specs->currentpage() - 1) * $countries_specs->perpage() + 1;
                            @endphp
                            @forelse ($countries_specs as $country)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $country->country->name }}</td>
                                    <td>{{ $country->account_number ? 'required' : 'optional' }}</td>
                                    <td>{{ $country->swift_code ? 'required' : 'optional' }}</td>
                                    <td>{{ $country->bsb_code ? 'required' : 'optional' }}</td>
                                    <td>{{ $country->iban ? 'required' : 'optional' }}</td>
                                    <td>{{ $country->routing ? 'required' : 'optional' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="{{ route('bank-trans-specs.show', $country->id) }}">{{ __('content.show') }}
                                                </a>
                                                @can('delete-country')
                                                    <a class="dropdown-item confirmation_dialog"
                                                        data-url="{{ route('bank-trans-specs.destroy', $country->id) }}"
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
                                    <td colspan="7">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $countries_specs])
                </div>
            </div>
        </div>
    </div>
@endsection
