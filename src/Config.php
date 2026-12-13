<?php

declare(strict_types=1);

namespace AnatelLibrary;

use Symfony\Component\Dotenv\Dotenv;

final readonly class Config
{
    public function __construct(string $configFile = '')
    {
        $configFile = !empty($configFile) ? $configFile : $this->useDefaultEnv();

        if (! file_exists($configFile)) {
            throw new \RuntimeException("The {$this->configFile} file not found.");
        }

        (new Dotenv())->load($configFile);
    }

    public function var($key): mixed
    {
        return $_ENV[$key];
    }

    public function vars(): array
    {
        return $_ENV;
    }

    private function useDefaultEnv(): string
    {
        return dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . '.env';
    }
}
