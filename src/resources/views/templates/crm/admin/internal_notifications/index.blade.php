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
                <form class="form-horizontal" action="{{ route('internal-notifications.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('internal-notifications.index') }}">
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
            <h4 class="card-title">{{ __('content.internal_notifications') }}</h4>
            <div class="heading-elements">
                @can('create-internal_notifications')
                    <a class="btn btn-success" href="{{ route('internal-notifications.create') }}"><i class="la la-plus"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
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
                                <th>{{ __('content.title') }}</th>
                                <th>{{ __('content.from_date') }}</th>
                                <th>{{ __('content.to_date') }}</th>
                                <th>{{ __('content.websites') }}</th>
                                <th>{{ __('content.active') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($notifications) > 0)
                                @php $counter = ($notifications->currentpage()-1) * $notifications->perpage() + 1; @endphp
                                @foreach ($notifications as $item)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $item->name ?? '-' }}</td>
                                        <td>{{ $item->from_date ?? '-' }}</td>
                                        <td>{{ $item->to_date ?? '-' }}</td>
                                        <td>
                                            @forelse ($item->websites as $site_id)
                                                @if (array_key_exists($site_id, $affiliateWebsiteArr))
                                                    {{ $affiliateWebsiteArr[$site_id] }}
                                                    {!! !$loop->last ? '<br/>' : '' !!}
                                                @endif
                                            @empty
                                                -
                                            @endforelse
                                        </td>
                                        <td>{{ $item::$statuses[$item->status] ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('internal-notifications.show', $item->id) }}">{{ __('content.show') }}
                                                    </a>

                                                    @can('delete-internal_notifications')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('internal-notifications.destroy', $item->id) }}"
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
                                    <td colspan="7">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $notifications])
                </div>
            </div>
        </div>
    </div>

@endsection

