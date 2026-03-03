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
                <form class="form-horizontal" action="{{ route('regulation-entities.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" class="form-control" name="name"
                                value="{{ $request->get('name') ?? '' }}" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('regulation-entities.index') }}">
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
            <h4 class="card-title">{{ __('content.regulation_entities') }}</h4>
            <div class="heading-elements">
                @can('view-trading_platform_numbering')
                    <a class="btn btn-dark" href="{{ route('trading-platform-numberings.index') }}"> <i
                            class="las la-sort-numeric-up"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.trading_platform_numbering') }}</span></a>
                @endcan
                @can('create-regulation_entity')
                    <a class="btn btn-success" href="{{ route('regulation-entities.create') }}"><i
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
                                <th>{{ __('content.countries') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($regulationEntities) > 0)
                                @php $counter = ($regulationEntities->currentpage()-1) * $regulationEntities->perpage() + 1; @endphp
                                @foreach ($regulationEntities as $entity)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $entity->name }}</td>
                                        <td>
                                            @if (!empty($entity->country_ids))
                                                @foreach ($entity->country_ids as $country_id)
                                                    @if (array_key_exists($country_id, $countries))
                                                        {{ $countries[$country_id] }}
                                                        {!! ($loop->first ? '' : $loop->index % 15 == 0) ? '<br/>' : ', ' !!}
                                                    @endif
                                                @endforeach
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $entity->created_at ?? '-' }}</td>
                                        <td>{{ $entity->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('regulation-entities.show', $entity->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-regulation_entity')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('regulation-entities.destroy', $entity->id) }}"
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
                                    <td colspan="6">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $regulationEntities])
                </div>
            </div>
        </div>
    </div>

@endsection
