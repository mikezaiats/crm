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
                <form class="form-horizontal" action="{{ route('account-types.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->name ?? '' }}" name="name"
                                   placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>

                        @if (count($affiliate_websites) > 0)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="site_id" id="site_id" class="form-control selectpicker"
                                    title="{{ __('content.regulation_entity') }}"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.regulation_entity') }}">
                                    <option value="">{{ __('content.regulation_entity') }}</option>
                                    @foreach ($affiliate_websites as $e_key => $e_name)
                                        <option value="{{ $e_key }}"
                                            @if ($request->get('site_id') == $e_key) selected @endif>{{ $e_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('account-types.index') }}">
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
            <h4 class="card-title">{{ __('content.account_types') }}</h4>
            <div class="heading-elements">
                @can('create-account_type')
                    <a class="btn btn-success" href="{{ route('account-types.create') }}"><i class="la la-plus"></i>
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
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.websites') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($accountTypes) > 0)
                                @php $counter = ($accountTypes->currentpage()-1) * $accountTypes->perpage() + 1; @endphp
                                @foreach ($accountTypes as $accountType)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $accountType->name ?? '-' }}</td>
                                        <td>
                                            @if ($affiliate_websites && $accountType->affiliate_website_id ?? [])
                                                {{ $accountType->affiliateWebsite?->name ?? '-' }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $accountType->created_at ?? '-' }}</td>
                                        <td>{{ $accountType->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('account-types.show', $accountType->id) }}">{{ __('content.show') }}
                                                    </a>
                                                    @can('delete-account_type')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('account-types.destroy', $accountType->id) }}"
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
                    @include('templates.pub.paginator', ['model' => $accountTypes])
                </div>
            </div>
        </div>
    </div>

@endsection
