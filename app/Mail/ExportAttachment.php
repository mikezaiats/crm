<?php

namespace App\Mail;

use App\Exports\CSV;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;

class ExportAttachment extends Mailable
{
    use Queueable;

    public $lang;

    protected mixed $csv;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(CSV $csv, $lang = 'en')
    {
        $this->csv = serialize($csv);

        $this->lang = $lang;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        if (is_file($this->csv->getFileNamePath())) {
            $this->attach($this->csv->getFileNamePath());
        }

        return $this->view('emails.admin.export_attachment');
    }

    public function send($mailer)
    {
        $this->csv = unserialize($this->csv);

        $this->csv->render();

        parent::send($mailer);

        foreach ($this->attachments as $attachment) {
            if (file_exists($attachment['file'])) {
                unlink($attachment['file']);
            }
        }
    }
}
