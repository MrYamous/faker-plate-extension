<?php

use Random\Randomizer;
use Yamous\Faker\LicensePlate\Extensions\LicensePlateExtension;
use Yamous\Faker\LicensePlate\Tests\TestCase;
use Xefi\Faker\Exceptions\MaximumTriesReached;

class LicensePlateExtensionTest extends TestCase
{
    protected LicensePlateExtension $plateExtension;

    protected function setUp(): void
    {
        parent::setUp();

        $this->plateExtension = new LicensePlateExtension(new Randomizer());
    }

    private function setProtectedProperty(string $property, $value): void
    {
        $reflection = new \ReflectionClass($this->plateExtension);
        $prop = $reflection->getProperty($property);
        $prop->setAccessible(true);
        $prop->setValue($this->plateExtension, $value);
    }

    public function testGenerateDefaultPlate()
    {
        $plate = $this->faker->plate();

        $this->assertMatchesRegularExpression('/^[A-Z]{2}-[0-9]{3}-[A-Z]{2}$/', $plate);
    }

    public function testGenerateCustomFormat()
    {
        $format = '[A]{3}-[0]{2}';
        $plate = $this->faker->plate($format);

        $this->assertMatchesRegularExpression('/^[A-Z]{3}-[0-9]{2}$/', $plate);
    }

    public function testForbiddenLetters()
    {
        $this->setProtectedProperty('forbiddenLetters', ['O', 'I', 'U']);

        for ($i = 0; $i < 50; $i++) {
            $plate = $this->plateExtension->plate();
            $this->assertStringNotContainsString('O', $plate);
            $this->assertStringNotContainsString('I', $plate);
            $this->assertStringNotContainsString('U', $plate);
        }
    }

    public function testForbiddenDigits()
    {
        $this->setProtectedProperty('forbiddenDigits', ['0']);

        for ($i = 0; $i < 50; $i++) {
            $plate = $this->plateExtension->plate();
            $this->assertStringNotContainsString('0', $plate);
        }
    }

    public function testForbiddenCombos()
    {
        $this->setProtectedProperty('forbiddenCombos', ['SS', 'WW']);

        for ($i = 0; $i < 50; $i++) {
            $plate = $this->plateExtension->plate();
            $this->assertStringNotContainsString('SS', $plate);
            $this->assertStringNotContainsString('WW', $plate);
        }
    }

    public function testMaximumTriesReached()
    {
        $this->expectException(MaximumTriesReached::class);

        $this->setProtectedProperty('forbiddenLetters', str_split('ABCDEFGHIJKLMNOPQRTUVWXYZ'));
        $this->setProtectedProperty('forbiddenCombos', ['SS']);
        $this->setProtectedProperty('maxAttempts', 10);

        $this->plateExtension->plate();
    }
}