<div class="form-group row">
    @if ($multiSteps ?? true)
        <div class="col-3 label-control">
            <img class="img-fluid white-filter icon3"
                src="{{ asset_local('templates/crm/default/imgs/client_eligibility.png') }}"
                alt="{{ $title }}">
        </div>
    @endif

    <div class="col-9 @if (!($multiSteps ?? true)) offset-md-3 @endif align-self-center">
        <label class="h5 font-weight-bold mb-0 text-uppercase">
            {{ $title }}
            @if ($showTrials ?? false)
                ({{ trans_choice('content.triels_number', $trialsCount ?? 0) }})
            @endif
        </label>
    </div>
</div>