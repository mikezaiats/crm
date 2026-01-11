<div class="card min-height-125">
    <div class="card-header">
        <h4 class="card-title">
            {{ __('content.similar_apps') }}
            <i class="la la-question-circle text-info small" data-title="tooltip" data-placement="top"
                data-original-title="{{ __('content.similar_apps_note') }}"></i>
        </h4>
    </div>

    <div class="card-body pt-0">
        <div id="similar-apps">
            <span class="max-height-300-x-overflow"></span>
        </div>
    </div>
</div>

<script>
    var base_url = $('meta[name=base-url]').attr("content");
    var applicationId="{{ $applicationId }}";

    $(document).ready(function() {
        loadSimilarApps();
    });

    function loadSimilarApps() {
        var block_element = $("#similar-apps");
        var block_content = $("#similar-apps span");
        $.ajax({
            type: "GET",
            dataType: 'json',
            url: base_url+'/api/get-similar-applications/'+applicationId,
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
            success: function(data) {
                if (data.apps && data.apps.length > 0){
                    var apps = data.apps.map(function(app) {
                        return '<a class="x-small dashed-border" target="_blank" href="' + base_url + '/manage-applications/' + app + '">INGOT-' + app + '</a>';
                    }).join(', ');
                    block_content.html(apps);
                } else {
                    block_content.html('No similar applications!');
                }

                block_element.unblock();
            },
            error: function () {
                block_element.unblock();
            }
        });
    }
</script>
