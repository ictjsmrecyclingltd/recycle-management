<?php
namespace App\Providers;

use App\Contracts\Service\AuthServiceContract;

// Auth Services
use App\Services\AuthService;
use App\Services\SearchService;
use App\Services\BackOffice\UserService;
use App\Services\BackOffice\MediaService;
use App\Services\BackOffice\EWasteService;
use App\Services\BackOffice\ClientService;
use App\Services\BackOffice\SettingService;
use App\Services\BackOffice\CompanyService;
use App\Services\BackOffice\RecycleService;
use App\Services\BackOffice\ActivityLogService;

use App\Services\BackOffice\MetalCompositionService;
use App\Services\BackOffice\MetalCompositionItemService;

// Auth ServiceContract
use App\Contracts\Service\SearchServiceContract;
use App\Contracts\Service\BackOffice\UserServiceContract;
use App\Contracts\Service\BackOffice\MediaServiceContract;
use App\Contracts\Service\BackOffice\EWasteServiceContract;
use App\Contracts\Service\BackOffice\ClientServiceContract;
use App\Contracts\Service\BackOffice\SettingServiceContract;
use App\Contracts\Service\BackOffice\CompanyServiceContract;
use App\Contracts\Service\BackOffice\RecycleServiceContract;
use App\Contracts\Service\BackOffice\ActivityLogServiceContract;
use App\Contracts\Service\BackOffice\MetalCompositionServiceContract;
use App\Contracts\Service\BackOffice\MetalCompositionItemServiceContract;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Auth
        $this->app->bind(AuthServiceContract::class, AuthService::class);
        $this->app->bind(SearchServiceContract::class, SearchService::class);

        $this->app->bind(MediaServiceContract::class, MediaService::class);

        $this->app->bind(UserServiceContract::class, UserService::class);
        $this->app->bind(RecycleServiceContract::class, RecycleService::class);

        $this->app->bind(EWasteServiceContract::class, EWasteService::class);
        $this->app->bind(ClientServiceContract::class, ClientService::class);
        $this->app->bind(CompanyServiceContract::class, CompanyService::class);
        $this->app->bind(MetalCompositionServiceContract::class, MetalCompositionService::class);
        $this->app->bind(MetalCompositionItemServiceContract::class, MetalCompositionItemService::class);

        $this->app->bind(SettingServiceContract::class, SettingService::class);
        $this->app->bind(ActivityLogServiceContract::class, ActivityLogService::class);
    }

    public function boot(): void
    {
        //
    }
}
