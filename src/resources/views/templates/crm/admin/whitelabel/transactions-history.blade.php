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
        <div class="card-content collapse{{  collapsed_filter() }}">
            <div class="card-body">
                <form class="form-horizontal"
                      id="transactions-history-form"
                      action="{{ route('whitelabel.transactions-history') }}" method="GET">
                    <div class="form-group row mb-0">

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('reference_id') ?? '' }}" name="reference_id"
                                   placeholder="{{ __('content.reference_id') }}" class="form-control"/>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="transaction_type" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.transaction_type') }}"
                                    title="{{ __('content.transaction_type') }}">
                                <option value="">{{ __('content.transaction_type') }}</option>
                                @foreach($transaction_types as $type)
                                    <option value="{{$type->id}}" @selected($request->get('transaction_type') == $type->id)>{{ str_replace('Whitelabel' , '' , $type->name)}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="status" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.status') }}"
                                    title="{{ __('content.status') }}">
                                <option value="" selected>{{ __('content.status') }}</option>
                                @foreach($statuses as $id => $status)
                                    <option
                                        value="{{$id}}" @selected($request->get('status') === (string)$id)>{{ $status}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <x-button prependIcon="la la-search" type="submit">{{  __('content.search') }}</x-button>
                            <x-button  prependIcon="la la-reply" href="{{ route('whitelabel.transactions-history') }}">{{  __('content.reset') }}</x-button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.transactions_history') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('content.reference_id') }}</th>
                            <th>{{ __('content.account_number') }}</th>
                            <th>{{ __('content.account_name') }}</th>
                            <th>{{ __('content.amount') }}</th>
                            <th>{{ __('content.type') }}</th>
                            <th>{{ __('content.status') }}</th>
                            <th>{{ __('content.created_date') }}</th>
                            <th>{{ __('content.last_update_time') }}</th>
                            <th>{{ __('content.action') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($transactions as $indexKey => $transaction)
                            <tr>
                                <td>{{ $indexKey+1}}</td>
                                <td>{{ $transaction->id}}</td>
                                <td>{{ array_to_string([ $transaction->account_number, $transaction->to_account_number]) ?? '-' }}</td>
                                <td>{{ $transaction->account_name ?? '-' }}</td>
                                <td>{{ $transaction->amount ?? '-' }}</td>
                                <td>{{ str_replace('Whitelabel' , '' , $transaction->type_name)  }}</td>
                                <td>{!! $transaction->statusBadge !!}</td>
                                <td>{{ $transaction->created_at->toDateTimeString()}}</td>
                                <td>{{ $transaction->updated_at->toDateTimeString()}}</td>
                                <td>
                                    <div class="dropdown">
                                        <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                           aria-haspopup="true" aria-expanded="true">
                                            <i class="la la-ellipsis-v la-2x align-middle"></i>
                                        </a>
                                        <span aria-labelledby="ActionNav" class="dropdown-menu">
                                            <a class="dropdown-item"
                                               href="{{ route('whitelabel.show', $transaction->id) }}">
                                               {{  __('content.show') }}
                                            </a>
                                        </span>
                                    </div>
                               </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10">{{ __('content.no_data_available') }}</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $transactions])
                </div>
            </div>
        </div>
    </div>

@endsection
