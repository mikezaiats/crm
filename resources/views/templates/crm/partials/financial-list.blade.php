@if (count($app_payment_gateways) > 0)
    <x-page-card title="{{ __('content.payment_gateway_details') }}">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>{{ __('content.payment_gateway') }}</th>
                        <th>{{ __('content.account_number') }}</th>
                        <th>{{ __('content.beneficiary_name') }}</th>
                        <th>{{ __('content.created_at') }}</th>
                        <th>{{ __('content.updated_at') }}</th>
                        <th>{{ __('content.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($app_payment_gateways as $app_payment_gateway)
                        @if (in_array(get_class($app_payment_gateway), [
                            'App\Models\AppPaymentGateway',
                            'App\Models\AppPaymentBank'
                        ]))
                            <tr>
                                <td>
                                    {{ $app_payment_gateway->paymentGateway->name }}

                                    @isset($app_payment_gateway->extra_data['coin'])
                                        - {{ strtoupper($app_payment_gateway->extra_data['coin']) }}
                                    @endisset
                                </td>
                                <td>
                                    {{ string_mask($app_payment_gateway->account_number) }}

                                    @if ($app_payment_gateway->paymentGateway->require_verification)
                                        <span class="ml-sm">
                                            @if ($app_payment_gateway->verified)
                                                <div class="status badge badge-outline-success">
                                                    {{ __('content.verified') }}
                                                </div>
                                            @elseif($app_payment_gateway->extra_data && $app_payment_gateway->extra_data['attachment'])
                                                <div class="status badge badge-outline-warning">
                                                    {{ __('content.pending') }}
                                                </div>
                                            @else
                                                <div onclick="verifyPaymentMethod({{ $app_payment_gateway->id }})"
                                                    class="status badge badge-outline-danger"
                                                    style="cursor: pointer;">
                                                    {{ __('content.unverified') }}
                                                </div>
                                            @endif
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $app_payment_gateway->beneficiary_name ?? '-' }}</td>
                                <td>{{ $app_payment_gateway->created_at ?? '-' }}</td>
                                <td>{{ $app_payment_gateway->updated_at ?? '-' }}</td>
                                <td>
                                    @can('edit-financial', $app_payment_gateway)
                                        <a href="{{ route('edit-financial-information', ['payment_type' => $app_payment_gateway->paymentGateway->slug, 'id' => $app_payment_gateway->id]) }}"
                                            data-placement="top" data-title="tooltip"
                                            title="{{ __('content.edit') }}">
                                            <i class="las la-pen la-2x mr-1 text-info"></i>
                                        </a>
                                    @else
                                        <i class="las la-pen la-2x mr-1 text-secondary"></i>
                                    @endcan

                                    @can('delete-financial', $app_payment_gateway)
                                        <a class="confirmation_dialog"
                                            data-url="{{ route('delete-financial-information', ['payment_type' => $app_payment_gateway->paymentGateway->slug, 'id' => $app_payment_gateway->id]) }}"
                                            data-method="DELETE"
                                            title="{{ __('content.delete') }}">
                                            <i class="las la-times la-2x mr-1 text-info"></i>
                                        </a>
                                    @endcan
                                </td>
                            </tr>
                        @else
                            <tr class="bg-success-light">
                                <td>{{ $app_payment_gateway->getPaymentGateway()->name }}</td>
                                <td>{{ string_mask($app_payment_gateway->extra_data['data']['account_number']) ?? '-' }}</td>
                                <td>{{ $app_payment_gateway->extra_data['data']['beneficiary_name'] ?? '-' }}</td>
                                <td>{{ $app_payment_gateway->created_at ?? '-' }}</td>
                                <td>{{ $app_payment_gateway->updated_at ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('view-financial-information-changes', ['payment_type' => $app_payment_gateway->getPaymentGateway()->slug, 'id' => $app_payment_gateway->id]) }}"
                                        data-placement="top" data-title="tooltip"
                                        title="{{ __('content.show') }}">
                                        <i class="las la-eye la-2x mr-1 text-white"></i>
                                    </a>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-page-card>

    <div class="modal fade" id="verifyPaymentMethod" tabindex="-1" role="dialog" aria-labelledby="verifyPaymentMethod" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('content.verify_financial_information') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group {{ $errors->has('attachment') ? ' has-error' : '' }}">
                        <label for="attachment" class="col-form-label">{{ __('content.attachment') }}</label>
                        <div class="custom-file">
                            <input type="file" id="attachment" name="attachment" value="{{ old('attachment') }}"
                                class="custom-file-input">
                            <label class="custom-file-label" for="attachment">{{ __('content.choose_file') }}</label>
                        </div>
                        <div>
                            <span class="help-block">
                                <strong></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="verifyBtn" onclick=verifyApi() type="button" class="btn btn-dark">
                        {{ __('content.save') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let appPaymentId = null;

        function verifyPaymentMethod(id) {
            appPaymentId = id;
            $('#verifyPaymentMethod').modal('show');
        }

        function verifyApi(done) {
            $("#verifyBtn").html('<div class="spinner-border spinner-border-sm text-white"></div>');

            var formData = new FormData();

            if ($('#attachment')[0].files.length > 0) {
                formData.append('attachment', $('#attachment')[0].files[0]);
            }
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
            $("#verifyBtn").attr("disabled", "disabled");
            formData.append('app_payment_id', appPaymentId);

            $.ajax({
                url: "{{ route('verify-financial-information') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    $('#verifyPaymentMethod').modal('hide');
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

                    $('#verifyBtn').html(`<span>{{ __('content.save') }}</span>`);
                    $("#verifyBtn").removeAttr("disabled");
                }
            });
        }
    </script>
@endif
