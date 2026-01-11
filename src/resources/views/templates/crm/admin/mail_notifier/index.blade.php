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
                <form class="form-horizontal" action="{{ route('mail-notifiers.index') }}" method="GET"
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
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('mail-notifiers.index') }}">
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
            <h4 class="card-title">{{ __('content.mail_notifiers') }}</h4>
            <div class="heading-elements">
                @can('create-mail_notifier')
						<a class="btn btn-success" href="{{ route('mail-notifiers.create') }}"> <i class="la la-plus"></i>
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
                                <th>{{ __('content.entity') }}</th>
                                <th>{{ __('content.target') }}</th>
                                <th>{{ __('content.sent') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($mail_notifiers) > 0)
                                @php $counter = ($mail_notifiers->currentpage()-1) * $mail_notifiers->perpage() + 1; @endphp
                                @foreach ($mail_notifiers as $mail_notifier)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $mail_notifier->title }}</td>
                                        <td>
                                            @php $sites = json_decode((string) $mail_notifier->websites, true) ?? []; @endphp
                                            @forelse ($sites as $site_id)
                                                @if (array_key_exists($site_id, $entities))
                                                    {{ $entities[$site_id] }}
                                                    {!! !$loop->last ? '<br/>' : '' !!}
                                                @endif
                                            @empty
                                                -
                                            @endforelse
                                        </td>
													 <td>{{ trans_choice('content.clients_number',  $mail_notifier->target )}}</td>
													 <td>{{ trans_choice('content.clients_number',  $mail_notifier->sent )}}</td>
													 <td>{{ $mail_notifier->created_at->format('Y-m-d H:i A') }}</td>
                                        <td>{{ $mail_notifier->updated_at->format('Y-m-d H:i A') }}</td>
                                        <td>
                                            <div class="status badge @if ($mail_notifier::$statuses[$mail_notifier->status] == 'Draft') badge-outline-warning
                                            @elseif($mail_notifier::$statuses[$mail_notifier->status] == 'Published')
                                            badge-outline-success @endif">
                                                {{ $mail_notifier::$statuses[$mail_notifier->status] }}</div>
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('mail-notifiers.show', $mail_notifier->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @if(!$mail_notifier->has_notified && auth()->user()->can('send-email-mail_notifier'))
                                                        @if($mail_notifier->status == 1)
                                                            <a class="dropdown-item confirmation_dialog"
                                                                data-url="{{ route('mail-notifiers.send-email', $mail_notifier->id) }}"
                                                                data-method="POST">
                                                                {{ __('content.send_email') }}
                                                            </a>
                                                        @endif
                                                    @endif

                                                    @can('delete-mail_notifier')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('mail-notifiers.destroy', $mail_notifier->id) }}"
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
                    @include('templates.pub.paginator', ['model' => $mail_notifiers])
                </div>
            </div>
        </div>
    </div>

@endsection
