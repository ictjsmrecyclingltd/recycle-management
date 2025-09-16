<?php
namespace App\Providers;

use App\Contracts\Service\AuthServiceContract;

// Auth Services
use App\Contracts\Service\BackOffice\ActivityLogServiceContract;
use App\Contracts\Service\BackOffice\CompanyServiceContract;
use App\Contracts\Service\BackOffice\MediaServiceContract;
use App\Contracts\Service\BackOffice\EWasteServiceContract;
use App\Contracts\Service\BackOffice\ClientServiceContract;
use App\Contracts\Service\BackOffice\SettingServiceContract;
use App\Contracts\Service\SearchServiceContract;
use App\Services\AuthService;

// Auth Interfaces
use App\Services\BackOffice\ActivityLogService;
use App\Services\BackOffice\CompanyService;
use App\Services\BackOffice\MediaService;
use App\Services\BackOffice\EWasteService;
use App\Services\BackOffice\ClientService;
use App\Services\BackOffice\SettingService;
use App\Services\SearchService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Auth
        $this->app->bind(AuthServiceContract::class, AuthService::class);
        $this->app->bind(SearchServiceContract::class, SearchService::class);

        $this->app->bind(MediaServiceContract::class, MediaService::class);

        $this->app->bind(CompanyServiceContract::class, CompanyService::class);
        $this->app->bind(EWasteServiceContract::class, EWasteService::class);
        $this->app->bind(ClientServiceContract::class, ClientService::class);

        $this->app->bind(SettingServiceContract::class, SettingService::class);
        $this->app->bind(ActivityLogServiceContract::class, ActivityLogService::class);
    }

    public function boot(): void
    {
        //
    }
}
