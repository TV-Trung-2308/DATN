<?php

namespace App\Providers;

use App\Actions\Setting\FindDefaultSettingAction;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Model;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     * @throws Throwable
     */
    public function boot(): void
    {
        if ($this->app->environment() === 'production') {
            URL::forceScheme('https');
        }
        if (! $this->app->runningInConsole()) {
            $this->app->bind('default-setting', fn () => (new FindDefaultSettingAction)->handle());
            View::share('setting', $this->app->make('default-setting'));
        }
        Model::unguard();
    }
}
