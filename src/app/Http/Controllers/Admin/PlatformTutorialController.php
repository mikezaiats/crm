<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TutorialVideo;

class PlatformTutorialController extends Controller
{
    public function index()
    {
        $all_platform_tutorials = TutorialVideo::getTranslatedContent(TutorialVideo::getData(new TutorialVideo(), [
            'with_relations' => ['translations'],
        ]), session('locale'));

        return view('templates.crm.members.platform-tutorials', compact('all_platform_tutorials'));
    }
}
