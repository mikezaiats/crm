<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendExportedExcelMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $subject;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(protected string $filePath, $subject = null)
    {
        $this->subject = "Export Data | $subject";
    }

    public function build()
    {
        if (is_file($this->filePath)) {
            $this->attach($this->filePath);
        }

        return $this->view('emails.admin.export_attachment');
    }

    public function send($mailer)
    {
        parent::send($mailer);

        foreach ($this->attachments as $attachment) {
            if (file_exists($attachment['file'])) {
                unlink($attachment['file']);
            }
        }
    }
}
