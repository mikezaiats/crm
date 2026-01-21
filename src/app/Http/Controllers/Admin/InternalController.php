<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\GitInfo;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;

class InternalController extends Controller
{
    public function appVersion()
    {
        $app_name = config('app.name');

        $git = GitInfo::info();

        dd([
  'repo' => base_path(),
  '.git_exists' => is_dir(base_path('.git')),
  'HEAD_exists' => is_file(base_path('.git/HEAD')),
  'HEAD_readable' => is_readable(base_path('.git/HEAD')),
]);

        return view('templates.crm.admin.dashboard.app-version', compact('app_name', 'git'));
    }

    public function clearCache()
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');

        return redirect()->back()->with('success', __('content.cache_cleared_successfully'));
    }
}
