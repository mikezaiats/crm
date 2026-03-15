<?php

namespace App\Providers;

use App\Events\User\UserApplicationApproved;
use App\Events\User\UserProfileInformationUpdated;
use App\Events\User\UserRegistered;
use App\Listeners\AdjustSubscriber;
use App\Listeners\CustomerIOSubscriber;
use App\Listeners\SyncUserToGetResponseListener;
use App\Models\AppOffer;
use App\Models\AppRelation;
use App\Models\Comment;
use App\Models\Faq;
use App\Models\FlagType;
use App\Models\MarketReport;
use App\Models\Order;
use App\Models\ProductCategory;
use App\Models\Ticket;
use App\Models\Transaction;
use App\Observers\AppOfferObserver;
use App\Observers\AppRelationObserver;
use App\Observers\CommentObserver;
use App\Observers\FaqObserver;
use App\Observers\FlagTypeObserver;
use App\Observers\MarketReportObserver;
use App\Observers\OrderObserver;
use App\Observers\ProductCategoryObserver;
use App\Observers\TicketObserver;
use App\Observers\TransactionObserver;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use SocialiteProviders\Manager\SocialiteWasCalled;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        'Illuminate\Auth\Events\Login' => [
            'App\Listeners\SuccessfulLoginLog',
        ],
        'Illuminate\Mail\Events\MessageSending' => [
            'App\Listeners\MailSendingListener',
        ],
        SocialiteWasCalled::class => [
            'SocialiteProviders\\Microsoft\\MicrosoftExtendSocialite@handle',
        ],
        UserApplicationApproved::class => [
            'App\Listeners\SendMobileWebhookEventListener',
            'App\Listeners\DeleteTempUserDocumentsListener',
        ],

        UserRegistered::class => [
            SyncUserToGetResponseListener::class,
        ],

        UserProfileInformationUpdated::class => [
            SyncUserToGetResponseListener::class,
        ],
    ];

    protected $subscribe = [
        // CustomerIOSubscriber::class,
        // AdjustSubscriber::class
    ];

    /**
     * The model observers for your application.
     *
     * @var array
     */
    protected $observers = [
        FlagType::class => [FlagTypeObserver::class],
        Faq::class => [FaqObserver::class],
        MarketReport::class => [MarketReportObserver::class],
        ProductCategory::class => [ProductCategoryObserver::class],
        Order::class => [OrderObserver::class],
        Transaction::class => [TransactionObserver::class],
        AppRelation::class => [AppRelationObserver::class],
        Ticket::class => [TicketObserver::class],
        Comment::class => [CommentObserver::class],
        AppOffer::class => [AppOfferObserver::class],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
