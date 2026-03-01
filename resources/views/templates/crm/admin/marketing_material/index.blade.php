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
                <form class="form-horizontal" action="{{ route('marketing-materials.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="material_category_id" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.all_categories') }}"
                                title="{{ __('content.all_categories') }}">
                                <option value="">{{ __('content.all_categories') }}</option>
                                @foreach ($categories as $key => $value)
                                    <option value="{{ $key }}"
                                        @if ($key == $request->get('material_category_id')) selected @endif>
                                        {{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="material_dimension_id" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.all_dimensions') }}"
                                title="{{ __('content.all_dimensions') }}">
                                <option value="">{{ __('content.all_dimensions') }}</option>
                                @foreach ($dimensions as $key => $value)
                                    <option value="{{ $key }}"
                                        @if ($key == $request->get('material_dimension_id')) selected @endif>
                                        {{ $value }}</option>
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
                                href="{{ route('marketing-materials.index') }}">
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
            <h4 class="card-title">{{ __('content.marketing_materials') }}</h4>
            <div class="heading-elements">
                @can('view-material_category')
                    <a class="btn btn-dark" href="{{ route('material-categories.index') }}">
                        <i class="las la-stream"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.material_category') }}</span>
                    </a>
                @endcan

                @can('view-material_dimension')
                    <a class="btn btn-info text-white" href="{{ route('material-dimensions.index') }}">
                        <i class="las la-ruler-combined"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.material_dimension') }}</span>
                    </a>
                @endcan

                @can('create-marketing_material')
                    <a class="btn btn-success" href="{{ route('marketing-materials.create') }}">
                        <i class="la la-plus"></i>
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
                                <th>{{ __('content.image') }}</th>
                                <th>{{ __('content.category') }}</th>
                                <th>{{ __('content.dimension') }}</th>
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
                                        <td>
                                            <img class="img-fluid icon"
                                                src="{{ asset('storage/marketing-materials/' . $item->file) }}" />
                                        </td>
                                        <td>{{ $item->category?->name ?? '-' }}</td>
                                        <td>{{ $item->dimension?->full_dimension ?? '-' }}</td>
                                        <td>{{ $item->created_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('marketing-materials.show', $item->id) }}">{{ __('content.show') }}
                                                    </a>
                                                    @can('delete-marketing_material')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('marketing-materials.destroy', $item->id) }}"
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

@endsection
