<?php

namespace DoramaTracker\Helpers;

class FlagHelper
{
    private static array $flags = [
        'kr' => ['name' => 'Корея', 'file' => 'kr.png'],
        'th' => ['name' => 'Таиланд', 'file' => 'th.png'],
        'jp' => ['name' => 'Япония', 'file' => 'jp.png'],
        'cn' => ['name' => 'Китай', 'file' => 'cn.png'],
        'tw' => ['name' => 'Тайвань', 'file' => 'tw.png'],
    ];

    public static function getFlag(string $code): string
    {
        $code = strtolower($code);

        if (!isset(self::$flags[$code])) {
            return '🏳️';
        }

        $flag = self::$flags[$code];

        // Определяем правильный путь
        $baseUrl = '/assets/images/flags/';
        $imagePath = $baseUrl . $flag['file'];

        return '<img src="' . $imagePath . '" alt="' . $flag['name'] . '" class="flag-icon" style="width: 24px; height: 16px; vertical-align: middle;">';
    }

    public static function getFlagWithName(string $code, string $name): string
    {
        return self::getFlag($code) . ' ' . htmlspecialchars($name);
    }
}
