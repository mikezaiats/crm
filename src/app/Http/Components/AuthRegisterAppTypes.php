<?php

namespace App\Http\Components;

use App\Models\AppType;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class AuthRegisterAppTypes extends Component
{
    public array $app_types = [];

    public function mount(string $app_type = 'individual'): void
    {
        $current_affiliate_id = site_current()?->id;
        $partner_app_types = AppType::$partnerAppTypes;
        $registrable_app_types = AppType::$registrable;

        $this->app_types = AppType::query()
            ->translated()
            ->whereNot('name', $app_type)
            ->whereIn('name', $registrable_app_types)
            ->when(
                in_array($app_type, $partner_app_types, true),
                fn ($q) => $q->whereIn('name', $partner_app_types)
                    ->whereNotIn('name', [AppType::AGENT_CORPORATE]),
                fn ($q) => $q->whereNotIn('name', $partner_app_types)
            )
            ->when(
                filled($current_affiliate_id),
                fn ($q) => $q->whereJsonContains('websites', (string) $current_affiliate_id)
            )
            ->orderBy('name')
            ->pluck('display_name', 'name')
            ->all();
    }

    public function render(): View
    {
        return view('components.auth-register-app-types');
    }
}
