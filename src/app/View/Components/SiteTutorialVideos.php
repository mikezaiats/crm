<?php

namespace App\View\Components;

use App\Models\TutorialVideo;
use Illuminate\View\Component;

class SiteTutorialVideos extends Component
{
    public $get_videos;

    public function __construct()
    {
        $this->get_videos = TutorialVideo::getTranslatedContent(TutorialVideo::getData(new TutorialVideo(), [
            'where_in_arr' => ['key' => ['open-individual-account']],
            'with_relations' => ['translations'],
        ]), session('locale'))->pluck('link', 'key')->toArray();
    }

    public function render()
    {
        return view('components.site-tutorial-video');
    }
}
