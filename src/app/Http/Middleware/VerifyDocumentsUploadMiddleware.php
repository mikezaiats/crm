<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Illuminate\Http\Request;

class VerifyDocumentsUploadMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (in_array($user->role->name, Role::$idwise_documents_upload)) {
            return $next($request);
        }

        session()->flash('fail', trans('content.not_allowed_to_perform'));

        return redirect()->back();
    }
}
