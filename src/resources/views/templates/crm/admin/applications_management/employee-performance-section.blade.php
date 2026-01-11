<div class="row">
    @if (array_key_exists('app_parent_count', $performance))
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card pull-up">
                <div class="card-content">
                    <div class="card-body pb-1">
                        <h4 class="text-danger mb-1 text-uppercase font-weight-bold">{{ __('content.referral_accounts') }}</h4>
                        <h3 class="text-muted">{{ trans_choice('content.clients_number', $performance['app_parent_count']) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if (array_key_exists('app_closer_count', $performance))
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card pull-up">
                <div class="card-content">
                    <div class="card-body pb-1">
                        <h4 class="text-danger mb-1 text-uppercase font-weight-bold">{{ __('content.closed_deals') }}</h4>
                        <h3 class="text-muted">{{ trans_choice('content.deals_number', $performance['app_closer_count']) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if (array_key_exists('app_follower_count', $performance))
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card pull-up">
                <div class="card-content">
                    <div class="card-body pb-1">
                        <h4 class="text-danger mb-1 text-uppercase font-weight-bold">{{ __('content.following_up_deals') }}</h4>
                        <h3 class="text-muted">{{ trans_choice('content.deals_number', $performance['app_follower_count']) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if (array_key_exists('app_comments_count', $performance))
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card pull-up">
                <div class="card-content">
                    <div class="card-body pb-1">
                        <h4 class="text-danger mb-1 text-uppercase font-weight-bold">{{ __('content.comments') }}</h4>
                        <h3 class="text-muted">{{ trans_choice('content.comments_number', $performance['app_comments_count']) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if (array_key_exists('app_opportunities_count', $performance))
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card pull-up">
                <div class="card-content">
                    <div class="card-body pb-1">
                        <h4 class="text-danger mb-1 text-uppercase font-weight-bold">{{ __('content.opportunities') }}</h4>
                        <h3 class="text-muted">
                            {{ trans_choice('content.clients_number', $performance['app_opportunities_count']) }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if (array_key_exists('app_reminders_count', $performance))
        <div class="col-lg-4 col-md-6 col-12">
            <div class="card pull-up">
                <div class="card-content">
                    <div class="card-body pb-1">
                        <h4 class="text-danger mb-1 text-uppercase font-weight-bold">{{ __('content.reminders') }}</h4>
                        <h3 class="text-muted">{{ trans_choice('content.reminders_number', $performance['app_reminders_count']) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<div class="row">
    <div class="col-12">
       @include('templates.crm.partials.referral-links-chart')
    </div>
</div>
