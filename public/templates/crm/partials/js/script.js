$(function () {
    var direction = $('meta[name=direction]').attr("content");
    var current_url = $('meta[name=current-url]').attr("content");
    var device = $('meta[name=device-mode]').attr("content");
    var locale = $('meta[name=locale]').attr("content");

    if (direction == 'rtl') {
        opens = 'left';
    } else {
        opens = 'right';
    }

    // sort modal priority here to avoid multiple modals showing at the same time
    if ($("#register-two-steps-modal").length != 0) {
        $('#register-two-steps-modal').modal('show');
    } else if ($("#confirm-new-license-modal").length != 0) {
        $('#confirm-new-license-modal').modal('show');
    } else if ($("#change-stopout-level-modal").length != 0) {
        $('#change-stopout-level-modal').modal('show');
    } else if ($("#legal-versions-modal").length != 0) {
        $('#legal-versions-modal').modal('show');
    } else if (current_url.includes('dashboard')) {
        if ($("#risk-warning-cyprus-modal").length != 0) {
            setTimeout(function () {
                if ($('.modal.show').length == false) {
                    $('#risk-warning-cyprus-modal').modal('show');
                }
            }, 5000);
        } else if ($("#cyprus-modal-step-modal").length != 0) {
            setTimeout(function () {
                if ($('.modal.show').length == false) {
                    $('#cyprus-modal-step-modal').modal('show');
                }
            }, 5000);
        } else if ($("#global-ramadan-campaign-modal").length != 0) {
            setTimeout(function () {
                if ($('.modal.show').length == false) {
                    $('#global-ramadan-campaign-modal').modal('show');
                }
            }, 5000);
        } else if ($("#expo-dubai-modal").length != 0) {
            setTimeout(function () {
                if ($('.modal.show').length == false) {
                    $('#expo-dubai-modal').modal('show');
                }
            }, 5000);
        } else if ($("#kenya-seminar-modal").length != 0) {
            setTimeout(function () {
                if ($('.modal.show').length == false) {
                    $('#kenya-seminar-modal').modal('show');
                }
            }, 5000);
        } else if ($("#getting-start-modal").length != 0) {
            setTimeout(function () {
                if ($('.modal.show').length == false) {
                    $('#getting-start-modal').modal('show');
                }
            }, 15000);
        }
    }


    // Show disclaimer modal for storing profile information changes when clicking the request button
    $(document).on('click', '#showDisclaimerBtn', function (e) {
        e.preventDefault();
        window.showDisclaimer = true;
        $('#disclaimer-modal').modal('show');
    });

    // When user acknowledges
    $(document).on('click', '#acknowledgeBtn', function () {
        $('form.form-horizontal').submit();
    });


    if ($.fn.daterangepicker) {
        $('.daterange').daterangepicker({
            locale: {
                format: 'YYYY-MM-DD',
                cancelLabel: 'Clear'
            },
            opens: opens,
            autoUpdateInput: false,
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                'This Year': [moment().startOf('year'), moment().endOf('year')],
                'Last Year': [moment().subtract(1, 'year').startOf('year'), moment().subtract(1, 'year').endOf('year')],
            }
        });
    }

    if ($.fn.datetimepicker) {
        $('.datetimepicker').datetimepicker({
            icons: {
                up: "la la-angle-up",
                down: "la la-angle-down",
                time: "la la-clock",
                date: "la la-calendar",
                today: "la la-calendar",
                clear: "la la-trash",
                close: "la la-times",
                previous: "la la-angle-left",
                next: "la la-angle-right"
            },
            format: 'YYYY-MM-DD HH:mm',
        });

        $('.datefulltimepicker').datetimepicker({
            icons: {
                up: "la la-angle-up",
                down: "la la-angle-down",
                time: "la la-clock",
                date: "la la-calendar",
                today: "la la-calendar",
                clear: "la la-trash",
                close: "la la-times",
                previous: "la la-angle-left",
                next: "la la-angle-right"
            },
            format: 'YYYY-MM-DD HH:mm:ss',
        });

        $('.datetpicker').datetimepicker({
            icons: {
                up: "la la-angle-up",
                down: "la la-angle-down",
                time: "la la-clock",
                date: "la la-calendar",
                today: "la la-calendar",
                clear: "la la-trash",
                close: "la la-times",
                previous: "la la-angle-left",
                next: "la la-angle-right"
            },
            format: 'YYYY-MM-DD',
        });

        $('.datetpicker-next').datetimepicker({
            icons: {
                up: "la la-angle-up",
                down: "la la-angle-down",
                time: "la la-clock",
                date: "la la-calendar",
                today: "la la-calendar",
                clear: "la la-trash",
                close: "la la-times",
                previous: "la la-angle-left",
                next: "la la-angle-right"
            },
            format: 'YYYY-MM-DD',
            minDate: new Date(),
        });
    }

    $('.daterange').on('apply.daterangepicker', function (ev, picker) {
        $(this).val(picker.startDate.format('YYYY-MM-DD') + ' - ' + picker.endDate.format('YYYY-MM-DD'));
    });

    $('.daterange').on('cancel.daterangepicker', function (ev, picker) {
        $(this).val('');
    });

    function submitStopOutForm(action) {
        const isApproved = $('#legal_forms_approved').is(':checked');
        var base_url = $('meta[name=base-url]').attr("content");

        $.ajax({
            url: base_url + "/api/change-stop-out-level",
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': $('input[name="_token"]').val()
            },
            data: {
                action: action,
                legal_forms_approved: isApproved ? 1 : 0
            },
            success: function (response) {
                if (response.status === true) {
                    location.reload();
                }
            },
            error: function (xhr) {
                let errors = xhr.responseJSON.errors;

                // Clear previous errors
                $('.is-invalid').removeClass('is-invalid');
                $('.text-danger').removeClass('text-danger');
                $('.has-error').remove();

                // Loop and display errors
                $.each(errors, function (key, messages) {
                    let input = $('[name="' + key + '"]');
                    input.addClass('is-invalid');
                    input.closest('.form-check').find('label').addClass('text-danger');
                    input.closest('.form-check').append('<div class="has-error small">' + messages[0] + '</div>');
                });
            }
        });
    }

    $('#approve-btn').on('click', function () {
        submitStopOutForm('approve');
    });

    $('#reject-btn').on('click', function () {
        submitStopOutForm('reject');
    });


    function submitGlobalRamadanCampaign(action) {
        const isApproved = $('#legal_forms_approved').is(':checked');
        const isApproved2 = $('#legal_forms_approved_2').is(':checked');
        var base_url = $('meta[name=base-url]').attr("content");

        if (action === 'approve') {
            let $form = $('#global-ramadan-campaign');

            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('.text-danger').removeClass('text-danger');
            $form.find('.has-error').remove();

            let hasErrors = false;

            if (!isApproved) {
                let $input = $form.find('[name="legal_forms_approved"]');
                $input.addClass('is-invalid');
                $input.closest('.custom-control').find('label').addClass('text-danger');
                $input.closest('.custom-control').append('<div class="has-error small">' + $('meta[name=validation-accepted]').attr('content') + '</div>');
                hasErrors = true;
            }

            if (!isApproved2) {
                let $input2 = $form.find('[name="legal_forms_approved_2"]');
                $input2.addClass('is-invalid');
                $input2.closest('.custom-control').find('label').addClass('text-danger');
                $input2.closest('.custom-control').append('<div class="has-error small">' + $('meta[name=validation-accepted]').attr('content') + '</div>');
                hasErrors = true;
            }

            if (hasErrors) {
                return;
            }
        }

        $.ajax({
            url: base_url + "/api/subscribe-global-ramadan-campaign",
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': $('input[name="_token"]').val(),
                'Accept': 'application/json'
            },
            data: {
                action: action,
                legal_forms_approved: isApproved ? 1 : 0,
                legal_forms_approved_2: isApproved2 ? 1 : 0
            },
            success: function (response) {
                if (response.status === true) {
                    location.reload();
                }
            },
            error: function (xhr) {
                if (!xhr.responseJSON || !xhr.responseJSON.errors) {
                    return;
                }

                let errors = xhr.responseJSON.errors;
                let $form = $('#global-ramadan-campaign');

                // Clear previous errors
                $form.find('.is-invalid').removeClass('is-invalid');
                $form.find('.text-danger').removeClass('text-danger');
                $form.find('.has-error').remove();

                // Loop and display errors
                $.each(errors, function (key, messages) {
                    let $input = $form.find('[name="' + key + '"]');
                    $input.addClass('is-invalid');
                    $input.closest('.custom-control').find('label').addClass('text-danger');
                    $input.closest('.custom-control').append('<div class="has-error small">' + messages[0] + '</div>');
                });
            }
        });
    }

    $('#global-ramadan-approve-btn').on('click', function () {
        submitGlobalRamadanCampaign('approve');
    });

    $('#global-ramadan-reject-btn').on('click', function () {
        submitGlobalRamadanCampaign('reject');
    });
    $("img").on("contextmenu", function (e) {
        return false;
    });

    $("[name=search-nav]").on("input", function () {
        if (this.value.length > 0) {
            $(".search-menu li").hide().filter(function () {
                return $(this).text().toLowerCase().indexOf($("[name=search-nav]").val().toLowerCase()) !== -1;
            }).show().addClass("open");
        } else {
            $("li").show().removeClass("open");
        }
    });

    $(".selectpicker").selectpicker({
        size: 6,
        styleBase: "form-control",
        style: "btn-select",
    });

    $(".ajax-selectpicker").selectpicker({
        size: 6,
        styleBase: "form-control",
        style: "btn-select",
    });

    $('.selectpicker').on('changed.bs.select', function (e, clickedIndex, newValue, oldValue) {
        let self = this,
            clearClass = `clear`,
            $bselect = $(self).parents(`.bootstrap-select`),
            $dropdown = $bselect.find(`[data-toggle="dropdown"]`);

        if ($(self).data("allow-clear") !== true) {
            return false;
        }

        if ($dropdown.find(`.${clearClass}`).length == 0) {
            $dropdown
                .append($("<div>&times;</div>")
                    .attr({
                        'class': clearClass,
                    })
                    .on('click', function (e) {
                        e.stopPropagation();
                        $(self).val('default').selectpicker('refresh');
                        $(this).remove();
                    }))
        }
    });

    if (typeof $.fn.DataTable !== 'undefined') {
        $('.datatable-filter').DataTable();

        $('.datatable-filter-details').DataTable({
            responsive: {
                details: {
                    type: 'column'
                }
            },
            columnDefs: [{
                className: 'details-control',
                orderable: false,
                targets: 0,
            }],
        });
    }

    $.extend($.summernote.plugins, {
        // Reverse Direction Plugin
        'reverseDirection': function (context) {
            const ui = $.summernote.ui;
            const editable = context.layoutInfo.editable;

            // Function to reverse direction
            function reverseDirection() {
                editable.find('>*').each(function () {
                    const currentDirection = $(this).css('direction');
                    const newDirection = currentDirection === 'rtl' ? 'ltr' : 'rtl';
                    const newTextAlign = currentDirection === 'rtl' ? 'left' : 'right';

                    $(this).css('direction', newDirection);
                    $(this).css('text-align', newTextAlign);
                });

                // Update the textarea with the current content
                const updatedContent = editable.html();
                context.invoke('code', updatedContent);
                editable.focus();
            }

            // Create Reverse Direction button
            context.memo('button.reverseDirection', function () {
                const button = ui.button({
                    contents: '<i class="note-icon-rollback"></i>',
                    tooltip: 'Reverse Direction',
                    click: function () {
                        reverseDirection();
                    }
                });
                return button.render();
            });

            // Add the button to the toolbar
            if (context.options.toolbar) {
                context.options.toolbar.push(['customButtons', ['reverseDirection']]);
            }
        }
    });

    $('.wysiwyg').summernote({
        height: 250,
        toolbar: [
            ['font', ['clear', 'bold', 'italic', 'underline']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['style', ['style']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture']],
            ['view', ['fullscreen']],
        ],
        popover: {
            image: [
                ['custom', ['imageAttributes']],
                ['imagesize', ['imageSize100', 'imageSize50', 'imageSize25']],
                ['float', ['floatLeft', 'floatRight', 'floatNone']],
                ['remove', ['removeMedia']]
            ],
        },
        imageAttributes: {
            icon: '<i class="la la-pencil"/>',
            removeEmpty: false,
            disableUpload: true
        }
    });

    $('.wysiwyg-no-pic').summernote({
        height: 250,
        toolbar: [
            ['font', ['clear', 'bold', 'italic', 'underline']],
            ['style', ['style']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'hr']],
            ['color', ['color']],
        ],
    });

    if ($('.wysiwyg').prop("disabled")) {
        $('.wysiwyg').summernote("disable");
    }

    $('.wysiwyg-no-tool').summernote({
        height: 250,
        toolbar: [
            ['font', ['bold', 'italic', 'underline']],
            ['para', ['ul', 'ol']],
        ],
        disableResizeEditor: true,
        callbacks: {
            onPaste: function (e) {
                //remove styles & prevent validation error
                var bufferText = ((e.originalEvent || e).clipboardData || window.clipboardData).getData('text/html');
                e.preventDefault();
                var div = $('<div/>');
                div.append(bufferText);
                div.find('*').removeAttr('style');
                setTimeout(function () {
                    document.execCommand('insertHtml', false, div.html());
                }, 50);
            }
        }
    });

    $('.note-statusbar').hide();

    if ($('.wysiwyg-no-tool').prop("disabled")) {
        $('.wysiwyg-no-tool').summernote("disable");
    }

    $('[data-toggle="popover"]').popover()

    $("[data-title='tooltip']").tooltip({ boundary: 'window' });

    $(".bootstrap-tagsinput").keypress(function (e) {
        if (e.which == 13) {
            return false;
        }
    });

    $('.slugable').keyup(function () {
        $('input[name=slug], input[name=key]').val(convertToSlug($(this).val()));
    });

    $('.num').click(function () {
        var num = $(this);
        var text = $.trim(num.find('.txt').clone().children().remove().end().text());
        var phone_number = $('#phone_number');
        $(phone_number).val(phone_number.val() + text);
    });

    $("form[name=create-app] #payment_gateway_id").trigger('change');

    $(".show_field").trigger('change');

    $("#asic_question_id").trigger('change');

    $(".asic_answer").trigger('change');

    $("#asic-answer-form #select_question_id").trigger('change');

    $("#app_payment_id").trigger('change');

    $("#transaction_type").trigger('change');

    $("#cellxpert_currency").trigger('change');


    $("#bank_name_list").trigger('change');

    $("#app-status-tag-id").trigger('change');

    $("#is_closed").trigger('change');

    $(".ajax-get-provinces").trigger('change');

    $(".market-instrument #product_category_id").trigger('change');

    $("#swap_category_id").trigger('change');

    $(".temp-funds #payment_gateway_id").trigger('change');

    $(".elig-questions").trigger('change');

    $("#account_type").trigger('change');

    $("#user-request-call #requested_date").trigger('change');

    $('[name=referral_id].ajax-control').trigger('change');

    $('[name=referral_value].ajax-control').trigger('change');

    $("#migrate-app-available-groups [name=options]").trigger('change');

    $("#edit-report-instrument select[name=comment]").trigger('change');

    $("#create-report-instrument select[name=comment]").trigger('change');

    $("#market_report_type_id").trigger('change');

    $("#mt-groups-form [name=account_type]").trigger('change');

    $("#mt-groups-form [name=mt_group_spec_id]").trigger('change');

    $('select[name=payment_gateway_id]').trigger('change');

    $('#webinar-new-user input[type=radio][name=user_type]').trigger('change');

    $('input[name="logins[]"]').trigger('change');

    $('#all_countries').trigger('change');

    $('#all_countries_withdraw').trigger('change');

    $('.site-banking-details [name=type]').trigger('change');

    $('#all_groups').trigger('change');

    $('input[name=portal_type]').trigger('change');

    $('#email_tag').trigger('change');

    $("select[name=app_type_id], select[name=affiliate_website_id]").trigger('change');

    $("#roles-form #setting_has_authorized_regions").trigger('change');

    $("#roles-form #setting_has_assigned_view_ams").trigger('change');

    $("#roles-form #setting_has_managed_roles").trigger('change');

    $("a.charts.active").trigger('click');

    $("#report_type").trigger('change');

    $("#email_tag_type").trigger('change');

    $("#product-category input[name=featured]").trigger('change');

    $("#promotions input[name='filters[after_deposit]']").trigger('change');

    $("#promotions input[name='filters[retail_only]']").trigger('change');

    $("#promotions .agent_app_ids select").trigger('change');

    $("#mt-groups-form [name=mt_account_id]").trigger('change');

    $("#mt-groups-form [name=first_free_trader]:checked").trigger("change");

    $("#create-mt-account [name=trading_platform]").trigger('change');

    $("#open-real-account select[name=wallet_currency], #open-real-account select[name=trading_platform], #open-demo-account select[name=trading_platform]").trigger('change');

    $("[id='open-real-account'] select[name='group']").trigger('change');

    $("[id='open-demo-account'] select[name='group'], [id='open-real-account'] select[name='group']").trigger('change');

    $(".has-live-exg-rate input[name='amount'], .has-live-exg-rate input[name='exchange-rate'], .has-live-exg-rate [name='currency']").trigger('change');

    $(".has-live-ex-rate input[name='amount'], .has-live-ex-rate [name='currency']").trigger('change');

    $("#bank-deposit [name=account_number], #deposit-help2pay [name=account_number]").trigger('change');

    $("#manage-internal-transfer select[name=transfer_from]").trigger('change');

    $("#transfer-fund select[name=transfer_from]").trigger('change');

    $("#transfer-fund select[name=transfer_to]").trigger('change');

    $("#manage-transaction input[name=status]").trigger('change');

    $("#create-conversation select[name=role_id]").trigger('change');

    $("#manage-order input[name=status]").trigger('change');

    $("#manage-order [name=trading_platform]").trigger('change');

    $("[name='referral_id'].ajax-control").trigger('change');

    $("#dependency-question select[name='asic_question_id']").trigger('change');

    $("#dependency-question select[name='dependent_question_id']").trigger('change');

    $("#dependency-question select[name='dependent_question_id_second']").trigger('change');

    $("[data-checkbox-all-target]").trigger('change');

    $("#mam-detach [name=login]").trigger('change');

    $("#manager-mam-attach [name=login]").trigger('change');

    $("#has_deposited").trigger('change');

    $("#switched_to_agent").trigger('change');

    $("#has_traded").trigger('change');

    $("#has_withdrawal").trigger('change');

    $("#in_active_application").trigger('change');

    $(".selectpicker.referral_id").trigger('change');

    $("#create-transactions [name=user_id]").trigger('change');

    $("#type_select").trigger('change');

    $("[name=notify_margin_call]").trigger('change');

    $("[name=margin_level_type]").trigger('change');

    $("[name=execution_type]").trigger('change');

    $('#edit-account-form input[name="should_create_version"]').trigger('change');

    $('#withdraw_option, #country_select, #cellulant_country_id').trigger('change');

    $("#manage-order input[name=role_id]").trigger('change');

    $("#manage-transaction input[name=role_id]").trigger('change');

    $("#create-conversation input[name=role_id]").trigger('change');

    $('#asic-answer-form [name="is_selected"]').trigger('change');

    $("#asic-answer-form [name='select_question_id']").trigger('change');

    $('#offer-form .custom-section').addClass('d-none');

    $("#transaction_user_id").trigger('change');

    $('#manage-order input[type=radio][name=mt_group_type]:checked').trigger('change');

    $("form[id='zain-cash-iraq-deposit'] input[name='amount']").trigger('change');

    $("form[id='zain-cash-iraq-withdraw'] input[name='amount']").trigger('change');

    $('#request-ingot-card select[name="nationality"]').trigger('change');

    $("form[id='local-exchanger-transfer-deposit'] input[name='amount'], form[id='local-exchanger-transfer-deposit'] select[name='from_currency']").trigger('change');

    $("form[id='local-bangladesh-transfer-deposit'] input[name='amount'], form[id='local-bangladesh-transfer-deposit'] select[name='from_currency']").trigger('change');

    $("form[id='local-egypt-transfer-deposit'] input[name='amount'], form[id='local-egypt-transfer-deposit'] select[name='from_currency']").trigger('change');

    $('#expo_form [name=start_date], #expo_form [name=end_date]').trigger('change');

    $("#expo-onboarding [name=id_type]").trigger('change');

    $("#wmd-kuwait-withdraw [name=type]").trigger('change');

    setTimeout(function () {
        $('.video-icon').addClass('icon-active');
    }, 5000);

    $("form[name=questions] input[type=radio][name=type]").ready(function () {
        type = $('form[name=questions] input[type=radio][name=type][checked]').val();
        switch (type) {
            case "text":
                $(".answers_section").hide();
                break;
            case "number":
                $(".answers_section").hide();
                break;
            case "file":
                $(".answers_section").hide();
                $(".file_question").show();
                break;

            default:
                $(".answers_section").fadeIn();
                break;
        }
    });

    $('body').on('click', ".list_add_button", function () {
        field_counter = $('.outlook_analysis').length;
        var list_fieldHTML = '<div class="outlook_analysis">' + '<div class="form-group row">' + '<div class="offset-md-3 col-md-4 col-5">' + '<input type="text" name="outlook_analysis[' + field_counter + '][title]" class="form-control" placeholder="' + $(this).data('name-translate') + '"/>' + '</div>' + '<div class="col-md-4 col-5">' + '<input type="text" name="outlook_analysis[' + field_counter + '][value]" class="form-control" placeholder="' + $(this).data('value-translate') + '"/>' + '</div>' + '<div class="col-md-1 col-2">' + '<a href="javascript:void(0);" class="btn btn-danger btn-block list_remove_button">-</a>' + '</div>' + '</div>' + '</div>';
        $('.list_wrapper').append(list_fieldHTML);
    });

    $('.list_wrapper').on('click', '.list_remove_button', function () {
        $(this).closest('div.outlook_analysis').remove();
    });

    $('.ajax-api-selectpicker').selectpicker().ajaxSelectPicker({
        ajax: {
            url: function () {
                return $(this).data('abs-ajax-url');
            },
            type: 'GET',
            dataType: 'json',
            data: {
                q: '{{{q}}}'
            }
        },
        preprocessData: function (data) {
            var items = [];
            if (Array.isArray(data)) {
                for (var i = 0; i < data.length; i++) {
                    var curr = data[i];
                    items.push({
                        'value': curr.id,
                        'text': curr.value,
                    });
                }
            }
            return items;
        },
        cache: true,
        clearOnEmpty: true,
        preserveSelected: true
    });

    $("[name*=user_id].ajax-selectpicker").selectpicker().ajaxSelectPicker({
        values: "a, b, c",
        preserveSelected: false,

        ajax: {
            url: $('meta[name=base-url]').attr("content") + '/api/get-users',
            type: "GET",
            dataType: "json",
            data: {
                name: "{{{q}}}",
                _token: $('meta[name="csrf-token"]').attr('content')
            }
        },
        log: 3,
        preprocessData: function (data) {
            var i, l = data.length,
                array = [];
            if (l) {
                for (i = 0; i < l; i++) {
                    array.push($.extend(true, data[i], {
                        text: data[i].email + ": " + data[i].name,
                        value: data[i].id,
                    }));
                }
            }
        }
    });

    // ajax for get leverages from RequestManagementController
    function getLeverages(id) {
        var base_url = $('meta[name=base-url]').attr("content");
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                id: id
            },
            url: base_url + '/api/get-leverage',
            success: function (data) {
                $("#leverage-select").empty();
                data.leverages.forEach((item) => {
                    $("#leverage-select").append(`<option ${item == data.current_leverage && 'disabled selected'} ${item > data.allowed_leverages && 'disabled'} value='${item}'>1:${item}</option>`);
                })
                $('#leverage-select').selectpicker('refresh');
            }
        });
    }

    $('[name=login].ajax-selectpicker').on('change', function () {
        if (this.selectedIndex) {
            getLeverages(this.value);
        }
    });

    let ctx = document.getElementById('kpiDashboard')
    if (ctx) {
        ctx = ctx.getContext('2d');

        const datasets = [];

        const chartColors = generateRandomColors(Object.keys(chartData).length);

        for (const [index, [name, data]] of Object.entries(Object.entries(chartData))) {
            const color = chartColors[index % chartColors.length];
            const dataset = {
                label: name,
                data: getLast6MonthsData(data),
                borderColor: color,
                backgroundColor: color.replace('rgb', 'rgba').replace(')', ', 0.6)'),
            };
            datasets.push(dataset);
        }

        const data = {
            labels: last6Months,
            datasets: datasets
        };

        const config = {
            type: 'bar',
            data: data,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Oldest Transactions Chart'
                    }
                }
            },
        };

        const myChart = new Chart(ctx, config);

        function getLast6MonthsData(data) {
            const last6MonthsData = [];
            const today = new Date();

            for (let i = 5; i >= 0; i--) {
                const previousMonth = new Date(today);
                previousMonth.setMonth(today.getMonth() - i);
                const previousMonthIndex = previousMonth.getMonth() + 1;

                const monthData = data.find(item => item.month === previousMonthIndex);

                last6MonthsData.push(monthData ? monthData.count : 0);
            }
            return last6MonthsData;
        }

        function generateRandomColors(numColors) {
            let colors = [];
            while (colors.length < numColors) {
                let red = Math.floor(Math.random() * 256);
                let green = Math.floor(Math.random() * 256);
                let blue = Math.floor(Math.random() * 256);
                let color = `rgb(${red}, ${green}, ${blue})`;

                if (!colors.includes(color)) {
                    colors.push(color);
                }
            }

            return colors;
        }
    }

    if ($("#allow_withdraw_yes").is(':checked')) {
        $('#withdraw_require_otp_div').show();
    } else {
        $('#withdraw_require_otp_div').hide();
    }

    $("#allow_withdraw_no").on('change', function () {
        if ($(this).is(':checked')) {
            $('#withdraw_require_otp_div').hide();
        }
    });

    $("#allow_withdraw_yes").on('change', function () {
        if ($(this).is(':checked')) {
            $('#withdraw_require_otp_div').show();
        }
    });
});

