@if($multiSteps && affiliate_config_key('sumsub_enabled', $user->application->affiliateWebsite?->iso))
    <div wire:ignore>
        @include('templates.crm.partials.sumsub')
    </div>
@else
    @include('templates.crm.forms.agent-documents-form')
@endif
