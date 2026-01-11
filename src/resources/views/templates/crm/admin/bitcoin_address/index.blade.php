@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.bitcoin_wallet_repo') }}</h4>
            <div class="heading-elements">
                @can('create-bitcoin_address')
                    <a class="btn btn-success" href="{{ route('bitcoin_address.create') }}"><i class="la la-plus"></i>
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
                                <th>{{ __('content.address') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                        @php
                            $counter = ($bitcoinWallets->currentpage() - 1) * $bitcoinWallets->perpage() + 1;
                        @endphp
                        @forelse ($bitcoinWallets as $bitcoinWallet)
                            <tr>
                                <td>{{ $counter++ }}</td>
                                <td>{{ $bitcoinWallet->address}}</td>
                                <td>{{ $bitcoinWallet->created_at}}</td>
                                <td>{{ $bitcoinWallet->updated_at}}</td>
                                <td>
                                    <div class="dropdown">
                                        <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                           aria-haspopup="true" aria-expanded="true">
                                            <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                        </a>
                                        <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                @can('delete-bitcoin_address')
                                                <a class="dropdown-item confirmation_dialog"
                                                   data-url="{{ route('bitcoin_address.destroy', $bitcoinWallet->id) }}"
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
                    @include('templates.pub.paginator', ['model' => $bitcoinWallets])

                </div>
            </div>
        </div>
    </div>

@endsection
