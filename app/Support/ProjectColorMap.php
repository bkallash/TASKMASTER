<?php

namespace App\Support;

class ProjectColorMap
{
    /**
     * @return array<string, array{color: string, name: string}>
     */
    public static function all(): array
    {
        return [
            'red' => ['color' => '#FF453A', 'name' => 'status-red'],
            'orange' => ['color' => '#FF9F0A', 'name' => 'status-orange'],
            'yellow' => ['color' => '#FFD60A', 'name' => 'yellow-400'],
            'green' => ['color' => '#32D74B', 'name' => 'status-green'],
            'cyan' => ['color' => '#22D3EE', 'name' => 'cyan-400'],
            'blue' => ['color' => '#0A84FF', 'name' => 'status-blue'],
            'indigo' => ['color' => '#6366F1', 'name' => 'indigo-500'],
            'purple' => ['color' => '#BF5AF2', 'name' => 'status-purple'],
        ];
    }

    public static function hex(string $color): string
    {
        return self::all()[$color]['color'] ?? self::all()['red']['color'];
    }

    /**
     * @return array{color: string, name: string}
     */
    public static function resolve(string $color): array
    {
        return self::all()[$color] ?? self::all()['red'];
    }
}
