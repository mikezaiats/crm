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
                <form class="form-horizontal" action="{{ route('offer-terms.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                    placeholder="{{ __('content.name') }}" class="form-control" />
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.offer_terms') }}</h4>
            <div class="heading-elements">
                @can('create-offer_term')
                    <a class="btn btn-success" href="{{ route('offer-terms.create') }}"><i class="la la-plus"></i> <span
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
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $counter = ($offer_terms->currentpage()-1) * $offer_terms->perpage() + 1; @endphp
                            @forelse ($offer_terms as $offer_term)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $offer_term->name }}</td>
                                    <td>
                                        <div class="status badge @if($offer_term->status == 1) badge-outline-success  @else badge-outline-danger @endif">
                                            {{ $statuses[$offer_term->status] ?? '-'}}
                                        </div>
                                    </td>
                                    <td>{{ $offer_term->created_at ?? '-' }}</td>
                                    <td>{{ $offer_term->updated_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="{{ route('offer-terms.show', $offer_term->id) }}">
                                                    {{ __('content.show') }}
                                                </a>
                                                @can('delete-offer_term')
                                                    <a class="confirmation_dialog dropdown-item"
                                                        data-url="{{ route('offer-terms.destroy', $offer_term->id) }}"
                                                        data-method="DELETE">
                                                        {{ __('content.delete') }}
                                                    </a>
                                                @endcan
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $offer_terms])
                </div>
            </div>
        </div>
    </div>
@endsection
