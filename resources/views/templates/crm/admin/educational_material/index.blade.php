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
                <form class="form-horizontal" action="{{ route('educational-materials.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('title') ?? '' }}" name="title"
                                placeholder="{{ __('content.title') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="category" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.category') }}"
                                title="{{ __('content.category') }}">
                                <option value="">{{ __('content.category') }}</option>
                                @foreach ($material_categories as $category_id => $category_name)
                                    <option value="{{ $category_id }}" @if ($category_id == $request->get('category')) selected @endif>
                                        {{ $category_name }}</option>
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
                                href="{{ route('educational-materials.index') }}">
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
            <h4 class="card-title">{{ __('content.education') }}</h4>
            <div class="heading-elements">
                @can('view-educational_material_category')
                    <a class="btn btn-dark" href="{{ route('educational-material-categories.index') }}">
                        <i class="las la-stream"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.educational_material_categories') }}</span>
                    </a>
                @endcan
                @can('export-educational_material')
                    <a class="btn btn-warning text-white @if (count($educational_materials) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('educational-materials.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan
                @can('create-educational_material')
                    <a class="btn btn-success" href="{{ route('educational-materials.create') }}">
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
                                <th>{{ __('content.title') }}</th>
                                <th>{{ __('content.thumbnail') }}</th>
                                <th>{{ __('content.category') }}</th>
                                <th>{{ __('content.websites') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($educational_materials) > 0)
                                @php $counter = ($educational_materials->currentpage()-1) * $educational_materials->perpage() + 1; @endphp
                                @foreach ($educational_materials as $material)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $material->title }}</td>
                                        <td><img class="img-fluid icon"
                                                src="{{ asset('storage/educational/' . $material->thumbnail) }}" /></td>
                                                <td>{{ $material->educational_material_category_name ?? '-' }}</td>
                                        <td>
                                            @if($material->websites)
                                                {!!  implode('</br>', array_intersect_key($affiliateWebsiteArr, array_flip($material->websites) )) !!}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $material->created_at ?? '-' }}</td>
                                        <td>{{ $material->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('educational-materials.show', $material->id) }}">{{ __('content.show') }}
                                                    </a>
                                                    @can('delete-educational_material')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('educational-materials.destroy', $material->id) }}"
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
                    @include('templates.pub.paginator', ['model' => $educational_materials])
                </div>
            </div>
        </div>
    </div>

@endsection
