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
                            <form class="form-horizontal" action="{{ route('cities.index') }}" method="GET"
                                class="form-horizontal">
                                <div class="form-group row mb-0">

                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <select name="country_id" id="country_id" class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}"
                                            title="{{ __('content.country') }}">
                                            <option value="">{{ __('content.country') }}</option>
                                            @foreach ($countries as $id => $name)
                                                <option value="{{ $id }}"
                                                    @if ($request->country_id == $id) selected @endif>{{ $name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <select name="province_id" id="province_id" class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.province') }}"
                                            title="{{ __('content.province') }}">
                                            <option value="">{{ __('content.province') }}</option>
                                            @foreach ($provinces as $id => $name)
                                                <option value="{{ $id }}"
                                                    @if ($request->province_id == $id) selected @endif>{{ $name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input class="form-control" type="text" name="name"
                                            value="{{ $request->name ?? '' }}"
                                            placeholder="{{ __('content.name') }}">
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                            <i class="la la-search"></i> {{ __('content.search') }}
                                        </button>
                                        <a class="btn btn-outline-danger btn-loading" href="{{ route('cities.index') }}">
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
                        <h4 class="card-title">{{ __('content.cities') }}</h4>
                        <div class="heading-elements">
                            @can('export-city')
                                <a class="btn btn-warning text-white @if (count($cities) == '0') disabled @endif"
                                    data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                                    href="{{ route('cities.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                                    <i class="la la-download"></i>
                                    <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                                </a>
                            @endcan
                            @can('create-city')
                                <a class="btn btn-success"
                                    data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                                    href="{{ route('cities.create') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                                    <i class="la la-plus"></i> <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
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

                                            <th>{{ __('content.country') }}</th>
                                            <th>{{ __('content.province') }}</th>
                                            <th>{{ __('content.name') }}</th>
                                            <th>{{ __('content.created_at') }}</th>
                                            <th>{{ __('content.updated_at') }}</th>
                                            <th>{{ __('content.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($cities as $city)
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $city->province->country->name }}</td>
                                                <td>{{ $city->province->name }}</td>

                                                <td>{{ $city->name }}</td>

                                                <td>{{ $city->created_at ?? '-' }}</td>
                                                <td>{{ $city->updated_at ?? '-' }}</td>

                                                <td>
                                                    <div class="dropdown">
                                                        <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                            aria-haspopup="true" aria-expanded="true">
                                                            <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                        </a>
                                                        <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                            <a class="dropdown-item"
                                                                href="{{ route('cities.show', $city->id) }}">
                                                                {{ __('content.show') }}
                                                            </a>

                                                            <a class="dropdown-item"
                                                                href="{{ route('cities.edit', $city->id) }}">
                                                                <i class="la la-edit"></i> {{ __('content.edit') }}
                                                            </a>

                                                            @can('delete-city')
                                                                <a class="confirmation_dialog dropdown-item"
                                                                    data-url="{{ route('cities.destroy', $city->id) }}"
                                                                    data-method="DELETE">
                                                                    {{ __('content.delete') }}
                                                                    ` </a>
                                                            @endcan
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6">{{ __('content.no_data_available') }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                @include('templates.pub.paginator', ['model' => $cities])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
