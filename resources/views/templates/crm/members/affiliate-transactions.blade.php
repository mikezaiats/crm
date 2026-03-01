@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    <x-page-card title="{{ __('content.user_management') }}">
        @slot('prepend')
            @include('templates.crm.partials.view-affiliate-tabs')
        @endslot

        @slot('actions')
            <x-button prependIcon="la la-download" class="{{ !count($transactions) ? 'disabled' : '' }}" size="sm"
                href="{{ route('affiliate-transactions.export') }}">
                <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
            </x-button>
        @endslot

        <form class="form-horizontal" action="{{ route('affiliate-transactions') }}" method="GET">
            <div class="form-group row mb-0">
                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                    <input type="text" value="{{ $request->app_id ?? '' }}" name="app_id"
                        placeholder="{{ __('content.app_id') }}" class="form-control" />
                </div>

                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                    <input type="text" value="{{ $request->name ?? '' }}" name="name"
                        placeholder="{{ __('content.name') }}" class="form-control" />
                </div>
                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                    <select name="type" class="form-control selectpicker" data-live-search="true"
                        data-live-search-placeholder="{{ __('content.transaction_type') }}"
                        title="{{ __('content.transaction_type') }}">
                        <option value="">{{ __('content.transaction_type') }}</option>
                        @foreach ($types_strings as $id => $name)
                            <option @if ($id == $request->get('type')) selected="selected" @endif
                                value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" id="created_at_from">{{ __('content.from') }}</span>
                        </div>
                        <input type="date" class="form-control" name="created_at_from" aria-describedby="created_at_from"
                            value="{{ $request->created_at_from ?? '' }}">
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" id="created_at_to">{{ __('content.to') }}</span>
                        </div>
                        <input type="date" class="form-control" name="created_at_to" aria-describedby="created_at_to"
                            value="{{ $request->created_at_to ?? '' }}">
                    </div>
                </div>

            </div>
            <div class="form-group row mb-0">
                <div class="col-xl-12 col-lg-12 col-md-12">
                    <x-button prependIcon="la la-reply" outlined class="btn btn-outline-danger btn-loading"
                        href="{{ route('affiliate-transactions') }}">
                        {{ __('content.reset') }}
                    </x-button>
                    <x-button prependIcon="la la-search" type="submit" class="btn btn-md btn-outline-dark btn-loading">
                        {{ __('content.search') }}
                    </x-button>

                </div>
            </div>
        </form>

        <div class="table-responsive mt-2">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('content.app_id') }}</th>
                        <th>{{ __('content.name') }}</th>
                        <th>{{ __('content.transaction_type') }}</th>
                        <th>{{ __('content.payment_type') }}</th>
                        <th>{{ __('content.amount') }}</th>
                        <th>{{ __('content.created_at') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @php $counter = ($transactions->currentpage()-1) * $transactions->perpage() + 1; @endphp
                    @forelse($transactions as $transaction)
                        <tr>
                            <td>{{ $counter++ }}</td>
                            <td>{{ $transaction->application_id ?? '-' }}</td>
                            <td>{{ $transaction->user->getUserHolderName() ?? '-' }}</td>
                            <td>{{ $transaction->transactionType->name }}</td>
                            <td>{{ $transaction->paymentGateway->name ?? '-' }}</td>
                            <td>{{ $transaction->getTransactionAmount() }}</td>
                            <td>{{ $transaction->created_at ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr class="no-hover">
                            <td colspan="11">
                                <x-no-data img="templates/crm/client/imgs/users.svg"
                                    title="{{ __('content.no_data_available') }}">
                                </x-no-data>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @include('templates.pub.paginator', ['model' => $transactions])
        </div>
    </x-page-card>

@endsection
