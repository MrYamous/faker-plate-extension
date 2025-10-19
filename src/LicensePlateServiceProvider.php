<?php
namespace Yamous\Faker\LicensePlate;

use Xefi\Faker\Providers\Provider;
use Yamous\Faker\LicensePlate\Extensions\LicensePlateExtension;

class LicensePlateServiceProvider extends Provider
{
    public function boot(): void
    {
        $this->extensions([
            LicensePlateExtension::class
        ]);
    }
}