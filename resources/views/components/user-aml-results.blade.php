<div class="card">
    <div class="card-header">
        <h4 class="card-title">
            {{ __('content.aml_result') }}
        </h4>
    </div>

    <div class="card-body pt-0">
        <div class="max-height-200-x-overflow w-100" id="user-aml-results">
            <div class="table-responsive mb-0">
                <table class="table table-hover" >
                    <thead>
                        <tr>
                            <th>{{__('content.dataset')}}</th>
                            <th>{{__('content.score')}}</th>
                            <th>{{__('content.countries')}}</th>
                        </tr>
                    </thead>
                    <tbody id="user-aml-results-body"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    var base_url = $('meta[name=base-url]').attr("content");
    var applicationId = "{{ $applicationId }}";

    $(document).ready(function () {
        loadAmlResults();
    });

    function loadAmlResults() {
        var block_element = $("#user-aml-results");
        var tbody = $("#user-aml-results-body");

        $.ajax({
            type: "GET",
            dataType: 'json',
            url: base_url + '/api/get-user-aml-results/' + applicationId,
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
                if (response.data && response.data.length > 0 && response.data[0].result) {
                    response.data[0].result.forEach(function (result) {
                        let countries = Array.isArray(result.countries) && result.countries.length ? result.countries.join(', ') : '-';
                        tbody.append(`
                            <tr>
                                <td>${result.dataset ?? '-'}</td>
                                <td>${result.score ?? '-'}</td>
                                <td>${countries}</td>
                            </tr>
                        `);
                    });

                } else {
                    tbody.append(`
                        <tr>
                            <td colspan="3" class="text-center text-muted">
                                No AML results!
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
