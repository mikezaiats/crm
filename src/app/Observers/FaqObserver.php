<?php

namespace App\Observers;

use App\Models\Faq;
use App\Models\Seo;
use Illuminate\Support\Str;

class FaqObserver
{
    public function created(Faq $faq)
    {
        Seo::query()->create([
            'key' => Str::slug($faq->question, '-'),
            'model_name' => 'Faq',
            'model_id' => $faq->id,
            'title' => $faq->question,
        ]);
    }

    public function saved(Faq $faq)
    {
        Seo::query()->updateOrCreate([
            'model_name' => 'Faq',
            'model_id' => $faq->id,
        ], [
            'key' => $faq->slug,
            'title' => $faq->question,
        ]);
    }

    public function deleted(Faq $faq)
    {
        Seo::query()->where([
            'model_name' => 'Faq',
            'model_id' => $faq->id,
        ])->delete();
    }
}
