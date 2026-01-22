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
                <form class="form-horizontal" action="{{ route('branches.index') }}" method="GET"
                      class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ request()->get('name') ?? '' }}" name="name"
                                   placeholder="{{ __('content.name') }}" class="form-control"/>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('api-keys.index') }}">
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
            <h4 class="card-title">{{ __('content.branches') }}</h4>
            <div class="heading-elements">
                @can('create-branch')
                    <a class="btn btn-success" href="{{ route('branches.create') }}">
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
                            <th>{{ __('content.name') }}</th>
                            <th>{{ __('content.map') }}</th>
                            <th>{{ __('content.websites') }}</th>
                            <th>{{ __('content.created_at') }}</th>
                            <th>{{ __('content.updated_at') }}</th>
                            <th>{{ __('content.action') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                            @php $counter = ($branches->currentpage()-1) * $branches->perpage() + 1; @endphp
                            @forelse ($branches as $branch)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $branch->name }}</td>
                                    <td>
                                        <span class="static-map__btn cursor-pointer"
                                                data-coordinates="{{json_encode($branch->map_data)}}">
                                            <i class="las la-map-marker-alt la-2x"></i>
                                        </span>
                                    </td>
                                    <td>
                                        {!! $branch->websites !!}
                                    </td>
                                    <td>{{ $branch->created_at ?? '-' }}</td>
                                    <td>{{ $branch->updated_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                            aria-haspopup="true" aria-expanded="true">
                                            <i class="la la-ellipsis-v la-2x align-middle"></i></a>

                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="{{ route('branches.show', $branch->id) }}">{{ __('content.show') }}
                                                </a>
                                                <a class="dropdown-item"
                                                    href="{{ route('contact-branch-details.index', ["branch" => json_encode(['id' => $branch->id ,'type' => $branch::class])]) }}">{{ __('content.contacts') }}
                                                </a>
                                                <a class="dropdown-item"
                                                    href="{{ route('sub-branches.index', ["branch_id" => $branch->id]) }}">{{ __('content.sub_branches') }}
                                                </a>
                                                @can('delete-branch')
                                                    <a class="dropdown-item confirmation_dialog"
                                                        data-url="{{ route('branches.destroy', $branch->id) }}"
                                                        data-method="DELETE"
                                                        title="">
                                                            {{ __('content.delete') }}
                                                        </a>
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
                    @include('templates.pub.paginator', ['model' => $branches])
                </div>
            </div>
        </div>
    </div>

@endsection


@section("scripts")
    <script src="{{asset_local("templates/pub/js/google_maps.js")}}"></script>
    <script
        src="https://maps.googleapis.com/maps/api/js?key={{env("GOOGLE_MAPS_KEY")}}&libraries=places&v=weekly"
        async
    ></script>
@endsection
