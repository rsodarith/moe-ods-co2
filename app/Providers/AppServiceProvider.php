<?php

namespace App\Providers;

use App\Services\DatabaseTranslationLoader;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Manager;
use Illuminate\Foundation\AliasLoader;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Yajra\DataTables\Facades\DataTables;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->extend('translation.loader', function ($loader, $app) {
            return new DatabaseTranslationLoader($app['files'], $app['path.lang']);
        });

        $loader = AliasLoader::getInstance();
        $loader->alias('Breadcrumbs', Breadcrumbs::class);
        $loader->alias('Datatables', DataTables::class);
        $loader->alias('DataTables', DataTables::class);
        $loader->alias('QrCode', QrCode::class);
    }

    public function boot(): void
    {
        URL::defaults(['locale' => 'kh']);

        Manager::macro('register', function (string $name, callable $callback) {
            return $this->for($name, $callback);
        });
    }
}
