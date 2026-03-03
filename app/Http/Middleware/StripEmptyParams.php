<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class StripEmptyParams
{
    /** @var array<string> Paths excluded from empty param stripping. */
    protected array $except = [
        'confirmation/*',
        'webhooks/*',
    ];

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if ($this->shouldSkip($request)) {
            return $next($request);
        }

        if (config('telescope.enabled') == true && $request->segment(1) == config('telescope.path')) {
            return $next($request);
        }

        $query = $request->query();
        $querycount = count($query);

        foreach ($query as $key => $value) {
            if (empty($value) && $value != '0') {
                unset($query[$key]);
            }
        }

        if ($querycount > count($query)) {
            $path = url()->current() . (! empty($query) ? '/?' . http_build_query($query) : '');

            return redirect()->to($path);
        }

        return $next($request);
    }

    protected function shouldSkip(Request $request): bool
    {
        foreach ($this->except as $pattern) {
            if ($request->is($pattern)) {
                return true;
            }
        }

        return false;
    }
}
