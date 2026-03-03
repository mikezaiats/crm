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
                            <form class="form-horizontal" action="{{ route('material-dimensions.index') }}" method="GET"
                                class="form-horizontal">
                                <div class="form-group row mb-0">
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="number" value="{{ $request->get('height') ?? '' }}" name="height"
                                            placeholder="{{ __('content.height') }}" class="form-control" />
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="number" value="{{ $request->get('width') ?? '' }}" name="width"
                                            placeholder="{{ __('content.width') }}" class="form-control" />
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                            <i class="la la-search"></i> {{ __('content.search') }}
                                        </button>
                                        <a class="btn btn-outline-danger btn-loading" href="{{ route('material-dimensions.index') }}">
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
                        <h4 class="card-title">{{ __('content.material_dimensions') }}</h4>
                        <div class="heading-elements">
                            @can('export-material_dimension')
                                <a class="btn btn-warning text-white @if (count($data) == '0') disabled @endif"
                                    data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                                    href="{{ route('material-dimensions.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                                    <i class="la la-download"></i>
                                    <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                                </a>
                            @endcan

                            @can('create-material_dimension')
                                <a class="btn btn-success" href="{{ route('material-dimensions.create') }}"> <i class="la la-plus"></i>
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
                                            <th>{{ __('content.dimension') }}</th>
                                            <th>{{ __('content.name') }}</th>
                                            <th>{{ __('content.created_at') }}</th>
                                            <th>{{ __('content.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($data) > 0)
                                            @php $counter = ($data->currentpage()-1) * $data->perpage() + 1; @endphp
                                            @foreach ($data as $item)
                                                <tr>
                                                    <td>{{ $counter++ }}</td>
                                                    <td>{{ $item->full_dimension }}</td>
                                                    <td>{{ $item->name ?? '-' }}</td>
                                                    <td>{{ $item->created_at ?? '-' }}</td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                                aria-haspopup="true" aria-expanded="true">
                                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                            </a>
                                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                                <a class="dropdown-item"
                                                                    href="{{ route('material-dimensions.show', $item->id) }}">{{ __('content.show') }}
                                                                </a>
                                                                @can('delete-material_dimension')
                                                                    <a class="dropdown-item confirmation_dialog"
                                                                        data-url="{{ route('material-dimensions.destroy', $item->id) }}"
                                                                        data-method="DELETE" data-placement="top"
                                                                        data-title="tooltip" title="">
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
                                                <td colspan="5">{{ __('content.no_data_available') }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                                @include('templates.pub.paginator', ['model' => $data])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
