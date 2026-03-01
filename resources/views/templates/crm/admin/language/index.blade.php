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
                            <form class="form-horizontal" action="{{ route('languages.index') }}" method="GET"
                                class="form-horizontal">
                                <div class="form-group row mb-0">
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->name ?? '' }}" name="name"
                                            placeholder="{{ __('content.name') }}" class="form-control" />
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->abbreviation ?? '' }}" name="abbreviation"
                                            placeholder="{{ __('content.abbreviation') }}" class="form-control" />
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                            <i class="la la-search"></i> {{ __('content.search') }}
                                        </button>
                                        <a class="btn btn-outline-danger btn-loading"
                                            href="{{ route('languages.index') }}">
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
                        <h4 class="card-title">{{ __('content.languages') }}</h4>
                        <div class="heading-elements">
                            @can('create-language')
                                <a class="btn btn-success" href="{{ route('languages.create') }}"><i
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
                                            <th>{{ __('content.abbreviation') }}</th>
                                            <th>{{ __('content.direction') }}</th>
                                            <th>{{ __('content.websites') }}</th>
                                            <th>{{ __('content.created_date') }}</th>
                                            <th>{{ __('content.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($languages) > 0)
                                            @php $counter = ($languages->currentpage()-1) * $languages->perpage() + 1; @endphp
                                            @foreach ($languages as $language)
                                                <tr>
                                                    <td>{{ $counter++ }}</td>
                                                    <td>{{ $language->name }}</td>
                                                    <td>{{ $language->abbreviation }}</td>
                                                    <td>{{ $language->direction ?? '-' }}</td>
                                                    <td>
                                                        @php $sites = json_decode((string) $language->websites, true) ?? []; @endphp
                                                        @forelse ($sites as $site_id)
                                                            @if (array_key_exists($site_id, $affiliateWebsiteArr))
                                                                {{ $affiliateWebsiteArr[$site_id] }}
                                                                {!! !$loop->last ? '<br/>' : '' !!}
                                                            @endif
                                                        @empty
                                                            -
                                                        @endforelse
                                                    </td>
                                                    <td>{{ $language->created_at ?? '-' }}</td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                                aria-haspopup="true" aria-expanded="true">
                                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                            </a>
                                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                                <a class="dropdown-item"
                                                                    href="{{ route('languages.show', $language->id) }}">
                                                                    {{ __('content.show') }}
                                                                </a>

                                                                @can('delete-language')
                                                                    <a class="confirmation_dialog dropdown-item"
                                                                        data-url="{{ route('languages.destroy', $language->id) }}"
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
                                @include('templates.pub.paginator', ['model' => $languages])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
