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
                <form class="form-horizontal" action="{{route('symbols.index')}}" method="GET">
                    <div class="form-group row mb-0">

                        {{-- Filter By Name --}}
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="search" value="{{$request->name ?? ''}}" name="name"
                                   placeholder="{{__('content.name')}}" class="form-control bg-none"/>
                        </div>

                        {{-- Filter By Security --}}
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="security_id" id="security_id" class="form-control selectpicker"
                                    title="{{ __('content.security') }}"

                                    data-live-search="true" data-live-search-placeholder="{{ __('content.security') }}">
                                <option value="">{{ __('content.security') }}</option>
                                @foreach($securities as $value => $label)
                                    <option value="{{$value}}"
                                            @if ($request->get('security_id') == $value) selected @endif>{{$label}}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Filter By Symbol Group --}}
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="symbol_group_id" id="symbol_group_id" class="form-control selectpicker"
                                    title="{{ __('content.symbol_group') }}"

                                    data-live-search="true" data-live-search-placeholder="{{ __('content.symbol_group') }}">
                                <option value="">{{ __('content.symbol_group') }}</option>
                                @foreach($symbol_groups as $value => $label)
                                    <option value="{{$value}}"
                                            @if ($request->get('symbol_group_id') == $value) selected @endif>{{$label}}</option>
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
                               href="{{ route('symbols.index') }}">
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
            <h4 class="card-title">{{__('content.symbols')}}</h4>
            <div class="heading-elements">
                @can('create-security')
                    <a class="btn btn-success" href="{{ route('symbols.create') }}"><i class="la la-plus"></i> <span
                            class="d-lg-inline-block d-none">{{__('content.create')}}</span></a>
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
                            <th>{{ __('content.name') }}</th>
                            <th>{{ __('content.symbol_group') }}</th>
                            <th>{{ __('content.base_currency') }}</th>
                            <th>{{ __('content.profit_currency') }}</th>
                            <th>{{ __('content.digits') }}</th>
                            <th>{{ __('content.contract_size') }}</th>
                            <th>{{ __('content.created_at') }}</th>
                            <th>{{ __('content.updated_at') }}</th>
                            <th>{{ __('content.action') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php $counter = ($symbols->currentpage()-1) * $symbols->perpage() + 1; @endphp
                        @forelse ($symbols as $symbol)
                            <tr>
                                <td>{{ $counter++ }}</td>
                                <td>{{ $symbol->name }}</td>
                                <td>{{ $symbol->symbolGroup?->name }}</td>
                                <td>{{ $symbol->base_currency ?? '-' }}</td>
                                <td>{{ $symbol->profit_currency ?? '-' }}</td>
                                <td>{{ $symbol->digits ?? '-' }}</td>
                                <td>{{ $symbol->contract_size }}</td>
                                <td>{{ $symbol->created_at ?? '-' }}</td>
                                <td>{{ $symbol->updated_at ?? '-' }}</td>
                                <td>
                                    <div class="dropdown">
                                        <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                           aria-haspopup="true" aria-expanded="true">
                                            <i class="la la-ellipsis-v la-2x align-middle"></i>
                                        </a>
                                        <span aria-labelledby="ActionNav" class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('symbols.show', $symbol->id) }}">
                                                {{ __('content.show') }}
                                            </a>
                                            @can('delete-security')
                                                <a class="confirmation_dialog dropdown-item"
                                                   data-url="{{ route('symbols.destroy', $symbol->id) }}"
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
                    @include('templates.pub.paginator', ['model' => $symbols])
                </div>
            </div>
        </div>
    </div>

@endsection
