$("#pivot-calculator").on("submit", function (event) {
    event.preventDefault();
    var form_id = $(this).attr("id");
    var form_data = $(this).serializeArray();
    $("#" + form_id + " .has-error").removeClass("has-error");

    $.ajax({
        'type': "POST",
        'dataType': 'json',
        'data': form_data,
        'url': $(this).attr('action'),
        success: function (data) {
            if (data.success) {
                $("#" + form_id + " #R1").val(data.result.r1);
                $("#" + form_id + " #R2").val(data.result.r2);
                $("#" + form_id + " #R3").val(data.result.r3);
                $("#" + form_id + " #S1").val(data.result.s1);
                $("#" + form_id + " #S2").val(data.result.s2);
                $("#" + form_id + " #S3").val(data.result.s3);
                $("#" + form_id + " #pivot-point").val(data.result.pivot);
            }
        },
        error: function (data) {
            if (Object.keys(data.responseJSON.errors).length > 0) {
                $.each(data.responseJSON.errors, function (key, value) {
                    $("#" + form_id + " [name=" + key + "]").parent().addClass('has-error');
                });
            }
        }
    });
});

$("#currency-converter input, #currency-converter select").on("change paste keyup", function (event) {
    var form_id = $(this).closest("form").attr('id');
    var form_data = $("#currency-converter").serializeArray();

    // name and value for changed field
    var c_field = $(this).serializeArray()[0];
    // flag name for changed field
    var c_flag = getFieldFlag(c_field.name);

    // getting input and select values for changed field
    c_select = $("#" + form_id + " [name=cu_" + c_flag + "]");
    c_select_v = c_select.val();
    c_exchange_v = c_select.find(':selected').data('exchange');
    c_formula_v = c_select.find(':selected').data('formula');
    c_input_v = $("#" + form_id + " [name=am_" + c_flag + "]").val();

    if (c_formula_v == '*') {
        bas_net_amount = c_input_v / c_exchange_v;
    } else {
        bas_net_amount = c_input_v * c_exchange_v;
    }

    // update other fields
    $.each(form_data, function (i, field) {
        field_name = field.name;
        r_flag = getFieldFlag(field_name);
        // getting the currency name for the other select
        r_select = $("#" + form_id + " [name=cu_" + r_flag + "]");
        r_select_v = r_select.val();
        r_exchange_v = r_select.find(':selected').data('exchange');
        r_formula_v = r_select.find(':selected').data('formula');
        r_input_v = $("#" + form_id + " [name=am_" + r_flag + "]").val();

        // if the change started from USD
        if (c_select_v == 'USD') {
            if (r_formula_v == '*') {
                net_amount = c_input_v * r_exchange_v;
            } else {
                net_amount = c_input_v / r_exchange_v;
            }
        } else {
            if (r_formula_v == '*') {
                net_amount = c_input_v / c_exchange_v;
            } else {
                net_amount = c_input_v * c_exchange_v;
            }

            if (r_select_v == 'USD') {
                if (r_formula_v == '*') {
                    net_amount = bas_net_amount / r_exchange_v;
                } else {
                    net_amount = bas_net_amount * r_exchange_v;
                }
            } else {
                if (r_formula_v == '*') {
                    net_amount = bas_net_amount * r_exchange_v;
                } else {
                    net_amount = bas_net_amount / r_exchange_v;
                }
            }
        }

        if (r_flag != c_flag) {
            $("#" + form_id + " [name=am_" + r_flag + "]").val(net_amount.toFixed(5));
        }
    });
});

function getFieldFlag(name) {
    return name.replace('am_', '').replace('cu_', '');
}
