<?php

namespace App\Providers;

use App\Repositories\CityRepository;
use App\Repositories\RoleRepository;
use App\Repositories\CareerRepository;
use App\Repositories\AppTypeRepository;
use App\Repositories\CountryRepository;
use Illuminate\Support\ServiceProvider;
use App\Repositories\CurrencyRepository;
use App\Repositories\LanguageRepository;
use App\Repositories\ProvinceRepository;
use App\Repositories\OrderTypeRepository;
use App\Repositories\TicketTagRepository;
use App\Repositories\MailTemplateRepository;
use App\Repositories\TradingServerRepository;
use App\Repositories\PaymentGatewayRepository;
use App\Repositories\UserPreferenceRepository;
use App\Repositories\TradingPlatformRepository;
use App\Repositories\TransactionTypeRepository;
use App\Repositories\AffiliateWebsiteRepository;
use App\Repositories\RegulationEntityRepository;
use App\Repositories\MtGroupRepositoryRepository;
use App\Repositories\SiteBankingDetailRepository;
use App\Repositories\ContactRequestSubjectRepository;
use App\Repositories\AffiliateWebsiteConfigRepository;
use App\Repositories\Interfaces\CityRepositoryInterface;
use App\Repositories\Interfaces\RoleRepositoryInterface;
use App\Repositories\Interfaces\CareerRepositoryInterface;
use App\Repositories\Interfaces\AppTypeRepositoryInterface;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Repositories\Interfaces\CurrencyRepositoryInterface;
use App\Repositories\Interfaces\LanguageRepositoryInterface;
use App\Repositories\Interfaces\ProvinceRepositoryInterface;
use App\Repositories\Interfaces\OrderTypeRepositoryInterface;
use App\Repositories\Interfaces\TicketTagRepositoryInterface;
use App\Repositories\Interfaces\MailTemplateRepositoryInterface;
use App\Repositories\Interfaces\TradingServerRepositoryInterface;
use App\Repositories\Interfaces\PaymentGatewayRepositoryInterface;
use App\Repositories\Interfaces\UserPreferenceRepositoryInterface;
use App\Repositories\Interfaces\TradingPlatformRepositoryInterface;
use App\Repositories\Interfaces\TransactionTypeRepositoryInterface;
use App\Repositories\Interfaces\AffiliateWebsiteRepositoryInterface;
use App\Repositories\Interfaces\RegulationEntityRepositoryInterface;
use App\Repositories\Interfaces\MtGroupRepositoryRepositoryInterface;
use App\Repositories\Interfaces\SiteBankingDetailRepositoryInterface;
use App\Repositories\Interfaces\ContactRequestSubjectRepositoryInterface;
use App\Repositories\Interfaces\AffiliateWebsiteConfigRepositoryInterface;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        foreach ($this->getRepositoriesWithInterfaces() as $interface => $repository) {
            $this->app->bind($interface, $repository);
        }
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
    }

    private function getRepositoriesWithInterfaces(): array
    {
        return [
            CityRepositoryInterface::class => CityRepository::class,
            ProvinceRepositoryInterface::class => ProvinceRepository::class,
            CountryRepositoryInterface::class => CountryRepository::class,
            CareerRepositoryInterface::class => CareerRepository::class,
            AffiliateWebsiteRepositoryInterface::class => AffiliateWebsiteRepository::class,
            MailTemplateRepositoryInterface::class => MailTemplateRepository::class,
            PaymentGatewayRepositoryInterface::class => PaymentGatewayRepository::class,
            RegulationEntityRepositoryInterface::class => RegulationEntityRepository::class,
            RoleRepositoryInterface::class => RoleRepository::class,
            AffiliateWebsiteConfigRepositoryInterface::class => AffiliateWebsiteConfigRepository::class,
            TradingPlatformRepositoryInterface::class => TradingPlatformRepository::class,
            TradingServerRepositoryInterface::class => TradingServerRepository::class,
            AppTypeRepositoryInterface::class => AppTypeRepository::class,
            CurrencyRepositoryInterface::class => CurrencyRepository::class,
            OrderTypeRepositoryInterface::class => OrderTypeRepository::class,
            LanguageRepositoryInterface::class => LanguageRepository::class,
            TransactionTypeRepositoryInterface::class => TransactionTypeRepository::class,
            TicketTagRepositoryInterface::class => TicketTagRepository::class,
            ContactRequestSubjectRepositoryInterface::class => ContactRequestSubjectRepository::class,
            SiteBankingDetailRepositoryInterface::class => SiteBankingDetailRepository::class,
            UserPreferenceRepositoryInterface::class => UserPreferenceRepository::class,
            MtGroupRepositoryRepositoryInterface::class => MtGroupRepositoryRepository::class
        ];
    }
}
