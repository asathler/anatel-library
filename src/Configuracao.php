<?php

declare(strict_types=1);

namespace AnatelLibrary;

use Symfony\Component\Dotenv\Dotenv;

class Configuracao
{
    public function __construct(protected ?string $configFile = '')
    {
        if (empty($configFile)) {
            $this->configFile  = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . '.env';
        }

        if (! file_exists($configFile)) {
            throw new \RuntimeException("The {$this->configFile} file not found.");
        }

        (new Dotenv())->load($configFile);
    }

    public function var($chave)
    {
        return $_ENV[$chave];
    }

    public function vars()
    {
        return $_ENV;
    }
}
