<?php

declare(strict_types=1);

namespace DoramaTracker\Core;

use DoramaTracker\Core\Exceptions\AppException;

class Config
{
    private static array $config = [];

    private static ?Config $instance = null;

    private function __construct()
    {
    }

    public static function getInstance(): self
    {
        if (!self::$instance instanceof \DoramaTracker\Core\Config) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function load(string $configPath): void
    {
        if (!file_exists($configPath)) {
            throw new AppException('Config file not found: ' . $configPath);
        }

        self::$config = require $configPath;
    }

    public function get(string $key, $default = null)
    {
        $keys = explode('.', $key);
        $value = self::$config;

        foreach ($keys as $segment) {
            if (!isset($value[$segment])) {
                return $default;
            }

            $value = $value[$segment];
        }

        return $value;
    }

    public function has(string $key): bool
    {
        $keys = explode('.', $key);
        $value = self::$config;

        foreach ($keys as $segment) {
            if (!isset($value[$segment])) {
                return false;
            }
            $value = $value[$segment];
        }

        return true;
    }
}
