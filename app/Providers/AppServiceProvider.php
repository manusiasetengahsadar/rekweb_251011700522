<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Catat query SQL ke storage/logs/laravel.log (bukan dump(), karena dump()
        // merusak response JSON). Hanya aktif kalau APP_DEBUG=true.
        if (config('app.debug')) {
            DB::listen(function ($query) {
                Log::debug('SQL', [
                    'sql'      => $query->sql,
                    'bindings' => $query->bindings,
                    'time_ms'  => $query->time,
                ]);
            });
        }
    }
}