$('#reg-step-two-form [name=wallet_currency]').on('change', function () {
    var currency = $(this).find(':selected').data('value');
    if (currency == 'EGP') {
        $('#reg-step-two-form .egp_wallet_curr_note').css({ display: "flex" });
    } else {
        $('#reg-step-two-form .egp_wallet_curr_note').css({ display: "none" });
    }
});

$('.ajax-get-provinces').on('change', function () {
    if (this.value) {
        let provinces = $("[name=province]");
        provinces.children().remove();
        provinces.selectpicker('refresh');

        let base_url = $('meta[name=base-url]').attr("content");
        old_province_value = $("[name='old_province_value']").val();

        $.ajax({
            type: "get",
            data: {
                country: this.value,
            },
            dataType: 'json',
            url: base_url + '/api/get-provinces-by-country-code',
            success: function (data) {
                $.each(data.provinces, function (key, obj) {
                    selected = '';
                    if (obj.p_id == old_province_value) {
                        selected = 'selected';
                    }
                    provinces.append('<option ' + selected + ' value=' + obj.p_id + '>' + obj.name + '</option>');
                });

                $("#g2p_phone_code").val(data.post_code);
                provinces.selectpicker('refresh');
            }
        });
    }
});

$('#manage-order input[type=radio][name=mt_group_type], #manage-order [name=trading_platform], #manage-order [name=currency]').on('change', function () {
    let base_url = $('meta[name=base-url]').attr("content");
    let platform = $("[name='trading_platform']").val();
    let currency = $("[name='currency']").val();
    let order_id = $("[name='order_id']").val();
    let mt_group_type = $("[name=mt_group_type]");

    if (mt_group_type.is(':checked') && mt_group_type.val() == 'shared_group') {
        $('#new_group').addClass('hidden');
        $('#shared_group').removeClass('hidden');

        // remove all options from the list
        $('#mt_group').children().remove();
        $('.selectpicker').selectpicker('refresh');

        $.ajax({
            type: "get",
            data: {
                trading_platform_id: platform,
                currency_id: currency,
                order_id: order_id
            },
            dataType: 'json',
            url: base_url + '/api/get-mt-groups-list',
            success: function (data) {
                $.each(data.mt_groups, function (key, value) {
                    let selected = null;
                    if (jQuery.inArray(key, data.selected_mt_groups) !== -1) {
                        selected = 'selected';
                    }
                    $("#mt_group").append('<option ' + selected + ' value=' + key + '>' + value + '</option>');
                });
                $('#mt_group').selectpicker('refresh');
            }
        });
    }

    if (this.value == 'new_group') {
        $('#new_group').removeClass('hidden');
        $('#shared_group').addClass('hidden');
    }
});

let slotIndex = 1;
let availableDates = [];

$(document).on('click', '.expo_dubai_add_new_input', function (e) {
    e.preventDefault();
    let target = $($(this).attr('target'));
    let childHtml = `
        <div class='form-group row'>
            <div class='col-md-8 offset-md-3'>
                <div class='row'>
                    <div class='col-md-4'>
                        <select class='form-control slot-date' name='slots[numberOfSlots][date]' id='date_select_${slotIndex}'>
                            <option value=''>Select date</option>
                        </select>
                    </div>
                    <div class='col-md-4'>
                        <input type='time' name='slots[numberOfSlots][start_time]' class='form-control'>
                    </div>
                    <div class='col-md-4'>
                        <input type='time' name='slots[numberOfSlots][end_time]' class='form-control'>
                    </div>
                </div>
            </div>
            <a class='expo_dubai_remove_row'>
                <i class='la la-3x la-trash text-danger d-inline-flex align-items-center'></i>
            </a>
        </div>`.replace(/numberOfSlots/g, slotIndex++);

    let $child = $(childHtml);
    target.append($child);

    $child.find('select.slot-date').selectpicker();

    if (availableDates.length > 0) {
        let $select = $child.find('select.slot-date');
        $select.empty().append('<option value="">Select date</option>');
        availableDates.forEach(d => {
            $select.append(`<option value="${d}">${d}</option>`);
        });
        $select.selectpicker('refresh');
    }
});

$(document).on('click', '.expo_dubai_remove_row', function () {
    $(this).closest('.form-group').remove();
});

$('#expo_form [name=start_date], #expo_form [name=end_date]').on('change', function () {
    let start = $('#expo_form [name=start_date]').val();
    let end = $('#expo_form [name=end_date]').val();
    let dateNow = $('#expo_form [name=date_now]').val().split(' ')[0];

    if (start && end && start <= end) {
        availableDates = [];

        let current = start;

        while (current <= end) {
            if (current >= dateNow) {
                availableDates.push(current);
            }

            let [y, m, d] = current.split('-').map(Number);
            let next = new Date(y, m - 1, d + 1);
            let yyyy = next.getFullYear();
            let mm = String(next.getMonth() + 1).padStart(2, '0');
            let dd = String(next.getDate()).padStart(2, '0');
            current = `${yyyy}-${mm}-${dd}`;
        }

        $('select.slot-date').each(function () {
            let $select = $(this);
            let oldVal = $select.val();
            $select.empty().append('<option value="">Select Date</option>');
            availableDates.forEach(d => {
                $select.append(`<option value="${d}" ${oldVal === d ? 'selected' : ''}>${d}</option>`);
            });
            $select.selectpicker('refresh');
        });
    }
});

$(function () {
    let wrapper = $('#inputs');

    let maxIndex = 0;
    wrapper.find('.answer-row').each(function () {
        let idx = $(this).data('index');
        if ($.isNumeric(idx) && parseInt(idx) > maxIndex) {
            maxIndex = parseInt(idx);
        }
    });

    let newIndex = 0;
    let isTextLabel = "Required Extra Input";

    $(document).on('click', '.source_of_fund_add_new_input', function (e) {
        e.preventDefault();

        let index = 'new_' + newIndex++;

        let row = `
            <div class="form-group row answer-row" data-index="${index}">
                <div class="col-12 col-md-9 offset-md-3">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-3 mb-2 mb-md-0">
                            <input type="text" name="answers[${index}]" class="form-control">
                        </div>
                        <div class="col-12 col-md-3 mb-2 mb-md-0">
                            <input type="text" name="placeholders[${index}]" value="Please specify" class="form-control">
                        </div>
                        <div class="col-12 col-md-2 mb-2 mb-md-0">
                            <input type="text" name="scores[${index}]" value="0" class="form-control">
                        </div>
                        <div class="col-12 col-md-3 d-flex align-items-center">
                            <div class="custom-control custom-checkbox custom-control-inline">
                                <input type="hidden" name="is_text[${index}]" value="0">
                                <input type="checkbox" class="custom-control-input" id="is_text_${index}" name="is_text[${index}]" value="1">
                                <label class="custom-control-label" for="is_text_${index}">${isTextLabel}</label>
                            </div>
                            <a class="source_of_fund_add_remove_row ml-2 text-danger small">
                                <i class="la la-3x la-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        `;

        wrapper.append(row);
    });

    // Remove row
    $(document).on('click', '.source_of_fund_add_remove_row', function () {
        $(this).closest('.answer-row').remove();
    });
});

$('#manage-order [name=trading_platform]').on('change', function () {
    let base_url = $('meta[name=base-url]').attr("content");
    let platform = $("[name='trading_platform']").val();
    let agent_number = $("[name='agent_number']").val();
    let $available_mt_groups = $("#agnet_mt_group");

    $.ajax({
        type: "get",
        data: {
            trading_platform_id: platform,
            agent_number: agent_number
        },
        dataType: 'json',
        url: base_url + '/api/get-mt-groups-list-by-agent',
        success: function (data) {
            $available_mt_groups.empty();
            if (!$.isEmptyObject(data)) {
                $available_mt_groups.append('<option value="" selected>' + 'Agent Groups' + '</option>');
                $.each(data.available_mt_groups, function (id, value) {
                    $available_mt_groups.append('<option value="' + id + '">' + value + '</option>');
                });
            }
            $available_mt_groups.selectpicker('refresh');
        }
    });
});

if ($("#retention-kpi").length != 0) {
    var base_url = $('meta[name=base-url]').attr("content");
    var period = $("input[name=period]").val();
    var quarter = $("#retention_kpi_quarter").val();

    $.ajax({
        type: "get",
        data: {
            period: period,
            quarter: quarter
        },
        dataType: 'json',
        url: base_url + '/api/get-retention-kpi',

        beforeSend: function () {
            $('#retention-kpi').block({
                message: 'Please wait..',
                overlayCSS: {
                    backgroundColor: 'transparent',
                    cursor: 'wait',
                    top: 0
                },
                css: {
                    border: 0,
                    padding: 0,
                    margin: 0,
                    backgroundColor: 'none',
                    position: 'relative',
                    top: 0

                }
            });
        },
        success: function (data) {
            if (data) {
                $('#retention-kpi').html(data.view)
            }
        }
    });
}

if ($("#acquisition-daily-kpi").length != 0) {
    var base_url = $('meta[name=base-url]').attr("content");
    var day = $("input[name=day]").val();
    $.ajax({
        type: "get",
        data: {
            day: day
        },
        dataType: 'json',
        url: base_url + '/api/get-acquisition-daily-kpi',

        beforeSend: function () {
            $('#acquisition-daily-kpi').block({
                message: 'Please wait..',
                overlayCSS: {
                    backgroundColor: 'transparent',
                    cursor: 'wait',
                    top: 0
                },
                css: {
                    border: 0,
                    padding: 0,
                    margin: 0,
                    backgroundColor: 'none',
                    position: 'relative',
                    top: 0

                }
            });
        },
        success: function (data) {
            if (data) {
                $('#acquisition-daily-kpi').html(data.view)
            }
        }
    });
}

if ($("#acquisition-monthly-kpi").length != 0) {
    var base_url = $('meta[name=base-url]').attr("content");
    var acquisition_monthly = $("input[name=acquisition-month]").val();
    $.ajax({
        type: "get",
        data: {
            acquisition_monthly: acquisition_monthly
        },
        dataType: 'json',
        url: base_url + '/api/get-acquisition-monthly-kpi',

        beforeSend: function () {
            $('#acquisition-monthly-kpi').block({
                message: 'Please wait..',
                overlayCSS: {
                    backgroundColor: 'transparent',
                    cursor: 'wait',
                    top: 0
                },
                css: {
                    border: 0,
                    padding: 0,
                    margin: 0,
                    backgroundColor: 'none',
                    position: 'relative',
                    top: 0

                }
            });
        },
        success: function (data) {
            if (data) {
                $('#acquisition-monthly-kpi').html(data.view)
            }
        }
    });
}

if ($("#daily-risk-kpi").length != 0) {
    getDailyRisk();
    getWeeklyRisk();
    getMonthlyRisk();
}

if ($("#daily-product-kpi").length != 0) {
    getDailyProduct();
    getWeeklyProduct();
    getMonthlyProduct();
}

$("body").on('change', '[data-checkbox-all-target]', function () {
    let target_chx = $(this).data('checkbox-all-target'),
        check_status = $(this).is(':checked');

    $("input[name=" + target_chx + "]").prop('disabled', check_status);
    $("input[name=" + target_chx + "]").prop('checked', false);

    if (check_status) {
        $("div." + target_chx).hide();
        $('div.' + target_chx + ' input[type=checkbox]').each(function () {
            $(this).prop('checked', false);
        });
    } else {
        $("div." + target_chx).show();
    }
});

// change theme mode
$('body').on('click', ".theme-mode", function () {
    var base_url = $('meta[name=base-url]').attr("content");
    $.ajax({
        type: "GET",
        dataType: 'json',
        data: {},
        url: base_url + '/api/theme-mode',
        success: function () {
            $(".theme-mode > i").toggleClass("la-sun la-moon");
            $("#main-menu").toggleClass("menu-light menu-dark");
            $("#header-navbar").toggleClass("navbar-semi-light navbar-semi-dark");
            $(".vertical-layout").toggleClass("light-layout dark-layout");

            // Check if dark mode is activated
            if ($(".vertical-layout").hasClass("dark-layout")) {
                updateAutochartistUrl(true);
            } else {
                updateAutochartistUrl(false);
            }
        }
    });
});

$('body').on('change', "#product-category input[name=featured]", function () {
    if ($(this).val() == '1' && $(this).is(':checked')) {
        $(".featured_section").show();
    } else if ($(this).val() == '0' && $(this).is(':checked')) {
        $(".featured_section").hide();
    }
});

$('body').on('change', "#promotions input[name='filters[after_deposit]']", function () {
    if ($(this).val() == '1' && $(this).is(':checked')) {
        $("#promotions #amount-field").css({ display: "flex" });
    } else {
        $("#promotions #amount-field").css({ display: "none" });
        $("#promotions #amount-field input").val('');
    }
});

$('body').on('change', "#promotions input[name='filters[retail_only]']", function () {
    if ($(this).val() == '1' && $(this).is(':checked')) {
        $("#promotions .agent_app_ids").css({ display: "none" });
        $("#promotions .agent_app_ids select").val('');
        $("#promotions .agent_app_ids select").selectpicker('refresh');
    } else {
        $("#promotions .agent_app_ids").css({ display: "flex" });
    }
});

// if agent_app_ids is selected then retail_only should be unchecked and hide it, its class name is retail_only
$('body').on('change', "#promotions .agent_app_ids select", function () {
    if ($(this).val() != '') {
        $("#promotions input[name='filters[retail_only]']").prop('checked', false);
        $("#promotions .retail_only").hide();
    } else {
        $("#promotions .retail_only").show();
    }
});

$("body").on('change', 'input[type=file].ajax', function () {
    $(this).parents("form").submit();
});

$(".btn-loading").on('click', function (e) {
    // Check if button is inside a form before validating
    const form = e.delegateTarget?.form || $(this).closest('form')[0];
    if (!form) {
        $(this).addClass("disabled");
        return;
    }

    let isFormValid = form.checkValidity();

    if (isFormValid) {
        $(this).addClass("disabled");
    } else {
        resetLoadingButton();
    }
});

$('.copy-clipboard').on("click", function () {
    value = $(this).data('clipboard-text');
    var $temp_input = $("<input>");
    $("body").append($temp_input);
    $temp_input.val(value).select();
    document.execCommand("copy");
    $temp_input.remove();
});

$('.copy-element-clipboard').on("click", function () {
    var selectId = $(this).data('element-id');
    var selectedText = $('#' + selectId + ' option:selected').text();
    var tempInput = $('<input>');
    $('body').append(tempInput);
    tempInput.val(selectedText).select();
    document.execCommand('copy');
    tempInput.remove();
});

$('body').on('change', "#u-wallet-deposit select[name=type]", function () {
    if ($(this).val() == "mobile") {
        $("#u-wallet-deposit .phone_number").show();
        $("#u-wallet-deposit .alias_name").hide();
    } else if ($(this).val() == "alias") {
        $("#u-wallet-deposit .phone_number").hide();
        $("#u-wallet-deposit .alias_name").show();
    }
});

// smooth scroll navbar
$("a[href^='#'].scroll-to").on("click", function (e) {
    e.preventDefault();
    var hash = this.hash;
    $("html, body").animate({
        scrollTop: $(this.hash).offset().top - 130
    }, 2000, function () {
        window.location.hash = hash;
    });
});

$('.custom-file-input').not('.animated').on('change', function () {
    var fileName = $(this).val().split('\\').pop();
    var label = $(this).siblings('.custom-file-label');
    if (label.data('default-title') === undefined) {
        label.data('default-title', label.html());
    }

    if (fileName === '') {
        label.removeClass("selected").html(label.data('default-title'));
    } else {
        label.addClass("selected").html(fileName);
    }
});

$(".upload-document").click(function () {
    var att_name = $(this).data('file');
    if (att_name != '') {
        $('input[name="' + att_name + '"]').trigger('click');
    }
});

$('.custom-uploader').on('change', function () {
    var fileName = $(this).val().split('\\').pop();
    var label = $(this).siblings('.upload-document-label');
    label.html(fileName);
});

$(".user-image").click(function () {
    $('.profile_pic').trigger('click');
});

$(".trigger-user-image").click(function () {
    $('[name=user_profile_pic]').trigger('click');
});

$(".profile_pic").change(function () {
    $(this).parents("form").submit();
});

// ng payment
$('input[name="option_payment"]').bind('click', function () {
    $('.ng_payment_options li').removeClass('active');
    $(this).parent().parent('li').addClass('active');
});

$('input[name="ng_payment_options"]').bind('click', function () {
    $('.list-content li').removeClass('active');
    $(this).parent().parent('li').addClass('active');
});

// help2pay payment
$("body").on('change', '#currency', function () {
    var thatValue = $('#currency').val();
    var selectedGroup = $('#help2pay_bank :selected').parent();
    if (selectedGroup.attr('label') != thatValue) {
        $('#help2pay_bank').val('');
    }

    $('#help2pay_bank optgroup').each(function (index) {
        $(this).prop('disabled', $(this).attr('label') != thatValue);
    });

    $('#help2pay_bank').selectpicker('refresh');
});

// to get banking details for the user when user select the bank account
$('#bank-deposit [name=account_number], #deposit-help2pay [name=account_number]').on('change', function () {
    if ($(this).val() != '') {
        var form_id = $(this).closest("form").attr('id');
        var base_url = $('meta[name=base-url]').attr("content");
        var _token = $('meta[name="csrf-token"]').attr('content');
        var language = $('meta[name=content-language]').attr("content");

        var account_number = $(this).val();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                _token: _token,
                'account_number': account_number
            },
            url: base_url + "/" + language + '/portal/get-banking-details',
            success: function (data) {
                if ($.isEmptyObject(data.banking_details)) {
                    $("#" + form_id + " .req-if-bank").slideDown();
                }
            }
        });
    } else {
        $("#" + form_id + " .req-if-bank").slideUp();
    }
});

// AJAX: to get transfer to recipient accounts
$("body").on('change', '#transfer-fund select[name=transfer_from]', function () {
    if ($(this).val() != '') {
        var form_id = $(this).closest("form").attr('id');
        var base_url = $('meta[name=base-url]').attr("content");
        var _token = $('meta[name="csrf-token"]').attr('content');

        $("#" + form_id + " [name='transfer_to']").children('option:not(:first)').remove();
        $("#" + form_id + " .user_name").css({ display: "none" });
        $("#" + form_id + " .confirm_transfer_checkbox").css({ display: "none" });

        $('.selectpicker').selectpicker('refresh');

        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                _token: _token,
                'transfer_from': $(this).val(),
            },
            url: base_url + '/api/get-transfer-mt-recipients',
            success: function (data) {
                if (!$.isEmptyObject(data.recipients)) {
                    $.each(data.recipients, function (key, value) {
                        selected = '';
                        data_content = value.login ?? value;

                        if (key === 'wallet' || value.type === 'wallet') {
                            selected = 'selected';
                        } else if (value.account_name) {
                            data_content += "<b class='float-right text-muted ml-1'>(" + value.account_name + ")</b>";
                        }

                        // Create the option element using jQuery to handle attributes properly
                        option = $('<option></option>').attr('value', key);

                        if (selected) {
                            option.attr('selected', selected);
                        }

                        option.attr('data-content', data_content).html(data_content);

                        // Append the option to the select element
                        $("#" + form_id + " [name='transfer_to']").append(option);
                    });
                }

                $('.selectpicker').selectpicker('refresh');
            }
        });
    }
});

// AJAX: to get transfer to recipient accounts
$("body").on('change', '#transfer-fund select[name=transfer_to]', function () {
    var form_id = $(this).closest("form").attr('id');

    if ($(this).val() != '') {
        var base_url = $('meta[name=base-url]').attr("content");
        var _token = $('meta[name="csrf-token"]').attr('content');

        $("#" + form_id + " [name='user_app_id']").children('option:not(:first)').remove();

        $('.selectpicker').selectpicker('refresh');

        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                _token: _token,
                'transfer_to': $(this).val()
            },
            url: base_url + '/api/get-transfer-user-recipients',
            success: function (data) {
                var external = data.external;

                if (!$.isEmptyObject(data.recipients)) {
                    $.each(data.recipients, function (key, value) {
                        $("#" + form_id + " [name='user_app_id']").append('<option value=' + value['application_id'] + '>' + value['first_name'] + " " + value['last_name'] + '</option>');
                    });

                    $("#" + form_id + " .user_name").css({
                        display: "flex"
                    });

                    $('.selectpicker').selectpicker('refresh');
                }

                if (external) {
                    $("#" + form_id + " .confirm_transfer_checkbox").css({
                        display: "flex"
                    });
                } else {
                    $("#" + form_id + " .user_name").css({
                        display: "none"
                    });

                    $("#" + form_id + " .confirm_transfer_checkbox").css({
                        display: "none"
                    });
                }
            }
        });
    } else {
        $("#" + form_id + " .user_name").css({
            display: "none"
        });

        $("#" + form_id + " .confirm_transfer_checkbox").css({
            display: "none"
        });
    }
});

// AJAX: to get account platform for selected mt_account
$("body").on('change', '#manage-internal-transfer select[name=transfer_from]', function () {
    var form_id = $(this).closest("form").attr('id');
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');

    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: _token,
            'mt_account_id': $(this).val()
        },
        url: base_url + '/api/get-platform-account',
        success: function (data) {
            if (!$.isEmptyObject(data.platform_name)) {
                if (data.platform_name == 'mt5') {
                    $("#" + form_id + " .conduct-balance").slideDown();
                } else {
                    $("#" + form_id + " .conduct-balance").slideUp();
                }
            }

        }
    });
    $('.selectpicker').selectpicker('refresh');
});

