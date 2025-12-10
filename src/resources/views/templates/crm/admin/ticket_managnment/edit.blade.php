@extends('templates.crm.layout') @section('content')

    @php $is_read_only = isset($readonly) && $readonly @endphp

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.ticket_details') }} #{{ $ticket->number }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <h5 class="font-weight-bold text-info">{{ __('content.ticket_details') }}</h5>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-3">
                        <p><span class="font-weight-bold">{{ __('content.category') }}:</span>
                            {{ $ticket->subject->subject }}</p>
                    </div>
                    <div class="col-md-3">
                        <p><span class="font-weight-bold">{{ __('content.department') }}:</span>
                            {{ $ticket->role->display_name }}</p>
                    </div>
                    <div class="col-md-3">
                        <p><span class="font-weight-bold">{{ __('content.submission_date') }}:</span>
                            {{ $ticket->created_at }}</p>
                    </div>
                    <div class="col-md-3">
                        <p><span class="font-weight-bold">{{ __('content.status') }}:</span>
                            {{ __('content.' . $statuses[$ticket->status]) }}</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <h5 class="font-weight-bold text-info">{{ __('content.user_details') }}</h5>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <p><span class="font-weight-bold">{{ __('content.name') }}:</span>
                            {{ $ticket->user->getUserHolderName() }}</p>
                    </div>
                    <div class="col-md-3">
                        <p><span class="font-weight-bold">{{ __('content.email') }}:</span> {{ $ticket->user->email }}
                        </p>
                    </div>
                    @if ($ticket->user->application->affiliateWebsite)
                        <div class="col-md-3">
                            <p><span class="font-weight-bold">{{ __('content.entity') }}:</span>
                              {{ $ticket->user->application->affiliateWebsite?->regulationEntity?->name ?? '-' }}</p>
                        </div>
                    @endif
                </div>

                <div class="row">
                    @if ($ticket->user->country_id)
                        <div class="col-md-3">
                            <p><span class="font-weight-bold">{{ __('content.country') }}:</span>
                                {{ $ticket->user->country->name }}</p>
                        </div>
                    @endif
                    @if ($ticket->user->citizenship_id)
                        <div class="col-md-3">
                            <p><span class="font-weight-bold">{{ __('content.citizenship') }}:</span>
                                {{ $ticket->user->userCitizenship->name }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-9 col-lg-8 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ __('content.communication_history') }}</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <div class="timeline-card border-grey border-lighten-2 mb-0">
                            <div class="media">
                                <div class="media-left pr-1">
                                    <span class="avatar border rounded width-50 height-50">
                                        @php
                                            $profileLink = in_array($ticket->user->role->name, $client_roles) && auth() ->user() ->can('view-manage_application');
                                        @endphp
                                        @if ($profileLink)
                                            <a target="_blank" href="{{ route('manage-applications.show', $ticket->user->application_id) }}">
                                        @endif

                                        @isset($ticket->user->profile_pic)
                                            <img class="rounded"  src="{{ asset('storage/users/' . $ticket->user->profile_pic) }}" alt="{{ $ticket->user->first_name ?? 'User' }}">
                                        @else
                                            <img class="rounded"  src="{{ asset_local('templates/pub/imgs/mini-dark-logo.png') }}" alt="{{ $ticket->user->first_name ?? 'User' }}">
                                        @endisset

                                        @if ($profileLink)
                                            </a>
                                        @endif
                                    </span>
                                </div>
                                <div class="media-body overflow-hidden">
                                    <p class="text-dark text-bold-600">
                                        @if ($profileLink)
                                            <a target="_blank" href="{{ route('manage-applications.show', $ticket->user->application_id) }}">
                                        @endif

                                        {{ $ticket->user->getUserHolderName() ?? '' }}

                                        @if ($profileLink)
                                            </a>
                                        @endif
                                    </p>

                                    <ul class="list-inline mb-1">
                                        <li class="text-muted small"><i class="la la-clock-o"></i>
                                            {{ $ticket->created_at }}
                                        </li>
                                    </ul>

                                    <p class="text-secondary m-0">{!! $ticket->description !!} </p>
                                    @if ($ticket->attachment)
                                        @if (pathinfo($ticket->attachment, PATHINFO_EXTENSION) == 'pdf')
                                            <a class='pdf-viewer-modal' href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ asset('storage/tickets/' . $ticket->attachment) }}">
                                                <span class="bg-image-icn"  style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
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
                                    @php
                                        $profileLink = in_array($conv->user->role->name, $client_roles) && auth() ->user() ->can('view-manage_application');
                                    @endphp
                                    <div class="media">
                                        <div class="media-left pr-1">
                                            <span class="avatar border rounded width-50 height-50">
                                                @if ($profileLink)
                                                    <a target="_blank"  href="{{ route('manage-applications.show', $ticket->user->application_id) }}">
                                                @endif

                                                @isset($conv->user->profile_pic)
                                                    <img class="rounded" src="{{ asset('storage/users/' . $conv->user->profile_pic) }}" alt="{{ $conv->user->first_name ?? 'User' }}">
                                                @else
                                                    <img class="rounded" src="{{ asset_local('templates/pub/imgs/mini-dark-logo.png') }}" alt="{{ $conv->user->first_name ?? 'User' }}">
                                                @endisset

                                                @if ($profileLink)
                                                    </a>
                                                @endif
                                            </span>
                                        </div>
                                        <div class="media-body overflow-hidden">
                                            <p class="text-dark text-bold-600">
                                                @if ($profileLink)
                                                    <a target="_blank"  href="{{ route('manage-applications.show', $ticket->user->application_id) }}">
                                                @endif

                                                {{ $conv->user->getUserHolderName() ?? '' }}
                                                @if ($profileLink)
                                                    </a>
                                                @endif
                                            </p>

                                            <ul class="list-inline mb-1">
                                                <li class="text-muted small"><i class="la la-clock-o"></i>
                                                    {{ $conv->created_at }}
                                                </li>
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

                            <fieldset class="mb-0">
                                <form id="create-conversation" class="form-horizontal"
                                    action="{{ route('manage-tickets.update', $ticket->id) }}" method="POST"
                                    enctype="multipart/form-data">
                                    <div class="form-body">
                                        {{ csrf_field() }}
                                        {{ method_field('PUT') }}
                                        <input name="pref_lang" type="hidden" value="{{ $ticket->user->language->abbreviation ?? 'en' }}">
                                        <input name="entity_id" id="entity_id"  type="hidden" value="{{ $ticket->user->application->affiliateWebsite->id }}">
                                        <input name="sub_type" type="hidden" value="{{ $ticket->subject->subject }}">

                                        @if (!$readonly)
                                            <hr />

                                            <div class="form-group row {{ $errors->has('attachment') ? ' has-error' : '' }}">
                                                <label class="label-control col-md-2"> {{ __('content.attachment') }}
                                                </label>
                                                <div class="col-md-10">
                                                    <div class="custom-file">
                                                        <input {{ $readonly ?? '' }} type="file" id="attachment"
                                                            name="attachment[]" value="{{ old('attachment') }}"
                                                            class="custom-file-input" multiple>
                                                        <label class="custom-file-label"
                                                            for="attachment">{{ __('content.choose_file') }}</label>
                                                    </div>
                                                    @if ($errors->has('attachment.0'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('attachment.0') }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="form-group row {{ $errors->has('role_id') ? ' has-error' : '' }}">
                                                <label
                                                    class="label-control col-md-2">{{ __('content.transfer_to') }}</label>
                                                <div class="col-md-10">
                                                    <select {{ $readonly ?? '' }} name="role_id" id="role_id"
                                                        class="form-control selectpicker"
                                                        data-live-search="true" data-live-search-placeholder="{{ __('content.transfer_to') }}"
                                                        title="{{ __('content.transfer_to') }}">
                                                        <option value="">{{ __('content.transfer_to') }}</option>
                                                        @foreach ($departments as $department)
                                                            <option value="{{ $department->id }}"
                                                                @if (old('role_id') == $department->id || (empty(old('role_id')) && $ticket->role_id == $department->id)) selected @endif>
                                                                {{ $department->display_name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @if ($errors->has('role_id'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('role_id') }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="form-group row {{ $errors->has('key') ? ' has-error' : '' }} key">
                                                <label class="label-control col-md-2">{{ __('content.email_tags') }}</label>
                                                <div class="col-md-10">
                                                    <select {{ $readonly ?? '' }} name="key" id="email_tag"
                                                        class="form-control selectpicker"
                                                        data-live-search="true" data-live-search-placeholder="{{ __('content.email_tags') }}"
                                                        title="{{ __('content.email_tags') }}">
                                                        <option value="">{{ __('content.email_tags') }}</option>
                                                        <option value="other">{{ __('content.other') }}</option>
                                                    </select>
                                                    @if ($errors->has('key'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('key') }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="form-group row {{ $errors->has('comment') ? ' has-error' : '' }} comment">
                                                <label class="label-control col-md-2"> {{ __('content.comment') }}
                                                </label>
                                                <div class="col-md-10 has-icon-left">
                                                    <textarea {{ $readonly ?? '' }} rows="5" type="text" name="comment" class="form-control wysiwyg"
                                                        placeholder="{{ __('content.write_comment') }}">{{ old('comment') }}</textarea>
                                                    @if ($errors->has('comment'))
                                                        <span class="help-block">
                                                            {{ $errors->first('comment') }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                                                <label class="label-control col-md-2">
                                                    {{ __('content.is_the_ticket_resolved') }} </label>
                                                <div class="col-md-10">
                                                    @foreach ($statuses as $key => $value)
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input
                                                                @if (old('status') == $key) checked  @elseif (!old('status') && $ticket->status == $key) checked @endif
                                                                value="{{ $key }}" type="radio"
                                                                class="custom-control-input"
                                                                id="status_{{ $key }}" name="status">
                                                            <label class="custom-control-label"
                                                                for="status_{{ $key }}">{{ __('content.' . $value) }}</label>
                                                        </div>
                                                    @endforeach

                                                    @if ($errors->has('status'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('status') }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                            @can('edit-manage_ticket')
                                                <div class="form-group row">
                                                    <div class="offset-md-2 col-md-4">
                                                        @if ($ticket->status == '0')
                                                            <button type="submit" name='accept'
                                                                class="btn btn-md btn-dark btn-loading">{{ __('content.start_investigation') }}</button>
                                                        @else
                                                            <button type="submit"
                                                                class="btn btn-md btn-outline-dark confirmation_dialog_form_ticket">{{ __('content.update') }}</button>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endcan
                                        @endif
                                    </div>
                                </form>
                            </fieldset>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row row-eq-height">
                <div class="col-12 col-xl-6 col-lg-6 col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">{{ __('content.latest_transactions') }}</h4>
                            <div class="heading-elements"></div>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('content.transaction') }}</th>
                                                <th>{{ __('content.payment_type') }}</th>
                                                <th>{{ __('content.amount') }}</th>
                                                <th>{{ __('content.created_at') }}</th>
                                                <th>{{ __('content.status') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (count($latest_transactions) > 0)
                                                @php $t=0; @endphp
                                                @foreach ($latest_transactions as $transaction)
                                                    <tr
                                                        @can('view-transaction') class="pointer" onclick="redirect('{{ route('transactions.show', $transaction->id) }}')" @endcan>
                                                        <td>{{ ++$t }}</td>
                                                        <td>{{ $transaction->transactionType->name }}</td>
                                                        <td>{{ $transaction->source ? $transaction->paymentGateway->name : '-' }}
                                                        </td>
                                                        <td>
                                                            @if ($transaction->rec_amount)
                                                                {{ round($transaction->rec_amount, 3) }}
                                                                {{ $transaction->recCurrency->code ?? '' }}
                                                            @else
                                                                {{ round($transaction->req_amount, 3) }}
                                                                {{ $transaction->reqCurrency->code ?? '' }}
                                                            @endif
                                                        </td>
                                                        <td>{{ $transaction->created_at ?? '-' }}</td>
                                                        <td>
                                                            <div
                                                                class="status badge
                                                                @if ($transaction::$statuses[$transaction->status] == 'pending') badge-outline-warning
                                                                @elseif($transaction::$statuses[$transaction->status] == 'approved')
                                                                    badge-outline-success
                                                                @elseif(in_array($transaction::$statuses[$transaction->status], ['rejected', 'canceled']))
                                                                    badge-outline-danger @endif">
                                                                {{ __('content.' . $transaction::$statuses[$transaction->status]) }}
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="6">{{ __('content.no_data_available') }}</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-6 col-lg-6 col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">{{ __('content.latest_tickets') }}</h4>
                            <div class="heading-elements"></div>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('content.category') }}</th>
                                                <th>{{ __('content.created_at') }}</th>
                                                <th>{{ __('content.status') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (count($latest_tickets) > 0)
                                                @foreach ($latest_tickets as $l_ticket)
                                                    <tr
                                                        @can('view-ticket') class="pointer" onclick="redirect('{{ route('tickets.show', $l_ticket->id) }}')" @endcan>
                                                        <td>{{ $l_ticket->number }}</td>
                                                        <td>{{ $l_ticket->subject->subject }}</td>
                                                        <td>{{ $l_ticket->created_at }}</td>
                                                        <td>
                                                            @php $statuses = $ticket::$statuses; @endphp
                                                            <div
                                                                class="status badge @if (isset($statuses[$l_ticket->status]) && ($statuses[$l_ticket->status] == 'waiting_client_feedback' || $statuses[$l_ticket->status] == 'pending')) badge-outline-warning
                                                                @elseif(isset($statuses[$l_ticket->status]) && $statuses[$l_ticket->status] == 'under_review')
                                                                    badge-outline-secondary
                                                                @elseif(isset($statuses[$l_ticket->status]) && $statuses[$l_ticket->status] == 'on_hold')
                                                                    badge-outline-danger
                                                                    @elseif(isset($statuses[$l_ticket->status]) && in_array($statuses[$l_ticket->status], ['closed', 'in_active']))
                                                                badge-outline-success
                                                                @elseif(isset($statuses[$ticket->status]) && $statuses[$ticket->status] == 're_opended')
                                                                    badge-outline-secondary @endif">
                                                                {{ $statuses[$l_ticket->status] ? __('content.' . $statuses[$l_ticket->status]) : $l_ticket->status }}
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="4">{{ __('content.no_data_available') }}</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4 col-12">
            @include('templates.crm.partials.ticket-tags')
            @if (isset($viewers))
                @include('templates.crm.partials.page-viewers', [
                    'type' => class_basename($ticket),
                ])
            @endif
            @include('templates.crm.partials.comments')
        </div>
    </div>

@endsection
