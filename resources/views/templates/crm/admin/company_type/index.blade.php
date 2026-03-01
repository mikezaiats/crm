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
                <form class="form-horizontal" action="{{ route('company-types.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('type') ?? '' }}" name="type"
                                placeholder="{{ __('content.type') }}" class="form-control" />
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
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('company-types.index') }}">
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
            <h4 class="card-title">{{ __('content.company_types') }}</h4>
            <div class="heading-elements">
                @can('export-company_type')
                    <a class="btn btn-warning text-white @if (count($company_types) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('company-types.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                 @endcan
                 @can('create-company_type')
                    <a class="btn btn-success" href="{{ route('company-types.create') }}"><i class="la la-plus"></i>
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
                                <th>{{ __('content.type') }}</th>
                                <th>{{ __('content.key') }}</th>
                                <th>{{ __('content.websites') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($company_types) > 0)
                                @php $counter = ($company_types->currentpage()-1) * $company_types->perpage() + 1; @endphp
                                @foreach ($company_types as $company_type)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $company_type->type }}</td>
                                        <td>{{ $company_type->key }}</td>
                                        <td>
                                            @forelse ($company_type->websites ?? [] as $website_id)
                                                @if (array_key_exists($website_id, $websites))
                                                    {{ $websites[$website_id] }}
                                                    @if (!$loop->last)<br/>@endif
                                                @endif
                                            @empty
                                                -
                                            @endforelse
                                        </td>
                                        <td>{{ $company_type->created_at ?? '-' }}</td>
                                        <td>{{ $company_type->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>

                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('company-types.show', $company_type->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>
                                                    @can('delete-company_type')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('company-types.destroy', $company_type->id) }}"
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
                                    <td colspan="7">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $company_types])
                </div>
            </div>
        </div>
    </div>

@endsection