// AJAX: to get the selected payment name to display the field input in financial info page
$("body").on('change', 'select[name=payment_gateway_id]', function () {
    var payment_id = $(this).val();
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');

    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: _token,
            'payment_id': payment_id
        },
        url: base_url + '/api/get-payment-with-currency',
        success: function (data) {
            var slug = null;

            if (!$.isEmptyObject(data.slug)) {
                $('#coin').empty().selectpicker('refresh');
                var slug = data.slug.slug;
                $('.slugname').val(slug);
                $('.for_other_payments').show();
                $('.for-cellulant-help2pay').hide();

                const paymentSlug = $('.slugname').val();
                if (['help2pay', 'cellulant', 'thunderx-instant'].includes(paymentSlug)) {
                    $('.for_other_payments').hide();
                    $('.for-cellulant-help2pay').show();
                }

                $('.appended').remove();
                let oldCurrency = $('select[name="currency_id"]').attr('data-old');
                data.slug.payment_currencies.map(c => $('#ajaxLoadCurrency').append('<option class="appended" id="curr_' + c.id + '" value="' + c.id + '" ' + (oldCurrency == c.id ? "selected" : "") + '>' + c.code + '</option>'))
                $('select[name="currency_id"]').trigger('change');
            }

            $('#fawry').hide();
            $(".req-if-bank").hide();
            $('.wallet_type').hide();
            $('#qr_code').hide();
            $('#bank_statement').hide();

            placeholder = getTextContentByClassName('req-if-other');
            $("input[name=account_number]").attr("placeholder", placeholder).blur();

            if (['wire-transfer-jo',
                'wire-transfer',
                'wire-transfer-kmd',
                'help2pay',
                'irr-local-transfer',
                'local-exchanger-transfer',
                'local-bangladesh-transfer',
                'local-egypt-transfer',
                'cellulant',
                'thunderx-instant',
            ].includes(slug)) {
                $(".fa-label").hide();
                $(".req-if-bank").show();
                $(".not_cellulant").show();
                $("#withdraw_option").hide();
                $('.cellulant').hide();
                $('.mobile_number').hide();
                $('#mobile_provider').hide();
                $('#currency_id').show();

                if (['wire-transfer'].includes(slug)) {
                    $('#bank_statement').show();
                }

                if (['cellulant'].includes(slug)) {
                    $(".req-if-bank").hide();
                    $(".not_cellulant").hide();
                    $(".cellulant").show();
                    $("#withdraw_option").show();
                    $('#account_number_input').hide();
                    $('#currency_id').show();
                }

                checkWireTransferRequired();
            } else if (['zain-cash', 'orange-money'].includes(slug)) {
                $('.beneficiary_name').show();
                $('#account_number_input').show();
                $('.mobile_number').show();
                $('#mobile_provider').hide();
                $('#currency_id').hide();
                $(".not_cellulant").hide();
                $(".cellulant").hide();
                $("#withdraw_option").hide();
                $('#bank_name').hide();
                $('.req-if-other').hide();
                $("input[name=account_number]").attr("placeholder", "Mobile Number").blur();
                $('#iban_input').hide();
                $('.alias').hide();
                $('.country_select').hide();
                $(".nace-coin").hide();
                $(".req-if-nace").hide();
            } else if (['zain-cash-iraq'].includes(slug)) {
                $('#account_number_input').show();
                $('#qr_code').fadeIn();
                $(".req-if-nace").hide();
            } else if (['u-wallet'].includes(slug)) {
                $('.wallet_type').show();
                $(".fa-label").hide();
                $(".req-if-other").show();
                $("#country_id").hide();
                $('.not_cellulant').hide();
                $('.cellulant').hide();
                $('.mobile_number').hide();
                $('#mobile_provider').hide();
                $('#currency_id').hide();
            } else if (['cliq'].includes(slug)) {
                $('.wallet_type').show();
                $(".fa-label").hide();
                $(".req-if-other").show();
                $("#country_id").hide();
                $('.not_cellulant').hide();
                $('.cellulant').hide();
                $('.mobile_number').hide();
                $('#mobile_provider').hide();
                $('#currency_id').hide();
            } else if (['fawry'].includes(slug)) {
                $('.wallet_type').hide();
                $(".fa-label").hide();
                $("#country_id").hide();
                $('.not_cellulant').hide();
                $('.cellulant').hide();
                $('#mobile_provider').hide();
                $('#currency_id').hide();
                $(".req-if-other").hide();
                $('.mobile_number').show();
                $('#account_number_input').show();
                $('#fawry').show();
            } else if (['cliq-g2p'].includes(slug)) {
                $('.wallet_type').show();
                $(".fa-label").hide();
                $(".req-if-other").show();
                $("#country_id").hide();
                $('.not_cellulant').hide();
                $('.cellulant').hide();
                $('.mobile_number').hide();
                $('#mobile_provider').hide();
                $('#currency_id').hide();
            } else {
                $("#withdraw_option").hide();
                $('#account_number_input').show();
                $('.not_cellulant').hide();
                $('.cellulant').hide();
                $('.mobile_number').hide();
                $('#mobile_provider').hide();
                $('#currency_id').hide();
                $(".nace-coin").hide();
                $(".req-if-nace").hide();

                if (["credit-card", "zotapay", "bttpay", "payspace", "payspace-gulf"].includes(slug)) {
                    $(".fa-label").hide();
                    $(".req-if-credit").show();
                } else if (slug == "skrill") {
                    $(".fa-label").hide();
                    $(".req-if-skrill").show();
                } else if (slug == "neteller") {
                    $(".fa-label").hide();
                    $(".req-if-neteller").show();
                } else if (slug == "bitcoin") {
                    $(".fa-label").hide();
                    $(".req-if-btc").show();
                    placeholder = getTextContentByClassName('req-if-btc');
                    $("input[name=account_number]").attr("placeholder", placeholder).blur();
                } else if (slug == "ethereum") {
                    $(".fa-label").hide();
                    $(".req-if-eth").show();
                    placeholder = getTextContentByClassName('req-if-eth');
                    $("input[name=account_number]").attr("placeholder", placeholder).blur();
                } else if (["tron-usdt", "tether-usdt", "meta-mask-ethereum"].includes(slug)) {
                    $(".fa-label").hide();
                    $(".req-if-tron-tether").show();
                    placeholder = getTextContentByClassName('req-if-tron-tether');
                    $("input[name=account_number]").attr("placeholder", placeholder).blur();
                } else if (['new-age-crypto', 'deus-x-pay'].includes(slug)) {
                    $(".nace-coin").show();
                    $(".fa-label").hide();
                    $(".req-if-nace").show();
                    $(".req-if-other").hide();

                    // call api to set data for .nace-coin
                    let base_url = $('meta[name=base-url]').attr("content");
                    let _token = $('meta[name="csrf-token"]').attr('content');
                    let coinsSelect = $('#coin');
                    let oldCoin = coinsSelect.attr('data-old') || coinsSelect.val();
                    $.ajax({
                        type: "POST",
                        dataType: 'json',
                        data: {
                            _token: _token,
                            'paymentSlug': slug,
                        },
                        url: base_url + '/api/get-crypto-coins-data',
                        success: function (data) {
                            if (!$.isEmptyObject(data.coins)) {
                                coinsSelect.empty();

                                $.each(data.coins, function (index, coin) {
                                    let content;

                                    if (coin.icon && coin.icon.trim() !== "") {
                                        content = `<img src='${coin.icon}' alt='${coin.name}' style='width: 20px; height: 20px; margin-right: 5px;' /> <b>${coin.name}</b>`;
                                    } else {
                                        content = `<b>${coin.name}</b>`;
                                    }

                                    let option = `
                                    <option value="${coin.value}"
                                        data-content="${content}">
                                        ${coin.name}
                                    </option>`;
                                    coinsSelect.append(option);
                                });

                                // Set the old value and refresh selectpicker
                                coinsSelect.selectpicker('refresh');
                                if (oldCoin) {
                                    coinsSelect.selectpicker('val', oldCoin);
                                }
                            }
                        }
                    });
                } else {
                    $(".fa-label").hide();
                    $(".req-if-other").show();
                    $(".req-if-other").show();
                }
            }

            $('.selectpicker').selectpicker('refresh');
        }
    });
});

$("body").on('change', '#wallet_type', function () {
    var selectedType = $(this).val();
    $(".fa-label").hide();

    if (selectedType === 'mobile') {
        $('#account_number_input').show();
        $('.mobile_number').show();
        $('.alias').hide();
    } else if (selectedType === 'alias') {
        $('#account_number_input').show();
        $('.alias').show();
        $('.mobile_number').hide();
    } else {
        $('.mobile_number').hide();
        $('.alias').hide();
    }
});

$('#ajaxLoadCurrency').on('change', () => {
    let base_url = $('meta[name=base-url]').attr("content");
    let _token = $('meta[name="csrf-token"]').attr('content');
    let selectedValue = $('#ajaxLoadCurrency').val();
    let oldBank = $('#ajaxLoadBanks').attr('data-old');

    let selectedName = $('#curr_' + selectedValue).text().trim();
    if (selectedValue === "") return null;

    slug = $('.slugname').val();

    if (['help2pay', 'cellulant', 'thunderx-instant',].includes(slug)) {
        path = '/api/get-' + slug + '-currencies';
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                _token: _token
            },
            url: base_url + path,
            success: function ({ currencies }) {
                if (!$.isEmptyObject(currencies)) {
                    $('.' + slug + '-appended').remove();

                    if (currencies[selectedName.toString()]) {
                        for (const [code, name] of Object.entries(currencies[selectedName.toString()])) {
                            $('[name=bank_name_select]').append('<option class="' + slug + '-appended" value="' + code + '" ' + ((oldBank == code || oldBank == name) ? "selected" : "") + '>' + name + '</option>');
                        }
                        $('[name=bank_name_select]').selectpicker('refresh');
                    }
                }
            }
        });
    }
});

// to prepare the chart widget
$("body").on('click', 'a.charts', function () {
    var block_element = $(this).closest('.card');
    var url = $(this).attr('data-url');
    var interval = $(this).attr('data-interval');
    var limit = $(this).attr('data-limit');
    var chart_type = $(this).attr('data-chart-type');
    var chart_canvas_id = $(this).attr('data-canvas-id');

    $.ajax({
        type: "GET",
        dataType: 'json',
        data: {
            interval: interval,
            limit: limit,
            chart_type: chart_type
        },
        url: url,
        beforeSend: function () {
            block_element.block({
                message: '<div class="las la-circle-notch la-3x spinner text-secondary"></div>',
                overlayCSS: {
                    backgroundColor: '#FFF',
                    cursor: 'wait',
                },
                css: {
                    border: 0,
                    padding: 0,
                    backgroundColor: 'none'
                }
            });
        },
        success: function (result) {
            result = JSON.parse(result.data);
            prepareJSChart(chart_canvas_id, result);
            block_element.unblock();
        },
        error: function () {
            block_element.unblock();
        }
    });
});

// to display change password model to change the mt account password
$('body').on('click', ".mt-cg-password", function () {
    $("#cg-password-modal input[name=metatrader_id]").val($(this).data('id'));
    $('#cg-password-modal').modal('show');
});

// AJAX: change mt account password ajax
$('body').on('submit', "#cg-password-form", function () {
    var form_id = $(this).attr("id");
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');
    var submit_btn = $("#" + form_id + " button[type=submit]");
    // get data
    var metatrader_password = $("#" + form_id + " [name='metatrader_password']").val();
    var metatrader_id = $("#" + form_id + " [name='metatrader_id']").val();
    var password_type = $("#" + form_id + " [name='password_type']").val();
    var notify = $("#" + form_id + " [name='notify']").is(':checked');
    var language = $('meta[name=content-language]').attr("content");

    $("#" + form_id + " .alert-success").hide();
    $("#" + form_id + " .alert-danger").hide();
    submit_btn.prop('disabled', true);

    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: _token,
            'metatrader_password': metatrader_password,
            'metatrader_id': metatrader_id,
            'password_type': password_type,
            'notify': notify,
            'language': language
        },
        url: base_url + '/api/store-mt-password',
        success: function (data) {
            $("#" + form_id + " .has-error").removeClass("has-error");
            $("#" + form_id + " .help-block").hide();

            if (data.success) {
                $("#" + form_id + " .alert-success span").text(data.success);
                $("#" + form_id + " .alert-success").show();

                setInterval(() => {
                    $("#" + form_id + " .alert-success").hide();
                }, 3000);

                document.getElementById(form_id).reset()
                submit_btn.prop('disabled', false);
            } else {
                if (data.error) {
                    $("#" + form_id + " .alert-danger span").text(data.error);
                    $("#" + form_id + " .alert-danger").show();
                } else {
                    $.each(data.validation_error, function (key, value) {
                        $("#" + form_id + " [name=" + key + "]").parent().parent().addClass('has-error');
                        $("#" + form_id + " [for=" + key + "]").text(value).show();
                    });
                }

                submit_btn.prop('disabled', false);
            }
        },
        error: function (data) {
            $("#" + form_id + " .has-error").removeClass("has-error");
            $("#" + form_id + " .help-block").hide();

            var json = data.responseJSON;
            if (json.error) {
                $("#" + form_id + " .alert-danger span").text(json.error);
                $("#" + form_id + " .alert-danger").show();
            }

            submit_btn.prop('disabled', false);
        }
    });

    return false;
});

// to disable the select All checkbox and make it hidden
$('body').on('change', "#all_countries", function () {
    if ($(this).is(':checked')) {
        $(".authorized_regions .all").prop('disabled', true);
        $(".authorized_regions .check_all").prop('disabled', true);
        $(".authorized_regions .check_regions").prop('disabled', true);
        $('.authorized_regions .check_all').prop('checked', false);
        $(".authorized_regions .all").prop('checked', false);
        $(".authorized_regions .check_regions").prop('checked', false);
        $('.authorized_regions .all_countries_checkboxes').hide();
    } else {
        $(".authorized_regions .all").prop('disabled', false);
        $(".authorized_regions .check_all").prop('disabled', false);
        $(".authorized_regions .check_regions").prop('disabled', false);
        $('.authorized_regions .all_countries_checkboxes').show();
    }
});

$('body').on('change', "#all_countries_withdraw", function () {
    if ($(this).is(':checked')) {
        $(".authorized_withdraw_regions .all2").prop('disabled', true);
        $(".authorized_withdraw_regions .check_all2").prop('disabled', true);
        $(".authorized_withdraw_regions .check_regions").prop('disabled', true);
        $('.authorized_withdraw_regions .check_all2').prop('checked', false);
        $(".authorized_withdraw_regions .all").prop('checked', false);
        $(".authorized_withdraw_regions .check_regions").prop('checked', false);
        $('.authorized_withdraw_regions .all_countries_withdraw_checkboxes').hide();
    } else {
        $(".authorized_withdraw_regions .all2").prop('disabled', false);
        $(".authorized_withdraw_regions .check_all2").prop('disabled', false);
        $(".authorized_withdraw_regions .check_regions").prop('disabled', false);
        $('.authorized_withdraw_regions .all_countries_withdraw_checkboxes').show();
    }
});

// to select all checkboxes (used in countries)
$('body').on('change', ".check_all", function () {
    if ($(this).is(':checked')) {
        $(".all").prop('checked', true);
        $(".check_regions").prop('checked', true);
    } else {
        $(".all").prop('checked', false);
        $(".check_regions").prop('checked', false);
    }
});

// to select all checkboxes (used in permissions)
$('body').on('change', ".check_all2", function () {
    if ($(this).is(':checked')) {
        $(".all2").prop('checked', true);
        $(".check_regions").prop('checked', true);
    } else {
        $(".all2").prop('checked', false);
        $(".check_regions").prop('checked', false);
    }
});

// to prevent refresh and submit POST request to specific action
$('body').on('submit', ".ajax_form", function () {
    event.preventDefault();
    var form_id = $(this).attr("id");
    var form_data = $(this).serializeArray();

    // reset the form
    $("#" + form_id + " .has-error").removeClass("has-error");
    $.each(form_data, function (key, field) {
        field_name = field.name.replace(/[\[\]']+/g, '');
        $("#" + form_id + " [for=" + field_name + "]").text("").hide();
    });

    $("#" + form_id + " .alert-info > span").text("");

    $("#" + form_id + " .alert-info").css({
        display: "none"
    });

    $.ajax({
        'type': "POST",
        'dataType': 'json',
        'data': form_data,
        'url': $(this).attr('action'),
        success: function (data) {
            if (data.success) {
                if (data.message) {
                    $("#" + form_id + " .alert-success span").text(data.message);
                    $("#" + form_id + " .alert-success").show();
                }

                $("#" + form_id)[0].reset();
            } else {
                if (data.message) {
                    $("#" + form_id + " .alert-info span").text(data.message);
                    $("#" + form_id + " .alert-info").show();
                }
            }

            setTimeout(function () {
                $('.modal').modal('hide');
            }, 2000);

            if (data.refresh) {
                location.reload(true);
            }
        }, error: function (data) {
            $("#" + form_id + " .has-error").innerHTML = "";
            $("#" + form_id + " .has-error").removeClass("has-error");

            var json = data.responseJSON;

            if (Array.isArray(json.errors)) {
                if (Object.keys(json.errors).length > 0) {
                    $.each(json.errors, function (key, value) {
                        $("#" + form_id + " [name=" + key + "]").parent().addClass('has-error');
                        $("#" + form_id + " [for=" + key + "]").addClass('text-danger').text(value).show();
                    });
                }
            } else if (Object.keys(json.errors).length > 0) {
                $.each(json.errors, function (key, value) {
                    $("#" + form_id + " [name=" + key + "]").parent().addClass('has-error');
                    $("#" + form_id + " [for=" + key + "]").text(value).addClass('text-danger').show();
                });
            }

            if (json.message) {
                $("#" + form_id + " .alert-info > span").text(json.message);
                $("#" + form_id + " .alert-info").css({
                    display: "flex"
                });
            }
        }
    });
});

// AJAX: click to call button
$("body").on('click', '.make-call', function () {
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');
    var phone_number = $(this).data("phone");
    var language = $('meta[name=content-language]').attr("content");

    $("#click-to-call .confirmation-content").show();
    $("#click-to-call .notification-content, #click-to-call .notification-content .alert-danger, #click-to-call .notification-content .alert-success").hide();
    $("#click-to-call .btn-yes").off('click').on('click', function () {
        $.ajax({
            'type': "POST",
            'dataType': 'json',
            data: {
                "_token": _token,
                'phone_number': phone_number
            },
            url: base_url + "/" + language + '/portal/voip/click-to-call',
            success: function (res) {
                $("#click-to-call .confirmation-content").hide();
                $("#click-to-call .notification-content").show();
                if (res.success) {
                    $("#click-to-call .notification-content .alert-success span").text(res.message);
                    $("#click-to-call .notification-content .alert-success").show();
                } else {
                    $("#click-to-call .notification-content .alert-danger span").text(res.message);
                    $("#click-to-call .notification-content .alert-danger").show();
                }
            },
            error: function (err) {
            }
        });

        setTimeout(function () {
            $('.modal').modal('hide');
        }, 10000);
    });

    $("#click-to-call").modal('show');
    return false;
});

// AJAX: to display the answers options for selected source_of_fund
$('body').on('change', ".elig-questions", function () {
    var questionId = $(this).val();
    var selectId = "ans_" + $(this).attr('question_num');
    var base_url = $('meta[name=base-url]').attr("content");
    $.ajax({
        url: base_url + '/api/get-question-answers' + '?questionId=' + questionId,
        type: 'GET',
        dataType: 'json',
        success: function (result) {
            $("#" + selectId + " option.dynamic").remove();
            var answers = JSON.parse(result.data);
            selected_value = $('#' + selectId).attr('selected_value');
            $.each(answers, function (key, answer) {
                var para = document.createElement("option");
                para.setAttribute("value", answer.id);
                if (answer.id == selected_value) {
                    para.setAttribute("selected", "selected");
                }
                para.setAttribute("class", "dynamic");
                var t = document.createTextNode(answer.question_answer);
                para.appendChild(t);
                var element = document.getElementById(selectId);
                element.appendChild(para);
                $('.selectpicker').selectpicker('refresh');
            });
        }
    });
});

// to display the comment values field when create a new report instrument
$('body').on('change', "#create-report-instrument select[name=comment], #edit-report-instrument select[name=comment]", function () {
    if ($(this).val() == "support_level" || $(this).val() == 'rsi_below' || $(this).val() == 'rsi_above' || $(this).val() == 'resistance_level') {
        $(".support_level").show()
    } else {
        $(".support_level input").val('');
        $(".support_level").hide()
    }
});

// AJAX: to display the input field when select ib, referral or other option from referral
$('body').on('change', "[name='referral_id'].ajax-control", function () {
    var referral_id = $(this).val();
    var form_id = $(this).closest("form").attr('id');
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');

    var is_employee = false
    if ($("#" + form_id + " [name='app_type_name']").val() == 'employee') {
        is_employee = true;
    }

    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: _token,
            'referral_id': referral_id
        },
        url: base_url + '/api/get-referral-code',
        success: function (data) {
            if (!$.isEmptyObject(data.referral_code)) {
                var referral_code = data.referral_code;
                if ((['campaign', 'other'].includes(referral_code) && form_id != 'create-app')
                    || (form_id == 'create-app' && !is_employee)) {
                    $("#" + form_id + " .referral_value").css({ display: "flex" });
                } else {
                    $("#" + form_id + " .referral_value").css({ display: "none" });
                }
            } else {
                $("#" + form_id + " .referral_value").css({ display: "none" });
            }
        }
    });
});

$('body').on('change', "form[name=create-app] #payment_gateway_id", function () {
    if ($(this).val() == $("#bank-gateway-id").val() && $("#bank-gateway-id").val() != "") {
        $(".req-if-bank").show();
    } else {
        $(".req-if-bank").hide();
    }
});

$('body').on('change', "#wmd-kuwait-withdraw select[name=type]", function () {
    var type = $(this).val();

    if (type == 'wmd') {
        $(".wmd_number").show();
        $(".recipient_full_name").hide();
    } else if (type == 'full_name') {
        $(".recipient_full_name").show();
        $(".wmd_number").hide();
    } else {
        $(".wmd_number, .recipient_full_name").hide();
    }
});

// Financial OTP JS
let financialResendAttempts = 0;
let maxFinancialResendAttempts = 3;
let financialCountdownInterval = null;
let financialCountdownStarted = false;

function closeFinancialOtpModal() {
    fetch(window.financialOtpConfig.cancelUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': window.financialOtpConfig.csrfToken
        }
    }).then(() => {
        window.location.href = window.financialOtpConfig.redirectUrl;
    }).catch(() => {
        window.location.href = window.financialOtpConfig.redirectUrl;
    });
}

function startFinancialCountdown() {
    if (financialCountdownInterval) {
        clearInterval(financialCountdownInterval);
    }

    let countdownTime = 60;
    const countdownNumber = document.getElementById('financial-countdown-number');
    const countdownWrapper = document.getElementById('financial-countdown-wrapper');
    const resendWrapper = document.getElementById('financial-resend-otp-wrapper');
    const maxAttemptsWrapper = document.getElementById('financial-max-attempts-wrapper');

    if (!countdownNumber) return;

    financialCountdownStarted = true;
    countdownNumber.textContent = countdownTime;
    resendWrapper.style.display = 'none';
    countdownWrapper.style.display = 'block';
    maxAttemptsWrapper.style.display = 'none';

    financialCountdownInterval = setInterval(function () {
        countdownTime--;
        countdownNumber.textContent = countdownTime;

        if (countdownTime <= 0) {
            clearInterval(financialCountdownInterval);
            financialCountdownInterval = null;

            if (financialResendAttempts >= maxFinancialResendAttempts) {
                resendWrapper.style.display = 'none';
                countdownWrapper.style.display = 'none';
                maxAttemptsWrapper.style.display = 'block';
            } else {
                countdownWrapper.style.cssText = 'display: none !important';
                maxAttemptsWrapper.style.cssText = 'display: none !important';
                resendWrapper.style.cssText = 'display: block !important';
            }
        }
    }, 1000);
}

function resendFinancialOtp() {
    if (financialResendAttempts >= maxFinancialResendAttempts) {
        return;
    }

    const btn = document.getElementById('resend-financial-otp-btn');
    btn.disabled = true;
    btn.innerHTML = `<span class="spinner-border spinner-border-sm" role="status"></span> ${window.financialOtpConfig.sendingText}...`;

    fetch(window.financialOtpConfig.resendUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': window.financialOtpConfig.csrfToken
        }
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                financialResendAttempts++;
                financialCountdownStarted = false;
                startFinancialCountdown();
            } else {
                alert(data.message || window.financialOtpConfig.failedText);
            }

            btn.disabled = false;
            btn.innerHTML = window.financialOtpConfig.resendText;
        })
        .catch(() => {
            alert(window.financialOtpConfig.failedText);
            btn.disabled = false;
            btn.innerHTML = window.financialOtpConfig.resendText;
        });
}

document.addEventListener('DOMContentLoaded', function () {
    setTimeout(startFinancialCountdown, 100);
});
// End of Financial OTP JS

// Change Password OTP JS
if (typeof window.emailResendAttempts === 'undefined') {
    window.emailResendAttempts = 0;
    window.mobileResendAttempts = 0;
    window.emailCountdownInterval = null;
    window.mobileCountdownInterval = null;
    window.emailCountdownStarted = false;
    window.maxResendAttempts = 3;
    window.mobileCountdownStarted = false;
}

