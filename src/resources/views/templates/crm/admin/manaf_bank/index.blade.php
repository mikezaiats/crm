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
                <form class="form-horizontal" action="{{ route('manaf-banks.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <input type="text" value="{{ $request->get('bank_name_en') ?? '' }}" name="bank_name_en"
                                    placeholder="{{ __('content.bank_name_en') }}" class="form-control" />
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <input type="text" value="{{ $request->get('bank_name_ar') ?? '' }}" name="bank_name_ar"
                                    placeholder="{{ __('content.bank_name_ar') }}" class="form-control" />
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <input type="text" value="{{ $request->get('bank_code') ?? '' }}" name="bank_code"
                                    placeholder="{{ __('content.bank_code') }}" class="form-control" />
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('manaf-banks.index') }}">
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
            <h4 class="card-title">{{ __('content.manaf_bank_lookups') }}</h4>
            <div class="heading-elements">
                @can('create-manaf_bank')
                    <a class="btn btn-success" href="{{ route('manaf-banks.create') }}"><i class="la la-plus"></i> <span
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
                                <th>{{ __('content.bank_name_en') }}</th>
                                <th>{{ __('content.bank_name_ar') }}</th>
                                <th>{{ __('content.bank_code') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $counter = ($manaf_banks->currentpage()-1) * $manaf_banks->perpage() + 1; @endphp
                            @forelse ($manaf_banks as $manaf_bank)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $manaf_bank->bank_name_en ?? '-'  }}</td>
                                    <td>{{ $manaf_bank->bank_name_ar ?? '-'  }}</td>
                                    <td>{{ $manaf_bank->bank_code ?? '-' }}</td>
                                    <td>{{ $manaf_bank->created_at ?? '-' }}</td>
                                    <td>{{ $manaf_bank->updated_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="{{ route('manaf-banks.show', $manaf_bank->id) }}">
                                                    {{ __('content.show') }}
                                                </a>
                                                @can('delete-manaf_bank')
                                                    <a class="confirmation_dialog dropdown-item"
                                                        data-url="{{ route('manaf-banks.destroy', $manaf_bank->id) }}"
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
                    @include('templates.pub.paginator', ['model' => $manaf_banks])
                </div>
            </div>
        </div>
    </div>

@endsection
