@extends('templates.crm.client-layout')
@section('content')

    @if ($statuses[$ticket->status] == 'closed')
        <x-page-card title="{{ __('content.how_was_the_help') }}">
            <div class="card-body text-center">

                <div class="row">
                    <div class="col-md-12">
                        <p class="font-weight-bold">{{ __('content.tell_us_about_your_exp') }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        @if (!$ticket_rate)
                            <a href="{{ route('rate-ticket', ['rate_id' => 0, 'ticket_id' => $ticket->id]) }}"><i
                                    data-title="tooltip" data-placement="top" title="{{ __('content.poor') }}"
                                    class=" text-danger las la-4x la-frown"></i></a>
                            <a href="{{ route('rate-ticket', ['rate_id' => 1, 'ticket_id' => $ticket->id]) }}"><i
                                    data-title="tooltip" data-placement="top" title="{{ __('content.neutral') }}"
                                    class="text-warning las la-4x la-meh"></i></a>
                            <a href="{{ route('rate-ticket', ['rate_id' => 2, 'ticket_id' => $ticket->id]) }}"><i
                                    data-title="tooltip" data-placement="top" title="{{ __('content.good') }}"
                                    class="text-info las la-4x la-smile"></i></a>
                            <a href="{{ route('rate-ticket', ['rate_id' => 3, 'ticket_id' => $ticket->id]) }}"><i
                                    data-title="tooltip" data-placement="top" title="{{ __('content.excellent') }}"
                                    class=" text-success las la-4x la-grin-beam"></i></a>
                        @else
                            <i class="text-{{ $ticket_rate->rate == 0 ? 'danger' : 'secondary' }} las la-4x la-frown"></i>
                            <i class="text-{{ $ticket_rate->rate == 1 ? 'warning' : 'secondary' }} las la-4x la-meh"></i>
                            <i class="text-{{ $ticket_rate->rate == 2 ? 'info' : 'secondary' }} las la-4x la-smile"></i>
                            <i
                                class="text-{{ $ticket_rate->rate == 3 ? 'success' : 'secondary' }} las la-4x la-grin-beam"></i>
                        @endif
                    </div>
                </div>
            </div>
        </x-page-card>
    @else
        <x-page-card title="{{ __('content.ticket_details') }}">

            <div class="row">
                @if ($ticket_cats && array_key_exists($ticket->subject_id, $ticket_cats))
                    <div class="col-md-4">
                        <p><span class="font-weight-bold">{{ __('content.category') }}:</span>
                            {{ $ticket_cats[$ticket->subject_id] }}</p>
                    </div>
                @endif
                <div class="col-md-4">
                    <p><span class="font-weight-bold">{{ __('content.ticket_number') }}:</span>
                        {{ $ticket->number }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <p><span class="font-weight-bold">{{ __('content.status') }}:</span>
                        {{ __('content.' . $statuses[$ticket->status]) }}</p>
                </div>
                <div class="col-md-4">
                    <p><span class="font-weight-bold">{{ __('content.submission_date') }}:</span>
                        {{ $ticket->created_at }}</p>
                </div>
            </div>

        </x-page-card>
    @endif

    <x-page-card title="{{ __('content.communication_history') }}">

        @slot('actions')
            @if (in_array($ticket->status, ['1', '6']))
                <x-button target=".hidden_form" class="show_section" prependIcon="las la-2x la-undo">
                    {{ __('content.re_open_ticket') }}
                </x-button>
            @endif
        @endslot


        <div class="timeline-card border-grey border-lighten-2 mb-0">
            <div class="resize-body">
                <div class="row">
                    <div class="offset-md-3 col-md-6">
                        <div class="media mb-2">
                            <div class="media-left pr-1">
                                <span class="avatar border rounded width-50 height-50">
                                    @isset($ticket->user->profile_pic)
                                        <img class="rounded" src="{{ asset('storage/users/' . $ticket->user->profile_pic) }}"
                                            alt="{{ $ticket->user->first_name ?? 'User' }}">
                                    @else
                                        <img class="rounded"
                                            src="{{ asset_local('templates/pub/imgs/mini-dark-logo.png') }}"
                                            alt="{{ $ticket->user->first_name ?? 'User' }}">
                                    @endisset
                                </span>
                            </div>
                            <div class="media-body break-word">
                                <p class="text-dark text-bold-600">{{ $ticket->user->first_name ?? 'User' }}</p>

                                <ul class="list-inline mb-1">
                                    <li class="text-muted small"><i class="la la-clock-o"></i>
                                        {{ $ticket->created_at }}</li>
                                </ul>

                                <p class="text-secondary">{!! $ticket->description !!}</p>
                                @if ($ticket->attachment)
                                    @if (pathinfo($ticket->attachment, PATHINFO_EXTENSION) == 'pdf')
                                        <a class='pdf-viewer-modal' href='#pdf-viewer-modal' data-toggle='modal'
                                            data-asset-url="{{ asset('storage/tickets/' . $ticket->attachment) }}">
                                            <span class="bg-image-icn"
                                                style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                        </a>
                                    @else
                                        <a class="img-viewer-modal" href='#img-viewer-modal' data-toggle='modal'
                                            data-asset-url="{{ asset('storage/tickets/' . $ticket->attachment) }}">
                                            <span class="bg-image-icn"
                                                style="background-image:url({{ asset('storage/tickets/' . $ticket->attachment) }})"></span>
                                        </a>
                                    @endif
                                @endif

                            </div>
                        </div>

                        @if (count($ticket->ticketConversations) > 0)
                            @foreach ($ticket->ticketConversations as $conv)
                                <div class="media mb-2">
                                    <div class="media-left pr-1">
                                        <span class="avatar border rounded width-50 height-50">
                                            @if (auth()->user()?->id == $conv->user_id)
                                                @isset($conv->user->profile_pic)
                                                    <img class="rounded"
                                                        src="{{ asset('storage/users/' . $conv->user->profile_pic) }}"
                                                        alt="{{ $conv->user->first_name ?? 'User' }}">
                                                @else
                                                    <img class="rounded"
                                                        src="{{ asset_local('templates/pub/imgs/mini-dark-logo.png') }}"
                                                        alt="{{ $conv->user->first_name ?? 'User' }}">
                                                @endisset
                                            @else
                                                <img class="rounded"
                                                    src="{{ asset_local('templates/pub/imgs/mini-dark-logo.png') }}"
                                                    alt="{{ 'INGOT Brokers' }}">
                                            @endif
                                        </span>
                                    </div>
                                    <div class="media-body break-word">
                                        <p class="text-dark text-bold-600">
                                            @if (auth()->user()?->id == $conv->user_id)
                                                {{ $conv->user->first_name ?? 'User' }}
                                            @else
                                                {{ 'INGOT Brokers' }}
                                            @endif
                                        </p>

                                        <ul class="list-inline mb-1">
                                            <li class="text-muted small"><i class="la la-clock-o"></i>
                                                {{ $conv->created_at }}</li>
                                        </ul>

                                        <p class="text-secondary m-0">{!! $conv->description !!}</p>

                                        @if ($conv->ticketConversationAttachments)
                                            <div class="row">
                                                <div class="col-12">
                                                    @foreach ($conv->ticketConversationAttachments as $attachment)
                                                        @if (pathinfo($attachment->path, PATHINFO_EXTENSION) == 'pdf')
                                                            <a class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                                                data-toggle='modal'
                                                                data-asset-url="{{ asset('storage/tickets/' . $attachment->path) }}">
                                                                <span class="bg-image-icn"
                                                                    style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                                            </a>
                                                        @else
                                                            <a class="img-viewer-modal" href='#img-viewer-modal'
                                                                data-toggle='modal'
                                                                data-asset-url="{{ asset('storage/tickets/' . $attachment->path) }}">
                                                                <span class="bg-image-icn"
                                                                    style="background-image:url({{ asset('storage/tickets/' . $attachment->path) }})"></span>
                                                            </a>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif

                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>

            <form id='form' @if (in_array($statuses[$ticket->status], ['closed', 'in_active']) && !$errors->has('description')) style="display:none;" @endif
                class="form-horizontal hidden_form" action="{{ route('store-ticket-conversation', $ticket->id) }}"
                method="POST" enctype="multipart/form-data">
                <hr />
                @csrf
                <div class="form-body">
                    <div class="form-group row mt-3 {{ $errors->has('description') ? ' has-error' : '' }}">
                        <label class="label-control col-md-3"> {{ __('content.comment') }} </label>
                        <div class="col-md-6 has-icon-left">
                            <textarea rows="5" type="text" name="description" class="form-control wysiwyg-no-tool"
                                placeholder="{{ __('content.write_comment') }}">{{ old('description') }}</textarea>
                            @if ($errors->has('description'))
                                <span class="help-block">
                                    {{ $errors->first('description') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('attachment.0') ? ' has-error' : '' }}">
                        <label class="label-control col-md-3"> {{ __('content.attachment') }} </label>
                        <div class="col-md-6">
                            <div class="custom-file">
                                <input type="file" id="attachment" name="attachment[]"
                                    value="{{ old('attachment') }}" class="custom-file-input" multiple>
                                <label class="custom-file-label" for="attachment">{{ __('content.choose_file') }}</label>
                            </div>
                            @if ($errors->has('attachment.0'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('attachment.0') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="form-actions">
                    <div class="form-group row mt-2">
                        <div class="offset-md-3 col-md-6">
                            <x-button type="submit">{{ __('content.submit') }}</x-button>

                            <x-button class="confirmation_dialog_form" outlined name="solved" value="1"
                                disabled="{{ in_array($statuses[$ticket->status], ['closed', 'in_active']) }}"
                                type="submit">
                                {{ __('content.mark_as_solved') }}
                            </x-button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

    </x-page-card>

@endsection
