<?php

namespace Biigle\Modules\HifisKpis;

use Biigle\Modules\HifisKpis\Jobs\RecordKpis;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;

class HifisKpisServiceProvider extends ServiceProvider
{

   /**
   * Bootstrap the application events.
   *
   * @param  Router  $router
   * @return  void
   */
    public function boot(Router $router)
    {
        $this->loadMigrationsFrom(__DIR__.'/Database/migrations');

        $router->group([
            'namespace' => 'Biigle\Modules\HifisKpis\Http\Controllers\Api',
        ], function ($router) {
            require __DIR__.'/Http/routes.php';
        });

        $this->publishes([
            __DIR__.'/config/hifis_kpis.php' => base_path('config/hifis_kpis.php'),
        ], 'config');

        if ($this->app->runningInConsole()) {
            $this->app->booted(function () {
                app(Schedule::class)
                    ->call(fn () => RecordKpis::dispatchSync())
                    // A name is required for onOneServer() with closures.
                    ->name('hifis-kpis-record')
                    ->dailyAt('00:05')
                    ->onOneServer();
            });
        }
    }

    /**
    * Register the service provider.
    *
    * @return  void
    */
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/config/hifis_kpis.php', 'hifis_kpis');
    }
}
