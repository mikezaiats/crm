<?php

namespace App\Mail;

use App\Models\AffiliateWebsite;
use App\Models\Order;
use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class NotifyActionAssignUpdate extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public $type;

    public $lang;

    public $source;

    public $metadata;

    public $url = null;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($item, $lang = 'en')
    {
        $this->lang = $lang;

        $this->onQueue(config('queue.connections.database.queue_notify'));

        // get first user domain in the role
        $domain = AffiliateWebsite::query()
            ->whereHas('application.user.role', function ($q) use ($item) {
                $q->where('id', $item->role_id);
            })->value('name') ?? AffiliateWebsite::FALLBACK_SITE_NAME;
        $domain = source_host($domain);

        if ($item instanceof Transaction) {
            $this->type = $item->transactionType->name;
            $this->url = $domain.route('manage-transactions.show', $item->id, [], false) ?? url()->current();
        } elseif ($item instanceof Order) {
            $this->type = $item->orderType->name;
            $this->url = $domain.route('manage-orders.show', $item->id, [], false) ?? url()->current();
        } else {
            $this->type = 'Unknown';
        }

        $this->subject = trans('emails.new_row_assigned', ['type' => $this->type], $this->lang);

        $this->source = source_host($item->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.admin.transaction_update');
    }
}
