@extends('templates.crm.layout')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.media_library') }}</h4>
            <div class="heading-elements">
                @can('create-media')
                    <a class="btn btn-success" href="{{ route('media.create') }}"> <i class="la la-plus"></i>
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
                            <th>{{ __('content.name') }}</th>
                            <th>{{ __('content.created_at') }}</th>
                            <th>{{ __('content.updated_at') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if (count($files) > 0)
                            @php $counter = ($files->currentpage()-1) * $files->perpage() + 1; @endphp
                            @foreach ($files as $file)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $file->name }}</td>
                                    <td>{{ $file->created_at ?? '-' }}</td>
                                    <td>{{$file->updated_at}}</td>

                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                               aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                       href="{{ route('media.show', $file->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-media')
                                                    <a class="confirmation_dialog dropdown-item"
                                                       data-url="{{ route('media.destroy', $file->id) }}"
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
                    @include('templates.pub.paginator', ['model' => $files])
                </div>
            </div>
        </div>
    </div>
@endsection
