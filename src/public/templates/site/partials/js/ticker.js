function getPricesTable() {
    var _token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: _token
        },
        url: '/api/get-ticker-prices',
        success: function (data) {
            if (!$.isEmptyObject(data)) {
                var tr, spread, o_ask, o_bid;
                $.each(data, function (instrument, data_obj) {
                    tr = $(".tab-pane table tbody").find("[data-instrument='" + data_obj['Symbol'] + "']");

                    o_bid = parseFloat(tr.find(".bid").html());
                    if (o_bid !== data_obj['BidLast']) {
                        tr.find(".bid").html(data_obj['BidLast'].toFixed(data_obj['Digits']));
                    }

                    o_ask = parseFloat(tr.find(".ask").html());
                    if (o_ask !== data_obj['AskLast']) {
                        tr.find(".ask").html(data_obj['AskLast'].toFixed(data_obj['Digits']));
                    }

                    if (o_bid !== data_obj['BidLast'] && o_ask !== data_obj['AskLast']) {
                        spread = data_obj['AskLast'] - data_obj['BidLast'];
                        tr.find(".spread").html(spread.toFixed(data_obj['Digits']));

                        if (o_ask < data_obj['AskLast']) {
                            tr.removeClass('text-danger').addClass("text-success");
                        } else if (o_ask > data_obj['AskLast']) {
                            tr.removeClass('text-success').addClass("text-danger");
                        }
                    }
                });

                setTimeout(function () {
                    getPricesTable();
                }, 2500);
            }
        }
    });
}

function getPricesList() {
    var _token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        type: "POST",
        dataType: 'json',
        data: {
            _token: _token
        },
        url: '/api/get-ticker-prices',
        success: function (data) {
            if (!$.isEmptyObject(data)) {
                var tr, spread, o_ask, o_bid;
                $.each(data, function (instrument, data_obj) {
                    tr = $(".list-ticker").find("[data-instrument='" + data_obj['Symbol'] + "']");

                    o_bid = parseFloat(tr.find(".bid").html());
                    if (o_bid !== data_obj['BidLast']) {
                        tr.find(".bid").html(data_obj['BidLast'].toFixed(data_obj['Digits']));
                    }

                    o_ask = parseFloat(tr.find(".ask").html());
                    if (o_ask !== data_obj['AskLast']) {
                        tr.find(".ask").html(data_obj['AskLast'].toFixed(data_obj['Digits']));
                    }

                    if (o_bid !== data_obj['BidLast'] && o_ask !== data_obj['AskLast']) {
                        spread = data_obj['AskLast'] - data_obj['BidLast'];
                        tr.find(".spread").html(spread.toFixed(data_obj['Digits']));

                        if (o_ask < data_obj['AskLast']) {
                            tr.removeClass('text-danger').addClass("text-success");
                        } else if (o_ask > data_obj['AskLast']) {
                            tr.removeClass('text-success').addClass("text-danger");
                        }
                    }
                });

                setTimeout(function () {
                    getPricesList();
                }, 2500);
            }
        }
    });
}
