<?php

namespace App\Providers;

use App\Repositories\AuthRepository;
use Illuminate\Support\ServiceProvider;
use App\Interfaces\MenuInterfaces;
use App\Interfaces\KategoriInterfaces;
use App\Repositories\MenuRepository;
use App\Repositories\KategoriRepository;
use App\Interface\AuthInterface;

use Illuminate\Support\Facades\App;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $bindings = [
            MenuInterfaces::class => MenuRepository::class,
            KategoriInterfaces::class => KategoriRepository::class,
            AuthInterface::class => AuthRepository::class,
        ];
        foreach ($bindings as $interface => $implementation){
    App::bind($interface, $implementation);
       
       }


    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