document.addEventListener('livewire:init', () => {
    Livewire.on('otpResent', (event) => {

        if (event.channel === 'email') {
            window.emailResendAttempts = event.attempts;
            window.emailCountdownStarted = false;
            startEmailCountdown();
        }

        if (event.channel === 'mobile') {
            window.mobileResendAttempts = event.attempts;
            window.mobileCountdownStarted = false;
            startMobileCountdown();
        }

    });
});

function startEmailCountdown() {

    if (window.emailCountdownInterval) {
        clearInterval(window.emailCountdownInterval);
    }

    let countdownTime = 60;

    const countdownNumber = document.getElementById('email-countdown-number');
    const countdownWrapper = document.getElementById('email-countdown-wrapper');
    const resendWrapper = document.getElementById('email-resend-otp-wrapper');
    const maxAttemptsWrapper = document.getElementById('email-max-attempts-wrapper');

    if (!countdownNumber) return;

    window.emailCountdownStarted = true;

    countdownNumber.textContent = countdownTime;
    resendWrapper.style.display = 'none';
    countdownWrapper.style.display = 'block';
    maxAttemptsWrapper.style.display = 'none';

    window.emailCountdownInterval = setInterval(function () {

        countdownTime--;
        countdownNumber.textContent = countdownTime;

        if (countdownTime <= 0) {

            clearInterval(window.emailCountdownInterval);
            window.emailCountdownInterval = null;

            if (window.emailResendAttempts >= window.maxResendAttempts) {

                resendWrapper.style.display = 'none';
                countdownWrapper.style.display = 'none';
                maxAttemptsWrapper.style.display = 'block';

            } else {

                countdownWrapper.style.cssText = 'display: none !important';
                maxAttemptsWrapper.style.cssText = 'display: none !important';
                resendWrapper.style.cssText = 'display: block !important';

            }

        }

    }, 1000);
}

function startMobileCountdown() {

    if (window.mobileCountdownInterval) {
        clearInterval(window.mobileCountdownInterval);
    }

    let countdownTime = 60;

    const countdownNumber = document.getElementById('mobile-countdown-number');
    const countdownWrapper = document.getElementById('mobile-countdown-wrapper');
    const resendWrapper = document.getElementById('mobile-resend-otp-wrapper');
    const maxAttemptsWrapper = document.getElementById('mobile-max-attempts-wrapper');

    if (!countdownNumber) return;

    window.mobileCountdownStarted = true;

    countdownNumber.textContent = countdownTime;
    resendWrapper.style.display = 'none';
    countdownWrapper.style.display = 'block';
    maxAttemptsWrapper.style.display = 'none';

    window.mobileCountdownInterval = setInterval(function () {

        countdownTime--;
        countdownNumber.textContent = countdownTime;

        if (countdownTime <= 0) {
            clearInterval(window.mobileCountdownInterval);
            window.mobileCountdownInterval = null;

            if (window.mobileResendAttempts >= window.maxResendAttempts) {

                resendWrapper.style.display = 'none';
                countdownWrapper.style.display = 'none';
                maxAttemptsWrapper.style.display = 'block';

            } else {

                countdownWrapper.style.cssText = 'display: none !important';
                maxAttemptsWrapper.style.cssText = 'display: none !important';
                resendWrapper.style.cssText = 'display: block !important';

            }

        }

    }, 1000);
}

if (!window._otpObserver) {
    window._otpObserver = new MutationObserver(function () {

        const emailModal = document.getElementById('emailOtpModal');
        const mobileModal = document.getElementById('mobileOtpModal');

        if (emailModal && !window.emailCountdownStarted) {
            if (window.emailCountdownInterval) {
                clearInterval(window.emailCountdownInterval);
                window.emailCountdownInterval = null;
            }
            setTimeout(startEmailCountdown, 100);
        }

        if (mobileModal && !window.mobileCountdownStarted) {
            if (window.mobileCountdownInterval) {
                clearInterval(window.mobileCountdownInterval);
                window.mobileCountdownInterval = null;
            }
            setTimeout(startMobileCountdown, 100);
        }

        if (!emailModal) {
            window.emailCountdownStarted = false;
            window.emailResendAttempts = 0;
            if (window.emailCountdownInterval) {
                clearInterval(window.emailCountdownInterval);
                window.emailCountdownInterval = null;
            }
        }

        if (!mobileModal) {
            window.mobileCountdownStarted = false;
            window.mobileResendAttempts = 0;
            if (window.mobileCountdownInterval) {
                clearInterval(window.mobileCountdownInterval);
                window.mobileCountdownInterval = null;
            }
        }

    });

    window._otpObserver.observe(document.body, {
        childList: true,
        subtree: true
    });
}
// End of Change Password OTP JS

$('body').on('change', ".market-instrument #product_category_id, #swap_category_id", function () {
    var catId;
    if ($(this).attr('id') == "swap_category_id") {
        catId = $('option:selected', this).attr('product_category_id');
    } else {
        catId = $(this).val();
    }
    var base_url = $('meta[name=base-url]').attr("content");

    $.ajax({
        url: base_url + '/api/get-instruments' + '?cat_id=' + catId,
        type: 'GET',
        dataType: 'json',
        success: function (result) {
            $("#instrument_id option.dynamic").remove();
            var instruments = JSON.parse(result.data);
            selected_value = $("#instrument_id").attr('selected_value');
            $.each(instruments, function (key, instrument) {
                var para = document.createElement("option");
                para.setAttribute("value", instrument.id);
                para.setAttribute("class", "dynamic");
                if (instrument.id == selected_value) {
                    para.setAttribute("selected", "selected");
                }
                var optionName;
                if (instrument.name != null) {
                    if (instrument.name != '' && instrument.symbol != '') {
                        optionName = instrument.symbol;
                    } else if (instrument.symbol != '') {
                        optionName = instrument.symbol;
                    } else if (instrument.name != '') {
                        optionName = instrument.name;
                    }
                } else {
                    optionName = instrument.symbol;
                }
                var t = document.createTextNode(optionName);
                para.appendChild(t);
                var element = document.getElementById("instrument_id");
                element.appendChild(para);
                $('.selectpicker').selectpicker('refresh');
            });
        }
    });
});

$('body').on('change', "select[name=app_type_id], select[name=affiliate_website_id]", function () {
    var form_id = $(this).closest("form").attr('id');
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');
    var affiliate_website_id = $("#" + form_id + " [name='affiliate_website_id']").val();
    var app_type = $("#" + form_id + " [name='app_type_id']").val();

    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: _token,
            'app_type': app_type,
            'affiliate_website_id': affiliate_website_id,
        },
        url: base_url + '/api/get-app-type-name',
        success: function (data) {
            if (!$.isEmptyObject(data.app_type_name)) {
                $("#" + form_id).find("[name='app_type_name']").remove();
                $("#" + form_id).append("<input type='hidden' name='app_type_name' value='" + data.app_type_name + "'>");

                if (data.app_type_name == "joint") {
                    $("#" + form_id + " .joint").slideDown(500);
                    $("#" + form_id + " .corporate").slideUp(100);
                    $("#" + form_id + " .roles").css({
                        display: "none"
                    })
                    $("#" + form_id + " .referral_id").css({
                        display: "flex"
                    });
                } else if (data.app_type_name == "corporate") {
                    $("#" + form_id + " .corporate").slideDown(500);
                    $("#" + form_id + " .joint").slideUp(100);
                    $("#" + form_id + " .roles").css({
                        display: "none"
                    });
                    $("#" + form_id + " .referral_id").css({
                        display: "flex"
                    });
                } else if (data.app_type_name == "employee") {
                    $("#" + form_id + " .corporate").slideUp(100);
                    $("#" + form_id + " .joint").slideUp(100);
                    $("#" + form_id + " .roles").css({
                        display: "flex"
                    });
                    $("#" + form_id + " .referral_id").css({
                        display: "none"
                    });
                } else {
                    $("#" + form_id + " .joint").slideUp(100);
                    $("#" + form_id + " .corporate").slideUp(100);
                    $("#" + form_id + " .roles").css({
                        display: "none"
                    });
                    $("#" + form_id + " .referral_id").css({
                        display: "flex"
                    });
                }

                if (data.e_wallet == true && (['individual', 'joint', 'corporate', 'agent'].includes(data.app_type_name))) {
                    $("#" + form_id + " .wallet_currency").css({
                        display: "flex"
                    })
                } else {
                    $("#" + form_id + " .wallet_currency").css({
                        display: "none"
                    })
                }
            } else {
                $("#" + form_id + " .joint").slideUp(100);
                $("#" + form_id + " .corporate").slideUp(100);
            }
        }
    });
});

$('body').on('click', ".toggle-password", function () {
    $(this).toggleClass("fa-eye fa-eye-slash");
    var input = $($(this).attr("toggle"));
    if (input.attr("type") == "password") {
        input.attr("type", "text");
    } else {
        input.attr("type", "password");
    }
});

$('body').on('change', '#roles-form #setting_has_authorized_regions', function () {
    if ($(this).is(':checked')) {
        $('#roles-form .authorized_regions').show();
    } else {
        $('#roles-form .authorized_regions').hide();
    }
});

$('body').on('change', '#roles-form #setting_has_assigned_view_ams', function () {
    if ($(this).is(':checked')) {
        $('#roles-form .authorized_ams').show();
    } else {
        $('#roles-form .authorized_ams').hide();
    }
});

$('body').on('change', '#roles-form #setting_has_managed_roles', function () {
    if ($(this).is(':checked')) {
        $('#roles-form .managed_roles').show();
    } else {
        $('#roles-form .managed_roles').hide();
    }
});

$('body').on('change', '#user_id', function () {
    if ($(this).val() != '') {
        $('#subscription_data').find('input:text').val('');
        $('#subscription_data').hide();
    } else {
        $('#subscription_data').show();
    }
});

$('body').on('change', '#market_report_type_id', function () {
    if ($('option:selected', this).attr('type-name') == 'technical') {
        if ($("#title").val() == '') {
            $("#title").val('Technical Report');
        }
        $("label[for='contents']").html("Contents");
    } else {
        if ($("#title").val() == 'Technical Report') {
            $("#title").val('');
        }
        $("label[for='contents']").html("Contents<span class='required'>*</span>");
    }
});

$('body').on('click', '.check_regions', function () {
    var region = $(this).attr('region');
    $("input[region='" + region + "']").prop('checked', $(this).prop('checked'));
});

$('body').on('click', '.check_allocation', function () {
    var allocation = $(this).attr('allocation');
    $("input[allocation='" + allocation + "']").prop('checked', $(this).prop('checked'));
});

$('body').on('click', ".fav-btn", function () {
    if ($(this).hasClass('text-dark')) {
        $(this).removeClass('text-dark');
    }
    return false;
});

$('body').on('click', "#store-app-watch-list", function () {
    var _token = $('meta[name="csrf-token"]').attr('content');
    var base_url = $('meta[name=base-url]').attr("content");
    var watchAppId = $("#app-watchlist-modal input[name=watch_app_id]").val();
    var listName = $("#app-watchlist-modal input[name=list_name]").val();
    var watchListAppIds = [];
    $("#app-watchlist-modal input[name='watch_list_ids[]']:checkbox:checked").each(function () {
        watchListAppIds.push(parseInt($(this).val()));
    });

    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: _token,
            'watch_app_id': watchAppId,
            'list_name': listName,
            'watch_list_ids': watchListAppIds
        },
        url: base_url + '/api/store-app-watch-list',
        success: function (data) {
            if (data.new_list != "") {
                $('.watch-lists').append("<div class='custom-control custom-checkbox'>" + "<input type='checkbox' class='custom-control-input' name='watch_list_ids[]' id='list_" + data.new_list.id + "' value='" + data.new_list.id + "'>" + "<label class='custom-control-label' for='list_" + data.new_list.id + "'>" + data.new_list.name + "</label>" + "</div>");
            }
            if (data.fav_new_list_id != "") {
                $('.watch-lists').prepend("<div class='custom-control custom-checkbox'>" + "<input type='checkbox' class='custom-control-input' name='watch_list_ids[]' id='list_" + data.fav_new_list_id + "' value='" + data.fav_new_list_id + "'>" + "<label class='custom-control-label' for='list_" + data.fav_new_list_id + "'>Favorite</label>" + "</div>");
                $("#default-fav").remove();
            }
        }
    });
    $("#list_name").val('');
    return false;
});

$('body').on('click', "#store-mt-watch-list", function () {
    var _token = $('meta[name="csrf-token"]').attr('content');
    var base_url = $('meta[name=base-url]').attr("content");
    var watchMtId = $("#mt-watchlist-modal input[name=watch_mt_id]").val();
    var listName = $("#mt-watchlist-modal input[name=list_name]").val();

    var watchListMtIds = [];
    $("#mt-watchlist-modal input[name='watch_list_ids[]']:checkbox:checked").each(function () {
        watchListMtIds.push(parseInt($(this).val()));
    });

    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: _token,
            'watch_mt_id': watchMtId,
            'list_name': listName,
            'watch_list_ids': watchListMtIds
        },
        url: base_url + '/api/store-mt-account-watch-list',
        success: function (data) {

            if (data.new_list != "") {
                $('.watch-lists').append("<div class='custom-control custom-checkbox'>" + "<input type='checkbox' class='custom-control-input' name='watch_list_ids[]' id='list_" + data.new_list.id + "' value='" + data.new_list.id + "'>" + "<label class='custom-control-label' for='list_" + data.new_list.id + "'>" + data.new_list.name + "</label>" + "</div>");
            }
            if (data.fav_new_list_id != "") {
                $('.watch-lists').prepend("<div class='custom-control custom-checkbox'>" + "<input type='checkbox' class='custom-control-input' name='watch_list_ids[]' id='list_" + data.fav_new_list_id + "' value='" + data.fav_new_list_id + "'>" + "<label class='custom-control-label' for='list_" + data.fav_new_list_id + "'>Favorite</label>" + "</div>");
                $("#default-fav").remove();
            }
        }
    });
    $("#list_name").val('');
    return false;
});

// orders
$('body').on('change', "#manage-order input[name=status], #manage-order select[name=role_id]", function () {
    var form_id = $(this).closest("form").attr('id');
    var status = $("input[name=status]:checked").val();
    var order_type = $('#manage-order [name=order]').data();
    var entity_id = $('#manage-order [name=entity_id]').val();
    var role_id = $("#" + form_id + " select[name=role_id]").val();
    var sub_type = $('#manage-order [name=sub_type]').val();
    var type = 'order';

    order_type = order_type.order;

    if (status == '-1') {
        $("#manage-order .key").show();
        $("#manage-order #report-link").hide();
        getEmailTags(entity_id, form_id, role_id, type, sub_type);
        if (order_type == 'application_verification') {
            $("#manage-order .accepted_fields").show();
        } else {
            $("#manage-order .accepted_fields").hide();
        }

        if (order_type == 'swap_free') {
            $("#manage-order .comment").hide();
        }

    } else if (status == '1') {
        if (order_type == 'swap_free') {
            $("#manage-order .comment").show();
            $("#manage-order .key").show();
            getEmailTags(entity_id, form_id, role_id, type, sub_type);
        } else {
            $("#manage-order .key").show();
            $("#manage-order .comment").hide();
            $("#manage-order .accepted_fields").hide();
            $("#manage-order #report-link").show();
            getEmailTags(entity_id, form_id, role_id, type, sub_type);
        }
    } else {
        $("#manage-order .key").hide();
        $("#manage-order .comment").hide();
        $("#manage-order .accepted_fields").hide();
        $("#manage-order #report-link").hide();
    }
});

// transactions
$('body').on('change', "#manage-transaction input[name=status], #manage-transaction select[name=role_id]", function () {
    var form_id = $(this).closest("form").attr('id');
    var status = $("input[name=status]:checked").val();
    var entity_id = $('#manage-transaction [name=entity_id]').val();
    var role_id = $("#" + form_id + " select[name=role_id]").val();
    var sub_type = $('#manage-transaction [name=sub_type]').val();
    var type = 'transaction';

    $("#manage-transaction .key").hide();

    if (['-1', '-3', '1'].includes(status) || sub_type == 'deduction') {
        $("#manage-transaction .key").show();
        getEmailTags(entity_id, form_id, role_id, type, sub_type);

        if (status == '-3') {
            $("#manage-transaction .transaction_attachments").show();
        }
    } else {
        $("#manage-transaction .comment").hide();
        $("#manage-transaction .transaction_attachments").hide();
    }
});

// tickets
$('body').on('change', "#create-conversation select[name=role_id]", function () {
    var entity_id = $('#create-conversation [name=entity_id]').val();
    var form_id = $(this).closest("form").attr('id');
    var role_id = $("#" + form_id + " select[name=role_id]").val();
    var sub_type = $('#create-conversation [name=sub_type]').val();
    var type = 'ticket';

    getEmailTags(entity_id, form_id, role_id, type, sub_type);
});

$('body').on('change', "#email_tag", function () {
    var key = $(this).val();
    var form_id = $(this).closest("form").attr('id');
    var pref_lang = $("#" + form_id + " [name='pref_lang']").val();

    if (key == 'other') {
        $("#" + form_id + " .comment").show();
        $("#" + form_id + " [name='comment']").summernote('code', '');
    } else {
        $("#" + form_id + " .comment").hide();
        var base_url = $('meta[name=base-url]').attr("content");
        var _token = $('meta[name="csrf-token"]').attr('content');

        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                _token: _token,
                'id': $(this).val(),
                pref_lang: pref_lang
            },
            url: base_url + '/api/get-key-email',
            success: function (data) {
                $("#" + form_id + " [name='comment']").summernote('code', data.email_text);
            }
        })
    }
});

$("body").on('click', '.period', function () {
    insertParam("interval", $(this).attr("id"));
});

$("body").on('click', '.confirmation_dialog_form', function (event) {
    event.preventDefault()
    var form = $(this).parents('form');
    var action_name = $(this).attr('name')
    var action_value = $(this).val()
    var _token = $('meta[name="csrf-token"]').attr('content');

    $("#modal-btn-yes").off('click').on('click', function () {
        $('#confirmation-modal').modal('hide');
        form.append(`<input type="hidden" name="${action_name}" value="${action_value}" />`);
        form.append(`<input type="hidden" name="_token" value="${_token}" />`);
        form.submit()
    });
    $("#confirmation-modal").modal('show');
});

$("body").on('click', '.confirmation_dialog_form_ticket', function (event) {
    var form = $(this).parents('form');
    var status = $(form).find('input[name=status]:checked').val()
    var comment = $(form).find('textarea[name=comment]').val()
    if (['1', '6'].includes(status) || comment != '') {
        event.preventDefault()
        var action_name = $(this).attr('name');
        var action_value = $(this).val();

        $("#modal-btn-yes").off('click').on('click', function () {
            $('#confirmation-modal').modal('hide');
            form.append(`<input type="hidden" name="${action_name}" value="${action_value}" />`).submit()
        });
        $("#confirmation-modal").modal('show');
    }
});

$("body").on('click', '.confirmation_dialog', function () {
    var url = $(this).data("url");
    var method = $(this).data("method");
    var token = $("meta[name='csrf-token']").attr("content");

    $("#modal-btn-yes").off('click').on('click', function () {
        $(this).addClass("disabled");
        $(this).html('<div class="spinner-border spinner-border-sm text-white" role="status"></div>');

        $.ajax({
            url: url,
            type: method,
            data: {
                "_token": token,
            },
            success: function (data) {
                if (data.redirect_url) {
                    window.location.href = data.redirect_url;
                } else {
                    $('#confirmation-modal').modal('hide');
                    location.reload(true);
                }
            }
        });
    });

    $("#confirmation-modal").modal('show');
    return false;
});

$("body").on('click', '.confirmation_currencies_dialog', function () {
    var url = $(this).data("url");
    var method = $(this).data("method");
    var token = $("meta[name='csrf-token']").attr("content");
    var code = $(this).data("code");

    $("#modal-currency-btn-yes").off('click').on('click', function () {
        $(this).empty();

        $('button').attr('disabled', true);
        $(this).html('<div class="spinner-border spinner-border-sm text-white" role="status"></div>');

        $.ajax({
            url: url,
            type: method,
            data: {
                "_token": token,
                "code": code
            },
            success: function () {
                $('#confirmation-modal').modal('hide');
                location.reload(true);
            }, error: function () {
                $('#confirmation-modal').modal('hide');
                location.reload(true);
            }
        });
    });

    if (code == 'EGP') {
        $("#confirmation-currencies-modal .egp_wallet_curr_note").css({ display: "flex" });
    } else {
        $("#confirmation-currencies-modal .egp_wallet_curr_note").css({ display: "none" });
    }

    $("#confirmation-currencies-modal").find('.curency_code').html(code);

    $("#confirmation-currencies-modal").modal('show');
    return false;
});

$("body").on('click', '.getting-start-modal', function () {
    var url = $(this).data("url");
    var method = $(this).data("method");
    var token = $("meta[name='csrf-token']").attr("content");

    $("#modal-btn-yes").off('click').on('click', function () {
        $.ajax({
            url: url,
            type: method,
            data: {
                "_token": token,
            },
            success: function () {
                $('#getting-start-modal').modal('hide');
                location.reload(true);
            }
        });
    });

    $("#getting-start-modal").modal('show');

    return false;
});

$("body").on('click', '.ajax_send_report_dialog', function () {
    var url = $(this).data("url");
    $(".alert-success span, .alert-info span").text("");
    $(".alert-success, .alert-info").hide();

    $("#market-report-modal form").show();
    $("#market-report-modal form").attr('action', url);
    $("#market-report-modal").modal('show');
    return false;
});

$("body").on('click', '.confirmation_dialog_reject_offer', function () {
    var url = $(this).data("url");
    var method = $(this).data("method");
    var token = $("meta[name='csrf-token']").attr("content");
    $("#btn-yes").off('click').on('click', function () {
        var comment = $("#confirmation-modal-reject-offer #comment").val();
        $.ajax({
            url: url,
            type: method,
            data: {
                "_token": token,
                "comment": comment,
            },
            success: function (data) {
                if (data.success == false) {
                    $('#comment-validation').text(data.error);
                } else {
                    $('#confirmation-modal-reject-offer').modal('hide');
                    location.reload(true);
                }
            }
        });
    });

    $("#btn-no").off('click').on('click', function () {
        $("#confirmation-modal-reject-offer #comment").val('');
        $('#comment-validation').text('');
    });

    $("#confirmation-modal-reject-offer").modal('show');
    return false;
});

$("body").on('click', '.confirmation_dialog_deactivate_offer', function () {
    var url = $(this).data("url");
    var method = $(this).data("method");
    var token = $("meta[name='csrf-token']").attr("content");
    $("#btn-yes").off('click').on('click', function () {
        var comment = $("#confirmation-modal-deactivate-offer #comment").val();
        $.ajax({
            url: url,
            type: method,
            data: {
                "_token": token,
                "comment": comment,
            },
            success: function (data) {
                if (data.success == false) {
                    $('#comment-validation').text(data.error);
                } else {
                    $('#confirmation-modal-deactivate-offer').modal('hide');
                    location.reload(true);
                }
            }
        });
    });

    $("#btn-no").off('click').on('click', function () {
        $("#confirmation-modal-deactivate-offer #comment").val('');
        $('#comment-validation').text('');
    });

    $("#confirmation-modal-deactivate-offer").modal('show');
    return false;
});

$("body").on('click', '.clone_offer', function () {
    var base_url = $('meta[name=base-url]').attr("content");
    var method = $(this).data("method");
    var token = $("meta[name='csrf-token']").attr("content");
    $("#btn-yes").off('click').on('click', function () {
        var application_id = $("#clone-offer #application_id").val();
        var app_offer_id = $("#clone-offer #app_offer_id").val();

        $(this).prop('disabled', true);

        $.ajax({
            url: base_url + '/app-offers/clone',
            type: method,
            data: {
                "_token": token,
                "app_offer_id": app_offer_id,
                "application_id": application_id,
            },
            success: function (data) {
                if (data.success == false) {
                    $('#comment-validation').text(data.error);
                } else {
                    window.location.replace(base_url + '/app-offers');
                }
            }
        });
    });

    $("#btn-no").off('click').on('click', function () {
        $("#clone-offer #comment").val('');
        $('#comment-validation').text('');
    });

    $("#clone-offer").modal('show');
    return false;
});

