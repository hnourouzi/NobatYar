<?php

namespace App\Support;

/**
 * Normalize and validate Iranian mobile numbers.
 */
final class PhoneNumber
{
    /**
     * Convert Persian/Arabic digits and country prefixes to 09XXXXXXXXX.
     */
    public static function normalize(string $phone): string
    {
        $normalized = strtr($phone, [
            '۰' => '0',
            '۱' => '1',
            '۲' => '2',
            '۳' => '3',
            '۴' => '4',
            '۵' => '5',
            '۶' => '6',
            '۷' => '7',
            '۸' => '8',
            '۹' => '9',
            '٠' => '0',
            '١' => '1',
            '٢' => '2',
            '٣' => '3',
            '٤' => '4',
            '٥' => '5',
            '٦' => '6',
            '٧' => '7',
            '٨' => '8',
            '٩' => '9',
        ]);

        $normalized = preg_replace('/[\s\-()]/', '', $normalized) ?? '';

        if (str_starts_with($normalized, '+98')) {
            $normalized = '0'.substr($normalized, 3);
        }

        if (str_starts_with($normalized, '0098')) {
            $normalized = '0'.substr($normalized, 4);
        }

        if (preg_match('/^98\d{10}$/', $normalized) === 1) {
            $normalized = '0'.substr($normalized, 2);
        }

        return $normalized;
    }

    /**
     * Validation pattern for a local Iranian mobile number.
     */
    public static function rule(): string
    {
        return 'regex:/^09\d{9}$/';
    }
}
