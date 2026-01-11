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
                <form class="form-horizontal" action="{{ route('transaction-types.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('key') ?? '' }}" name="key"
                                placeholder="{{ __('content.key') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('transaction-types.index') }}">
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
            <h4 class="card-title">{{ __('content.transaction_types') }}</h4>
            <div class="heading-elements">
                @can('create-transaction_type')
                    <a class="btn btn-success" href="{{ route('transaction-types.create') }}"><i class="la la-plus"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
                    </a>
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
                                <th>{{ __('content.key') }}</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.description') }}</th>
                                <th>{{ __('content.cancelable') }}</th>
                                <th>{{ __('content.direction') }}</th>
                                <th>{{ __('content.count') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($transaction_types) > 0)
                                @php $counter = ($transaction_types->currentpage()-1) * $transaction_types->perpage() + 1; @endphp
                                @foreach ($transaction_types as $type)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $type->key ?? '-' }}</td>
                                        <td>{{ $type->name }}</td>
                                        <td>{{ !blank($type->description) ? $type->description : '-' }}</td>
                                        <td>{{ $type::$cancelable[$type->cancelable] }}</td>
                                        <td>{{ $type->direction ?? __('content.no_effect') }}</td>
                                        <td>{{ trans_choice('content.trans_count', $type->transactions_count) }}</td>
                                        <td>{{ $type->created_at ?? '-' }}</td>
                                        <td>{{ $type->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('transaction-types.show', $type->id) }}">{{ __('content.show') }}
                                                    </a>

                                                    @can('delete-transaction_type')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('transaction-types.destroy', $type->id) }}"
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
                    @include('templates.pub.paginator', ['model' => $transaction_types])
                </div>
            </div>
        </div>
    </div>

@endsection
