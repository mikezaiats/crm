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
                            <form class="form-horizontal" action="{{ route('institutional-services.index') }}" method="GET"
                                class="form-horizontal">
                                <div class="form-group row mb-0">
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->type ?? '' }}" name="type"
                                            placeholder="{{ __('content.type') }}" class="form-control" />
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                            <i class="la la-search"></i> {{ __('content.search') }}
                                        </button>
                                        <a class="btn btn-outline-danger btn-loading"
                                            href="{{ route('institutional-services.index') }}">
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
                        <h4 class="card-title">{{ __('content.institutional_service') }}</h4>
                        @can('create-institutional_service')
                            <div class="heading-elements">
                                <a class="btn btn-success" href="{{ route('institutional-services.create') }}"><i
                                        class="la la-plus"></i> {{ __('content.create') }}</a>
                            </div>
                        @endcan
                    </div>

                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        @if (count($institutional_services) > 0)
                                            @php $counter = ($institutional_services->currentpage()-1) * $institutional_services->perpage() + 1; @endphp
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('content.type') }}</th>
                                                <th>{{ __('content.created_at') }}</th>
                                                <th>{{ __('content.action') }}</th>
                                            </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($institutional_services as $item)
                                            <tr>
                                                <td>{{ $counter++ }}</td>
                                                <td>{{ $item->type }}</td>
                                                <td>{{ $item->created_at ?? '-' }}</td>
                                                <td>
                                                    <div class="dropdown">
                                                        <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                            aria-haspopup="true" aria-expanded="true">
                                                            <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                        </a>
                                                        <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                            <a class="dropdown-item"
                                                                href="{{ route('institutional-services.show', $item->id) }}">{{ __('content.show') }}
                                                            </a>
                                                            @can('delete-institutional_service')
                                                                <a class="dropdown-item confirmation_dialog"
                                                                    data-url="{{ route('institutional-services.destroy', $item->id) }}"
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
                                            <td colspan="4">{{ __('content.no_data_available') }}</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                                @include('templates.pub.paginator', ['model' => $institutional_services])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
