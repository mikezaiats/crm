$(function () {
    $(".ajax_country_code").trigger('change');
});

$(".ajax_country_code").on('change', function () {
    var code = $(this).find(":selected").data("prefix");
    $("input[name=post_code]").val(code);
});

$(".btn-loading").on('click', function () {
    $(this).addClass("disabled");
});

$("a[href^='#'].scroll-to").on("click", function (e) {
    e.preventDefault();

    var miniNavbarHeight = $(".main-menu").height();
    $("html, body").animate({
        scrollTop: $(this.hash).offset().top - miniNavbarHeight
    }, 250);
});

$(".ajax_form").on("submit", function (event) {
    event.preventDefault();
    var form_id = $(this).attr("id");
    var submit = $(this).find(":submit");
    var submit_btn_txt = submit.html();
    var form_data = $(this).serializeArray();

    submit.html('<i class="la la-sync spinner"></i>').prop('disabled', true);

    $.ajax({
        dataType: "json",
        data: form_data,
        type: $(this).attr("method"),
        url: $(this).attr("action"),
        success: function (data) {
            if (data.success) {
                $("#" + form_id).find("input, textarea, button, select").attr("disabled", true);

                $("#" + form_id + " .help-block").empty();

                if (data.redirect) {
                    window.location.href = data.redirect;
                }

                if (data.message) {
                    $("#" + form_id + " .alert-success span").text(data.message);
                    $("#" + form_id + " .alert-success").show();
                }

                submit.html(submit_btn_txt);

                if (data.source == 'webinar') {
                    $("#" + form_id).find("input, textarea, button, select").attr("disabled", false);
                    $('#registerModal').modal('hide');
                    $(".custom-check").removeClass("selected");

                    if (data.message) {
                        window.location.href = data.redirect_url;
                        // $('#messageModal').modal('show');
                        // $('#message').html(data.message)
                        // $('#icon').addClass(data.icon)
                    }
                }
            }
        },
        error: function (data) {
            if (Object.keys(data.responseJSON.errors).length > 0) {
                var errors_arr = Object.keys(data.responseJSON.errors);
                $.each(form_data, function () {
                    if (!errors_arr.includes(this.name)) {
                        $("#" + form_id + " [name=" + this.name.replace('[','\\[').replace(']','\\]') + "]").parent().removeClass("has-error");
                        $("#" + form_id + " .help-block[for=" + this.name.replace('[','\\[').replace(']','\\]') + "]").empty();
                    }
                });

                $.each(data.responseJSON.errors, function (key, value) {
                    $("#" + form_id + " [name=" + key.replace('[','\\[').replace(']','\\]') + "]").parent().addClass("has-error");;
                    $("#" + form_id + " .help-block[for=" +key.replace('[','\\[').replace(']','\\]') + "]").html(value).show();
                });

                $('html, body').animate({
                    scrollTop: $("#" + form_id + " .has-error").offset().top - 200
                }, 1000);

                $("#" + form_id).find("input, textarea, button, select").attr("disabled", false);
                submit.html(submit_btn_txt);
            }
        }
    });
});


