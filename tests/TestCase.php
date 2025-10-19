<?php

namespace Yamous\Faker\LicensePlate\Tests;

use PHPUnit\Framework\TestCase as BaseTestCase;
use Xefi\Faker\Container\Container;
use Yamous\Faker\LicensePlate\LicensePlateServiceProvider;

class TestCase extends BaseTestCase
{
    protected Container $faker;

    protected function setUp(): void
    {
        Container::packageManifestPath('/tmp/packages.php');

        (new LicensePlateServiceProvider)->boot();

        $this->faker = new Container(false);
    }
}