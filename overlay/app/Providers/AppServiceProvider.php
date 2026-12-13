<?php

namespace App\Providers;

use App\Support\Datas;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Datas::$feriados = config('sindicancia.feriados', []);
    }
}
