<?php

declare(strict_types=1);

namespace AnatelLibrary;

use Symfony\Component\Dotenv\Dotenv;

final readonly class Config
{
    public function __construct(protected ?string $configFile = '')
    {
        if (empty($configFile)) {
            $this->useDefaultEnv();
        }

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

    private function useDefaultEnv(): void
    {
        $this->configFile = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . '.env';
    }
}