$("body").on('change', 'select[name=recipient_application_id]', function () {
    var model_id = $("#contact-reminder-modal input[name=model_id]").val();
    var model = $("#contact-reminder-modal input[name=model]").val();
    var recipient_application_id = $("#contact-reminder-modal select[name=recipient_application_id]").val();

    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        type: "GET",
        dataType: 'json',
        data: {
            _token: _token,
            'model_id': model_id,
            'model': model,
            'recipient_application_id': recipient_application_id
        },
        url: base_url + '/api/get-others-reminder-details',
        success: function (data) {
            if (!$.isEmptyObject(data.reminder_details)) {
                $("#contact_time").val(data.reminder_details['contact_time']);
                $("#notes").val(data.reminder_details['notes']);
            } else {
                $("#contact_time").val('');
                $("#notes").val('');
            }
        }
    });
});

$("body").on('click', '.cont-reminder', function () {
    $(".alert-success span").text("");
    $("#contact-reminder-modal form :input").each(function () {
        $(this).parent().removeClass('has-error');
        var label = $($(this).parent().find('label'));
        label.html(label.attr('value'));
    });
    $(".alert-success").hide();
    $("#contact-reminder-modal form").show();
});

$("body").on('click', '.excel-viewer-modal', function () {
    const link = document.createElement("a");
    link.href = $(this).attr("data-excel-url");
    link.download = 'attachment';
    link.click();
});

$("body").on('click', '.img-viewer-modal', function () {
    var img_source = $(this).attr("data-asset-url");
    $("#img-viewer-modal img").attr("src", img_source);
    $("#img-viewer-modal .download").attr("href", img_source);
    $('#img-viewer-modal').modal('show');
});

$("body").on('click', '.img-viewer-modal-qr', function () {
    var img_source = $(this).attr("data-asset-url");
    $("#img-viewer-modal-qr img").attr("src", img_source);
    $("#img-viewer-modal-qr .download").attr("href", img_source);
    $('#img-viewer-modal-qr').modal('show');
});

$("body").on('click', '.pdf-viewer-modal', function () {
    $("#pdf-viewer-modal iframe").attr("src", $(this).attr("data-asset-url"));
    $('#pdf-viewer-modal').modal('show');
});

$("body").on('click', '.videos-viewer-modal', function () {
    $("#videos-viewer-modal iframe").attr("src", $(this).attr("data-asset-url"));
    $('#videos-viewer-modal').modal('show');
});

$("body").on('click', '#expo-btn-skip', function () {
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');

    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: _token,
        },
        url: base_url + '/api/expo-dubai/skip',
        success: function (data) {
            if (data.success) {
                $('#expo-dubai-modal').modal('hide');
            }
        }
    });
});

$("body").on('click', '#btn-book-now-expo', function () {
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');

    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: _token,
        },
        url: base_url + '/api/expo-dubai/close',
        success: function (data) {
            if (data.success) {
                $('#expo-dubai-modal').modal('hide');
            }
        }
    });
});

$("body").on('click', '#btn-skip-kenya-seminar', function () {
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');

    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: _token,
        },
        url: base_url + '/api/kenya-seminar/skip',
        success: function (data) {
            if (data.success) {
                $('#kenya-seminar-modal').modal('hide');
            }
        }
    });
});

// Handle checkbox to enable/disable participate button
$("body").on('change', '#kenya-seminar-terms-checkbox', function () {
    if ($(this).is(':checked')) {
        $('#btn-join-kenya-seminar').prop('disabled', false);
    } else {
        $('#btn-join-kenya-seminar').prop('disabled', true);
    }
});

$("body").on('click', '#btn-join-kenya-seminar', function (e) {
    // Prevent click if button is disabled
    if ($(this).prop('disabled')) {
        e.preventDefault();
        return false;
    }

    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');

    // Close modal immediately
    $('#kenya-seminar-modal').modal('hide');

    // Call API to record participation
    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: _token,
        },
        url: base_url + '/api/kenya-seminar/close'
    });
});

// to get audio recording and play | pause audi
$("body").on('click', '.play_recording', function () {
    var recordingId, recordingAudio;
    recordingId = $(this).data('uuid');
    recordingAudio = $("audio[data-uuid='" + recordingId + "']").get(0);
    if (recordingAudio.paused) {
        recordingAudio.volume = 1;
        recordingAudio.play();
        $(this).find("i").removeClass('la-play').addClass('la-pause');
        $(".play_recording").not(this).find("i").removeClass('la-pause').addClass('la-play');

        $('audio').each(function () {
            if ($(this).get(0) != recordingAudio) {
                $(this).get(0).pause();
                $(this).get(0).volume = 0;
                $(this).get(0).currentTime = 0;
            }
        });
    } else {
        recordingAudio.pause();
        $(this).find("i").removeClass('la-pause').addClass('la-play');
    }
    return false;
});

// to reset audio recording
$('.reset_recording').on('ended', function () {
    recordingAudio = $(this).data('uuid');
    recordingAudio.volume = 0;
    recordingAudio.currentTime = 0;
    playRecording = $(".play_recording[data-uuid='" + recordingAudio + "']").find("i").removeClass('la-pause').addClass('la-play');
});

// to display click to call form when click on phone button
$('.click-to-call-trigger').on('click', function () {
    var navigationContainer = $('.click-to-call');
    var mainNavigation = navigationContainer.find('#call-form .form');

    $(this).toggleClass('menu-is-open');
    mainNavigation.toggleClass('is-visible');
});

$('#offer-form input[name=type]').on('change', function () {
    if ($(this).val() == '1') {
        $('.custom-section').removeClass('d-none');
    } else {
        $('.custom-section input').prop("checked", false);
        $('.custom-section').addClass('d-none');
    }
});

$('.selectpicker.referral_id').on('change', function () {
    let referral_id = $("option[label='referral']").val();
    let agent_id = $("option[label='ib']").val();

    if ($(this).val().includes(referral_id)) {
        $('#referral_hash').fadeIn();
    } else {
        $('#referral_hash').hide();
        $('#referral_hash input').val('');
    }

    if ($(this).val().includes(agent_id)) {
        $('#agent_id').fadeIn();
    } else {
        $('#agent_id').hide();
        $('#agent_id input').val('');
    }
});

// AJAX: to display the mt group specification when open a trading account
$('body').on('change', "[id='open-real-account'] select[name='group']", function () {
    var form_id = $(this).closest("form").attr('id');
    var groupNum = $(this).val();
    var accountType = $("#" + form_id + " [name=account_type]").val();

    $("#" + form_id + " [name='leverage']").children('option:not(:first)').remove();
    $("#" + form_id + " [name='leverage']").selectpicker('refresh');

    $('#' + form_id + ' #group-specs').slideUp();
    locale = $('meta[name=locale]').attr("content");

    if (groupNum != '' && accountType != '') {
        var base_url = $('meta[name=base-url]').attr("content");
        var _token = $('meta[name="csrf-token"]').attr('content');
        var data = {
            _token: _token,
            'group_num': groupNum,
            'account_type': accountType
        };
        var booleanLables = [];
        booleanLables[0] = 'No';
        booleanLables[1] = 'Yes'
        booleanLables[-1] = 'Optional'

        $.ajax({
            type: "POST",
            dataType: 'json',
            data: data,
            url: base_url + '/api/get-group-specs',
            locale: locale,
            success: function (data) {
                $('#submit-open-account').html(data.exists);

                if (!$.isEmptyObject(data.specs)) {
                    max_leverage = data.specs.max_leverage;
                    if (max_leverage.toString().startsWith('1:')) {
                        max_leverage = max_leverage.toString().replace('1:', '');
                    }

                    $('#' + form_id + " #currencies").html(data.specs.currency_codes);
                    $('#' + form_id + " #spread").html(data.specs.spread_type);
                    $('#' + form_id + " #minimum_deposit").html("$" + data.specs.min_deposit);
                    $('#' + form_id + " #products").html(data.specs.products);
                    $('#' + form_id + " #min_lot_size").html(data.specs.min_lot_size);
                    $('#' + form_id + " #leverage").html("1:" + max_leverage);
                    $('#' + form_id + " #swap_free").html(booleanLables[data.specs.swap_free]);
                    $('#' + form_id + ' #group-specs').slideDown();
                }
            }
        });
    }
});

$('body').on('change', "[id='open-demo-account'] select[name='group'], [id='open-real-account'] select[name='group']", function () {
    var form_id = $(this).closest("form").attr('id');
    var groupNum = $(this).val();
    var accountType = $("#" + form_id + " [name=account_type]").val();

    $("#" + form_id + " [name='leverage']").children('option:not(:first)').remove();
    $("#" + form_id + " [name='leverage']").selectpicker('refresh');

    $("#" + form_id + " [name='balance']").children('option:not(:first)').remove();
    $("#" + form_id + " [name='balance']").selectpicker('refresh');

    if (groupNum != '' && accountType != '') {
        var base_url = $('meta[name=base-url]').attr("content");
        var _token = $('meta[name="csrf-token"]').attr('content');
        var data = {
            _token: _token,
            'group_num': groupNum,
            'account_type': accountType
        };

        $.ajax({
            type: "POST",
            dataType: 'json',
            data: data,
            url: base_url + '/api/get-group-configurations',
            success: function (data) {
                if (!$.isEmptyObject(data.leverages)) {
                    for (var k in data.leverages) {
                        lvg = data.leverages[k];
                        $("#" + form_id + " [name='leverage']").append('<option value=' + lvg + '>' + '1:' + lvg + '</option>');
                    }
                    $("#" + form_id + " .leverage").css({ display: "flex" });
                    $("#" + form_id + " [name='leverage']").selectpicker('refresh');
                } else {
                    $("#" + form_id + " .leverage").css({ display: "none" });
                }

                if (data.is_dynamic_leverage == '1') {
                    $("#" + form_id + " #dynamic-leverage-account-terms").show();
                } else {
                    $("#" + form_id + " #dynamic-leverage-account-terms").hide();
                }

                if (data.upload_document == '1') {
                    $("#" + form_id + " #upload_document").show();
                } else {
                    $("#" + form_id + " #upload_document").hide();
                }

                if (!$.isEmptyObject(data.balances)) {
                    for (var k in data.balances) {
                        blc = data.balances[k];
                        $("#" + form_id + " [name='balance']").append('<option value=' + blc + '>' + blc + '</option>');
                    }

                    $("#" + form_id + " .balance").css({
                        display: "flex"
                    });
                    $("#" + form_id + " [name='balance']").selectpicker('refresh');
                } else {
                    $("#" + form_id + " .balance").css({
                        display: "none"
                    });
                }
            }
        });
    }
});

// to get list of groups when create metatrader account
$('body').on('change', "#create-mt-account [name=trading_platform]", function () {
    var form_id = $(this).closest("form").attr('id');
    getMyTradingPlatforms(form_id);
});

// trading platform config
$('#open-real-account select[name=wallet_currency], #open-real-account select[name=trading_platform], #open-demo-account select[name=trading_platform]').on('change', function () {
    var form_id = $(this).closest("form").attr('id');
    getUserTradingGroups(form_id);
});

$(".has-live-ex-rate input[name='amount'], .has-live-ex-rate [name='currency']").on('keyup change', function () {
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');
    var form_id = $(this).closest("form").attr('id');

    var depositAmount = $("#" + form_id + " [name='amount']").val();
    var fromCurrency = $("#" + form_id + " [name='from_currency']").val();
    var toCurrency = $("#" + form_id + " [name='currency']").val();
    var reqAmount = 0;

    if (depositAmount >= 0 && fromCurrency) {
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                _token: _token,
                'from_currency': fromCurrency,
                'to_currency': toCurrency,
                'amount': depositAmount,
            },
            url: base_url + '/api/exchange-rate',
            success: function (data) {
                if (!$.isEmptyObject(data.dataExchange)) {
                    result = JSON.parse(data.dataExchange);
                    $("#" + form_id + " [name='pay_amount']").val(result.net_amount);
                }
            }
        });
    } else {
        $("#" + form_id + " [name='pay_amount']").val(reqAmount);
    }
});

// AJAX: deposit via crypto get exchange rate and display on deposit amount field
$("form[id='crypto-deposit'] input[name='amount']").on('keyup change', function () {
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');
    var form_id = $(this).closest("form").attr('id');
    var depositAmount = $("#" + form_id + " [name='amount']").val();
    var fromCurrency = $("#" + form_id + " [name='from_currency']").val();
    var toCurrency = $("#" + form_id + " [name='to_currency']").val();
    var reqAmount = 0;

    if (depositAmount >= 0 && fromCurrency) {
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                _token: _token,
                'from_currency': fromCurrency,
                'to_currency': toCurrency,
                'amount': depositAmount,
            },
            url: base_url + '/api/exchange-rate',
            success: function (data) {
                if (!$.isEmptyObject(data.dataExchange)) {
                    result = JSON.parse(data.dataExchange);
                    $("#" + form_id + " [name='pay_amount']").val(result.net_amount);
                }
            }
        });
    } else {
        $("#" + form_id + " [name='pay_amount']").val(reqAmount);
    }
});

$("form[id='zain-cash-iraq-deposit'] input[name='amount']").on('keyup change', function () {
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');
    var form_id = $(this).closest("form").attr('id');
    var depositAmount = $("#" + form_id + " [name='amount']").val();
    var fromCurrency = $("#" + form_id + " [name='from_currency']").val();
    var toCurrency = $("#" + form_id + " [name='to_currency']").val();
    var reqAmount = 0;

    if (depositAmount >= 0 && fromCurrency) {
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                _token: _token,
                'from_currency': fromCurrency,
                'to_currency': toCurrency,
                'amount': depositAmount,
                'price_type': 'Ask',
            },
            url: base_url + '/api/exchange-rate',
            success: function (data) {
                if (!$.isEmptyObject(data.dataExchange)) {
                    result = JSON.parse(data.dataExchange);
                    $("#" + form_id + " [name='pay_amount']").val(result.net_amount?.toFixed(2));
                    $("#" + form_id + " [name='exchange_rate']").val(result.exchange_rate?.toFixed(8));
                }
            }
        });
    } else {
        $("#" + form_id + " [name='exchange_rate']").val(reqAmount);
    }
});

$("form[id='zain-cash-iraq-withdraw'] input[name='amount']").on('keyup change', function () {
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');
    var form_id = $(this).closest("form").attr('id');
    var depositAmount = $("#" + form_id + " [name='amount']").val();
    var fromCurrency = $("#" + form_id + " [name='from_currency']").val();
    var toCurrency = $("#" + form_id + " [name='to_currency']").val();

    if (depositAmount >= 0 && fromCurrency) {
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                _token: _token,
                'from_currency': fromCurrency,
                'to_currency': toCurrency,
                'amount': depositAmount,
            },
            url: base_url + '/api/exchange-rate',
            success: function (data) {
                if (!$.isEmptyObject(data.dataExchange)) {
                    result = JSON.parse(data.dataExchange);
                    $("#" + form_id + " [name='rec_amount']").val(result.net_amount);
                }
            }
        });
    }
});

$("form[id='local-exchanger-transfer-deposit'], form[id='local-bangladesh-transfer-deposit'], form[id='local-egypt-transfer-deposit']")
    .find("input[name='amount'], select[name='from_currency']")
    .on('keyup change', function () {
        var base_url = $('meta[name=base-url]').attr("content");
        var _token = $('meta[name="csrf-token"]').attr('content');
        var form_id = $(this).closest("form").attr('id');
        var depositAmount = $("#" + form_id + " [name='amount']").val();

        var fromCurrency = $("#" + form_id + " [name='from_currency']").val();
        if (fromCurrency && isNumeric(fromCurrency)) {
            fromCurrency = $("#" + form_id + " [name='from_currency'] option:selected").text();
        }
        var toCurrency = $("#" + form_id + " [name='to_currency']").val();
        var reqAmount = 0;

        if (depositAmount >= 0 && fromCurrency) {
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    _token: _token,
                    'from_currency': fromCurrency,
                    'to_currency': toCurrency,
                    'amount': depositAmount,
                },
                url: base_url + '/api/exchange-rate',
                success: function (data) {
                    if (!$.isEmptyObject(data.dataExchange)) {
                        result = JSON.parse(data.dataExchange);
                        $("#" + form_id + " [name='pay_amount']").val(result.net_amount);
                    }
                }
            });
        } else {
            $("#" + form_id + " [name='pay_amount']").val(reqAmount);
        }
    });

$('body').on('change', "#expo-onboarding [name=id_type]", function () {
    var idType = $(this).val();

    if (idType == 'passport') {
        $("#expo-onboarding #display_back_id").hide();
        $("#expo-onboarding #display_front_id label[for='front_id']").text("Passport");
    } else if (idType == 'id_card') {
        $("#expo-onboarding #display_back_id").show();
        $("#expo-onboarding #display_front_id label[for='front_id']").text("Proof of Identity (Front)");
    }
});

// AJAX: deposit via m-pesapy and cellulant get exchange rate and display on deposit amount field
var timeout = null;
$(".has-live-exg-rate input[name='amount'], .has-live-exg-rate input[name='exchange-rate'], .has-live-exg-rate [name='currency']").on('keyup change', function () {
    if (timeout) {
        clearTimeout(timeout);
    }

    timeout = setTimeout(() => {
        base_url = $('meta[name=base-url]').attr("content");
        _token = $('meta[name="csrf-token"]').attr('content');
        form_id = $(this).closest("form").attr('id');

        depositAmount = $("#" + form_id + " [name='amount']").val();
        currencyElement = $("#" + form_id + " [name='currency']");
        selectedTo = currencyElement.val();
        code = document.getElementById(selectedTo);
        if (code) {
            code = code.innerHTML;
        } else {
            code = currencyElement.find("option:selected").data('code');
        }
        toCurrency = $("#" + form_id + " [name='to_currency']").val();
        reqAmount = 0;

        if (Number(depositAmount) >= 0 && depositAmount && code) {
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    _token: _token,
                    'from_currency': code,
                    'to_currency': toCurrency,
                    'amount': depositAmount,
                },
                url: base_url + '/api/exchange-rate',
                success: function (data) {
                    if (!$.isEmptyObject(data.dataExchange)) {
                        result = JSON.parse(data.dataExchange);
                        $("#" + form_id + " [name='pay_amount']").val(result.net_amount);
                    }
                }
            });
        } else {
            $("#" + form_id + " [name='pay_amount']").val(reqAmount);
        }
    }, 200);
});


// AJAX: to get metatrader account attached mam account
$("body").on('change', '#mam-detach [name=login]', function () {
    var login_id = $(this).val();
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');
    $('#mam_login').val("");
    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: _token,
            login_id: login_id,
        },
        url: base_url + '/api/get-user-attached-mam-account',
        success: function (data) {
            if (data) {
                $('#mam_login').val(data.mam_account);
            }
        }
    });
});

// AJAX: to get mam available accounts for a specific login
$("body").on('change', '#manager-mam-attach [name=login]', function () {
    var login_id = $(this).val();
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');
    $("#manager-mam-attach #mam_login").empty();
    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: _token,
            login_id: login_id,
        },
        url: base_url + '/api/get-user-login-mam-accounts',
        success: function (data) {
            if (!$.isEmptyObject(data.mam_logins)) {
                $.each(data.mam_logins, function (key, value) {
                    $("#manager-mam-attach [name='mam_login']").append('<option value=' + key + '>' + value + '</option>');
                });
            }
            $('.selectpicker').selectpicker('refresh');
        }
    });
});

//show and hide answers sections
$('body').on('change', 'input[type=radio][name=type]', function () {
    type = $(this).val();
    switch (type) {
        case "text":
            $(".answers_section").hide();
            break;
        case "number":
            $(".answers_section").hide();
            break;

        case "file":
            $(".answers_section").hide();
            $(".file_question").show();
            break;
        default:
            $(".answers_section").fadeIn();
            break;
    }
});

$('body').on('change', ".show_field", function () {
    if ($(this).is(':checked')) {
        $($(this).attr('target')).fadeIn();
    } else {
        $($(this).attr('target')).hide();
    }
});

$('#dependency-question').on('change', "#asic_question_id", function () {
    var asic_question_id = $(this).val();
    var answer_id = $(this).attr('data-answer-id');
    getAnswers(asic_question_id, answer_id);
});

$('#dependency-question').on('change', "#dependent_question_id", function () {
    var dependent_question_id = $(this).val();
    var answer_id = $(this).attr('data-answer-id');
    getDependentAnswers(dependent_question_id, answer_id);
});

$('#dependency-question').on('change', "#dependent_question_id_second", function () {
    var dependent_question_id_second = $(this).val();
    var answer_id = $(this).attr('data-answer-id');
    getDependentAnswersSecond(dependent_question_id_second, answer_id);
});

$('body').on('click', ".show_section", function () {
    $($(this).attr('target')).fadeIn();
    $('html, body').animate({
        scrollTop: $($(this).attr('target')).offset().top
    }, 'slow');
});

// add input text to custom target
$('body').on('click', ".add_new_input", function () {
    $($(this).attr('target')).append($(this).data().child);
});

//to remove row
$('body').on('click', ".remove_row", function () {
    $(this).closest('.form-group').remove();
});

$('body').on('change', "#has_deposited", function () {
    if ($(this).is(':checked')) {
        $("#deposit_amount [type='text']").prop('disabled', false);
    } else {
        $("#deposit_amount [type='text']").prop('disabled', true);
        $("#deposit_amount [type='text']").val("");
    }
});

$('body').on('change', "#switched_to_agent", function () {
    if ($(this).is(':checked')) {
        $("#switched_to_agent_div [type='text']").prop('disabled', false);
    } else {
        $("#switched_to_agent_div [type='text']").prop('disabled', true);
        $("#switched_to_agent_div [type='text']").val("");
    }
});

$('body').on('change', "#has_traded", function () {
    if ($(this).is(':checked')) {
        $("#has_traded_date [type='date']").prop('disabled', false);
    } else {
        $("#has_traded_date [type='date']").prop('disabled', true);
    }
});

$('body').on('change', "#has_withdrawal", function () {
    if ($(this).is(':checked')) {
        $("#withdraw_amount [type='text']").prop('disabled', false);
    } else {
        $("#withdraw_amount [type='text']").prop('disabled', true);
        $("#withdraw_amount [type='text']").val("");
    }
});

$('body').on('change', "#in_active_application", function () {
    if ($(this).is(':checked')) {
        $("#in_active_application_date").prop('disabled', false);
    } else {
        $("#in_active_application_date").prop('disabled', true);
        $("#in_active_application_date").val("");
    }
});

$('.data-counter').each(function () {
    var $this = $(this),
        countTo = $this.attr('data-count');
    $({
        countNum: $this.text()
    }).animate({
        countNum: countTo
    }, {
        duration: 1500,
        easing: 'linear',
        step: function () {
            $this.text(Math.floor(this.countNum));
        },
        complete: function () {
            $this.text(this.countNum);
        }
    });
});

$("#ticket_tags").on('change', function () {
    var ticket_id = $("input[name=ticket_id]").val();
    var ticket_tag_id = $(this).val();

    var baseURL = $("meta[name= base-url]").attr("content");
    $.ajax({
        type: "POST",
        dataType: "json",
        data: {
            ticket_id: ticket_id,
            ticket_tag_id: ticket_tag_id
        },
        url: baseURL + '/api/add-ticket-tags',
        success: function (data) {
        }
    });
});

$("[name*=symbol_id].ajax-selectpicker").selectpicker().ajaxSelectPicker({
    values: "a, b, c",
    preserveSelected: false,
    ajax: {
        url: $('meta[name=base-url]').attr("content") + '/api/get-symbols',
        type: "GET",
        dataType: "json",
        data: {
            name: "{{{q}}}",
            _token: $('meta[name="csrf-token"]').attr('content')
        }
    },
    log: 3,
    preprocessData: function (data) {
        var i, l = data.length,
            array = [];
        if (l) {
            for (i = 0; i < l; i++) {
                array.push($.extend(true, data[i], {
                    text: data[i].name,
                    value: data[i].id,
                }));
            }
        }
    }
});

$(".enroll-promotion").submit(function (e) {
    e.preventDefault();
    $('.enroll-promotion input').removeClass('has-error');
    $.ajax({
        type: 'POST',
        url: $(this).attr('action'),
        data: $(this).serialize(),
        success: function (response) {
            location.reload(true);
        },
        error: function (response) {
            if (response.responseJSON.errors) {
                $.each(response.responseJSON.errors, function (key, value) {
                    $("." + key).addClass('has-error');
                });
            }
        },
    });
});

