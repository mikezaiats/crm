$(document).ready(function () {
    $('.add-row-btn').on('click', function () {
        var rows = [];

        var tableId = $(this).closest('table').attr('id');
        var dynamic = $('#' + tableId).DataTable();
        var columnsNumber = $('#' + tableId + " > thead > tr > th").length;

        for (i = 0; i < columnsNumber; i++) {
            rows[i] = "<input type='text' class='form-control' name=" + tableId + "[]/>";
        }

        dynamic.row.add(rows).draw(true);
    });


    var s = $('.delete-row').DataTable();
    $('.delete-row tbody').on('click', 'tr', function () {
        if ($(this).hasClass('selected')) {
            $(this).removeClass('selected');
        } else {
            s.$('tr.selected').removeClass('selected');
            $(this).addClass('selected');
        }
    });

    $('.delete-existing-row').on('click', function () {
        s.row('.selected').remove().draw(false);
    });
});
