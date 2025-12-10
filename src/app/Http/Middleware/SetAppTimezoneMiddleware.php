<?php

namespace App\Http\Middleware;

use App\Models\ErrorLog;
use App\Models\Timezone;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Throwable;

class SetAppTimezoneMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        try {
            $delimiter = 'default';

            if (auth()->check()) {
                $delimiter = auth()?->id();
            } else {
                $location = geo_location();
                if (isset($location?->country_code2)) {
                    $delimiter = strtolower($location->country_code2);
                }
            }

            $timezone = Cache::remember("country_timezone_{$delimiter}", now()->addMonth(), function () {
                return $this->getTimezone();
            });

            app()->instance('localTimezone', $timezone);
        } catch (Throwable $e) {
            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'timezone middleware',
                'error' => $e->getMessage() ?? null,
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return $next($request);
    }

    private function getTimezone()
    {
        $user = auth()?->user();
        if ($user) {
            $timezone = $user->timezone?->name
            ?? Timezone::query()->whereRelation('countries', 'id', $user?->country_id)->pluck('name')->first();
        }

        return $timezone ?? config('app.timezone');
    }
}
