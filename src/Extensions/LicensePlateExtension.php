<?php

namespace Yamous\Faker\LicensePlate\Extensions;

use Xefi\Faker\Exceptions\MaximumTriesReached;
use Xefi\Faker\Extensions\Extension;

class LicensePlateExtension extends Extension
{
    protected string $pattern = '[A]{2}-[0]{3}-[A]{2}';
    protected string $allowedLetters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    protected string $allowedDigits  = '0123456789';
    protected array $forbiddenLetters = [];
    protected array $forbiddenDigits = [];
    protected array $forbiddenCombos = [];
    protected int $maxAttempts = 100;

    public function plate(?string $format = null): string
    {
        $pattern = $format ?? $this->pattern;
        $attempts = 0;

        do {
            $plate = $this->generatePlate($pattern);
            $attempts++;
        } while ($this->isForbidden($plate) && $attempts < $this->maxAttempts);

        if ($attempts >= $this->maxAttempts) {
            throw new MaximumTriesReached('Unable to generate valid plate after ' . $this->maxAttempts . ' attempts');
        }

        return $plate;
    }

    protected function generatePlate(string $pattern): string
    {
        $letters = strtoupper($this->getAllowedLetters());
        $digits = $this->getAllowedDigits();

        return preg_replace_callback('/\[([A0])\](\{(\d+)\})?/', function ($matches) use ($letters, $digits) {
            $type = $matches[1];
            $repeat = isset($matches[3]) ? (int)$matches[3] : 1;

            $pool = $type === 'A' ? $letters : $digits;
            $result = '';
            for ($i = 0; $i < $repeat; $i++) {
                $result .= $pool[random_int(0, strlen($pool) - 1)];
            }
            return $result;
        }, $pattern);
    }

    protected function getAllowedLetters(): string
    {
        return str_replace($this->forbiddenLetters, '', $this->allowedLetters);
    }

    protected function getAllowedDigits(): string
    {
        return str_replace($this->forbiddenDigits, '', $this->allowedDigits);
    }

    protected function isForbidden(string $plate): bool
    {
        foreach ($this->forbiddenCombos as $combo) {
            if (str_contains($plate, $combo)) {
                return true;
            }
        }
        return false;
    }
}