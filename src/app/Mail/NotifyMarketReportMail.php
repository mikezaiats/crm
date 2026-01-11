<?php

namespace App\Mail;

use App\Models\MarketReport as MarketReportModel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class NotifyMarketReportMail extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public $report;

    public function __construct(public $report_id, public $lang, public $source, public $user_email, public $user_name)
    {
        $report = MarketReportModel::query()->where(['status' => '1', 'id' => $report_id])->get();
        $report = MarketReportModel::getTranslatedContent($report, $lang)->first();

        $this->subject = $report->title;
        $this->lang = $lang;

        $this->source = $source;
        $this->metadata = [
            'source' => $this->source,
        ];

        $this->report = $report;
        if ($report->image) {
            $this->attach(Storage::url('/storage/blogs/' . $report->image));
        }
    }

    public function build(): self
    {
        return $this->markdown('emails.notify-market-report');
    }
}
