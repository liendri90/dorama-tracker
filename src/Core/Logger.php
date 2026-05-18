<?php

declare(strict_types=1);

namespace DoramaTracker\Core;

use Monolog\LogRecord;
use Monolog\Logger as MonologLogger;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\NativeMailerHandler;
use Monolog\Level;
use DoramaTracker\Core\Exceptions\AppException;

class Logger
{
    private static ?MonologLogger $logger = null;

    private static ?Config $config = null;

    public static function init(Config $config): void
    {
        self::$config = $config;
        self::$logger = new MonologLogger($config->get('app.name', 'DoramaTracker'));

        $logPath = $config->get('logging.path', __DIR__ . '/../../logs/app.log');
        $logLevel = $config->get('logging.level', 'debug');

        $logDir = dirname((string) $logPath);
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }

        $streamHandler = new StreamHandler($logPath, Level::fromName(strtoupper((string) $logLevel)));
        self::$logger->pushHandler($streamHandler);

        if ($config->get('app.debug', false)) {
            self::$logger->pushProcessor(function ($record) {
                $record['extra']['memory'] = memory_get_usage();
                $record['extra']['peak_memory'] = memory_get_peak_usage();
                return $record;
            });
        }
    }

    public static function getLogger(): MonologLogger
    {
        if (!self::$logger instanceof MonologLogger) {
            throw new AppException("Logger not initialized");
        }

        return self::$logger;
    }

    public static function debug(string $message, array $context = []): void
    {
        self::getLogger()->debug($message, $context);
    }

    public static function info(string $message, array $context = []): void
    {
        self::getLogger()->info($message, $context);
    }

    public static function warning(string $message, array $context = []): void
    {
        self::getLogger()->warning($message, $context);
    }

    public static function error(string $message, array $context = []): void
    {
        self::getLogger()->error($message, $context);
    }

    public static function critical(string $message, array $context = []): void
    {
        self::getLogger()->critical($message, $context);
    }
}
