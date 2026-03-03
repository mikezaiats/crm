<?php

namespace App\Http\Middleware;

use App\Models\Permission;
use Closure;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Cache;

class IngotbrokersMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (auth()->check()) {
            $this->registerApplicationPolicies();
        }

        return $next($request);
    }

    /**
     * Register the application's policies.
     */
    public function registerApplicationPolicies()
    {
        // Using Laravel's cache to reduce the load on the database.
        // The key used for caching is based on the user's ID if authenticated,
        // otherwise a generic 'permissions' key is used.
        $cacheKey = auth()->check() ? 'permissions_for_user_' . auth()->id() : 'guest_permissions';

        $permissions = Cache::remember($cacheKey, 60 * 60, function () {
            if (auth()->check()) {
                // Here we are assuming that the role relation is already loaded,
                // or it is loaded lazily without additional queries. Otherwise, consider eager loading it.
                return json_decode(auth()->user()->role?->permissions, true) ?? [];
            } else {
                // Fetching permissions for guest users or default permissions.
                return Permission::query()->pluck('permission')->toArray();
            }
        });

        // Define gates for each permission only if they haven't been already defined.
        // This avoids redefining gates unnecessarily.
        foreach ($permissions as $permission_name) {
            if (!Gate::has($permission_name)) {
                Gate::define($permission_name, function ($user) use ($permission_name) {
                    // Assuming 'hasAccess' is a method that checks if the user has the given permission.
                    // This should also be optimized possibly using in-memory storage if it performs any queries.
                    return $user->hasAccess([$permission_name]);
                });
            }
        }
    }
}
