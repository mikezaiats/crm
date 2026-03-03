@extends('templates.crm.layout')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.ticket_tags') }}</h4>
            <div class="heading-elements">
                @can('create-ticket_tag')
                    <a class="btn btn-success" href="{{ route('ticket-tags.create') }}"><i class="la la-plus"></i> <span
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
                            @php $counter = ($ticket_tags->currentpage()-1) * $ticket_tags->perpage() + 1; @endphp
                            @forelse ($ticket_tags as $ticket)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $ticket->name }}</td>
                                    <td>{{ $ticket->created_at ?? '-' }}</td>
                                    <td>{{ $ticket->updated_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="{{ route('ticket-tags.show', $ticket->id) }}">
                                                    {{ __('content.show') }}
                                                </a>
                                                @can('delete-ticket_tag')
                                                    <a class="confirmation_dialog dropdown-item"
                                                        data-url="{{ route('ticket-tags.destroy', $ticket->id) }}"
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
                    @include('templates.pub.paginator', ['model' => $ticket_tags])
                </div>
            </div>
        </div>
    </div>
@endsection
