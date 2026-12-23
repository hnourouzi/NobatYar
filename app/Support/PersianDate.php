<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * Jalali calendar helpers for display without a third-party package.
 */
final class PersianDate
{
    /**
     * @var array<int, string>
     */
    private const MONTHS = [
        1 => 'فروردین',
        2 => 'اردیبهشت',
        3 => 'خرداد',
        4 => 'تیر',
        5 => 'مرداد',
        6 => 'شهریور',
        7 => 'مهر',
        8 => 'آبان',
        9 => 'آذر',
        10 => 'دی',
        11 => 'بهمن',
        12 => 'اسفند',
    ];

    /**
     * Iranian week starts on Saturday.
     *
     * @var array<int, string>
     */
    private const WEEKDAY_SHORT = ['ش', 'ی', 'د', 'س', 'چ', 'پ', 'ج'];

    /**
     * Convert a Gregorian date to Jalali parts.
     *
     * @return array{year: int, month: int, day: int}
     */
    public static function toJalali(CarbonInterface|string $date): array
    {
        $carbon = $date instanceof CarbonInterface ? $date : Carbon::parse($date);

        [$year, $month, $day] = self::gregorianToJalali(
            (int) $carbon->format('Y'),
            (int) $carbon->format('n'),
            (int) $carbon->format('j'),
        );

        return [
            'year' => $year,
            'month' => $month,
            'day' => $day,
        ];
    }

    /**
     * Format as "دی ۱۴۰۴".
     */
    public static function monthYear(CarbonInterface|string $date): string
    {
        $jalali = self::toJalali($date);

        return self::digits(self::MONTHS[$jalali['month']].' '.$jalali['year']);
    }

    /**
     * Jalali day of month with Persian digits.
     */
    public static function day(CarbonInterface|string $date): string
    {
        return self::digits((string) self::toJalali($date)['day']);
    }

    /**
     * Short weekday label for an Iranian week (Saturday first).
     */
    public static function weekdayShort(CarbonInterface|string $date): string
    {
        $carbon = $date instanceof CarbonInterface ? $date : Carbon::parse($date);
        $index = ($carbon->dayOfWeek + 1) % 7;

        return self::WEEKDAY_SHORT[$index];
    }

    /**
     * Saturday that starts the Iranian week containing the date.
     */
    public static function startOfWeek(CarbonInterface|string $date): CarbonInterface
    {
        $carbon = $date instanceof CarbonInterface ? $date : Carbon::parse($date);
        $offset = ($carbon->dayOfWeek + 1) % 7;

        return $carbon->subDays($offset)->startOfDay();
    }

    /**
     * Replace Latin digits with Persian digits.
     */
    public static function digits(string|int $value): string
    {
        return strtr((string) $value, [
            '0' => '۰',
            '1' => '۱',
            '2' => '۲',
            '3' => '۳',
            '4' => '۴',
            '5' => '۵',
            '6' => '۶',
            '7' => '۷',
            '8' => '۸',
            '9' => '۹',
        ]);
    }

    /**
     * Format a stored time string as H:i.
     */
    public static function time(?string $time): string
    {
        if ($time === null || $time === '') {
            return '';
        }

        return substr($time, 0, 5);
    }

    /**
     * @return array{0: int, 1: int, 2: int}
     */
    private static function gregorianToJalali(int $gy, int $gm, int $gd): array
    {
        $gDaysInMonth = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
        $gy2 = $gm > 2 ? $gy + 1 : $gy;
        $days = 355666 + (365 * $gy) + intdiv($gy2 + 3, 4) - intdiv($gy2 + 99, 100) + intdiv($gy2 + 399, 400) + $gd + $gDaysInMonth[$gm - 1];
        $jy = -1595 + (33 * intdiv($days, 12053));
        $days %= 12053;
        $jy += 4 * intdiv($days, 1461);
        $days %= 1461;

        if ($days > 365) {
            $jy += intdiv($days - 1, 365);
            $days = ($days - 1) % 365;
        }

        if ($days < 186) {
            $jm = 1 + intdiv($days, 31);
            $jd = 1 + ($days % 31);
        } else {
            $jm = 7 + intdiv($days - 186, 30);
            $jd = 1 + (($days - 186) % 30);
        }

        return [$jy, $jm, $jd];
    }
}
