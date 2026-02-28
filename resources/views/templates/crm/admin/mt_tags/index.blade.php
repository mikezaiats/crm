@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.mt_tags') }}</h4>
            <div class="heading-elements">
                @can('create-mt_tags')
                    <a class="btn btn-success" href="{{ route('mt-tags.create') }}"><i class="la la-plus"></i> <span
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
                                <th>{{ __('content.type') }}</th>
                                <th>{{ __('content.key') }}</th>
                                <th>{{ __('content.comment') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $counter = ($mt_tags->currentpage()-1) * $mt_tags->perpage() + 1; @endphp
                            @forelse ($mt_tags as $tag)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $tag->type }}</td>
                                    <td>{{ $tag->key }}</td>
                                    <td>{{ $tag->comment }}</td>
                                    <td>{{ $tag->created_at ?? '-' }}</td>
                                    <td>{{ $tag->updated_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item" href="{{ route('mt-tags.show', $tag->id) }}">
                                                    {{ __('content.show') }}
                                                </a>
                                                @can('delete-mt_tags')
                                                    <a class="confirmation_dialog dropdown-item"
                                                        data-url="{{ route('mt-tags.destroy', $tag->id) }}"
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
                                    <td colspan="7">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $mt_tags])
                </div>
            </div>
        </div>
    </div>
@endsection
