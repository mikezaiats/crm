@extends('templates.crm.layout')

@section('header')
    <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/default/sortable/jquery-ui.css') }}">
@endsection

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
                <form class="form-horizontal" action="{{ route('faq-categories.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->name ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('faq-categories.index') }}">
                                <i class="la la-reply"></i> {{ __('content.reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="card">
        <form method="POST" action="{{ route('sortFaqs.sort') }}">
            @csrf
            <div class="card-header">
                <h4 class="card-title">{{ __('content.faq_categories') }}</h4>
                <div class="heading-elements">
                    @can('edit-faq')
                        <button class="btn btn-dark btn-sm">{{ __('content.save_sort') }}</button>
                    @endcan
                    @can('create-faq')
                        <a class="btn btn-success" href="{{ route('faq-categories.create') }}"><i
                            class="la la-plus"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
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
                                    <th>{{ __('content.order') }}</th>
                                    <th>{{ __('content.created_at') }}</th>
                                    <th>{{ __('content.action') }}</th>
                                </tr>
                            </thead>
                            <tbody id="sortable">
                                @if (count($faq_categories) > 0)
                                    @php $counter = 1; @endphp
                                    @foreach ($faq_categories as $category)
                                        <tr>
                                            <input type="hidden" value="{{ $category->id }}"
                                                name="order[]" />
                                            <td>{{ $counter++ }}</td>
                                            <td>{{ $category->name }}</td>
                                            <td>{{ $category->order_cat }}</td>
                                            <td>{{ $category->created_at ?? '-' }}</td>
                                            <td>
                                                <div class="dropdown">
                                                    <a id="ActionNav" data-boundary="window"
                                                        data-toggle="dropdown" aria-haspopup="true"
                                                        aria-expanded="true">
                                                        <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                    </a>
                                                    <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                        <a class="dropdown-item"
                                                            href="{{ route('faq-categories.show', $category->id) }}">{{ __('content.show') }}
                                                        </a>
                                                        @can('delete-faq_category')
                                                            <a class="dropdown-item confirmation_dialog"
                                                                data-url="{{ route('faq-categories.destroy', $category->id) }}"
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
                                        <td colspan="4">{{ __('content.no_data_available') }}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('footer')
    <script src="{{ asset_local('templates/crm/default/sortable/jquery-ui.js') }}"></script>
    <script type="application/javascript">
        $(function() {
            $("#sortable").sortable({
                cursor: "move",
            });
            $("#sortable").disableSelection();
        });
    </script>
@endsection
