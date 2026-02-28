@extends('templates.crm.layout')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.group_tags') }}</h4>
            <div class="heading-elements">
                @can('create-group_tag')
                    <a class="btn btn-success" href="{{ route('group-tags.create') }}"><i class="la la-plus"></i> <span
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
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $counter = ($group_tags->currentpage()-1) * $group_tags->perpage() + 1; @endphp
                            @forelse ($group_tags as $group)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $group->name }}</td>
                                    <td>{{ $group->created_at ?? '-' }}</td>
                                    <td>{{ $group->updated_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="{{ route('group-tags.show', $group->id) }}">
                                                    {{ __('content.show') }}
                                                </a>
                                                @can('delete-group_tag')
                                                    <a class="confirmation_dialog dropdown-item"
                                                        data-url="{{ route('group-tags.destroy', $group->id) }}"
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
                    @include('templates.pub.paginator', ['model' => $group_tags])
                </div>
            </div>
        </div>
    </div>
@endsection
