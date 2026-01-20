<div class="card">
    <div class="card-header">
        <h4 class="card-title">
            {{ __('content.internal_events') }}
        </h4>
    </div>

    <div class="card-body pt-0">
        <div id="user-internal-events">
            <span class="max-height-200-x-overflow w-100"></span>
        </div>
    </div>
</div>

<script>
    var base_url = $('meta[name=base-url]').attr("content");
    var applicationId="{{ $applicationId }}";

    $(document).ready(function() {
        loadInternalEvents();
    });

    function loadInternalEvents() {
        var block_element = $("#user-internal-events");
        var block_content = $("#user-internal-events span");
        $.ajax({
            type: "GET",
            dataType: 'json',
            url: base_url+'/api/get-user-internal-events/'+applicationId,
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
                if (data.data && data.data.length > 0){
                    var events = '<ul class="list-group list-group-flush">';
                    data.data.forEach(function (event) {
                        const statusText = event.status.charAt(0).toUpperCase() + event.status.slice(1);
                        const statusClass = event.status === 'approved' ? 'bg-success' : (event.status === 'rejected' ? 'bg-danger' : 'bg-secondary');
                        events += `
                            <li class="list-group-item px-0">
                                <div class="text-uppercase h6">
                                    ${event.event_name.replace(/_/g, ' ')}
                                </div>
                                <div class="small text-muted d-flex align-items-center gap-2 mt-05">
                                    <span class="badge ${statusClass}">${statusText}</span>
                                    <span>${event.created_at.replace('T', ' ').replace('.000000Z', '')}</span>
                                </div>
                            </li>
                        `;
                    });
                    events += '</ul>';
                    block_content.html(events);
                } else {
                    block_content.html('No internal events!');
                }
                block_element.unblock();
            },
            error: function () {
                block_element.unblock();
            }
        });
    }
</script>
