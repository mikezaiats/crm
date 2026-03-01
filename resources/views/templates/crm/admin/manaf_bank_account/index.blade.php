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
                <form class="form-horizontal" action="{{ route('manaf-bank-accounts.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <input type="text" value="{{ $request->get('account_number') ?? '' }}" name="account_number"
                                    placeholder="{{ __('content.account_number') }}" class="form-control" />
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('manaf-bank-accounts.index') }}">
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
            <h4 class="card-title">{{ __('content.manaf_bank_account_lookups') }}</h4>
            <div class="heading-elements">
                @can('create-manaf_bank_account')
                    <a class="btn btn-success" href="{{ route('manaf-bank-accounts.create') }}"><i class="la la-plus"></i> <span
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
                                <th>{{ __('content.bank_name') }}</th>
                                <th>{{ __('content.account_number') }}</th>
                                <th>{{ __('content.iban') }}</th>
                                <th>{{ __('content.currency') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $counter = ($manaf_bank_accounts->currentpage()-1) * $manaf_bank_accounts->perpage() + 1; @endphp
                            @forelse ($manaf_bank_accounts as $manaf_bank_account)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    @if (locale() == 'ar')
                                        <td>{{ $manaf_bank_account->bank_name_ar ?? '-'  }}</td>
                                    @else
                                        <td>{{ $manaf_bank_account->bankLookup->bank_name_en ?? '-'  }}</td>
                                    @endif
                                    <td>{{ $manaf_bank_account->account_number ?? '-'  }}</td>
                                    <td>{{ $manaf_bank_account->iban ?? '-'  }}</td>
                                    <td>{{ $manaf_bank_account->currency ?? '-'  }}</td>
                                    <td>{{ $manaf_bank_account->created_at ?? '-' }}</td>
                                    <td>{{ $manaf_bank_account->updated_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="{{ route('manaf-bank-accounts.show', $manaf_bank_account->id) }}">
                                                    {{ __('content.show') }}
                                                </a>
                                                @can('delete-manaf_bank_account')
                                                    <a class="confirmation_dialog dropdown-item"
                                                        data-url="{{ route('manaf-bank-accounts.destroy', $manaf_bank_account->id) }}"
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
                                    <td colspan="8">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $manaf_bank_accounts])
                </div>
            </div>
        </div>
    </div>

@endsection
