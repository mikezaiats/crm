<div class="card">
    <div class="card-header">
        <h4 class="card-title">
            {{ __('content.viewers') }}
        </h4>
    </div>

    <div class="card-body pt-0">
        <div class="max-height-200-x-overflow w-100" id="user-viewers-results">
            <div class="table-responsive mb-0">
                <table class="table table-hover" >
                    <thead>
                        <tr>
                            <th>{{ __('content.user_name') }}</th>
                            <th>{{ __('content.role') }}</th>
                            <th>{{ __('content.viewed_at') }}</th>
                        </tr>
                    </thead>
                    <tbody id="user-viewers-results-body"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    var base_url = $('meta[name=base-url]').attr("content");
    var modelId = "{{ $model }}";
    var id = "{{ $id }}";

    $(document).ready(function () {
        loadModelViews();
    });

    function loadModelViews() {
        var block_element = $("#user-viewers-results");
        var tbody = $("#user-viewers-results-body");

        $.ajax({
            type: "GET",
            dataType: 'json',
            url: `${base_url}/api/get-model-viewers-results/${modelId}/${id}`,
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
            success: function (response) {
                tbody.empty();

                if (response && response.length > 0) {
                    response.forEach(function (viewer) {
                        tbody.append(`
                            <tr>
                                <td>${viewer.user_name }</td>
                                <td>${viewer.role }</td>
                                <td>${viewer.viewed_at }</td>
                            </tr>
                        `);
                    });
                } else {
                    tbody.append(`
                        <tr>
                            <td colspan="3" class="text-center text-muted">
                                No View results!
                            </td>
                        </tr>
                    `);
                }
                block_element.unblock();
            },
            error: function () {
                block_element.unblock();
            }
        });
    }
</script>
