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
                            <form class="form-horizontal" action="{{ route('company-holders.index') }}" method="GET"
                                class="form-horizontal">
                                <div class="form-group row mb-0">
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                            placeholder="{{ __('content.name') }}" class="form-control" />
                                    </div>

                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->get('company') ?? '' }}" name="company"
                                            placeholder="{{ __('content.company') }}" class="form-control" />
                                    </div>

                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->get('country') ?? '' }}" name="country"
                                            placeholder="{{ __('content.country') }}" class="form-control" />
                                    </div>

                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->get('email') ?? '' }}" name="email"
                                            placeholder="{{ __('content.email') }}" class="form-control" />
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                            <i class="la la-search"></i> {{ __('content.search') }}
                                        </button>
                                        <a class="btn btn-outline-danger btn-loading"
                                            href="{{ route('company-holders.index') }}">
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
                        <h4 class="card-title">{{ __('content.company_holder_list') }}</h4>
                        <div class="heading-elements">
                            @can('create-company_holder')
                                <a class="btn btn-success" href="{{ route('company-holders.create') }}"><i
                                        class="la la-plus"></i> {{ __('content.create') }} </a>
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
                                            <th>{{ __('content.gender') }}</th>
                                            <th>{{ __('content.email') }}</th>
                                            <th>{{ __('content.country') }}</th>
                                            <th>{{ __('content.birthdate') }}</th>
                                            <th>{{ __('content.company') }}</th>
                                            <th>{{ __('content.created_at') }}</th>
                                            <th>{{ __('content.updated_at') }}</th>
                                            <th>{{ __('content.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($company_holders) > 0)
                                            @php $counter = ($company_holders->currentpage()-1) * $company_holders->perpage() + 1; @endphp
                                            @foreach ($company_holders as $company_holder)
                                                @php
                                                    $company_holder = $company_holder->user ?? $company_holder;
                                                @endphp
                                                <tr>
                                                    <td>{{ $counter++ }}</td>
                                                    <td>{{ $company_holder->name ?? $company_holder->first_name . ' ' . $company_holder->last_name ?? '-' }}</td>
                                                    <td>{{ $company_holder->gender->name ?? '-' }}</td>
                                                    <td>{{ $company_holder->email ?? '-' }}</td>
                                                    <td>{{ $company_holder->country->name ?? '-' }}</td>
                                                    <td>{{ $company_holder->birthdate }}</td>
                                                    <td>{{ $company_holder->company->company_name ?? '-' }}</td>
                                                    <td>{{ $company_holder->created_at ?? '-' }}</td>
                                                    <td>{{ $company_holder->updated_at ?? '-' }}</td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                                aria-haspopup="true" aria-expanded="true">
                                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                            </a>
                                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                                <a class="dropdown-item"
                                                                    href="{{ $company_holder->application_id ? route('manage-applications.show', [$company_holder->application_id, 'profile-information']) : route('company-holders.show', $company_holder->id) }}">
                                                                    {{ __('content.show') }}
                                                                </a>

                                                                @can('delete-company_holder')
                                                                    <a class="confirmation_dialog dropdown-item"
                                                                        data-url="{{ route('company-holders.destroy', $company_holder->application_id ? $company_holder->companyHolder->id : $company_holder->id) }}"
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
                                @include('templates.pub.paginator', ['model' => $company_holders])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
