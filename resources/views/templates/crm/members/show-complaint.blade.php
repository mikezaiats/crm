@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.complaint_details') }}">
        <div class="row">
            @if ($complaint_cats && array_key_exists($complaint->subject_id, $complaint_cats))
                <div class="col-md-4">
                    <p><span class="font-weight-bold">{{ __('content.category') }}:</span>
                        {{ $complaint_cats[$complaint->subject_id] }}</p>
                </div>
            @endif
            <div class="col-md-4">
                <p><span class="font-weight-bold">{{ __('content.complaint_number') }}:</span>
                    {{ $complaint->number }}</p>
            </div>
            <div class="col-md-4">
                <p><span class="font-weight-bold">{{ __('content.status') }}:</span>
                    {{ __('content.' . $statuses[$complaint->status]) }}</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <p><span class="font-weight-bold">{{ __('content.created_at') }}:</span>
                    {{ $complaint->created_at }}</p>
            </div>
            <div class="col-md-4">
                <p><span class="font-weight-bold">{{ __('content.incident_date') }}:</span>
                    {{ $complaint->date_issue ?? '-' }}</p>
            </div>
        </div>
    </x-page-card>

    <x-page-card title="{{ __('content.communication_history') }}">
        @slot('actions')
            @if (in_array($complaint->status, ['1', '6']))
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
                                    @isset($complaint->user->profile_pic)
                                        <img class="rounded"
                                            src="{{ asset('storage/users/' . $complaint->user->profile_pic) }}"
                                            alt="{{ $complaint->user->first_name ?? 'User' }}">
                                    @else
                                        <img class="rounded"
                                            src="{{ asset_local('templates/pub/imgs/mini-dark-logo.png') }}"
                                            alt="{{ $complaint->user->first_name ?? 'User' }}">
                                    @endisset
                                </span>
                            </div>
                            <div class="media-body break-word">
                                <p class="text-dark text-bold-600">
                                    {{ $complaint->user->first_name ?? 'User' }}
                                </p>

                                <ul class="list-inline mb-1">
                                    <li class="text-muted small"><i class="la la-clock-o"></i>
                                        {{ $complaint->created_at }}</li>
                                </ul>

                                <p class="text-secondary">{!! $complaint->description !!}</p>
                                @if ($complaint->attachment)
                                    @if (pathinfo($complaint->attachment, PATHINFO_EXTENSION) == 'pdf')
                                        <a class='pdf-viewer-modal' href='#pdf-viewer-modal' data-toggle='modal'
                                            data-asset-url="{{ asset('storage/complaints/' . $complaint->attachment) }}">
                                            <span class="bg-image-icn"
                                                style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                        </a>
                                    @else
                                        <a class="img-viewer-modal" href='#img-viewer-modal' data-toggle='modal'
                                            data-asset-url="{{ asset('storage/complaints/' . $complaint->attachment) }}">
                                            <span class="bg-image-icn"
                                                style="background-image:url({{ asset('storage/complaints/' . $complaint->attachment) }})"></span>
                                        </a>
                                    @endif
                                @endif

                            </div>
                        </div>

                        @if (count($complaint->complaintConversations) > 0)
                            @foreach ($complaint->complaintConversations as $conv)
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

                                        @if ($conv->complaintConversationAttachments)
                                            <div class="row">
                                                <div class="col-12">
                                                    @foreach ($conv->complaintConversationAttachments as $attachment)
                                                        @if (pathinfo($attachment->path, PATHINFO_EXTENSION) == 'pdf')
                                                            <a class='pdf-viewer-modal' href='#pdf-viewer-modal'
                                                                data-toggle='modal'
                                                                data-asset-url="{{ asset('storage/complaints/' . $attachment->path) }}">
                                                                <span class="bg-image-icn"
                                                                    style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                                            </a>
                                                        @else
                                                            <a class="img-viewer-modal" href='#img-viewer-modal'
                                                                data-toggle='modal'
                                                                data-asset-url="{{ asset('storage/complaints/' . $attachment->path) }}">
                                                                <span class="bg-image-icn"
                                                                    style="background-image:url({{ asset('storage/complaints/' . $attachment->path) }})"></span>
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

            <form id='form' @if (in_array($statuses[$complaint->status], ['closed', 'in_active']) && !$errors->has('description')) style="display:none;" @endif
                class="form-horizontal hidden_form" action="{{ route('store-complaint-conversation', $complaint->id) }}"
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

                            <x-button :class="!$complaint_rate ? 'confirmation_dialog_complaint' : 'confirmation_dialog_form'"
                                disabled="{{ in_array($statuses[$complaint->status], ['closed', 'in_active']) }}"
                                type="submit" name="solved" value="1" outlined>{{ __('content.mark_as_solved') }}
                            </x-button>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </x-page-card>

    <div class="modal fade" id="confirmation-modal-complaint" data-backdrop="static" data-keyboard="false"
        tabindex="-1" role="dialog" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <p class="mb-1 h5">{{ __('content.how_satisfied_service') }}</p>
                    @if (!$complaint_rate)
                        <div id="rating-buttons">
                            <button class="btn btn-outline-dark btn-lg" data-rate="1"
                                onclick="handleRating()">1</button>
                            <button class="btn btn-outline-dark btn-lg" data-rate="2"
                                onclick="handleRating()">2</button>
                            <button class="btn btn-outline-dark btn-lg" data-rate="3"
                                onclick="handleRating()">3</button>
                            <button class="btn btn-outline-dark btn-lg" data-rate="4"
                                onclick="handleRating()">4</button>
                            <button class="btn btn-outline-dark btn-lg" data-rate="5"
                                onclick="handleRating()">5</button>
                        </div>

                        <form id="ratingForm" action="{{ route('rate-complaint', ['complaint_id' => $complaint->id]) }}"
                            method="POST" style="display: none;">
                            @csrf
                            <input type="hidden" name="rate_id" id="rate_id">

                            <div class="form-group mt-1">
                                <label for="comment">{{ __('content.feedback_complaint_rate') }}</label>
                                <textarea class="form-control mt-3" name="comment" id="comment"
                                    placeholder="{{ __('content.waiting_client_feedback') }}"></textarea>
                            </div>

                            <div class="form-group mt-1">
                                <x-button type="submit">{{ __('content.submit') }}</x-button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        $(function() {
            var complaint_rate = "{{ $complaint_rate }}";
            var complaint_status = "{{ $statuses[$complaint->status] }}";
            if (!complaint_rate && (complaint_status.includes(['closed']))) {
                $("#confirmation-modal-complaint").modal('show');
            }
        });

        $("body").on('click', '.confirmation_dialog_complaint', function(event) {
            event.preventDefault();
            $("#confirmation-modal-complaint").modal('show');
        });

        function handleRating() {
            // add bg-dark and text-white to clicked button
            $('#rating-buttons button').removeClass('bg-dark text-white');
            $(this.event.target).addClass('bg-dark text-white');

            var rate = this.event.target.getAttribute('data-rate');
            $('#rate_id').val(rate);

            if (rate > 3) {
                $('#comment').parent().hide();
                $('#comment').removeAttr('required');
            } else {
                $('#comment').parent().show();
                $('#comment').attr('required', 'required');
            }
            $('#ratingForm').show();

            // mar as solved after rate
            var base_url = $('meta[name=base-url]').attr("content");

            $.ajax({
                url: base_url + "/client-complaint/store-complaint-conversation/{{ $complaint->id }}",
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    description: '',
                    solved: '1'
                },
                success: function(data) {}
            });
        }
    </script>

@endsection
