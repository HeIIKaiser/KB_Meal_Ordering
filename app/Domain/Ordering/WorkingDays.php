<?php

namespace App\Domain\Ordering;

use App\Support\LocalTime;
use App\Support\Settings;
use Carbon\CarbonImmutable;
use DateTimeInterface;

/**
 * Days the staff who print lists and handle orders work (Roman 2026-12-01): not Saturday and
 * Sunday (setting "Víkendové objednávky uzatvárať v piatok", on by default) and not the extra
 * non-working dates from the settings (24.–26. 12., public holidays). Meals are still served on
 * those days; only their ordering closes earlier (AvailabilityService::cutoffAt).
 */
class WorkingDays
{
    /** Never search further back than this (a misconfigured list must not loop forever). */
    private const MAX_LOOKBACK = 60;

    /** @var array<string, true>|null */
    private ?array $extra = null;

    public function __construct(private Settings $settings) {}

    public function isNonWorking(DateTimeInterface|string $date): bool
    {
        $day = LocalTime::date($date);
        $this->extra ??= array_fill_keys($this->settings->nonWorkingDates(), true);

        return ($this->settings->weekendCutoffFriday() && $day->isWeekend()) || isset($this->extra[$day->toDateString()]);
    }

    /** The last working day strictly before $date (chains over weekends and holidays). */
    public function lastWorkingDayBefore(DateTimeInterface|string $date): CarbonImmutable
    {
        $day = LocalTime::date($date)->subDay();
        for ($i = 0; $i < self::MAX_LOOKBACK && $this->isNonWorking($day); $i++) {
            $day = $day->subDay();
        }

        return $day;
    }

    /**
     * For a working day followed by non-working days (normally Friday): those days, e.g.
     * [Sat, Sun]. Empty when the next day is a working day.
     *
     * @return list<CarbonImmutable>
     */
    public function nonWorkingDaysAfter(DateTimeInterface|string $date): array
    {
        $day = LocalTime::date($date);
        if ($this->isNonWorking($day)) {
            return [];
        }
        $out = [];
        for ($next = $day->addDay(); count($out) < self::MAX_LOOKBACK && $this->isNonWorking($next); $next = $next->addDay()) {
            $out[] = $next;
        }

        return $out;
    }
}
