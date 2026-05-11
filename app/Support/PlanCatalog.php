<?php

namespace App\Support;

use App\Models\User;

class PlanCatalog
{
    public const GOLD = 'gold';
    public const BRONZE = 'bronze';
    public const PLATINUM = 'platinum';

    public static function all(): array
    {
        return [
            self::GOLD => [
                'key' => self::GOLD,
                'label' => 'Starter',
                'price' => 'Free',
                'monthly_amount' => 0,
                'monthly_amount_label' => '0 IQD / month',
                'max_saved_codes' => 5,
                'max_history_fetch' => 5,
                'allowed_history_types' => ['qr'],
                'feature_access' => 'Core only',
                'future_features' => false,
                'description' => 'Free entry plan with 5 items total for testing and personal use.',
            ],
            self::BRONZE => [
                'key' => self::BRONZE,
                'label' => 'Growth',
                'price' => '7,500 IQD',
                'monthly_amount' => 7500,
                'monthly_amount_label' => '7,500 IQD / month',
                'max_saved_codes' => 50,
                'max_history_fetch' => 50,
                'allowed_history_types' => ['qr', 'barcode'],
                'feature_access' => 'Partial',
                'future_features' => false,
                'description' => 'Affordable monthly plan for freelancers and small businesses.',
            ],
            self::PLATINUM => [
                'key' => self::PLATINUM,
                'label' => 'Scale',
                'price' => '15,000 IQD',
                'monthly_amount' => 15000,
                'monthly_amount_label' => '15,000 IQD / month',
                'max_saved_codes' => null,
                'max_history_fetch' => 500,
                'allowed_history_types' => ['qr', 'barcode', 'scanned'],
                'feature_access' => 'Full',
                'future_features' => true,
                'description' => 'Low-cost unlimited plan for teams and high-volume workflows.',
            ],
        ];
    }

    public static function keys(): array
    {
        return array_keys(self::all());
    }

    public static function normalize(?string $plan): string
    {
        $key = strtolower((string) $plan);

        return array_key_exists($key, self::all()) ? $key : self::GOLD;
    }

    public static function details(?string $plan): array
    {
        $key = self::normalize($plan);

        return self::all()[$key];
    }

    public static function forUser(?User $user): array
    {
        return self::details($user?->plan);
    }
}
