<?php

namespace RedJasmine\FilamentAdmin;

use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Contracts\Plugin;
use Filament\Panel;
use RedJasmine\FilamentSupport\FilamentSupportPlugin;

class FilamentAdminPlugin implements Plugin
{
    public function getId() : string
    {
        return 'red-jasmine-filament-admin';
    }

    public function register(Panel $panel) : void
    {
        $panel->plugins([
            FilamentSupportPlugin::make(),
            FilamentShieldPlugin::make(),
        ]);
        //  $panel->discoverClusters(in: __DIR__.'/Clusters/', for: 'RedJasmine\\FilamentAdmin\\Clusters');

        $panel->discoverResources(in: __DIR__.'/Resources/', for: 'RedJasmine\\FilamentAdmin\\Resources');
    }

    public function boot(Panel $panel) : void
    {
        //
    }

    public static function make() : static
    {
        return app(static::class);
    }

    public static function get() : static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }
}