$('.promotion_platform').on('change', function () {
    var selectedPromotionID = $(this).attr('id');
    var selectedPlatformID = $(this).val();
    var base_url = $('meta[name=base-url]').attr("content");
    var group = $("#mt_group_id_" + selectedPromotionID);

    $.ajax({
        type: 'GET',
        data: {
            promotion: selectedPromotionID,
            platform: selectedPlatformID
        },
        url: base_url + '/api/user-promotions-groups',
        success: function (response) {
            if (response.success) {
                group.empty()
                $.each(response.groups, function (key, value) {
                    group.append('<option ' + ' value=' + key + '>' + value + '</option>');
                });
                group.selectpicker('refresh');
            }
        }
    });
});


$(".check-email").on("click", function (event) {
    event.preventDefault();
    var email = $('#email').val();
    if (email.length == 0) {
        $('#email').addClass('has-error');
    }
    $.ajax({
        type: 'GET',
        url: $('meta[name=base-url]').attr("content") + '/api/check-email',
        data: {
            email: email
        },
        success: function (response) {
            if (response !== false && response !== null && typeof response === 'string' && response.trim() !== '') {
                $('.username-block').css({ display: "block" });
                $('.validation-email').css({ display: "none" });
                $('.username-label').val(response);
                $('.exchange').removeClass('disabled');
            } else {
                $('.username-form-group').addClass('has-error');
                $('.validation-email').css({ display: "block" });
                $('.username-block').css({ display: "none" });
                $('.exchange').addClass('disabled');
            }
        },
        error: function (response) {

        },
    });
});

$("#webinar-feedback input[name='rate']").change(function () {
    let active = $(this).data().active;
    $('i').addClass('text-secondary');
    $(this).parent().find('i').removeClass('text-secondary');
    $(this).parent().find('i').addClass(active);
});

// show non retainable comments
$("body").on('change', 'select[name=archive_retainable]', function () {
    if ($(this).val() == '0') {
        $("#archived-tags").show();
        var base_url = $('meta[name=base-url]').attr("content");
        var _token = $('meta[name="csrf-token"]').attr('content');

        $.ajax({
            type: "GET",
            dataType: 'json',
            data: {
                _token: _token,
            },
            url: base_url + '/api/get-archived-tags',
            success: function (data) {
                $("#archived-tags-select").empty();
                if (!$.isEmptyObject(data.tags)) {
                    $.each(data.tags, function (key, value) {
                        $("#archived-tags-select").append('<option value=' + key + '>' + value + '</option>');
                    });
                    $("#archived-tags-select").append('<option value="other">Other</option>');
                }
                $('.selectpicker').selectpicker('refresh');
            }
        });
    } else {
        $('#archived-tags').hide();
    }
});

//if tag is other show comment field for archived
$("body").on('change', 'select[name=archived_tags_select]', function () {
    var tag_id = $(this).val();

    if (tag_id == 'other') {
        $("#show-archived-comment").show();
    } else {
        $("#show-archived-comment").hide();
    }
});

//if tag is other show comment field for disabled
$("body").on('change', 'select[name=disabled_tags_select]', function () {
    var tag_id = $(this).val();

    if (tag_id == 'other') {
        $("#show-disabled-comment").show();
    } else {
        $("#show-disabled-comment").hide();
    }
});

// store archived application
$('body').on('submit', "#store-archive-app", function () {
    event.preventDefault();
    var _token = $('meta[name="csrf-token"]').attr('content');
    var base_url = $('meta[name=base-url]').attr("content");
    var AppId = $("#archive-app-modal input[name=app_id]").attr('value');

    var reason = $('select[name=archive_reason] option').filter(':selected').val();
    var retainable = $('select[name=archive_retainable] option').filter(':selected').val();
    var tag = '';
    var comment = $('#comment').val();

    if (retainable == '0') {
        tag = $('select[name=archived_tags_select] option').filter(':selected').val();
    } else {
        tag = null;
    }

    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: _token,
            'app_id': AppId,
            'by_request': reason,
            'retainable': retainable,
            'application_status_tag_id': tag,
            'comment': comment,
            beforeSend: function () {
                $(document).find('span.help-block').text('');
                $(document).find('.has-error').removeClass('has-error');
            },
        },
        url: base_url + '/api/store-archive-app',
        success: function (data) {
            if (data.success == false) {
                $.each(data.validation_errors, function (prefix, val) {
                    $('span.' + prefix + '_error').text(val[0]);
                    $('.' + prefix).parent().addClass('has-error')
                });
            } else if (data.success == true) {
                $('#archived-successfully').show();
                location.reload(true);
            }
        }
    });
});

// store disabled application
$('body').on('submit', "#store-disable-app", function () {
    event.preventDefault();
    var _token = $('meta[name="csrf-token"]').attr('content');
    var base_url = $('meta[name=base-url]').attr("content");
    var AppId = $("#disable-app-modal input[name=app_id]").attr('value');
    var tag = $('select[name=disabled_tags_select] option').filter(':selected').val();
    var comment = $('#disable-comment').val();

    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: _token,
            'app_id': AppId,
            'application_status_tag_id': tag,
            'comment': comment,
            beforeSend: function () {
                $(document).find('span.help-block').text('');
                $(document).find('.has-error').removeClass('has-error');
            },
        },
        url: base_url + '/api/store-disable-app',
        success: function (data) {
            if (data.success == false) {
                $.each(data.validation_errors, function (prefix, val) {
                    $('span.' + prefix + '_error').text(val[0]);
                    $('.' + prefix).parent().addClass('has-error')
                });
            } else {
                $('#disabled-successfully').show();
                location.reload(true);
            }
        }
    });
});

$("body").on('change', '#email_tag_type', function () {
    var type = $('#type').val();
    var baseUrl = $('meta[name=base-url]').attr('content');
    var email_id = $('#email_id').val();
    var endpoint = '';
    var default_selected = $('[name=selected_type_id]').val();

    switch (type) {
        case 'order':
            endpoint = '/api/get-email-order-type';
            break;
        case 'transaction':
            endpoint = '/api/get-email-transaction-type';
            break;
        case 'ticket':
            endpoint = '/api/get-email-ticket-subject';
            break;
        default:
            $('#types').hide();
            $("#type_select").empty();
            return;
    }

    $('#types').show();

    $.ajax({
        type: 'GET',
        dataType: 'json',
        data: {
            email_id: email_id
        },
        url: baseUrl + endpoint,
        success: function (data) {
            if (!$.isEmptyObject(data)) {
                $("#type_select").children('option:not(:first)').remove();

                $.each(data.types, function (key, value) {
                    var is_default = default_selected == key;
                    var newOption = new Option(value, key, is_default, is_default);
                    $("#type_select").append(newOption);
                });

                $('#type_select').selectpicker('refresh');
            }
        },
    });
});

$("body").on('change', '[type=radio][name=notify_margin_call]', function () {
    var check_status = $("[name=notify_margin_call]:checked").val();
    if (check_status == 1) {
        $('#margin-level-type-div').show();
    } else if (check_status == 0) {
        $('#margin-level-type-div').hide();
        $('#margin-fixed-div').hide();
        $('#margin-level-div').hide();
    }
});

$("body").on('change', '[type=radio][name=execution_type]', function () {
    var check_execution = $("[name=execution_type]:checked").val();
    if (check_execution == 'request') {
        $('#request_upload_document_id').show();
    } else if (check_execution == 'instant') {
        $('#request_upload_document_id').hide();
    }
});

$("body").on('change', '[type=radio][name=margin_level_type]', function () {
    var check_status = $("[name=margin_level_type]:checked").val();
    if (check_status == 'percentage') {
        $('#margin-level-div').show();
        $('#margin-fixed-div').hide();

    } else if (check_status == 'fixed') {
        $('#margin-fixed-div').show();
        $('#margin-level-div').hide();
    }
});

$('#user-request-call #requested_date').on('dp.change', function (e) {
    var date = $('#requested_date').val();
    var timezone = $('#user_timezone').val();
    $.ajax({
        type: 'POST',
        data: {
            date: date,
            timezone: timezone
        },
        dataType: 'json',
        url: $('meta[name=base-url]').attr("content") + '/api/get-schedule',
        success: function (response) {
            var len = response.length;
            $("#request_time").empty();
            for (var i = 0; i < len; i++) {
                var id = response[i]['time'];
                var name = response[i]['time'];

                if (response[i]['status'] == '0') {
                    $("#request_time").append("<option value='" + id + "'>" + name + "</option>");
                } else {
                    $("#request_time").append("<option disabled class='danger-border' value='" + id + "'>" + name + "</option>");
                }

                $("#request_time").selectpicker('refresh');
            }
        }
    });
});

$("[name=application_id].ajax-selectpicker").selectpicker().ajaxSelectPicker({
    values: "a, b, c",
    preserveSelected: false,
    ajax: {
        url: $('meta[name=base-url]').attr("content") + '/api/get-applications',
        type: "GET",
        dataType: "json",
        data: {
            name: "{{{q}}}",
            _token: $('meta[name="csrf-token"]').attr('content')
        }
    },
    log: 3,
    preprocessData: function (data) {
        var i, l = data.length,
            array = [];
        if (l) {
            for (i = 0; i < l; i++) {
                array.push($.extend(true, data[i], {
                    text: data[i].email + ": " + data[i].name,
                    value: data[i].id,
                }));
            }
        }
    }
});

$('#commentArea').on('change keyup keydown', () => {
    if ($('#commentArea').val().length == 0) {
        $('#actionTypeSetter').val('comment');
    }
});

$('#webinar-new-user input[type=radio][name=user_type]').on('change', function () {
    var type = $("#webinar-new-user input[type=radio][name=user_type]:checked").val()
    switch (type) {
        case "exists":
            $("#exists_user_data").show();
            $("#guest_user_data").hide();
            break;
        case "guest":
            $("#guest_user_data").show();
            $("#exists_user_data").hide();
            break;
    }
});

$('#internal_transactions #post_transaction').on('change', function () {
    var is_post = $('#post_transaction').prop('checked');
    if (is_post) {
        $('#reference_number').show();
    } else {
        $('#reference_number').hide();
    }
});

$('.currencySelected').on('change', () => {
    let value = $('.currencySelected').selectpicker('val');
    $('.BankSelect').val('');
    $('.BankSelect').selectpicker('refresh');
    $('.generatedCountries').remove();
    if (window.pay_retailers[value]) {
        $('.pay_retailer_country').removeClass('hidden');
        let countries = window.pay_retailers[value];
        Object.keys(countries).map(country => $('select.countrySelect').append("<option class='generatedCountries' value='" + country + "'>" + window.countries[country] + " </option>"));
        $('.selectpicker').selectpicker('refresh');
        return window.pay_retailers[value];
    }
    $('.pay_retailer_country').addClass('hidden');
    $('.pay_retailer_bank_name').addClass('hidden');
    $('.countrySelect').val('');
    $('.currencySelected').val('');
    $('.selectpicker').selectpicker('refresh');
});

$('.pay_retailer_country').on('change', () => {
    let currencyValue = $('.currencySelected').selectpicker('val');
    let countryValue = $('.countrySelect').selectpicker('val');
    $('.generatedBanks').remove();

    if (window.pay_retailers[currencyValue]) {
        $('.pay_retailer_bank_name').removeClass('hidden');
        let countries = window.pay_retailers[currencyValue];
        let banks = countries[countryValue];
        banks?.map(bank => $('select.BankSelect').append("<option class='generatedBanks' value='" + bank.code + "'>" + bank.name + " </option>"));
        $('.selectpicker').selectpicker('refresh');
        $('.BankSelect').selectpicker('refresh');
        return null;
    }

    $('.pay_retailer_bank_name').addClass('hidden');
    $('.pay_retailer_country').addClass('hidden');
    $('.selectpicker').selectpicker('refresh');
    $('.BankSelect').selectpicker('refresh');
});

$('body').on('submit', "#store-new-license-confirmation", function (e) {
    e.preventDefault();
    var _token = $('meta[name="csrf-token"]').attr('content');
    var base_url = $('meta[name=base-url]').attr("content");

    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: _token,
        },
        url: base_url + '/api/store-license-confirmation',
        success: function (data) {
            if (data.success == true) {
                $('#confirm-new-license-modal').modal('hide');
            }
        }
    });
});

$('#country_select, #cellulant_country_id').on('change', function () {
    checkWireTransferRequired();
});

$("#withdraw_option, #country_select, #cellulant_country_id").on('change', function () {
    var country_id;
    if ($("#country_select:visible").length) {
        country_id = $("#country_select").selectpicker('val');
    } else {
        country_id = $('#cellulant_country_id').selectpicker('val');
    }

    var withdraw_option = $("input[name=withdraw_option]:checked").val();

    if (country_id && withdraw_option) {
        $('.not_cellulant').hide();

        switch (withdraw_option) {
            case '1': // bank
                $('#mobile_provider').hide();
                $('#currency_id').show();
                $('#beneficiary_name').show();
                $('#bank_name').show();
                $('#account_number_input').show();
                $('.mobile_number').hide();
                $('.req-if-bank').show();
                $("input[name=account_number]").attr("placeholder", "Account Number").blur();

                // ajax to get bank names per country
                countryBanks(country_id);
                break;
            case '2': // mobile
                $('#currency_id').hide();
                $('#mobile_provider').show();
                $('#beneficiary_name').hide();
                $('#bank_name').hide();
                $('#account_number_input').show();
                $('.mobile_number').show();
                $('.req-if-bank').hide();
                $("input[name=account_number]").attr("placeholder", "Mobile Number").blur();
                // ajax to get bank names per country
                mobileProvider(country_id);
                break;
        }
    }
});

$('#create-sales-bulk-assign').on('change', function () {
    var base_url = $('meta[name=base-url]').attr("content");
    var formData = $(this).serialize();

    $.ajax({
        type: "POST",
        _token: $('meta[name="csrf-token"]').attr('content'),
        dataType: 'json',
        data: formData,
        url: base_url + '/api/bulk-assign',
        success: function (data) {
            $('#create-sales-bulk-assign #matches').empty().append(data);
            if (data == 0) {
                $('#create-sales-bulk-assign [type=submit]').attr('disabled', true);
            } else {
                $('#create-sales-bulk-assign [type=submit]').attr('disabled', false);
            }
        }
    });
});

$('.site-banking-details [name=type]').on('change', function () {
    type = this.value;
    $('.site-banking-details .cliq_type').hide();
    $('.site-banking-details .required-if-bank').hide();
    $('.site-banking-details .beneficiary_name').hide();
    $('.site-banking-details .required-if-exchange').hide();

    if (type.includes('bank') || type.includes('business_bank')) {
        $('.site-banking-details .required-if-bank').show();
        $('.site-banking-details .beneficiary_name').show();
    } else if (type == 'exchange') {
        $('.site-banking-details .required-if-exchange').show();
    } else if (type == 'cliq') {
        $('.site-banking-details .cliq_type').show();
    }
});

$('#buttonCheckIban').on('click', function () {
    var iban = $('input[name=iban]').val();
    if (iban == '') {
        return false;
    }

    var base_url = $('meta[name=base-url]').attr("content");

    $.ajax({
        type: 'GET',
        data: {
            iban: iban
        },
        url: base_url + '/api/check-iban',
        success: function (response) {
            if (response.success) {
                text = '';
                if (response.valid) {
                    data = response.data
                    $('input[name=iban]').attr('style', 'border:1px solid green')
                    text += '<p><b>IBAN is valid</b></p>';
                    if (data.swift != undefined) {
                        text += '<p>Bank Name : ' + data.swift.bank.name + ' </p>';
                        text += '<p>Bank Country : ' + data.swift.country.name + ' </p>';
                        text += '<p>Bank City : ' + data.swift.city.name + ' </p>';
                        text += '<p>Bank Address : ' + data.swift.address + ' </p>';
                    }
                } else {
                    $('input[name=iban]').attr('style', 'border:1px solid red')
                    text = 'IBAN is not valid!<br/>';
                }

                $("#ibanInformation").slideDown();

                $('#ibanInformation').html(text)
            }
        }
    });
});

$('#buttonCheckSwift').on('click', function () {
    var swift_code = $('input[name=swift_code]').val();
    if (swift_code == '') {
        return false;
    }

    var base_url = $('meta[name=base-url]').attr("content");

    $.ajax({
        type: 'GET',
        data: {
            swift_code: swift_code
        },
        url: base_url + '/api/check-swift',
        success: function (response) {
            if (response.success) {
                text = '';
                if (response.valid) {
                    data = response.data
                    $('input[name=swift_code]').attr('style', 'border:1px solid green')
                    text += '<p><b>Swift code is valid</b></p>';
                    if (data != undefined) {
                        text += '<p>Bank Name : ' + data.bank.name + ' </p>';
                        text += '<p>Bank Code : ' + data.bank.code + ' </p>';
                        text += '<p>Bank Country : ' + data.country.name + ' </p>';
                        text += '<p>Bank City : ' + data.city.name + ' </p>';
                        text += '<p>Bank Address : ' + data.address + ' </p>';
                        text += '<p>Postcode : ' + data.postcode + ' </p>';
                    }
                } else {
                    $('input[name=swift_code]').attr('style', 'border:1px solid red')
                    text = 'Swift code is not valid!<br/>';
                }

                $("#swiftInformation").slideDown();

                $('#swiftInformation').html(text)
            }
        }
    });
});

$("#mt-groups-form [name=account_type]").on("change", function () {
    if ($(this).val() == "demo") {
        $(".demo-group-container").show();
        $(".real-group-container").hide();
    } else {
        $(".demo-group-container").hide();
        $(".real-group-container").show();
    }
});

$("#mt-groups-form [name=mt_group_spec_id]").on("change", function () {
    if ($(this).val() == "") {
        $("#mt_account_id").show();
    } else {
        $("#mt_account_id").hide();
    }
});

$("#mt-groups-form [name=first_free_trader]").on("change", function () {
    if ($(this).val() === "1" && $(this).is(":checked")) {
        $("#zero_risk_free_cutoff_date_div").show();
    } else {
        $("#zero_risk_free_cutoff_date_div").hide();
    }
});

$("#migrate-app-available-groups [name=options]").on("change", function () {
    // options are add, delete, migrate
    if ($(this).is(':checked')) {
        if ($(this).val() == "migrate") {
            $("#migrate-app-available-groups .to_mt_group_id").show();
        } else {
            $("#migrate-app-available-groups .to_mt_group_id").hide();
        }
    }
});

$('#app_offer_id').on('change', function () {
    var base_url = $('meta[name=base-url]').attr("content");
    var app_offer_id = $(this).val();
    var application_id = $('#application_id').val();
    $.ajax({
        type: "GET",
        dataType: 'json',
        data: {
            app_offer_id: app_offer_id,
            application_id: application_id
        },
        url: base_url + '/api/get-app-offer-scenario-groups',
        success: function (data) {
            $("#app_offer_scenario_group_id").empty()
            $.each(data.scenarios, function (key, value) {
                $("#app_offer_scenario_group_id").append('<option ' + ' value=' + key + '>' + value + '</option>');
            });
            $('#app_offer_scenario_group_id').selectpicker('refresh');
        }
    });
});

$("input[name=portal_type]").on("change", function () {
    selected_value = $("input[name='portal_type']:checked").val();

    switch (selected_value) {
        case 'ingot':
            $('#ingot_portal').show();
            $('#cellxpert_portal').hide();
            break;

        case 'cellxpert':
            $('#ingot_portal').hide();
            $('#cellxpert_portal').show();
            break;
    }
});

$('#cellxpert_currency').change(function () {
    let order_id = $("[name='order_id']").val();
    let base_url = $('meta[name=base-url]').attr("content");
    let currency = $(this).find(':selected').val();

    $('#cellXpert_mt_group').empty();
    $('.selectpicker').selectpicker('refresh');

    if (currency) {
        $("#enabled_groups").show();

        $.ajax({
            type: "get",
            data: {
                currency_id: currency,
                order_id: order_id
            },
            dataType: 'json',
            url: base_url + '/api/get-mt-groups-list-per-currency',
            success: function (data) {

                $.each(data.mt_groups, function (key, value) {
                    let selected = null;
                    if (jQuery.inArray(key, data.selected_mt_groups) !== -1) {
                        selected = 'selected';
                    }
                    $("#cellXpert_mt_group").append('<option ' + selected + ' value=' + key + '>' + value + '</option>');
                });
                $('#cellXpert_mt_group').selectpicker('refresh');
            }
        });
    }
});

$('.wysiwyg.font-calibri').summernote('fontName', 'Calibri');

$('#edit-account-form input[name="should_create_version"]').on('change', function () {
    if ($(this).is(':checked')) {
        $('#account_form_changes_description').show();
        $('#version_filters_app_types').show();
    } else {
        $('#account_form_changes_description').hide();
        $('#version_filters_app_types').hide();
    }
});

$(window).on('load', function () {
    changeKycFormState();

    if ($("#legal-versions-modal").length != 0) {

        var _token = $('meta[name="csrf-token"]').attr('content');
        var base_url = $('meta[name=base-url]').attr("content");
        var locale = $('meta[name=locale]').attr("content");

        $.ajax({
            type: "GET",
            dataType: 'json',
            data: {
                _token: _token,
                language: locale
            },
            url: base_url + '/api/get-account-form-versions',
            success: function (data) {
                if (data.success == true) {
                    var forms = data.forms;
                    if (forms.length == 0) {
                        return;
                    }

                    $('.account-form-name').text(forms[0].name);
                    $('#account-form-version-id').val(forms[0].id);
                    $('#account-form-link').attr('href', forms[0].new_file);
                    if (forms[0].changes_description !== null) {
                        $('#changes-description').show();
                        $('#changes-description')
                            .html("<i>" + forms[0].changes_description + "</i>");
                    } else {
                        $('#changes-description').hide();
                    }
                }
            }
        });
    }
});

$('body').on('submit', "#store-account-form-acceptance", function (e) {
    e.preventDefault();
    var _token = $('meta[name="csrf-token"]').attr('content');
    var base_url = $('meta[name=base-url]').attr("content");
    var account_form_version_id = $('#account-form-version-id').val();

    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: _token,
            account_form_version_id: account_form_version_id
        },
        url: base_url + '/api/store-account-form-acceptance',
        success: function (data) {
            if (data.success == true) {
                $('#legal-versions-modal').modal('hide');
            }
        }
    });
});

// if user changed, reset all users data
$("#create-transactions [name=user_id]").on('change', function () {
    $('#transaction_type option:selected').val("");
    $('#req_currency').empty();
    $('#app_payment_id').empty();
    $('#account_number').empty();
    $('#mt_account_id').empty();
    $('#receiver_account').empty();
    $('.selectpicker').selectpicker('refresh');
});

