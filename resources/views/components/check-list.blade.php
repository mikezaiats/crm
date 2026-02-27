<div class="card">
    <div class="card-header">
        <h4 class="card-title">{{ __('content.check_list') }}</h4>
    </div>
    <div class="card-content pt-0">
        <div class="card-body">
            <div class="table-responsive height-200">
                <table class="table mb-0 table-hover">
                    <thead>
                        <tr>
                            <th>{{ __('content.item') }}</th>
                            <th>{{ __('content.employee') }}</th>
                            <th>{{ __('content.time') }}</th>
                            <th>{{ __('content.attachment') }}</th>
                        </tr>
                    </thead>
                    <tbody id="held-transactions-table">
                        @if (count($checkList) > 0)
                            @foreach($checkList as $checkListItem)
                                @php $list_item = $checkListItem->status ? true : false; @endphp
                                <tr id="checklist-{{ $list_item ? $checkListItem->check_list_id : $checkListItem->id }}">
                                    <td>
                                        <i id="check-{{$list_item ? $checkListItem->check_list_id : $checkListItem->id}}"
                                        @if (!$checkListItem->employee_id)
                                                onclick="checkItem({{ $list_item ? $checkListItem->check_list_id : $checkListItem->id }}, {{ $transaction_id }})"
                                        @endif
                                        style="cursor: pointer; @if($list_item && $checkListItem->status) color:green @endif"
                                        class="las la-check-circle la-2x @if($list_item && $checkListItem) confirmation-dialog @endif"></i>

                                        @if($list_item)
                                            {{ $checkListItem->checkList->name }}
                                        @else
                                            {{ $checkListItem->name }}
                                        @endif
                                    </td>
                                    <td>
                                        @if($list_item && $checkListItem->employee_id)
                                            {{ $checkListItem->user->first_name }} {{ $checkListItem->user->last_name }}
                                        @else
                                        <h3>-</h3>
                                        @endif
                                    </td>
                                    <td>{{ $checkListItem->created_at ?? '-'}}</td>
                                    <td>
                                        @if($list_item && $checkListItem->attachment)
                                            @php
                                                $path_extension = pathinfo($checkListItem->attachment, PATHINFO_EXTENSION);
                                                $path_src = asset('/storage/check-list/' . $checkListItem->attachment);
                                            @endphp
                                            @if (strtolower($path_extension) == 'pdf')
                                                <a class='pdf-viewer-modal ml-2' href='#pdf-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                    <i class="las la-paperclip la-2x"></i>
                                                </a>
                                            @else
                                                <a class='img-viewer-modal ml-2' href='#img-viewer-modal' data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                    <i class="las la-paperclip la-2x"></i>
                                                </a>
                                            @endif
                                        @else
                                            <h3> - </h3>
                                        @endif
                                    </td>

                                </tr>
                                @if ($checkListItem->comment)
                                    <tr>
                                        <td class="pl-2" colspan="4"> <i class="las la-comment la-2x"> </i>
                                            <span class="pl-1">
                                                {{ $checkListItem->comment }}
                                            </span>
                                        </td>
                                    </tr>
                                @endif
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
    <div class="modal fade" id="checkItem" tabindex="-1" role="dialog" aria-labelledby="checkItem" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="checkItem">{{ __('content.check_item') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group {{ $errors->has('attachment') ? ' has-error' : '' }}">
                        <label for="attachment" class="col-form-label">{{ __('content.attachment') }}</label>
                        <div class="custom-file">
                            <input type="file" id="attachment" name="attachment" value="{{ old('attachment') }}" class="custom-file-input">
                            <label class="custom-file-label" for="attachment">{{ __('content.choose_file') }}</label>
                        </div>
                        <div>
                            <span class="help-block">
                                <strong></strong>
                            </span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="comment" class="col-form-label">{{ __('content.comment') }}</label>
                        <textarea name="comment" class="form-control" id="comment-text-area" style="min-height: 120px"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="checkItemBtn" onclick=checkItemApi() type="button" class="btn btn-dark">{{ __('content.save') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let checkListItemId, transactionId;

    function checkItem(checkId, transId) {
        checkListItemId = checkId;
        transactionId = transId;
        if($("#check-" + checkListItemId).hasClass("confirmation-dialog")){
            confirm(
                (done) => checkItemApi(done)
            )
        }else {
            $('#checkItem').modal('show');
        }
    }

    function checkItemApi(done) {
        $("#checkItemBtn").html('<div class="spinner-border spinner-border-sm text-white"></div>');

        var formData = new FormData();
        if(! $("#check-" + checkListItemId).hasClass("confirmation-dialog")){
            if($('#attachment')[0].files.length > 0){
                formData.append('attachment', $('#attachment')[0].files[0]);
            }
            formData.append('comment', $('#comment-text-area').val());
        }
        formData.append('checklist_id', checkListItemId);
        formData.append('transaction_id', transactionId);
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
        $("#checkItemBtn").attr("disabled", "disabled");
        $.ajax({
            url: "{{ route('check-transaction-item') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response, textStatus, jqXHR) {
                location.reload();
            },
            error: function(data) {
                if (Object.keys(data.responseJSON.data).length > 0) {
                    $.each(data.responseJSON.data, function(key, value) {
                        const $field = $('[name="' + key + '"]')
                        const $parentGroup = $field.closest('.form-group')
                        const $errorBlock = $parentGroup.find('.help-block')
                        const content = value.join('<br>');

                        $field.addClass('border-error');
                        $errorBlock.html(content)
                    });
                }

                $('#checkItemBtn').html(`<span>{{ __('content.save') }}</span>`);
                $("#checkItemBtn").removeAttr("disabled");
            }
        });
    }
</script>
