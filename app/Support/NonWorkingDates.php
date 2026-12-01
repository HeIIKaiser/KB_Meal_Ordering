<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Throwable;

/**
 * The "Ďalšie nepracovné dni" field: one date or range per line (also comma-separated),
 * e.g. "24.12.2026–26.12.2026", "6. 1. 2027", "2027-04-05". Stored as a sorted Y-m-d list.
 */
final class NonWorkingDates
{
    public const MAX_RANGE_DAYS = 31;

    /** @return array{dates: list<string>, errors: list<string>} */
    public static function parse(?string $text): array
    {
        $dates = [];
        $errors = [];
        foreach (preg_split('/[\r\n,;]+/', (string) $text) as $part) {
            $part = trim($part);
            if ($part === '') {
                continue;
            }
            $ends = preg_split('/\s*[–—]\s*|\s+-\s+/u', $part); // "a–b", "a — b", "a - b" (ISO dates keep their hyphens)
            if (count($ends) > 2) {
                $errors[] = "„{$part}“ nie je dátum ani rozsah.";

                continue;
            }
            $from = self::date($ends[0]);
            $to = isset($ends[1]) ? self::date($ends[1]) : $from;
            if (! $from || ! $to) {
                $errors[] = "„{$part}“ nie je platný dátum (napr. 24.12.2026 alebo 24.12.2026–26.12.2026).";
            } elseif ($to->lt($from) || $from->diffInDays($to) >= self::MAX_RANGE_DAYS) {
                $errors[] = "Rozsah „{$part}“ musí ísť dopredu a mať najviac ".self::MAX_RANGE_DAYS.' dní.';
            } else {
                for ($d = $from; $d->lte($to); $d = $d->addDay()) {
                    $dates[$d->toDateString()] = true;
                }
            }
        }
        $dates = array_keys($dates);
        sort($dates);

        return ['dates' => $dates, 'errors' => $errors];
    }

    /** Sorted Y-m-d list → editable text, consecutive days joined into ranges. */
    public static function format(array $dates): string
    {
        sort($dates);
        $lines = [];
        $start = $prev = null;
        foreach ($dates as $ymd) {
            $d = CarbonImmutable::parse($ymd);
            if ($prev && $prev->addDay()->isSameDay($d)) {
                $prev = $d;

                continue;
            }
            if ($start) {
                $lines[] = self::range($start, $prev);
            }
            $start = $prev = $d;
        }
        if ($start) {
            $lines[] = self::range($start, $prev);
        }

        return implode("\n", $lines);
    }

    private static function range(CarbonImmutable $from, CarbonImmutable $to): string
    {
        return $from->isSameDay($to) ? $from->format('j.n.Y') : $from->format('j.n.Y').'–'.$to->format('j.n.Y');
    }

    private static function date(string $text): ?CarbonImmutable
    {
        $t = preg_replace('/\s+/', '', trim($text));
        try {
            if (preg_match('/^(\d{1,2})\.(\d{1,2})\.(\d{4})$/', $t, $m) && checkdate((int) $m[2], (int) $m[1], (int) $m[3])) {
                return CarbonImmutable::create((int) $m[3], (int) $m[2], (int) $m[1]);
            }
            if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $t, $m) && checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
                return CarbonImmutable::create((int) $m[1], (int) $m[2], (int) $m[3]);
            }
        } catch (Throwable) {
        }

        return null;
    }
}
