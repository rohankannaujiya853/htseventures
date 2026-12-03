<?php

namespace App\Services;

use App\Models\PlanSetting;
use Illuminate\Support\Facades\Schema;

class PlanConfig
{
    public static function get(string $key, mixed $default = null): mixed
    {
        if (!Schema::hasTable('plan_settings')) {
            return $default;
        }

        $value = PlanSetting::where('key', $key)->value('value');

        return $value === null ? $default : $value;
    }

    public static function number(string $key, float $default): float
    {
        return (float) self::get($key, $default);
    }

    public static function percent(string $key, float $default): float
    {
        return self::number($key, $default) / 100;
    }

    public static function packages(): array
    {
        $decoded = json_decode((string) self::get('packages', ''), true);

        return is_array($decoded) && $decoded !== [] ? $decoded : self::defaultPackages();
    }

    public static function activePackages(): array
    {
        return array_values(array_filter(self::packages(), fn ($package) => !empty($package['active'])));
    }

    public static function packageAmounts(bool $activeOnly = false): array
    {
        $rows = $activeOnly ? self::activePackages() : self::packages();

        return array_map(fn ($package) => (string) ($package['amount'] ?? ''), $rows);
    }

    public static function referralAmountForPackage(int $package): float
    {
        foreach (self::packages() as $row) {
            if ((int) ($row['amount'] ?? 0) === $package) {
                return (float) ($row['referral'] ?? 0);
            }
        }

        return 0;
    }

    public static function defaultPackages(): array
    {
        return [
            ['label' => 'BASIC', 'amount' => 749, 'referral' => 150, 'active' => true],
            ['label' => 'STANDARD', 'amount' => 1499, 'referral' => 300, 'active' => true],
            ['label' => 'LUXURY', 'amount' => 3499, 'referral' => 1000, 'active' => true],
            ['label' => 'BASIC OLD', 'amount' => 649, 'referral' => 150, 'active' => false],
            ['label' => 'LUXURY OLD', 'amount' => 2999, 'referral' => 1000, 'active' => false],
        ];
    }
}