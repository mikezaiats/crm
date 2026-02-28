@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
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
                            <form class="form-horizontal" action="{{ route('companies.index') }}" method="GET"
                                class="form-horizontal">
                                <div class="form-group row mb-0">
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->get('company_name') ?? '' }}"
                                            name="company_name" placeholder="{{ __('content.company_name') }}"
                                            class="form-control" />
                                    </div>

                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->get('company_type') ?? '' }}"
                                            name="company_type" placeholder="{{ __('content.company_type') }}"
                                            class="form-control" />
                                    </div>

                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->get('company_number') ?? '' }}"
                                            name="company_number" placeholder="{{ __('content.company_number') }}"
                                            class="form-control" />
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                            <i class="la la-search"></i> {{ __('content.search') }}
                                        </button>
                                        <a class="btn btn-outline-danger btn-loading"
                                            href="{{ route('companies.index') }}">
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
                        <h4 class="card-title">{{ __('content.companies') }}</h4>
                        <div class="heading-elements">
                            @can('create-company')
                                <a class="btn btn-success"
                                    href="{{ route('companies.create', ['app_id' => $selected_app_id ?? '']) }}"><i
                                        class="la la-plus"></i> {{ __('content.create') }}</a>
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
                                            <th>{{ __('content.user_name') }}</th>
                                            <th>{{ __('content.company_name') }}</th>
                                            <th>{{ __('content.company_type') }}</th>
                                            <th>{{ __('content.company_number') }}</th>
                                            <th>{{ __('content.created_at') }}</th>
                                            <th>{{ __('content.updated_at') }}</th>
                                            <th>{{ __('content.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($companies) > 0)
                                            @php $counter = ($companies->currentpage()-1) * $companies->perpage() + 1; @endphp
                                            @foreach ($companies as $comp)
                                                <tr>
                                                    <td>{{ $counter++ }}</td>
                                                    <td>{{ $comp->application->user[0]->first_name }}
                                                        {{ $comp->application->user[0]->last_name }}</td>
                                                    <td>{{ $comp->company_name }}</td>
                                                    <td>{{ $comp->company_type ?? '-' }}</td>
                                                    <td>{{ $comp->company_number ?? '-' }}</td>
                                                    <td>{{ $comp->created_at ?? '-' }}</td>
                                                    <td>{{ $comp->updated_at ?? '-' }}</td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                                aria-haspopup="true" aria-expanded="true">
                                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                            </a>
                                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                                <a class="dropdown-item"
                                                                    href="{{ route('companies.show', $comp->id) }}">
                                                                    {{ __('content.show') }}
                                                                </a>

                                                                @can('delete-company')
                                                                    <a class="confirmation_dialog dropdown-item"
                                                                        data-url="{{ route('companies.destroy', $comp->id) }}"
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
                                                <td colspan="8">{{ __('content.no_data_available') }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                                @include('templates.pub.paginator', ['model' => $companies])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
