<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class ImpersonationMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        try {
            $is_allowed_to_edit = User::canEditWhileImpersonating();

            if ($is_allowed_to_edit
            || !auth()->check()
            || !$request->session()->has('original_user_id')
            || $request->is('*livewire*')
            || $request->is('*logout*')) {
                return $next($request);
            }

            // ignore the rule for these routes and if the auth is CS
            $is_auth_cs = in_array(auth()->user()?->role?->name, Role::$customer_services);
            $route = $request->route()->getName();

            if (in_array($route, ['store-demo-account', 'store-real-account']) && $is_auth_cs) {
                return $next($request);
            }

            if ($request->method() !== Request::METHOD_GET) {
                $request->session()->flash('fail', __('content.you_cannot_perform_this_action_while_impersonating'));

                return redirect()->back();
            }
        } catch (Throwable $e) {
            Log::error('ImpersonationMiddleware error', [
                'message' => $e->getMessage(),
                'user_id' => auth()->id(),
                'path' => $request->getPathInfo(),
            ]);
        }

        return $next($request);
    }
}
