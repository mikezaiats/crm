@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <a data-action="collapse">
            <div class="card-header">
                <h4 class="card-title">{{ __('content.search') }}</h4>
                <div class="heading-elements">
                    <ul class="list-inline mb-0">
                        <li><i class="la la-plus"></i></li>
                    </ul>
                </div>
            </div>
        </a>
        <div class="card-content card-filters collapse {{ collapsed_filter() }}">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('promotion-sliders.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('title') ?? '' }}" name="title"
                                placeholder="{{ __('content.title') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="countries[]" id="countries" class="form-control selectpicker" multiple
                                title="{{ __('content.available_on') }}"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.countries') }}">
                                <option value="">{{ __('content.countries') }}</option>
                                @foreach ($countries as $c_key => $c_name)
                                    <option value="{{ $c_key }}" @if ($request->countries && in_array($c_key, $request->countries)) selected @endif>
                                        {{ $c_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="app_types[]" class="form-control selectpicker" multiple
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.type') }}"
                                    title="{{ __('content.app_type') }}">
                                @foreach ($app_types as $id => $name)
                                    <option value="{{ $id }}" @if ($request->get('app_types') && in_array($id, $request->get('app_types'))) selected @endif>
                                        {{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('promotion-sliders.index') }}">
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
            <h4 class="card-title">{{ __('content.promotion_sliders') }}</h4>
            <div class="heading-elements">
                @can('export-promotion_slider')
                    <a class="btn btn-warning text-white @if (count($sliders) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('promotion-sliders.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                 @endcan
                @can('create-promotion_slider')
                    <a class="btn btn-success" href="{{ route('promotion-sliders.create') }}"><i class="la la-plus"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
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
                                <th>{{ __('content.attachment') }}</th>
                                <th>{{ __('content.title') }}</th>
                                <th>{{ __('content.alignment') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($sliders) > 0)
                                @php $counter = ($sliders->currentpage()-1) * $sliders->perpage() + 1; @endphp
                                @foreach ($sliders as $slider)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td><img class="img-fluid icon" src="{{ asset('storage/sliders/' . $slider->attachment) }}" /></td>
                                        <td>{{ $slider->title }}</td>
                                        <td>{{ $slider->alignment }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('promotion-sliders.show', $slider->id) }}">{{ __('content.show') }}
                                                    </a>
                                                    @can('delete-promotion_slider')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('promotion-sliders.destroy', $slider->id) }}"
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
                                    <td colspan="5">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $sliders])
                </div>
            </div>
        </div>
    </div>

@endsection
