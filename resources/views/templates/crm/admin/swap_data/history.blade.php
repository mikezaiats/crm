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
                            <form class="form-horizontal" action="{{ route('swaps.history') }}" method="GET"
                                class="form-horizontal">
                                <div class="form-group row mb-0">
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $category_selected ?? '' }}" name="category"
                                            placeholder="{{ __('content.category') }}" class="form-control" />
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $instrument_selected ?? '' }}" name="instrument"
                                            placeholder="{{ __('content.instrument') }}" class="form-control" />
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                            <i class="la la-search"></i> {{ __('content.search') }}
                                        </button>
                                        <a class="btn btn-outline-danger btn-loading" href="{{ route('swaps.history') }}">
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
                        <h4 class="card-title">{{ __('content.swaps_history') }}</h4>
                    </div>

                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('content.category') }}</th>
                                            <th>{{ __('content.instrument') }}</th>
                                            <th>{{ __('content.long') }}</th>
                                            <th>{{ __('content.short') }}</th>
                                            <th>{{ __('content.updated_at') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($swapData) > 0)
                                            @php $counter = ($swapData->currentpage()-1) * $swapData->perpage() + 1; @endphp
                                            @foreach ($swapData as $swaps)
                                                <tr>
                                                    <td>{{ $counter++ }}</td>
                                                    <td>{{ $swaps->SwapCategory->name ?? '-' }}</td>
                                                    <td>{{ $swaps->instrument->symbol }}</td>
                                                    <td>{{ $swaps->long }}</td>
                                                    <td>{{ $swaps->short }}</td>
                                                    <td>{{ $swaps->updated_at ?? '-' }}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="6">{{ __('content.no_data_available') }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                                @if (isset($swapData))
                                    @include('templates.pub.paginator', ['model' => $swapData])
                                @endisset
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
