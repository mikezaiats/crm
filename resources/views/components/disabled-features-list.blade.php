<div class="card">
    <div class="card-header">
        <h4 class="card-title">{{ __('content.disabled_features_list') }}</h4>
    </div>
    <div class="card-content">
        <div class="card-body pt-0">
            <ul id="disabled-features-list" class="list-group" style="max-height: 400px;overflow-y: auto"></ul>
        </div>
    </div>
</div>
<script>
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');

    function disabledFeaturesList() {
        $.ajax({
            type: "GET",
            dataType: 'json',
            data: {
                _token: _token,
            },
            url: base_url + '/api/fraud/get-disabled-account-features/{{ $applicationId }}',
            success: function(data) {
                var featureList = "";
                if (data.application_features.length) {
                    for (var i = 0; i < data.application_features.length; i++) {
                        var item = data.application_features[i];
                        var name = "";
                        var date = new Date(item.created_at).toLocaleString();
                        
                        if (item.active) {
                            name = item.disable_type.name;
                        } else {
                            if (item.disable_type.name == "Disable Automation") {
                                name = "{{ __('content.enable_automation') }}";
                            } else {
                                name = "{{ __('content.enable_withdrawals') }}";
                            }
                        }

                        featureList += `
                            <li class="list-group-item list-group-flush d-flex w-100 mb-1 rounded">
                                <div style="width: inherit">
                                    <h6 class="font-weight-bold"> ` + name + ` </h6>
                                    `
                        if (item.active) {
                            featureList += `<p>${item.comment}</p>`
                        }


                        featureList += `</div>
                            <span class="small"> ` + date + `</span>
                        </li>`
                    }

                } else {
                    var featureList = `
                        <li class="list-group-item list-group-flush d-flex w-100">
                            <i class="las la-exclamation-circle la-2x mr-2 align-self-center"></i>
                            <div style="width: inherit">
                            <h6 class="mb-0 pb-0"> {{ __('content.no_data_available') }} </h6>
                            </div>
                        </li>
                    `
                }

                $("#disabled-features-list").html(featureList);
            }
        });
    }
    disabledFeaturesList()
</script>
