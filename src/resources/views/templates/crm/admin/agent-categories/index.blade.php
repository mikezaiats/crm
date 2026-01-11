@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.agent_categories')}}</h4>
            <div class="heading-elements">
                @can('create-agent_categories')
                    <a class="btn btn-success" href="{{ route('agent-categories.create') }}">
                        <i class="la la-plus"></i> <span class="d-lg-inline-block d-none">{{__('content.create')}}</span>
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
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.accounts_range') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($agent_categories as $category)
                                <tr>
                                    <td>{{ $loop->index +1  }}</td>
                                    <td>{{ $category->name ?? '-'}}</td>
                                    <td>{{ $category->accounts_range ?? '-'}}</td>
                                    <td>{{ $category->updated_at ?? '-' }}</td>
                                    <td>{{ $category->created_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i>
                                            </a>

                                            @canany(['edit-agent_categories','delete-agent_categories'])
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    @can('edit-agent_categories')
                                                        <a class="dropdown-item" href="{{ route('agent-categories.show', $category->id) }}">{{ __('content.edit') }}</a>
                                                    @endcan

                                                    @can('delete-agent_categories')
                                                        <a class="confirmation_dialog dropdown-item"
                                                        data-url="{{ route('agent-categories.destroy', $category->id) }}" data-method="DELETE">{{ __('content.delete') }}
                                                        </a>
                                                    @endcan
                                                </span>
                                            @endcanany
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    @include('templates.pub.paginator', ['model' => $agent_categories])
                </div>
            </div>
        </div>
    </div>

@endsection