// if transaction type changed
$("#create-transactions [name=transaction_type]").on('change', function () {
    var transaction_type = $(this).val();
    var _token = $('meta[name="csrf-token"]').attr('content');
    var base_url = $('meta[name=base-url]').attr("content");
    var user_id = $('#create-transactions [name=user_id]').val()
    var payment_id = $('#app_payment_id').val(); // payment method

    // get the available currencies based on the user wallet
    if (!payment_id && user_id) {
        $('#req_currency').empty();

        $.ajax({
            type: "GET",
            dataType: 'json',
            data: {
                _token: _token
            },
            url: base_url + '/api/get-user-account-currency/' + user_id,
            success: function (data) {
                if (!$.isEmptyObject(data)) {
                    $("#req_currency").prepend("<option disabled value=''>Currency</option>").val('');
                    if (data.currencies) {
                        $.each(data.currencies, function (id, code) {
                            $("#req_currency").append('<option value=' + id + '>' + code + '</option>');
                        });
                    } else if (data.currency) {
                        $("#req_currency").append('<option value=' + data.currency.id + '>' + data.currency.code + '</option>');
                    }

                    $('#req_currency_wrapper').show();
                    $('#req_currency').selectpicker('refresh');
                } else {
                    $('#req_currency_wrapper').hide();
                }
            }
        });
    }

    // show/hide fields based on transaction type
    if (transaction_type) {
        $('#accounts_number').hide();
        $('#req_currency').empty();
        $('#req_currency_wrapper').hide();
        $('#app_payment_id').empty();
        $('#payment_gateways').hide();
        $("#account_number").empty();
        $('#rec_mt_account').hide();
        $('#mt_account_id').empty();
        $('#receiver_account').hide();
        $('#receiver_account').empty();

        if ($.inArray(transaction_type, [
            "Client Withdraw to Wallet", "Client Deposit from Wallet"
        ]) !== -1) {
            $('#receiver_account').show();
            $('#req_currency_wrapper').show();
            getUserMtAccounts();
        } else if ($.inArray(transaction_type, [
            "Re Fund", "Bonus", "Commission"
        ]) !== -1) {
            $('#req_currency_wrapper').show();
        } else if ($.inArray(transaction_type, [
            "Held",
        ]) !== -1) {
            $('#rec_mt_account').hide();
            $('#receiver_account').hide();
            $('#mt_account_id').hide();
            $('#req_currency_wrapper').hide();
            $('#app_payment_id').empty();
            $('#payment_gateways').hide();
        } else if ($.inArray(transaction_type, [
            "Transfer from MT to Wallet",
        ]) !== -1) {
            $('#req_currency_wrapper').show();
        } else {
            $('#receiver_account').hide();
        }

        // get the available payment methods based on the transaction type
        if (user_id) {
            $.ajax({
                type: "GET",
                dataType: 'json',
                data: {
                    transaction_type: transaction_type
                },
                url: base_url + '/api/get-user-payment-gateways-with-details/' + user_id,
                success: function (data) {
                    var show_rec_accounts = false;

                    if (data.is_wallet_transaction) {
                        if (!data.is_agent_transaction) {
                            show_rec_accounts = true;
                        }
                    } else if (data.is_agent_transaction) {
                        show_rec_accounts = false;
                        $('#payment_gateways').hide();
                    } else if (transaction_type == 'Held') {
                        $('#payment_gateways').hide();
                    } else {
                        $('#payment_gateways').show();
                        $('#app_payment_id').empty();

                        if (!$.isEmptyObject(data.payments)) {
                            $("#app_payment_id").prepend("<option disabled value=''>Payment Method</option>").val('');
                            $.each(data.payments, function (payment_id, payment_name) {
                                $("#app_payment_id").append('<option value=' + payment_id + '>' + payment_name + '</option>');
                            });

                            $('#app_payment_id').selectpicker('refresh');
                        }

                        if ($.isEmptyObject(data.wallet) && (!data.is_agent_transaction) && transaction_type != 'Held') {
                            show_rec_accounts = true;
                        }
                    }

                    if (!data.wallet) {
                        show_rec_accounts = true;
                    }

                    if (data.mt_rec_accounts && show_rec_accounts) {
                        $('#rec_mt_account').show();
                        $("#mt_account_id").prepend("<option disabled value=''>Receiver Account</option>").val('');
                        $.each(data.mt_rec_accounts, function (account_id, account_number) {
                            $("#mt_account_id").append('<option value=' + account_id + '>' + account_number + '</option>');
                        });
                        $('#mt_account_id').selectpicker('refresh');
                        $('#rec_mt_account').selectpicker('refresh');
                    }
                }
            });
        }
    }
});

// get the available currencies based on the payment method
$("#create-transactions [name=app_payment_id]").on('change', function () {
    var user_id = $('#create-transactions [name=user_id]').val()
    var payment_id = $(this).val();
    var base_url = $('meta[name=base-url]').attr("content");
    var transaction_type = $('#create-transactions [name=transaction_type]').val()

    // reset and display the required fields
    $("#account_number").empty();
    $('#req_currency').empty();

    if (user_id && payment_id && transaction_type) {
        $.ajax({
            type: "GET",
            dataType: "json",
            data: {
                transaction_type: transaction_type
            },
            url: base_url + '/api/get-user-accounts-with-currency/' + payment_id + '/' + user_id,
            success: function (data) {
                if (!$.isEmptyObject(data)) {
                    $('#accounts_number').show();
                    $('#req_currency_wrapper').show();
                    $('#tx_hash').show();

                    $("#account_number").prepend("<option disabled value=''>Account Number</option>").val('');
                    $.each(data.accounts, function (key, account_number) {
                        $("#account_number").append('<option value=' + key + '>' + account_number + '</option>');
                    });
                    $('#account_number').selectpicker('refresh');

                    $("#req_currency").prepend("<option disabled value=''>Currency</option>").val('');
                    if (data.currencies) {
                        $.each(data.currencies, function (id, code) {
                            $("#req_currency").append('<option value=' + id + '>' + code + '</option>');
                        });
                    } else if (data.currency) {
                        $("#req_currency").append('<option value=' + data.currency.id + '>' + data.currency.code + '</option>');
                    }
                    $('#req_currency').selectpicker('refresh');
                } else {
                    $('#accounts_number').hide();
                    $('#req_currency_wrapper').hide();
                    $('#tx_hash').hide();
                }
            }
        })
    } else {
        $('#accounts_number').hide();
        $('#req_currency_wrapper').hide();
        $('#tx_hash').hide();
    }
});

$("#create-transactions [name=user_id]").on('change', function () {
    user_id = $(this).val();
    var base_url = $('meta[name=base-url]').attr("content");
    var transactionType = $("#transaction_type");

    transactionType.empty();

    if (user_id) {
        $.ajax({
            type: "GET",
            dataType: "json",
            url: base_url + '/api/get-transaction-types/' + user_id,
            success: function (data) {
                if (!$.isEmptyObject(data)) {
                    $.each(data, function (key, transaction_type) {
                        transactionType.append('<option value=' + key + '>' + transaction_type + '</option>');
                    });
                }
                transactionType.selectpicker('refresh');
            }
        });
    }

    transactionType.selectpicker('refresh');
});

$('#resend-opt-button').on('click', function (event) {
    // send ajax request to resend otp
    event.preventDefault();
    const _token = $('meta[name="csrf-token"]').attr('content');
    const base_url = $('meta[name=base-url]').attr("content");

    $(this).addClass('disabled');
    $(this).find('.spinner-border').removeClass('d-none');

    $.ajax({
        type: "GET",
        dataType: 'json',
        data: {
            _token: _token,
        },
        url: base_url + '/api/resend-verify-otp-code',
        success: function (data) {
            if (data.success) {
                $('#resent-opt-status').addClass('alert-success').removeClass('d-none').text(data.message);
            }
        },
        error: function (data) {
            let message = data.message;

            if (!message) {
                message = 'Something went wrong. Please try again later.';
            }

            $('#resent-opt-status').addClass('alert-danger').removeClass('d-none').text(message);
        },
        complete: function () {
            $('#resend-opt-button').find('.spinner-border').addClass('d-none');

        }
    });

    setTimeout(() => {
        $('#resent-opt-status').addClass('d-none').text('');
        $(this).removeClass('disabled');
    }, 12000);
});

$("body").on('click', '.missing-transaction-dialog', function (event) {
    event.preventDefault()
    var model_id = 'wallet-dailies-modal';
    $("#" + model_id + " [name=application_id]").val($(this).data("application_id"));
    $("#" + model_id + " [name=ticket_number]").val($(this).data("ticket_id"));
    $("#" + model_id + " [name=created_at]").val($(this).data("date"));
    $("#" + model_id + " [name=amount]").val($(this).data("amount"));
    $("#" + model_id + " [name=currency]").val($(this).data("currency"));
    $("#" + model_id).modal('show');
});

$('#return-invoice-form input[type=text][name=quantity]').on('change', function () {
    var quantity = $(this).val();
    var price = $('#return-invoice-form input[type=text][name=unit_price]').val();

    var total = quantity * price;
    $('#return-invoice-form input[type=text][name=amount]').val(total.toFixed(4));
});

$('#request-ingot-card select[name="nationality"]').on('change', function () {
    nationality = $(this).find(':selected').data('country-code');
    if (nationality != undefined) {
        isJordanianCitizen = (nationality === 'JO');
        if (isJordanianCitizen) {
            $('.street_card').hide();
            $('.building_card').hide();
        } else {
            $('.street_card').show();
            $('.building_card').show();
        }
        $(".national_number_title").toggle(isJordanianCitizen);
        $(".passport_number_title").toggle(!isJordanianCitizen);
    }
});

$('#asic-answer-form input[name="is_selected"]').on('change', function () {
    const isChecked = $('#asic-answer-form input[name="is_selected"]').is(':checked');
    if (isChecked) {
        $(".select_question_id").show();
        $(".select_answer_id").show();
    } else {
        $(".select_question_id").hide();
        $(".select_answer_id").hide();
    }
});

$('#asic-answer-form #select_question_id').on('change', function () {
    var select_question_id = $(this).val();
    var answer_id = $(this).attr('data-answer-id');

    getAnswers(select_question_id, answer_id);
});

$('#fawrypay-deposit').on('submit', function (e) {
    e.preventDefault();

    const form = $(this);
    const formData = form.serialize();

    form.find('.has-error').removeClass('has-error');
    form.find('.help-block').text('').hide();

    $.ajax({
        url: form.attr('action'),
        method: form.attr('method'),
        data: formData,
        success: function (response) {
            if (response.success) {
                fawryCheckout(response.data);
            }
        },
        error: function (xhr) {
            const errors = xhr.responseJSON?.errors;

            if (errors) {
                $.each(errors, function (field, messages) {
                    const input = form.find(`[name="${field}"]`);
                    const errorSpan = form.find(`[data-error-for="${field}"]`);
                    input.closest('.form-group').addClass('has-error');
                    errorSpan.text(messages[0]).show();
                });
            }
        }
    });
});

function fawryCheckout(data) {
    var locale = $('meta[name=locale]').attr("content");
    const configuration = {
        locale: locale,
        mode: DISPLAY_MODE.SEPARATED,
    };
    FawryPay.checkout(data, configuration);
}

function getDailyProduct() {
    var base_url = $('meta[name=base-url]').attr("content");
    var risk_kpi_date = $("input[name=risk_kpi_date]").val();

    $.ajax({
        type: "get",
        data: {
            risk_kpi_date: risk_kpi_date,
        },
        dataType: 'json',
        url: base_url + '/api/get-daily-product-kpi',

        beforeSend: function () {
            $('#daily-product-kpi').block({
                message: 'Please wait..',
                overlayCSS: {
                    backgroundColor: 'transparent',
                    cursor: 'wait',
                    top: 0
                },
                css: {
                    border: 0,
                    padding: 0,
                    margin: "auto",
                    backgroundColor: 'none',
                    position: 'relative',
                    top: 0,
                    color: "#dc3545"

                }
            });
        },
        success: function (data) {
            if (data) {
                $('#daily-product-kpi').html(data.view)
                if ($("#daily-product-kpi").length != 0) {
                    $('#daily-product-kpi-note').html(data.note)
                    $('#daily-product-footer').show();
                }
            }
        }
    });

};

function getWeeklyProduct() {
    var base_url = $('meta[name=base-url]').attr("content");
    var risk_kpi_date = $("input[name=risk_kpi_date]").val();

    $.ajax({
        type: "get",
        data: {
            risk_kpi_date: risk_kpi_date,
        },
        dataType: 'json',
        url: base_url + '/api/get-weekly-product-kpi',

        beforeSend: function () {
            $('#weekly-product-kpi').block({
                message: 'Please wait..',
                overlayCSS: {
                    backgroundColor: 'transparent',
                    cursor: 'wait',
                    top: 0
                },
                css: {
                    border: 0,
                    padding: 0,
                    margin: "auto",
                    backgroundColor: 'none',
                    position: 'relative',
                    top: 0,
                    color: "#dc3545"

                }
            });
        },
        success: function (data) {
            if (data) {
                $('#weekly-product-kpi').html(data.view)
                if ($("#weekly-product-kpi").length != 0) {
                    $('#weekly-product-kpi-note').html(data.note)
                    $('#weekly-product-footer').show();
                }
            }
        }
    });
};

function resetLoadingButton() {
    $(".btn-loading").removeClass("disabled");
}

function updateAutochartistUrl(isDarkMode) {
    var autochartistFrame = $("iframe[src*='component.autochartist.com']");
    if (autochartistFrame.length) {
        var currentUrl = autochartistFrame.attr("src");
        var newUrl = currentUrl.replace(/&style=ds/g, "");

        if (isDarkMode) {
            newUrl += "&style=ds";
        }

        autochartistFrame.attr("src", newUrl);
    }
}

function getMonthlyProduct() {
    var base_url = $('meta[name=base-url]').attr("content");
    var risk_kpi_date = $("input[name=risk_kpi_date]").val();

    $.ajax({
        type: "get",
        data: {
            risk_kpi_date: risk_kpi_date,
        },
        dataType: 'json',
        url: base_url + '/api/get-monthly-product-kpi',
        beforeSend: function () {
            $('#monthly-product-kpi').block({
                message: 'Please wait..',
                overlayCSS: {
                    backgroundColor: 'transparent',
                    cursor: 'wait',
                    top: 0
                },
                css: {
                    border: 0,
                    padding: 0,
                    margin: "auto",
                    backgroundColor: 'none',
                    position: 'relative',
                    top: 0,
                    color: "#dc3545"

                }
            });
        },
        success: function (data) {
            if (data) {
                $('#monthly-product-kpi').html(data.view)
                $('#monthly-product-kpi-note').html(data.note)
                if ($("#monthly-product-kpi").length != 0) {
                    $('#monthly-product-kpi-note').html(data.note)
                    $('#monthly-product-footer').show();
                }
            }
        }
    });
};

function getDailyRisk() {
    var base_url = $('meta[name=base-url]').attr("content");
    var risk_kpi_date = $("input[name=risk_kpi_date]").val();

    $.ajax({
        type: "get",
        data: {
            risk_kpi_date: risk_kpi_date,
        },
        dataType: 'json',
        url: base_url + '/api/get-daily-risk-kpi',

        beforeSend: function () {
            $('#daily-risk-kpi').block({
                message: 'Please wait..',
                overlayCSS: {
                    backgroundColor: 'transparent',
                    cursor: 'wait',
                    top: 0
                },
                css: {
                    border: 0,
                    padding: 0,
                    margin: "auto",
                    backgroundColor: 'none',
                    position: 'relative',
                    top: 0,
                    color: "#dc3545"

                }
            });
        },
        success: function (data) {
            if (data) {
                $('#daily-risk-kpi').html(data.view)
                if ($("#daily-risk-kpi").length != 0) {
                    $('#daily-risk-kpi-note').html(data.note)
                    $('#daily-risk-footer').show();
                }
            }
        }
    });

};

function getWeeklyRisk() {
    var base_url = $('meta[name=base-url]').attr("content");
    var risk_kpi_date = $("input[name=risk_kpi_date]").val();

    $.ajax({
        type: "get",
        data: {
            risk_kpi_date: risk_kpi_date,
        },
        dataType: 'json',
        url: base_url + '/api/get-weekly-risk-kpi',

        beforeSend: function () {
            $('#weekly-risk-kpi').block({
                message: 'Please wait..',
                overlayCSS: {
                    backgroundColor: 'transparent',
                    cursor: 'wait',
                    top: 0
                },
                css: {
                    border: 0,
                    padding: 0,
                    margin: "auto",
                    backgroundColor: 'none',
                    position: 'relative',
                    top: 0,
                    color: "#dc3545"

                }
            });
        },
        success: function (data) {
            if (data) {
                $('#weekly-risk-kpi').html(data.view)
                if ($("#weekly-risk-kpi").length != 0) {
                    $('#weekly-risk-kpi-note').html(data.note)
                    $('#weekly-risk-footer').show();
                }
            }
        }
    });
};

function getMonthlyRisk() {
    var base_url = $('meta[name=base-url]').attr("content");
    var risk_kpi_date = $("input[name=risk_kpi_date]").val();

    $.ajax({
        type: "get",
        data: {
            risk_kpi_date: risk_kpi_date,
        },
        dataType: 'json',
        url: base_url + '/api/get-monthly-risk-kpi',
        beforeSend: function () {
            $('#monthly-risk-kpi').block({
                message: 'Please wait..',
                overlayCSS: {
                    backgroundColor: 'transparent',
                    cursor: 'wait',
                    top: 0
                },
                css: {
                    border: 0,
                    padding: 0,
                    margin: "auto",
                    backgroundColor: 'none',
                    position: 'relative',
                    top: 0,
                    color: "#dc3545"

                }
            });
        },
        success: function (data) {
            if (data) {
                $('#monthly-risk-kpi').html(data.view)
                $('#monthly-risk-kpi-note').html(data.note)
                if ($("#monthly-risk-kpi").length != 0) {
                    $('#monthly-risk-kpi-note').html(data.note)
                    $('#monthly-risk-footer').show();
                }
            }
        }
    });
};

function mobileProvider(country_id) {
    var base_url = $('meta[name=base-url]').attr("content");
    var payment_gateway_id = $('input[name=id]').val();
    $("#mobile_provider").show();
    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            country_id: country_id,
            payment_gateway_id: payment_gateway_id
        },
        url: base_url + '/api/get-mobile-providers',
        success: function (data) {
            if (!$.isEmptyObject(data.mobile_providers)) {
                $("#mobile_provider_select").empty();
                $(".mobile_provider_select").show();
                $(".mobile_provider_name").hide();

                data.mobile_providers.forEach((item) => {
                    let selected = null;

                    if (data.selected_provider == item) {
                        selected = 'selected';
                    }

                    $("#mobile_provider_select").append('<option ' + selected + ' value=' + item + '>' + item + '</option>');
                    $('#mobile_provider_select').selectpicker('refresh')
                })
            } else if ($.isEmptyObject(data.mobile_providers) && !$.isEmptyObject(data.selected_provider)) {
                $("input[name=mobile_provider]").val(data.selected_provider);
                $(".mobile_provider_select").hide();
            }

            else {
                $(".mobile_provider_select").hide();
                $(".mobile_provider_name").show();
                $(".mobile_provider").show();
            }

            $('#mobile_provider_select').selectpicker('refresh')
        }
    });
}

function mtAccountWatchListsModal(anchor) {
    if ($("#mt-watchlist-modal").is(':visible')) {
        return true;
    }
    $('#mt-watchlist-modal input[type="checkbox"][name="watch_list_ids[]"]').each(function () {
        $(this).prop('checked', false);
    });

    var watchMtAccountId = $(anchor).attr('watch_mt_id');
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');
    $("#mt-watchlist-modal input[name=watch_mt_id]").val(watchMtAccountId);

    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: _token,
            'mt_account_id': watchMtAccountId
        },
        url: base_url + '/api/get-mt-account-watch-list-ids',
        success: function (data) {
            if (!$.isEmptyObject(data.list_ids)) {
                $('#mt-watchlist-modal input[type="checkbox"][name="watch_list_ids[]"]').each(function () {
                    if (data.list_ids.includes(parseInt($(this).val()))) {
                        $(this).prop('checked', true);
                    }
                });
            }
        }
    });

    $("#mt-watchlist-modal").modal('show');
    return false;
}

function appWatchListsModal(anchor) {
    if ($("#app-watchlist-modal").is(':visible')) {
        return true;
    }
    $('#app-watchlist-modal input[type="checkbox"][name="watch_list_ids[]"]').each(function () {
        $(this).prop('checked', false);
    });
    var watchAppId = $(anchor).attr('watch_app_id');
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');

    $("#app-watchlist-modal input[name=watch_app_id]").val(watchAppId);

    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: _token,
            'application_id': watchAppId
        },
        url: base_url + '/api/get-app-watch-list-ids',
        success: function (data) {
            if (!$.isEmptyObject(data.list_ids)) {
                $('#app-watchlist-modal input[type="checkbox"][name="watch_list_ids[]"]').each(function () {
                    if (data.list_ids.includes(parseInt($(this).val()))) {
                        $(this).prop('checked', true);
                    }
                });
            }
        }
    });

    $("#app-watchlist-modal").modal('show');
    return false;
}

function contactReminderModal(anchor, model_id, model) {
    $("#contact_time").val('');
    $("#notes").val('');

    if ($("#contact-reminder-modal").is(':visible')) {
        return true;
    }
    $("#contact-reminder-modal input[name=model_id]").val(model_id);
    $("#contact-reminder-modal input[name=model]").val(model);
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        type: "GET",
        dataType: 'json',
        data: {
            _token: _token,
            'model_id': model_id,
            'model': model
        },
        url: base_url + '/api/get-reminder-details',
        success: function (data) {
            if (!$.isEmptyObject(data.reminder_details)) {
                $("#contact_time").val(data.reminder_details['contact_time']);
                $("#notes").val(data.reminder_details['notes']);

                $.each(data.reminder_details['recipients'], function (app_id, name) {
                    if ($("#contact-reminder-form option[value='" + app_id + "']").length == 0) {
                        $("#recipient_application_id").append(new Option(name, app_id));
                    }
                });
                $("#contact-reminder-form [name='recipient_application_id']").val(data.reminder_details['admin_application_id']);
                $("#contact-reminder-form [name='recipient_application_id']").selectpicker('refresh');
            }
        }
    });
    $("#contact-reminder-modal").modal('show');
    return false;
}

function updateURLParameter(url, param, paramVal) {
    var newAdditionalURL = "";
    var tempArray = url.split("?");
    var baseURL = tempArray[0];
    var additionalURL = tempArray[1];
    var temp = "";
    if (additionalURL) {
        tempArray = additionalURL.split("&");
        for (var i = 0; i < tempArray.length; i++) {
            if (tempArray[i].split('=')[0] != param) {
                newAdditionalURL += temp + tempArray[i];
                temp = "&";
            }
        }
    }

    var rows_txt = temp + "" + param + "=" + paramVal;
    return baseURL + "?" + newAdditionalURL + rows_txt;
}

function ingotConfirmModal(button) {
    if ($('#confirmation-modal').is(':visible')) {
        return true;
    }

    $("#modal-btn-yes").off('click').on('click', function () {
        $(button).trigger('click');
        $('#confirmation-modal').modal('hide');
    });

    $("#modal-btn-no").off('click').on('click', function () {
        $('#confirmation-modal').modal('hide');
    });

    $("#ingot-modal-x").off('ingot-modal-x').on('click', function () {
        $('#confirmation-modal').modal('hide');
    });

    $("#confirmation-modal").modal('show');
    return false;
}

function loadMap(map_class, visitorData, restrictedCountries) {
    restrictedCountries = restrictedCountries || [];

    default_options = {
        map: 'world_mill',
        zoomOnScroll: false,
        backgroundColor: 'transparent',
        regionStyle: {
            initial: {
                fill: '#eee',
            },
        },
        borderWidth: 1,
        series: {
            regions: [{
                values: visitorData,
                scale: ['#2e7eb8', '#7ac7ff'],
                normalizeFunction: 'polynomial'
            }]
        },
        onRegionTipShow: function (e, el, code) {
            if (restrictedCountries.includes(code)) {
                el.html(el.html() + ' (Restricted)');
            } else if (visitorData[code]) {
                el.html(el.html() + ': ' + visitorData[code] + ' clients');
            }
        }
    };

    $(map_class).vectorMap(default_options);

    // Grey out restricted countries after map initialization
    var mapObject = $(map_class).vectorMap('get', 'mapObject');
    if (mapObject && restrictedCountries.length > 0) {
        restrictedCountries.forEach(function (countryCode) {
            if (mapObject.regions[countryCode]) {
                mapObject.regions[countryCode].element.setStyle('fill', '#999');
                mapObject.regions[countryCode].element.setStyle('fill-opacity', '0.4');
            }
        });
    }
}

function loadMapData() {
    var base_url = $('meta[name=base-url]').attr("content");
    var map_element = $('.world-map-markers');
    var block_element = $('.world-map-data .counter');

    $.ajax({
        type: "GET",
        dataType: 'json',
        url: base_url + '/api/get-map-data',
        beforeSend: function () {
            map_element.block({
                message: '<div class="las la-circle-notch la-3x spinner text-secondary"></div>',
                overlayCSS: {
                    backgroundColor: '#FFF',
                    cursor: 'wait',
                },
                css: {
                    border: 0,
                    padding: 0,
                    backgroundColor: 'none'
                }
            });
            block_element.block({
                message: '<div class="las la-circle-notch la spinner text-secondary"></div>',
                overlayCSS: {
                    backgroundColor: '#FFF',
                    cursor: 'wait',
                },
                css: {
                    border: 0,
                    padding: 0,
                    backgroundColor: 'none'
                }
            });
        },
        success: function (response) {
            const stats = response.map_statistics;
            const visitorData = JSON.parse(response.map_data);

            // Load daily data
            animateCountUp('.total_demo_daily', stats.total_demo_daily ?? '0');
            animateCountUp('.total_individual_daily', stats.total_individual_daily ?? '0');
            animateCountUp('.total_corporate_daily', stats.total_corporate_daily ?? '0');
            animateCountUp('.total_partner_daily', stats.total_partner_daily ?? '0');
            //  Load monthly data
            animateCountUp('.total_demo_monthly', stats.total_demo_monthly ?? '0');
            animateCountUp('.total_individual_monthly', stats.total_individual_monthly ?? '0');
            animateCountUp('.total_corporate_monthly', stats.total_corporate_monthly ?? '0');
            animateCountUp('.total_partner_monthly', stats.total_partner_monthly ?? '0');
            // load all data
            animateCountUp('.total_demo_all', stats.total_demo_all ?? '0');
            animateCountUp('.total_individual_all', stats.total_individual_all ?? '0');
            animateCountUp('.total_corporate_all', stats.total_corporate_all ?? '0');
            animateCountUp('.total_partner_all', stats.total_partner_all ?? '0');

            // Load map with restricted countries
            const restrictedCountries = response.restricted_countries || [];
            loadMap('.world-map-markers', visitorData, restrictedCountries);

            map_element.unblock();
            block_element.unblock();
        },
        error: function () {
            map_element.unblock();
            block_element.unblock();
        }
    });
}

