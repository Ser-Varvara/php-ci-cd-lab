<?php

namespace App\Providers;

use App\Policies\LibraryPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        URL::forceRootUrl(config('app.url'));
        if (env('CODESPACES') === 'true' || env('CODESPACES') === true) {
            URL::forceScheme('https');
        }

        Gate::define('library.viewAny', [LibraryPolicy::class, 'viewAny']);
        Gate::define('library.view', [LibraryPolicy::class, 'view']);
        Gate::define('library.create', [LibraryPolicy::class, 'create']);
        Gate::define('library.manage', [LibraryPolicy::class, 'manage']);
    }
}
