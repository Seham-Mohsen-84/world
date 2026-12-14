<?php

namespace App\Providers;

use App\Http\Middleware\Geolocate;
use App\World\Commands\InstallWorldData;
use App\World\Commands\RefreshWorldData;
use App\World\Commands\UpdateGeoipDatabase;
use App\World\Data\WorldDataset;
use App\World\Geolocate\GeolocateService;
use App\World\World;
use App\World\WorldHelper;
use Illuminate\Foundation\AliasLoader;
use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;

class WorldServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(WorldDataset::class, fn () => new WorldDataset(null, (bool) config('world.modules.cities')));
        $this->app->scoped('world', WorldHelper::class);
        $this->app->scoped(GeolocateService::class);

        AliasLoader::getInstance()->alias('Country', World::class);
    }

    public function boot(Router $router): void
    {
        $this->loadRoutesFrom(base_path('routes/world.php'));
        $this->loadTranslationsFrom(lang_path('vendor/world'), 'world');

        if (config('world.modules.geolocate', true)) {
            $router->aliasMiddleware('geolocate', Geolocate::class);
        }

        if ($this->app->runningInConsole()) {
            $this->loadMigrationsFrom(database_path('migrations/world'));
            $this->commands([
                InstallWorldData::class,
                RefreshWorldData::class,
                UpdateGeoipDatabase::class,
            ]);
        }
    }
}
