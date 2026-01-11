<?php

namespace App\Http\Middleware;

use Closure;

class StripEmptyParams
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
            $path = url()->current().(!empty($query) ? '/?'.http_build_query($query) : '');

            return redirect()->to($path);
        }

        return $next($request);
    }
}
