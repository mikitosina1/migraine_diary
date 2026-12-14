<?php

namespace Modules\MigraineDiary\App\Providers;

use App\Services\ModuleSettingsInitializer;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Modules\MigraineDiary\App\Models\Attack;
use Modules\MigraineDiary\App\Policies\AttackPolicy;
use Modules\MigraineDiary\App\Repositories\AttackRepository;
use Modules\MigraineDiary\App\Repositories\UserMedRepository;
use Modules\MigraineDiary\App\Repositories\UserSymptomRepository;
use Modules\MigraineDiary\App\Repositories\UserTriggerRepository;
use Modules\MigraineDiary\App\Services\AttackService;

class MigraineDiaryServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'MigraineDiary';

    protected string $moduleNameLower = 'migrainediary';

    /**
     * Boot the application events.
     *
     */
    public function boot(): void
    {
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/migrations'));

        Gate::policy(Attack::class, AttackPolicy::class);

        $this->app->make(ModuleSettingsInitializer::class)
            ->initialize($this->moduleName, 'migraine-diary');
    }

    /**
     * Register translations.
     */
    public function registerTranslations(): void
    {
        $langPath = resource_path('lang/'.$this->moduleNameLower);

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, $this->moduleNameLower);
            $this->loadJsonTranslationsFrom($langPath);
        } else {
            $this->loadTranslationsFrom(module_path($this->moduleName, 'resources/lang'), $this->moduleNameLower);
            $this->loadJsonTranslationsFrom(module_path($this->moduleName, 'resources/lang'));
        }
    }

    /**
     * Register config.
     */
    protected function registerConfig(): void
    {
        $this->publishes(
            [module_path($this->moduleName, 'config/config.php') => config_path($this->moduleNameLower.'.php')],
            'config'
        );
        $this->mergeConfigFrom(module_path($this->moduleName, 'config/config.php'), $this->moduleNameLower);
    }

    /**
     * Register views.
     */
    public function registerViews(): void
    {
        $this->loadViewsFrom(
            module_path($this->moduleName, 'resources/views'),
            $this->moduleNameLower
        );
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
        $this->app->bind(AttackService::class, function ($app) {
            return new AttackService(
                $app->make(AttackRepository::class),
                $app->make(UserSymptomRepository::class),
                $app->make(UserTriggerRepository::class),
                $app->make(UserMedRepository::class)
            );
        });
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }
}