/**
 * Animates a number count-up effect from 0 to a specified end value over a given duration.
 *
 * @param {string} element - A CSS selector for the target DOM element to display the animated number.
 * @param {number} endValue - The final number to count up to.
 * @param {number} [duration=2500] - Total duration of the animation in milliseconds (default is 250000ms).
 *
 * The function uses requestAnimationFrame for smooth, frame-synced animation.
 * It progressively increases the displayed value based on elapsed time and formats it using toLocaleString().
 */
function animateCountUp(element, endValue, duration = 2500) {
    const el = document.querySelector(element);
    if (!el) return;

    let startTime = null;

    var endValue = parseInt(endValue);

    function updateCount(currentTime) {
        if (!startTime) startTime = currentTime;
        const progress = currentTime - startTime;
        const value = Math.min(Math.floor((progress / duration) * endValue), endValue);
        el.textContent = value.toLocaleString();

        if (value < endValue) {
            requestAnimationFrame(updateCount);
        }
    }

    requestAnimationFrame(updateCount);
}

function redirect(url) {
    window.location.href = url;
}

function insertParam(key, value) {
    key = encodeURI(key);
    value = encodeURI(value);

    var kvp = document.location.search.substr(1).split('&');

    var i = kvp.length;
    var x;
    while (i--) {
        x = kvp[i].split('=');

        if (x[0] == key) {
            x[1] = value;
            kvp[i] = x.join('=');
            break;
        }
    }
    if (i < 0) {
        kvp[kvp.length] = [key, value].join('=');
    }

    document.location.search = kvp.join('&');
}

function prepareJSChart(canvas_id, result) {
    legend = result['legend'];
    if (legend == undefined) {
        legend = true;
    }

    datasets = [];

    for (var x = 0; x < result['data'].length; x++) {
        data = {
            label: result['dataset_name'][x],
            data: result['data'][x],
            borderWidth: 1,
        };

        if (result['color'] != undefined) {
            data['backgroundColor'] = result['backgroundColor'] != undefined
                ? result['backgroundColor'][x] :
                result['color'][x];
            data.borderColor = result['color'][x];
        }

        datasets.push(data);
    }

    var options = {
        maintainAspectRatio: false,
        responsive: true,
        legend: {
            display: legend
        },
        rotation: 0.5 * Math.PI,
    };

    if (result['type'] != 'pie' && result['type'] != 'doughnut' && result['type'] != 'polarArea') {
        options.scales = {
            yAxes: [{
                ticks: {
                    beginAtZero: true,
                    callback: function (value) {
                        if (value % 1 === 0) {
                            return value;
                        }
                    }
                }
            }]
        };
    }

    var ready = false;
    Chart.helpers.each(Chart.instances, function (instance) {
        if (instance.chart.canvas.id == canvas_id) {
            updateChart(instance.chart, result['labels'], datasets);
            ready = true;
        }
    });

    if (!ready) {
        var ctx = document.getElementById(canvas_id).getContext('2d');
        var myChart = new Chart(ctx, {
            type: result['type'],
            data: {
                labels: result['labels'],
                datasets: datasets,
            },
            options: options
        });
    }
}

function updateChart(chart, label, data) {
    chart.data.datasets = data;
    chart.data.labels = label;
    chart.update();
}

function convertToSlug(Text) {
    return Text
        .toLowerCase()
        .replace(/ /g, '-')
        .replace(/[^\w-]+/g, '');
}

function getTextContentByClassName(className) {
    walletAddressElement = document.querySelector('.' + className);
    if (walletAddressElement) {
        return walletAddressElement.textContent.trim();
    }
}

function getEmailTags(entity_id, form_id, role_id, type, sub_type) {
    var base_url = $('meta[name=base-url]').attr("content");

    $.ajax({
        type: "GET",
        dataType: 'json',
        data: {
            'entity_id': entity_id,
            'role_id': role_id,
            'type': type,
            'sub_type': sub_type
        },
        url: base_url + '/api/get-email-tags',
        success: function (data) {
            $("#" + form_id + " #email_tag[name='key'] option:not([value=''], [value='other'])").remove();
            if (!$.isEmptyObject(data.email_tags)) {
                var otherOption = $("#" + form_id + " #email_tag[name='key'] option[value='other']");
                $.each(data.email_tags, function (key, value) {
                    var newOption = '<option value=' + key + '>' + value + '</option>';
                    if (otherOption.length) {
                        otherOption.before(newOption);
                    } else {
                        $("#email_tag[name='key']").append(newOption);
                    }
                });
            }
            $('.selectpicker').selectpicker('refresh');
        }
    });
}

// AJAX: get trading groups to open an account for user
function getMyTradingPlatforms(form_id) {
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');
    var trading_platform = $("#" + form_id + " [name='trading_platform']").val();

    $("#" + form_id + " [name='group']").children('option:not(:first)').remove();
    $("#" + form_id + " [name='group']").selectpicker('refresh');

    var data = {
        _token: _token,
        'trading_platform': trading_platform,
    };
    $.ajax({
        type: "POST",
        dataType: 'json',
        data: data,
        url: base_url + '/api/get-my-groups',
        success: function (data) {
            if (!$.isEmptyObject(data.groups)) {
                for (var k in data.groups) {
                    if (data.groups[k]) {
                        $("#" + form_id + " [name='group']").append('<option value=' + k + '>' + data.groups[k]["login"] + " (" + data.groups[k]["currency"] + "): " + data.groups[k]["display_name"] + '</option>');
                    }
                }
            }
            $("#" + form_id + " [name='group']").selectpicker('refresh');
        }
    });
}

function getAnswers(asic_question_id, answer_id) {
    var base_url = $('meta[name=base-url]').attr("content");
    var asicAnswerId = 'asic_answer';
    var asicAnswerSelect = document.getElementById(asicAnswerId);
    $(asicAnswerSelect).empty();

    $.ajax({
        type: "GET",
        dataType: 'json',
        data: {
            'asic_question_id': asic_question_id,
        },
        url: base_url + '/api/get-answers',
        success: function (data) {
            if (!$.isEmptyObject(data)) {
                $.each(data.data, function (index, answer) {
                    var selected = '';
                    if (answer_id == answer.id) {
                        selected = 'selected';
                    }
                    $(asicAnswerSelect).append('<option ' + selected + ' value=' + answer.id + '>' + answer.question_answer + '</option>');
                    $(asicAnswerSelect).selectpicker('refresh');
                });
            }
        }
    });
}

function getDependentAnswers(asic_question_id, answer_id) {
    var base_url = $('meta[name=base-url]').attr("content");
    var asicAnswerId = 'dependent_answer_id';
    var asicAnswerSelect = document.getElementById(asicAnswerId);
    $(asicAnswerSelect).empty();

    $.ajax({
        type: "GET",
        dataType: 'json',
        data: {
            'asic_question_id': asic_question_id,
        },
        url: base_url + '/api/get-answers',
        success: function (data) {
            if (!$.isEmptyObject(data)) {
                $.each(data.data, function (index, answer) {
                    var selected = '';
                    if (answer_id == answer.id) {
                        selected = 'selected';
                    }
                    $(asicAnswerSelect).append('<option ' + selected + ' value=' + answer.id + '>' + answer.question_answer + '</option>');
                    $(asicAnswerSelect).selectpicker('refresh');
                });
            }
        }
    });
}

function getDependentAnswersSecond(asic_question_id, answer_id) {
    var base_url = $('meta[name=base-url]').attr("content");
    var asicAnswerId = 'dependent_answer_id_second';
    var asicAnswerSelect = document.getElementById(asicAnswerId);

    $(asicAnswerSelect).empty();

    $.ajax({
        type: "GET",
        dataType: 'json',
        data: {
            'asic_question_id': asic_question_id,
        },
        url: base_url + '/api/get-answers',
        success: function (data) {
            if (!$.isEmptyObject(data)) {
                $.each(data.data, function (index, answer) {
                    var selected = '';
                    if (answer_id == answer.id) {
                        selected = 'selected';
                    }
                    $(asicAnswerSelect).append('<option ' + selected + ' value=' + answer.id + '>' + answer.question_answer + '</option>');

                    $(asicAnswerSelect).selectpicker('refresh');
                });
            }
        }
    });
}

// AJAX: get trading groups for user
function getUserTradingGroups(form_id) {
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');

    var trading_platform = $("#" + form_id + " [name='trading_platform']").val();
    var account_type = $("#" + form_id + " [name='account_type']").val();
    var currency_id = $("#" + form_id + " select[name=wallet_currency]").val();

    $("#" + form_id + " [name='group']").children('option:not(:first)').remove();
    $("#" + form_id + " [name='group']").selectpicker('refresh');

    if (trading_platform != "" && account_type != "") {
        var data = {
            _token: _token,
            'trading_platform': trading_platform
        };

        if (account_type != undefined) {
            data['account_type'] = account_type;
        }

        if (currency_id != undefined) {
            data['currency_id'] = currency_id;
        }

        $.ajax({
            type: "POST",
            dataType: 'json',
            data: data,
            url: base_url + '/api/get-groups',
            success: function (data) {
                if (!$.isEmptyObject(data.groups)) {
                    for (var k in data.groups) {
                        if (data.groups[k].hasOwnProperty("name")) {
                            $("#" + form_id + " [name='group']").append($('<option />').attr({ 'value': String(data.groups[k]['id']) }).text(data.groups[k]["display_name"]));
                        }
                    }
                }

                $("#" + form_id + " .group").show();
                $("#" + form_id + " [name='group']").selectpicker('refresh');
            }
        });
    }
}

function getCookie(name) {
    var dc = document.cookie;
    var prefix = name + "=";
    var begin = dc.indexOf("; " + prefix);
    if (begin == -1) {
        begin = dc.indexOf(prefix);
        if (begin != 0) return null;
    } else {
        begin += 2;
        var end = document.cookie.indexOf(";", begin);
        if (end == -1) {
            end = dc.length;
        }
    }
    return decodeURI(dc.substring(begin + prefix.length, end));
}

function showFinancialRequestComment(value) {
    if (value == 1) {
        $('#update-financial-information-rejection-comment').hide();
    } else {
        $('#update-financial-information-rejection-comment').show();
    }
}

function setActionType(actiontype, template) {
    $('#actionTypeSetter').val(actiontype)
    $('#commentArea').val(template)
}

// show application status modal
function showAppStatusAppModal(anchor, app_id, status) {
    $("#" + status + "-app-modal").modal('show');
    $("input[name=app_id]").val(app_id);
}

function checkWireTransferRequired() {
    if ($('#country_select')) {
        slug = $('.slugname').val();

        var selected_option = $('#country_select').find(':selected').data();

        var withdraw_option = $("input[name=withdraw_option]:checked").val();

        selected_option.account_number == '1' ? $('#account_number_input').show() : $('#account_number_input').hide();

        slug != 'cellulant' ? $('#iban_input').fadeIn() : $('#iban_input').hide();

        ['cellulant', 'thunderx-instant'].includes(slug) && selected_option.routing == '1'
            ? $('#routing_input').fadeIn()
            : $('#routing_input').hide();

        if (slug != 'cellulant') {
            if (selected_option.swift_code == '1') {
                $('#swift_code').fadeIn();
            } else {
                $('#swift_code').hide();
            }

            if (selected_option.bsb_code == '1') {
                $('#bsb_code').fadeIn();
                // if bsb enabled but swift no
                if (selected_option.swift_code == '0') {
                    $('#swift_code').fadeIn();
                }
            } else {
                $('#bsb_code').hide();
            }
        } else {
            $('#swift_code').hide();
            $('#bsb_code').hide();
        }

        slug == 'cellulant' ? $('#account_number_input').hide() : $('#account_number_input').show();

        if (withdraw_option && slug == 'cellulant') {
            withdraw_option == '1' || withdraw_option == '2' ? $('#account_number_input').show() : $('#account_number_input').hide();
            withdraw_option == '1' ? $('#bank_name').show() : $('#bank_name').hide();
            withdraw_option == '1' ? $('#beneficiary_name').show() : $('#beneficiary_name').hide();
            withdraw_option == '2' ? $('.mobile_number').show() : $('.mobile_number').hide();
            withdraw_option == '2' ? $('#mobile_provider').show() : $('#mobile_provider').hide();
            withdraw_option == '2' ? $('.mobile_provider_name').show() : $('.mobile_provider_name').hide();
            withdraw_option == '2' ? $('.req-if-bank').hide() : $('.req-if-bank').show();
            withdraw_option == '2' ? $('#currency_id').hide() : $('#currency_id').show();
        }
    }
}

function countryBanks(country_id) {
    var base_url = $('meta[name=base-url]').attr("content");
    var payment_gateway_id = $('input[name=id]').val();

    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            country_id: country_id,
            payment_gateway_id: payment_gateway_id
        },
        url: base_url + '/api/get-banks-name',
        success: function (data) {
            if (!$.isEmptyObject(data.country_banks)) {
                $(".for-cellulant-help2pay").show();
                $(".for_other_payments").hide();
                $("#bank_name_list").empty();

                data.country_banks.forEach((item) => {
                    let selected = '';
                    if (data.selected_bank == item) {
                        selected = "selected";
                    }

                    $("#bank_name_list").append("<option " + selected + " value='" + item + "'>" + item + "</option>");
                    $('#bank_name_list').selectpicker('refresh')
                })

                $('#bank_name_list').selectpicker('refresh')
            } else {
                $(".for-cellulant-help2pay").hide();
                $(".for_other_payments").show();
            }
        }
    });
}

function confirm(callback) {
    const $modal = $("#confirmation-modal");
    $modal.modal('show');
    $yesBtn = $modal.find("#modal-btn-yes")
    const done = function () {
        $yesBtn.removeClass("disabled");
        $yesBtn.html(`<div>{{ __('content.yes') }}</div>`)
        $modal.modal('hide');
    }
    $yesBtn.on('click', function () {
        $(this).addClass("disabled");
        $(this).html(
            '<div class="spinner-border spinner-border-sm text-white" role="status"></div>');
        if (typeof callback === 'function')
            callback(done)

        $yesBtn.off('click')
    })
}

function calculateFeePercentage(changedField) {
    const exchange_rate = $("input[name=exchange_rate]");
    const fee = $("input[name=fee]");
    const req_amount = $("input[name=req_amount]");
    const rec_amount = $("input[name=rec_amount]");
    const req_currency = $("input[name=req_currency]");
    const fee_percentage_field = $("input[name=fee_percentage]");
    const rec_currency = $("select[name=rec_currency]");

    var base_url = $('meta[name=base-url]').attr("content");

    var formData = {
        changed_field: changedField,
        exchange_rate: exchange_rate.val(),
        fee: fee.val(),
        req_amount: req_amount.val(),
        rec_amount: rec_amount.val(),
        req_currency: req_currency.val(),
        rec_currency: rec_currency.val(),
        fee_percentage_field: fee_percentage_field.val(),
    };

    const enteredValue = $("input[name=" + changedField + "]").val();

    //  if the entered value is a valid as floating point number
    if (/^(\d*\.)?\d+$/.test(enteredValue) || changedField == "rec_currency" || enteredValue == null) {
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                formData: formData,
            },
            url: base_url + '/api/calculate-transaction-values',
            success: function (data) {
                exchange_rate.val(data.exchange_rate);
                fee.val(data.fee);
                rec_amount.val(data.rec_amount);
                fee_percentage_field.val(data.fee_percentage_field);
            }
        });
    }
}

function isNumeric(value) {
    return !isNaN(value) && isFinite(value);
}

function getUserMtAccounts() {
    var user_id = $('#create-transactions [name=user_id]').val()
    var base_url = $('meta[name=base-url]').attr("content");

    $.ajax({
        type: "GET",
        dataType: "json",
        data: {},
        url: base_url + '/api/get-user-accounts-with-wallet/' + user_id,
        success: function (data) {
            if (!$.isEmptyObject(data)) {
                $("#receiver_account").empty();

                $("#receiver_account").prepend("<option disabled value=''>Clients</option>").val('');
                $.each(data.recipients, function (id, email) {
                    $("#receiver_account").append('<option value=' + id + '>' + email + '</option>');
                });
                $('#receiver_account').selectpicker('refresh');
            }
        }
    })
}

document.addEventListener('click', function (e) {
    if (e.target.matches('[data-for]')) {
        const id = e.target.getAttribute('data-for');
        const checkbox = document.getElementById(id);
        if (checkbox) checkbox.checked = !checkbox.checked;
    }
});

// Live wire events
window?.addEventListener('DocumentReady', () => {
    // add here all function you want to call every render
    $("[data-title='tooltip']").tooltip();
    $('.selectpicker').selectpicker('refresh');
});

// Livewire 3 event listeners for modals
document.addEventListener('livewire:init', () => {
    Livewire.on('openModal', (params) => {
        const data = params?.data || params?.[0]?.data || 'holder';
        switch (data) {
            case 'holder': $("#add_holder_form").modal('show'); break;
            case 'manager': $("#add_manager_form").modal('show'); break;
            case 'signatory': $("#add_signatory_form").modal('show'); break;
            case 'individual': $("#add_individual_form").modal('show'); break;
        }
    });

    Livewire.on('closeModal', () => {
        $("#add_holder_form").modal('hide');
        $("#add_manager_form").modal('hide');
        $("#add_signatory_form").modal('hide');
        $("#add_individual_form").modal('hide');

        changeKycFormState();
    });

    Livewire.on('openDeleteModal', (params) => {
        const data = params?.data || params?.[0]?.data || 'holder';
        switch (data) {
            case 'holder': $("#delete-holder-modal").modal('show'); break;
            case 'manager': $("#delete-manager-modal").modal('show'); break;
            case 'signatory': $("#delete-signatory-modal").modal('show'); break;
            case 'individual': $("#delete-individual-modal").modal('show'); break;
        }
    });

    Livewire.on('closeDeleteModal', () => {
        $("#delete-holder-modal").modal('hide');
        $("#delete-manager-modal").modal('hide');
        $("#delete-signatory-modal").modal('hide');
        $("#delete-individual-modal").modal('hide');
    });

    const allModals = [
        '#add_holder_form', '#add_manager_form', '#add_signatory_form', '#add_individual_form',
        '#delete-holder-modal', '#delete-manager-modal', '#delete-signatory-modal', '#delete-individual-modal'
    ];

    function isAnyModalOpen() {
        return allModals.some(id => $(id).hasClass('show') || $(id).css('display') === 'block');
    }

    Livewire.hook('morph.updated', ({ el, component }) => {
        $(el).find('.selectpicker').each(function () {
            $(this).selectpicker('destroy').selectpicker();
        });
        $(el).find("[data-title='tooltip']").tooltip();

        setTimeout(() => {
            if (!isAnyModalOpen()) {
                changeKycFormState();
            } else {
                ['#add_holder_form', '#add_manager_form', '#add_signatory_form', '#add_individual_form'].forEach(id => {
                    if ($(id).hasClass('show') || $(id).css('display') === 'block') {
                        $(id).find('input, select, textarea, button')
                            .prop('disabled', false)
                            .removeAttr('disabled');

                        $(id).find('.selectpicker').each(function () {
                            $(this).selectpicker('destroy').selectpicker();
                        });
                    }
                });
            }
        }, 100);
    });

    allModals.forEach(id => {
        $(id).on('hidden.bs.modal', function () {
            changeKycFormState();
        });
    });
});

function changeKycFormState(){
    let value = $('.check_verification').attr('data-check-verification-value');
    if (parseInt(value) == 0) {
        $('.check_verification form').find('input,select,textarea').attr('disabled', true);
        $('.check_verification form').find('button:not(.pdf-viewer-modal):not(.img-viewer-modal):not(.modal-close-btn):not([data-dismiss="modal"])').attr('disabled', true);
        $('.check_verification form select.selectpicker').selectpicker('refresh');
        $('.check_verification').find('.add-new-item, .delete-exist-item, button[wire\\:click="submit"], button[type="submit"]').remove();
    }

    $('#withdraw_option').trigger('change')
}

// Livewire 3 scrollTo event
document.addEventListener('livewire:init', () => {
    Livewire.on('scrollTo', (params) => {
        const id = params?.data || params?.[0]?.data;
        if (!id) return;

        const $el = $(`#${id}`);

        if (!$el.length || !$el.offset()) {
            return;
        }

        $el.addClass('is-ivaled');

        $('html, body').animate({
            scrollTop: $el.offset().top - 180
        }, 1000);
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const inputs = document.querySelectorAll('.otp-input');
    inputs.forEach((input, index) => {
        input.addEventListener('keyup', function (e) {
            if (e.key === 'Backspace' && input.value === '') {
                if (index !== 0) inputs[index - 1].focus();
            } else if (input.value !== '') {
                if (index !== inputs.length - 1) inputs[index + 1].focus();
            }
        });
    });
});

window?.addEventListener('onboardingCompleted', function (evt) {
    if (window.flutter_inappwebview) {
        const eventPayload = {
            event: 'onboarding-completed',
            succeeded: true,
            errors: [],
            data: null,
        };

        window.flutter_inappwebview.callHandler('onMessageReceived', eventPayload);
    }
});

// Payment Gateway Withdrawal Limit - Dynamic input based on limit type
$(document).ready(function () {
    function toggleLimitValueInput() {
        var limitType = $('input[name="limit_type"]:checked').val();

        // Get the current value from whichever input has it
        var currentValue = $('#limit_value_amount').val() || $('#limit_value_count').val();

        if (limitType === 'amount') {
            // Set the value to the amount input
            if (currentValue) {
                $('#limit_value_amount').val(currentValue);
            }

            $('#amount_input_group').show();
            $('#count_input_group').hide();
            $('#limit_value_amount').prop('required', true).prop('disabled', false).attr('name', 'limit_value');
            $('#limit_value_count').prop('required', false).prop('disabled', true).removeAttr('name');
        } else if (limitType === 'count') {
            // Set the value to the count input, convert to integer if it's a float
            if (currentValue) {
                var intValue = Math.floor(parseFloat(currentValue));
                $('#limit_value_count').val(intValue > 0 ? intValue : '');
            }

            $('#amount_input_group').hide();
            $('#count_input_group').show();
            $('#limit_value_amount').prop('required', false).prop('disabled', true).removeAttr('name');
            $('#limit_value_count').prop('required', true).prop('disabled', false).attr('name', 'limit_value');
        } else {
            // No selection yet
            $('#amount_input_group').hide();
            $('#count_input_group').hide();
        }
    }

    // Run on page load to handle old values
    toggleLimitValueInput();

    // Run on limit type change
    $('.limit-type-radio').on('change', function () {
        toggleLimitValueInput();
    });

    // Opportunity Option Comment Field Toggle
    function toggleOpportunityCommentField() {
        var $select = $('#opportunity_option_id');
        if ($select.length === 0) return;

        var $selected = $select.find('option:selected');
        var commentRequired = $selected.data('comment-required') == '1';
        if (commentRequired) {
            $('#opportunity-comment-container').slideDown(200);
            $('#opportunity_comment').attr('required', true);
        } else {
            $('#opportunity-comment-container').slideUp(200);
            $('#opportunity_comment').removeAttr('required');
        }
    }

    if ($('#opportunity_option_id').length > 0) {
        $('#opportunity_option_id').on('changed.bs.select change', toggleOpportunityCommentField);
        toggleOpportunityCommentField();
    }
});

