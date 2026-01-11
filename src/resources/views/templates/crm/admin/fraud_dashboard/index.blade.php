@extends('templates.crm.layout')
@section('content')

    <div class="fraud-success-alert alert alert-success alert-icon-left alert-arrow-left alert-dismissible mb-2 top-alert mt-0 mx-0" role="alert">
        <span class="alert-icon"><i class="las la-check text-success"></i></span>
        <button type="button" class="close" data-dismiss="alert" title="{{ __('content.close') }}"></button>
        <p class="mb-0 fraud-alert-text">{{ __('content.updated_successfully') }}</p>
    </div>

    <div id="content-to-pdf">
        <div class="card" id="fraud-management-banner">
            <div class="card-content card-banner p-2">
                <div class="row">
                    <div class="col-12">
                        <x-user-fraud-score :application_id="$app_id" :showFlags=false />
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-12">
                        <p>
                            {{ __('content.fraud_risk_rating') }}
                            <span id="risk-rating" class="font-weight-bold"></span>
                        </p>

                        @if ($user->application->approved < 2)
                           <p>
                                {{ __('content.status') }}: {{ __('content.account_not_verified') }}
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <nav class="navbar navbar-expand-xl border-top fraud-menu">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                    <span class="navbar-toggler-icon"></span>
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse mt-2 mt-lg-0" id="navbarSupportedContent">
                    <ul class="navbar-nav mr-auto">
                        <li class="nav-item active">
                            <a id="withdrawFeatureLink" onclick="disableWithdrawals()" class=" mx-lg-0 d-inline-flex mb-lg-0 mb-1 nav-link align-center">
                                @if ($disabledWithdrawals == 'dialog')
                                    <i class="mr-05 las la-ban la-2x withdraw-icon"></i>
                                    <span class="withdraw-text-status">{{ __('content.disable_withdrawals') }}</span>
                                @else
                                    <i class="mr-05 las las la-receipt la-2x withdraw-icon"></i>
                                    <span class="withdraw-text-status">{{ __('content.enable_withdrawals') }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="d-inline-flex mb-lg-0 mb-1 nav-link custom-confirmation-dialog align-center" onclick="flagAccount()">
                                @if ($user->application->lastFlagType)
                                    <i class="mr-05 lab la-font-awesome-flag text-danger la-2x" id="icon_flag"></i>
                                    <span id="name_flag">{{ __('content.flagged_account') }}</span>
                                @else
                                    <i class="mr-05 las la-flag la-2x" id="icon_flag"></i>
                                    <span id="name_flag">{{ __('content.flag_account') }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="d-inline-flex mb-lg-0 nav-link mb-1 align-center" id="unFreezeAccount"
                                onclick="unFreezeAccount()">
                                @if ($unFreeze === 'confirmation')
                                    <i class="mr-05 las la-unlock la-2x" id="icon_freeze"></i>
                                    <span id="name_freeze">{{ __('content.unfreeze') }}</span>
                                @else
                                    <i class="mr-05 las la-lock la-2x" id="icon_freeze"></i>
                                    <span id="name_freeze">{{ __('content.freeze_account') }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a onclick="automationFeature()" id="automationFeatureLink"
                                class="d-inline-flex mb-lg-0 nav-link mb-1 align-center">
                                @if ($disabledAutomation == 'dialog')
                                    <i class="mr-05 las la-cog la-2x"></i>
                                    <span class="automation-text-status">{{ __('content.disable_automation') }}</span>
                                @else
                                    <i class="mr-05 las la-cog la-2x"></i>
                                    <span class="automation-text-status">{{ __('content.enable_automation') }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a data-toggle="modal" id="heldAmount" onclick="addHeldAmount()"
                                class="d-inline-flex mb-lg-0 nav-link mb-1 align-center">
                                <i class="mr-05 las la-dollar-sign la-2x"></i>
                                <span>{{ __('content.add_held_amount') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a data-toggle="modal" id="heldAmount" onclick="removeHeldAmount()"
                                class="d-inline-flex mb-lg-0 nav-link mb-1 align-center">
                                <i class="mr-05 las la-hand-holding-usd la-2x"></i>
                                <span>{{ __('content.unheld') }}</span>
                            </a>
                        </li>
                    </ul>

                    <button class="btn btn-sm btn-outline-dark d-inline-block hidden-on-export generate-pdf">
                        <i class="las la-download"></i> <span>{{ __('content.export_pdf') }}</span>
                    </button>
                </div>
            </nav>
        </div>

        <div class="d-flex flex-row justify-content-between w-100 align-items-stretch custom-card-margin flex-column flex-xl-row" style="margin-bottom: 1.875rem;">
            <div class="flex-grow-1 mr-xl-2 mb-2 mb-xl-0">
                <x-credit-cards-used :application_id="$app_id" />
            </div>

            <div class="flex-grow-1 mr-xl-2 mb-2 mb-xl-0">
                <x-rejected-transactions :application_id="$app_id" />
            </div>

            <div class="flex-grow-1 mr-xl-2 mb-2 mb-xl-0">
                <x-trading-activity :application_id="$app_id" />
            </div>

            <div class="flex-grow-1 mr-xl-2 mb-2 mb-xl-0">
                <x-client-locations :application_id="$app_id" />
            </div>

            <div class="flex-grow-1 mr-xl-2 mb-2 mb-xl-0">
                <x-last-deposit-withdraw :application_id="$app_id" />
            </div>

            <div class="flex-grow-1 mr-xl-2 mb-2 mb-xl-0">
                <x-registered-ip-address :application_id="$app_id" />
            </div>

            <div class="flex-grow-1">
                <x-registered-country :application_id="$app_id" />
            </div>
        </div>

        <div class="row row-eq-height">
            <!-- deposit_withdrawal_volumes -->
            <div class="col-xl-4 cols-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.deposit_withdrawal_volumes') }}</h4>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                <li>
                                    <a class="charts active px-0"
                                        data-url="{{ route('charts.deposit-and-withdrawal-volumes') . '?application_id=' . $app_id }}"
                                        data-canvas-id="login_log">
                                        <i data-placement="top" data-title="tooltip" title="{{ __('content.reload') }}"
                                            class="la la-redo-alt"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-content collapse show">
                        <div class="card-body">
                            <div>
                                <canvas class="chartjs" id="login_log" height="330"> </canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- deposit_transactions_frequency -->
            <div class="col-xl-4 cols-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.deposit_transactions_frequency') }}</h4>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                <li>
                                    <a class="charts active px-0"
                                        data-url="{{ route('charts.deposits-transactions') . '?application_id=' . $app_id }}"
                                        data-canvas-id="deposit-transactions">
                                        <i data-placement="top" data-title="tooltip" title="{{ __('content.reload') }}" class="la la-redo-alt"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-content collapse show">
                        <div class="card-body">
                            <div>
                                <canvas class="chartjs" id="deposit-transactions" height="330"> </canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- locations_map -->
            <div class="col-xl-4 cols-12">
                <x-client-locations-map :applicationId="$app_id" />
            </div>
        </div>

        <div class="row row-eq-height">
            <!-- cards_used -->
            <div class="col-xl-4 cols-12">
                <x-credit-cards-used-table :applicationId="$app_id" />
            </div>

            <!-- deposit_attempts_per_day -->
            <div class="col-xl-4 cols-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.deposit_attempts_per_day') }}</h4>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                <li>
                                    <a class="charts active px-0"
                                        data-url="{{ route('charts.deposit-attempts') . '?application_id=' . $app_id }}"
                                        data-canvas-id="deposit-attempts">
                                        <i data-placement="top" data-title="tooltip" title="{{ __('content.reload') }}"
                                            class="la la-redo-alt"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-content collapse show">
                        <div class="card-body">
                            <div>
                                <canvas class="chartjs" id="deposit-attempts" height="330"> </canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- rejected_transactions -->
            <div class="col-xl-4 cols-12">
                <x-rejected-transactions-table :applicationId="$app_id" />
            </div>
        </div>

        <div class="row row-eq-height">
            <!-- held_transactions -->
            <div class="col-xl-4">
                <x-held-transactions-table :applicationId="$app_id" />
            </div>

            <!-- similar_apps -->
            <div class="col-xl-4">
                @if(auth()->user()?->can('view-duplicate_application_report'))
                    <x-similar-applications :applicationId="$user->application_id" />
                @endif
            </div>

            <!-- disabled_features -->
            <div class="col-xl-4">
                <x-disabled-features-list :applicationId="$app_id" />
            </div>
        </div>
    </div>

    <div class="modal fade" id="withdrawFeatureDialog" tabindex="-1" role="dialog" aria-labelledby="withdrawFeatureDialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('content.disable_withdrawals') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="message-text" class="col-form-label">{{ __('content.comment') }}</label>
                        <textarea name="withdraw-feature-message" class="form-control" style="min-height: 120px"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="disableWithdrawalBtn" type="button" onclick="disableWithdrawalsApi()" class="btn btn-dark">{{ __('content.save') }}</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="automationFeatureDialog" tabindex="-1" role="dialog" aria-labelledby="automationFeatureDialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('content.disable_automation') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="message-text" class="col-form-label">{{ __('content.comment') }}</label>
                        <textarea name="automation-feature-message" class="form-control" style="min-height: 120px"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="automationFeatureBtn" type="button" onclick="automationFeatureApi()" class="btn btn-dark">{{ __('content.save') }}</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addHeldAmount" tabindex="-1" role="dialog" aria-labelledby="addHeldAmount" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addHeldAmount">{{ __('content.add_held_amount') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <div class="input-group">
                            <input value="0" type="text" class="form-control" name="amount" placeholder="{{ __('content.amount') }}">
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    @if ($user->can('access-jsc-regulation'))
                                        {{ $user->application->appMtWallet->mtGroup->currency->code ?? '-' }}
                                    @else
                                        {{ $user->application->mainAppWallet->currency->code ?? '-' }}
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="message-text" class="col-form-label">{{ __('content.comment') }}</label>
                        <textarea name="held-amount-message" class="form-control" id="message-text" style="min-height: 120px"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="addHeldAmountBtn" onclick=addHeldAmountApi() type="button"
                        class="btn btn-dark">{{ __('content.save') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="removeHeldAmount" tabindex="-1" role="dialog" aria-labelledby="removeHeldAmount" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="removeHeldAmount">{{ __('content.unheld') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <div class="input-group">
                            <input value="0" type="text" class="form-control" name="remove_amount" placeholder="{{ __('content.amount') }}">
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    @if ($user->can('access-jsc-regulation'))
                                        {{ $user->application->appMtWallet->mtGroup->currency->code ?? '-' }}
                                    @else
                                        {{ $user->application->mainAppWallet->currency->code ?? '-' }}
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="message-text" class="col-form-label">{{ __('content.comment') }}</label>
                        <textarea name="remove-held-amount-message" class="form-control" id="message-text" style="min-height: 120px"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="removeHeldAmountBtn" onclick=removeHeldAmountApi() type="button"
                        class="btn btn-dark">{{ __('content.save') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="unfreezeDialog" tabindex="-1" role="dialog" aria-labelledby="unfreezeDialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('content.freeze_account') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="message-text" class="col-form-label">{{ __('content.comment') }}</label>
                        <textarea name="unfreeze-message" class="form-control" style="min-height: 120px"></textarea>
                        <div class="help-block text-danger"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="unfreezeBtn" type="button" onclick="unfreezeApi()" class="btn btn-dark">{{ __('content.save') }}</button>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset_local('templates/crm/default/js/html2pdf.js') }}"></script>
    <script>
        let withdrawDialogType, automationDialogType,unFreezeType

        withdrawDialogType = "{{ $disabledWithdrawals }}"
        automationDialogType = "{{ $disabledAutomation }}"
        unFreezeType = "{{ $unFreeze }}"

        $(function() {
            $('.generate-pdf').on('click', function() {
                $(this).html('<div class="spinner-border spinner-border-sm text-dark"></div>');
                $(this).addClass("disabled");
                var el = $('#content-to-pdf').first();
                setTimeout(function() {
                    var worker = html2pdf().from(el[0]).set({
                        margin: 14,
                        jsPDF: {
                            orientation: 'l',
                            format: 'a1',
                        }
                    }).save();
                    $('.generate-pdf').removeClass("disabled");
                    $('.generate-pdf').html(
                        `<i class="las la-download"></i> <span>{{ __('content.export_pdf') }}</span>`
                    );
                }, 3000);
            });
        });

        const riskRating = $("#myRange").val();

        switch (riskRating) {
            case "1":
                $("#risk-rating").text("Negligible")
                $("#risk-rating").css("color", "#83da56")
                break;
            case "2":
                $("#risk-rating").text("Low")
                $("#risk-rating").css("color", "#bffd72")
                break;
            case "3":
                $("#risk-rating").text("Moderate")
                $("#risk-rating").css("color", "#ffd852")
                break;
            case "4":
                $("#risk-rating").text("High")
                $("#risk-rating").css("color", "#fc9049")
                break;
            case "5":
                $("#risk-rating").text("Very High")
                $("#risk-rating").css("color", "#fd564f")
                break;
            case "6":
                $("#risk-rating").text("Severe")
                $("#risk-rating").css("color", "#f9302c")
                break;
        }

        function confirm(callback) {
            const $modal = $("#confirmation-modal");
            $modal.modal('show');
            $yesBtn = $modal.find("#modal-btn-yes")
            const done = function() {
                $yesBtn.removeClass("disabled");
                $yesBtn.html(`<div>{{ __('content.yes') }}</div>`)
                $modal.modal('hide');
            }
            $yesBtn.on('click', function() {
                $(this).addClass("disabled");
                $(this).html(
                    '<div class="spinner-border spinner-border-sm text-white" role="status"></div>');
                if (typeof callback === 'function')
                    callback(done)

                $yesBtn.off('click')
            })
        }

        function unFreezeAccount() {
            var icon_freeze = $(this).attr('icon_freeze');
            var name_freeze = $(this).attr('name_freeze');
            $('[name="unfreeze-message"]').removeClass('border-error');
            $('#unfreezeDialog .help-block').html('');
            if(unFreezeType === 'confirmation') {
                confirm((done) => unfreezeApi(done));
            } else {
                $('#unfreezeDialog').modal('show');
            }
        }

        function flagAccount() {
            var icon_flag = $(this).attr('icon_flag');
            var name_flag = $(this).attr('name_flag');

            confirm(
                function(done) {
                    $.ajax({
                        type: "GET",
                        dataType: 'json',
                        data: {
                            _token: _token,
                        },
                        url: base_url + '/api/fraud/flag-account/{{ $app_id }}',
                        success: function(data) {

                            if (data.flag_account) {
                                $(".spinner-border").remove();
                                $('#icon_flag').removeClass('las la-flag').addClass(
                                    'lab la-font-awesome-flag text-danger');
                                $('#name_flag').text(`{{ __('content.flagged_account') }}`);
                                $('#flagged-badge').addClass('d-inline-block')
                            } else {
                                $('#icon_flag').removeClass('lab la-font-awesome-flag text-danger')
                                    .addClass('las la-flag');
                                $('#name_flag').text(`{{ __('content.flag_account') }}`);
                                $('#flagged-badge').removeClass('d-inline-block')
                            }

                            $(".fraud-success-alert").addClass('d-block')
                            setTimeout(function() {
                                $('.fraud-success-alert').removeClass('d-block');
                            }, 3000);

                            done()
                        }
                    });
                })
        }

        function addHeldAmount() {
            $("#addHeldAmount").modal('show').on("hidden.bs.modal", function() {
                $(this).find('input').each(function(i, el) {
                    $(el).val('')
                })

                $(this).find('.border-error').removeClass('border-error')

                $(this).find('.help-block').html('')
            });
        }

        function addHeldAmountApi() {
            $("#addHeldAmountBtn").html('<div class="spinner-border spinner-border-sm text-white"></div>');

            $(`input[name=pay_amount]`).removeClass('border-error');
            $('.amount-error').removeClass('d-block');

            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    _token: _token,
                    comment: $(`textarea[name=held-amount-message]`).val(),
                    amount: $(`input[name=amount]`).val(),
                },
                url: base_url + `/api/fraud/add-hold-amount/{{ $app_id }}`,
                success: function(data) {
                    if (data.success) {
                        $('#addHeldAmountBtn').html(`<span>{{ __('content.save') }}</span>`);
                        $("#addHeldAmount").modal('hide');
                        $(`input[name=pay_amount]`).val("");
                        $(`textarea[name=held-amount-message]`).val("");
                        $(".fraud-success-alert").addClass('d-block');

                        heldTransactionsTable();

                        setTimeout(function() {
                            $('.fraud-success-alert').removeClass('d-block');
                        }, 3000);
                    }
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

                    $('#addHeldAmountBtn').html(`<span>{{ __('content.save') }}</span>`);
                }
            });
        }

        function removeHeldAmount() {
            $("#removeHeldAmount").modal('show').on("hidden.bs.modal", function() {
                $(this).find('input').each(function(i, el) {
                    $(el).val('')
                })

                $(this).find('.border-error').removeClass('border-error')
                $(this).find('.help-block').html('')
            });
        }

        function removeHeldAmountApi() {
            $("#removeHeldAmountBtn").html('<div class="spinner-border spinner-border-sm text-white"></div>');
            $(`input[name=remove_amount]`).removeClass('border-error');
            $('.amount-error').removeClass('d-block');

            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    _token: _token,
                    comment: $(`textarea[name=remove-held-amount-message]`).val(),
                    remove_amount: $(`input[name=remove_amount]`).val(),
                },
                url: base_url + `/api/fraud/remove-held-amount/{{ $app_id }}`,
                success: function(data) {
                    if (data.success) {
                        $('#removeHeldAmountBtn').html(`<span>{{ __('content.save') }}</span>`);
                        $("#removeHeldAmount").modal('hide');
                        $(`input[name=remove_amount]`).val("");
                        $(`textarea[name=remove-held-amount-message]`).val("");
                        $(".fraud-success-alert").addClass('d-block');

                        heldTransactionsTable();

                        setTimeout(function() {
                            $('.fraud-success-alert').removeClass('d-block');
                        }, 3000);
                    }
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

                    $('#removeHeldAmountBtn').html(`<span>{{ __('content.save') }}</span>`);
                }
            });
        }

        function disableWithdrawals() {
            if (withdrawDialogType === 'dialog') {
                $('#withdrawFeatureDialog').modal('show');
            } else {
                confirm(
                    (done) => disableWithdrawalsApi(done)
                )
            }
        }

        function disableWithdrawalsApi(done) {
            $("#disableWithdrawalBtn").html('<div class="spinner-border spinner-border-sm text-white"></div>');

            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    _token: _token,
                    comment: $(`textarea[name=withdraw-feature-message]`).val(),
                },
                url: base_url + `/api/fraud/toggle-feature/{{ $app_id }}?feature=disable_withdraw`,
                success: function(data) {

                    if (data.feature) {
                        $(".spinner-border").remove();
                        $('.withdraw-icon').removeClass('la-ban').addClass('las la-receipt');
                        $('.withdraw-text-status').text("{{ __('content.enable_withdrawals') }}")
                        $(`textarea[name=withdraw-feature-message]`).val("")
                        $(`#withdrawFeatureDialog`).modal('hide');

                        withdrawDialogType = 'confirmation'
                    } else {
                        $('.withdraw-icon').removeClass('las la-receipt').addClass('las la-ban');
                        $('.withdraw-text-status').text("{{ __('content.disable_withdrawals') }}")
                        withdrawDialogType = 'dialog'
                        done()
                    }

                    $("#disableWithdrawalBtn").html(`<span>{{ __('content.save') }}</span>`)
                    disabledFeaturesList()

                    $(".fraud-success-alert").addClass('d-block')
                    setTimeout(function() {
                        $('.fraud-success-alert').removeClass('d-block');
                    }, 3000);
                }
            });
        }

        function automationFeature() {
            if (automationDialogType === 'dialog') {
                $('#automationFeatureDialog').modal('show');
            } else {
                confirm(
                    (done) => automationFeatureApi(done)
                )
            }
        }

        function automationFeatureApi(done) {
            $("#automationFeatureBtn").html('<div class="spinner-border spinner-border-sm text-white"></div>');

            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    _token: _token,
                    comment: $(`textarea[name=automation-feature-message]`).val(),
                },
                url: base_url + `/api/fraud/toggle-feature/{{ $app_id }}?feature=disable_automation`,
                success: function(data) {
                    if (data.feature) {
                        $(".spinner-border").remove();
                        $('.automation-text-status').text("{{ __('content.enable_automation') }}")
                        $(`textarea[name=automation-feature-message]`).val("")
                        $(`#automationFeatureDialog`).modal('hide');
                        automationDialogType = 'confirmation'
                    } else {
                        $('.automation-text-status').text("{{ __('content.disable_automation') }}")
                        automationDialogType = 'dialog'
                        done()
                    }

                    $("#automationFeatureBtn").html(`<span>{{ __('content.save') }}</span>`)
                    disabledFeaturesList()

                    $(".fraud-success-alert").addClass('d-block')
                    setTimeout(function() {
                        $('.fraud-success-alert').removeClass('d-block');
                    }, 3000);
                }
            });
        }

        function unfreezeApi(done) {
            $("#unfreezeBtn").html('<div class="spinner-border spinner-border-sm text-white"></div>');
            var comment = $(`textarea[name=unfreeze-message]`).val();

            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    _token: _token,
                    comment: comment,
                },
                url: base_url + '/api/fraud/freeze-account/{{ $app_id }}',
                success: function(data) {
                    if (data.freeze_account) {
                        $('#icon_freeze').removeClass('las la-lock').addClass('las la-unlock');
                        $('#name_freeze').text(`{{ __('content.unfreeze') }}`);
                        $('#freeze-badge').addClass('d-inline-block');
                        $(".spinner-border").remove();
                        $(`textarea[name=unfreeze-message]`).val("");
                        $(`#unfreezeDialog`).modal('hide');
                        unFreezeType = 'confirmation'

                    } else {
                        $('#icon_freeze').removeClass('las la-unlock').addClass('las la-lock');
                        $('#name_freeze').text(`{{ __('content.freeze_account') }}`);
                        $('#freeze-badge').removeClass('d-inline-block');
                        unFreezeType = 'dialog';
                        done();
                    }

                    $("#unfreezeBtn").html(`<span>{{ __('content.save') }}</span>`)
                    $(".spinner-border").remove();
                    $(".fraud-success-alert").addClass('d-block');
                    setTimeout(function() {
                        $('.fraud-success-alert').removeClass('d-block');
                    }, 3000);
                },
                error: function(data) {
                    $(".spinner-border").remove();
                    $("#unfreezeBtn").html(`<span>{{ __('content.save') }}</span>`);

                    if (data.responseJSON && data.responseJSON.data) {
                        $.each(data.responseJSON.data, function(key, value) {
                            const $field = $('[name="unfreeze-message"]');
                            const $parentGroup = $field.closest('.form-group');
                            const $errorBlock = $parentGroup.find('.help-block');
                            const content = value.join('<br>');

                            $field.addClass('border-error');
                            $errorBlock.html(content);
                        });
                    }
                }
            })
        }
    </script>

@endsection
