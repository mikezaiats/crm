@if($multiSteps && current_affiliate_config_key('sumsub', $user->application->affiliateWebsite?->iso) == 'true' )
    <div wire:ignore>
        @include('templates.crm.partials.sumsub')
    </div>
@else
    @include('templates.crm.forms.agent-documents-form')
@endif
