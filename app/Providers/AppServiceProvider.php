<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Response;
use Illuminate\Pagination\Paginator;
use App\Models\BaseModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Connection;
use Illuminate\Database\Query\Builder as QueryBuilder;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {

        // Use Bootstrap for pagination
        Paginator::useBootstrap();

        // Add security headers to every response
        Response::macro('addSecurityHeaders', function ($response) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
            $response->headers->set('Content-Security-Policy', "default-src 'self'; script-src 'self' https://trusted-cdn.com;");
            $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
            $response->headers->set('X-Content-Type-Options', 'nosniff');
            $response->headers->set('Referrer-Policy', 'no-referrer-when-downgrade');
            $response->headers->set('Permissions-Policy', 'geolocation=(self), microphone=()');

            return $response;
        });

        QueryBuilder::macro('lowercase', function () {
            $results = $this->get();
            return collect($results)->map(function ($item) {
                return (object) array_change_key_case((array) $item, CASE_LOWER);
            });
        });


        // Hook into the response lifecycle to apply the security headers
        \Illuminate\Support\Facades\Event::listen('Illuminate\Routing\Events\RouteMatched', function ($event) {
            \Response::macro('withSecurityHeaders', function () {
                return \response()->addSecurityHeaders();
            });
        });
    }
}
