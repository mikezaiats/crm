@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.categories') }}</h4>
            <div class="heading-elements">
                @can('create-instrument_categories')
                    <a class="btn btn-success" href="{{ route('instrument-categories.create') }}">
                        <i class="la la-plus"></i> <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
                    </a>
                @endcan
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('content.name') }}</th>
                            <th>{{ __('content.instruments_count') }}</th>
                            <th>{{ __('content.created_at') }}</th>
                            <th>{{ __('content.updated_at') }}</th>
                            <th>{{ __('content.action') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if (count($instrumentCategories) > 0)
                            @php $counter = ($instrumentCategories->currentpage()-1) * $instrumentCategories->perpage() + 1; @endphp
                            @foreach ($instrumentCategories as $instrumentCategory)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $instrumentCategory->name ?? '-' }}</td>
                                    <td>{{ $instrumentCategory->instruments_count  ?? 0 }}</td>
                                    <td>{{ $instrumentCategory->created_at ?? '-' }}</td>
                                    <td>{{ $instrumentCategory->updated_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                               aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item"
                                                   href="{{ route('instrument-categories.show', $instrumentCategory->id) }}">{{ __('content.show') }}
                                                </a>
                                                @can('view-instrument_category_tiers')
                                                    <a class="dropdown-item" href="{{ route('instrument-category-tiers.index', ['instrument_category_id' => $instrumentCategory->id]) }}">
                                                        {{ __('content.category_tiers') }}
                                                    </a>
                                                @endcan
                                                @can('delete-instrument_categories')
                                                    <a class="dropdown-item confirmation_dialog" data-url="{{ route('instrument-categories.destroy', $instrumentCategory->id) }}" data-method="DELETE">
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
                                <td colspan="9">{{ __('content.no_data_available') }}</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $instrumentCategories])
                </div>
            </div>
        </div>
    </div>
@endsection
