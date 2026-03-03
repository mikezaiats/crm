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
                <form class="form-horizontal" action="{{ route('tutorial-videos.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('title') ?? '' }}" name="title"
                                placeholder="{{ __('content.title') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('tutorial-videos.index') }}">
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
            <h4 class="card-title">{{ __('content.tutorial_videos') }}</h4>
            <div class="heading-elements">
                @can('export-tutorial_video')
                    <a class="btn btn-warning text-white @if (count($tutorial_videos) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('tutorial-videos.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan
                @can('create-tutorial_video')
                    <a class="btn btn-success" href="{{ route('tutorial-videos.create') }}">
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
                                <th>{{ __('content.title') }}</th>
                                <th>{{ __('content.thumbnail') }}</th>
                                <th>{{ __('content.key') }}</th>
                                <th>{{ __('content.featured') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($tutorial_videos) > 0)
                                @php $counter = ($tutorial_videos->currentpage()-1) * $tutorial_videos->perpage() + 1; @endphp
                                @foreach ($tutorial_videos as $video)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $video->title }}</td>
                                        <td>
                                            <img class="img-fluid icon" src="{{ asset('storage/platform-tutorials/' . $video->thumbnail) }}" />
                                        </td>
                                        <td>{{ $video->key }}</td>
                                        <td>{{ $video->featured ? __('content.yes') : __('content.no') }}</td>
                                        <td>{{ $video->created_at ?? '-' }}</td>
                                        <td>{{ $video->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('tutorial-videos.show', $video->id) }}">{{ __('content.show') }}
                                                    </a>
                                                    @can('delete-tutorial_video')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('tutorial-videos.destroy', $video->id) }}"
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
                    @include('templates.pub.paginator', ['model' => $tutorial_videos])
                </div>
            </div>
        </div>
    </div>

@endsection
