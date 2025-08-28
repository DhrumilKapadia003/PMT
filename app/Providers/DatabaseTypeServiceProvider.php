<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Doctrine\DBAL\Types\Type;
use Doctrine\DBAL\Platforms\AbstractPlatform;

class DatabaseTypeServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        if (!Type::hasType('timestamp')) {
            Type::addType('timestamp', \Doctrine\DBAL\Types\DateTimeType::class);
            $platform = \DB::getDoctrineSchemaManager()->getDatabasePlatform();
            $platform->markDoctrineTypeCommented(Type::getType('timestamp'));
        }
    }
}
