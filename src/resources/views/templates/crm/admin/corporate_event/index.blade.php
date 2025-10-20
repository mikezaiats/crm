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
                <form class="form-horizontal" action="{{ route('corporate-events.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->market ?? '' }}" name="market"
                                placeholder="{{ __('content.market') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->instrument ?? '' }}" name="instrument"
                                placeholder="{{ __('content.company') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->title ?? '' }}" name="title"
                                placeholder="{{ __('content.title') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('corporate-events.index') }}">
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
            <h4 class="card-title">{{ __('content.corporate_events') }}</h4>
            <div class="heading-elements">
                @can('create-corporate_event')
                    <a class="btn btn-success" href="{{ route('corporate-events.create') }}"> <i
                            class="la la-plus"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
                @endcan
                @can('view-import-corporate_event')
                    <a class="btn btn-danger text-white @if (count($corporate_events) == '0') disabled @endif"
                       href="{{ route('corporate-events.view-import') }}">
                        <i class="las la-upload"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.import') }}</span></a>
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
                                <th>{{ __('content.market') }}</th>
                                <th>{{ __('content.company') }}</th>
                                <th>{{ __('content.title') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.distribution_date') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($corporate_events) > 0)
                                @php $counter = ($corporate_events->currentpage()-1) * $corporate_events->perpage() + 1; @endphp
                                @foreach ($corporate_events as $event)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $event->productCategory->name }}</td>
                                        <td>{{ $event->instrument->name }}</td>
                                        <td>{{ $event->title }}</td>
                                        <td>{{ $event->status == 0 ? __('content.close') : __('content.open') }}</td>
                                        <td>{{ $event->distribution_date }}</td>
                                        <td>{{ $event->created_at ?? '-' }}</td>
                                        <td>{{ $event->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('corporate-events.show', $event->id) }}">{{ __('content.show') }}
                                                    </a>
                                                    @can('delete-corporate_event')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('corporate-events.destroy', $event->id) }}"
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
                                    <td colspan="9">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $corporate_events])
                </div>
            </div>
        </div>
    </div>

@endsection
