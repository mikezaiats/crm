@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.convers_chats') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('content.cid') }}</th>
                            <th>{{ __('content.client_name') }}</th>
                            <th>{{ __('content.replies_number') }}</th>
                            <th>{{ __('content.timeframe') }}</th>
                            <th>{{ __('content.created_at') }}</th>
                            <th>{{ __('content.updated_at') }}</th>
                            <th>{{ __('content.action') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if ($conversations->count())
                            @php $counter = ($conversations->currentPage() - 1) * $conversations->perPage() + 1; @endphp
                            @foreach ($conversations as $conversation)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $conversation->cid }}</td>
                                    <td>{{ $conversation->clientApplication?->mainUser?->getUserHolderName() ?? '-' }}</td>

                                    <td>{{ trans_choice('content.replies_count', $conversation->conversChats()->count()) }}</td>
                                    <td>
                                        <div class="status badge badge-outline-danger">
                                            {{ $conversation->firstConversChat?->dt->diffForHumans() ?? '-' }}
                                        </div>
                                    </td>
                                    <td>{{ $conversation->created_at ?? '-' }}</td>
                                    <td>{{ $conversation->updated_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item" href="{{ route('whatsapp-chats.show', $conversation->id) }}">
                                                    {{ __('content.show') }}
                                                </a>

                                                @can('delete-convers_chats')
                                                    <a class="confirmation_dialog dropdown-item"
                                                           data-url="{{ route('whatsapp-chats.destroy', $conversation->id) }}"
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
                                <td colspan="9">{{ __('content.no_data_available') }}</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $conversations])
                </div>
            </div>
        </div>
    </div>

@endsection
