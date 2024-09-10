<?php

namespace Concept24\TextEditIndex;

use Illuminate\Support\Facades\Route;
use Laravel\Nova\Http\Middleware\Authorize;
use Laravel\Nova\Nova;
use Laravel\Nova\Events\ServingNova;
use Illuminate\Support\ServiceProvider;

class FieldServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->app->booted(function(){
            $this->routes();
        });

        Nova::serving(function (ServingNova $event) {
            Nova::script('text-edit-index', __DIR__.'/../dist/js/field.js');
            Nova::style('text-edit-index', __DIR__.'/../dist/css/field.css');
        });
    }

    protected function routes()
    {
       if ($this->app->routesAreCached()){
           return;
       }

        Route::middleware(['nova'])
                ->prefix('concept24/text-edit-index')
                ->group(__DIR__.'/../routes/api.php');

    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
