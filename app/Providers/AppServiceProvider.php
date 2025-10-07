<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Models\CountryMaster;
 use App\Models\VisaMaster;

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
    Paginator::useBootstrap();

    view()->composer('*', function ($view) {
        // Countries
        $countries = CountryMaster::where('isDelete', 0)
            ->where('iStatus', 1)
            ->orderBy('strCountryName', 'asc')
            ->get();

        // Visas
        $visas = VisaMaster::where('isDelete', 0)
            ->where('iStatus', 1)
            ->orderBy('strVisaName', 'asc')
            ->get();

        $view->with([
            'countriesMenu' => $countries,
            'visasMenu'     => $visas
        ]);
    });
}

}
