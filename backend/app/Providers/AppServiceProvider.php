<?php

namespace App\Providers;

use App\Models\User;
use App\Support\Schema;
use App\Support\Site;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema as Database;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Site::class);
    }

    public function boot(): void
    {
        // Older MySQL versions on shared hosting limit index length.
        Database::defaultStringLength(191);

        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Password::defaults(fn () => Password::min(10));
        Gate::define('manage', fn (User $user) => $user->isAdmin());
        Paginator::defaultView('admin.pagination');

        View::composer('*', function ($view) {
            $view->with('site', app(Site::class))->with('schema', app(Schema::class));
        });

        RateLimiter::for('quotes', fn (Request $r) => [Limit::perMinute(5)->by($r->ip()), Limit::perDay(40)->by($r->ip())]);
        RateLimiter::for('login', fn (Request $r) => [
            Limit::perMinute(5)->by(strtolower($r->string('email')).'|'.$r->ip()),
            Limit::perMinute(20)->by($r->ip()),
        ]);
    }
}
