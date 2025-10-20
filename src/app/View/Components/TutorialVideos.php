<?php

namespace App\View\Components;

use App\Models\TutorialVideo;
use Illuminate\View\Component;

class TutorialVideos extends Component
{
    public $routeName;

    public $get_video;

    public function __construct()
    {
        $locales = array_merge(array_keys(config('app.locales')), (array) config('app.locale'));

        $uri = request()->getRequestUri();

        // string filter
        $uri = trim($uri);
        foreach ($locales as $key) {
            $uri = str_replace("/$key/", '', $uri);
        }
        $uri = str_replace(['portal/', '//'], '', $uri);

        $this->get_video = TutorialVideo::getTranslatedContent(TutorialVideo::getData(new TutorialVideo(), [
            'where_arr' => ['key' => $uri],
            'with_relations' => ['translations'],
        ]), session('locale'))->first();
    }

    public function render()
    {
        return view('components.tutorial-videos');
    }
}
