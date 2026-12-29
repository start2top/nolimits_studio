<?php

namespace App\Services;

use App\Models\Booking;
use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * Сетка слотов студии: рабочие часы, занятость, валидность даты.
 */
class BookingSlotService
{
    public function timezone(): string
    {
        return (string) config('booking.timezone');
    }

    public function now(): Carbon
    {
        return now($this->timezone());
    }

    /**
     * Слоты на конкретный день (включая занятые — с флагом available).
     *
     * @return list<array{time: string, datetime: string, available: bool}>
     */
    public function slotsForDate(CarbonInterface $date): array
    {
        $tz = $this->timezone();
        $day = Carbon::parse($date, $tz)->startOfDay();

        if (! $this->isWorkDay($day)) {
            return [];
        }

        $duration = (int) config('booking.slot_duration');
        $start = $day->copy()->setTimeFromTimeString((string) config('booking.work_start'));
        $end = $day->copy()->setTimeFromTimeString((string) config('booking.work_end'));
        $threshold = $this->now()->addHours((int) config('booking.min_hours_ahead'));

        $occupied = Booking::query()
            ->active()
            ->where('slot', '>=', $day->format('Y-m-d H:i:s'))
            ->where('slot', '<', $day->copy()->addDay()->format('Y-m-d H:i:s'))
            ->pluck('slot')
            ->map(fn ($slot) => Carbon::parse($slot, $tz)->format('H:i'))
            ->all();

        $slots = [];
        $cursor = $start->copy();

        while ($cursor->copy()->addMinutes($duration)->lte($end)) {
            $slots[] = [
                'time' => $cursor->format('H:i'),
                'datetime' => $cursor->format('Y-m-d\TH:i:s'),
                'available' => $cursor->gte($threshold) && ! in_array($cursor->format('H:i'), $occupied, true),
            ];
            $cursor->addMinutes($duration);
        }

        return $slots;
    }

    /**
     * Карта дней месяца: можно ли нажать на дату в календаре.
     *
     * @return array{year: int, month: int, days: array<string, array{available: bool}>}
     */
    public function monthAvailability(int $year, int $month): array
    {
        $tz = $this->timezone();
        $start = Carbon::createFromDate($year, $month, 1, $tz)->startOfDay();
        $end = $start->copy()->endOfMonth();
        $horizon = $this->now()->addDays((int) config('booking.max_days_ahead'))->endOfDay();
        $today = $this->now()->startOfDay();

        $occupiedHours = Booking::query()
            ->active()
            ->where('slot', '>=', $start->format('Y-m-d H:i:s'))
            ->where('slot', '<=', $end->format('Y-m-d H:i:s'))
            ->get(['slot'])
            ->mapWithKeys(function (Booking $booking) use ($tz) {
                $slot = $booking->slot->timezone($tz);

                return [$slot->format('Y-m-d H:i') => true];
            });

        $days = [];
        $cursor = $start->copy();

        while ($cursor->lte($end)) {
            $key = $cursor->toDateString();
            $selectable = $this->isWorkDay($cursor)
                && $cursor->gte($today)
                && $cursor->lte($horizon)
                && $this->dayHasOpenSlot($cursor, $occupiedHours);

            $days[$key] = ['available' => $selectable];
            $cursor->addDay();
        }

        return [
            'year' => $year,
            'month' => $month,
            'days' => $days,
        ];
    }

    /**
     * @param  \Illuminate\Support\Collection<string, bool>  $occupiedHours
     */
    private function dayHasOpenSlot(Carbon $day, $occupiedHours): bool
    {
        foreach ($this->gridForDay($day) as $slot) {
            $taken = $occupiedHours->has($slot->format('Y-m-d H:i'));
            $tooSoon = $slot->lt($this->now()->addHours((int) config('booking.min_hours_ahead')));

            if (! $taken && ! $tooSoon) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return list<Carbon>
     */
    private function gridForDay(Carbon $day): array
    {
        $duration = (int) config('booking.slot_duration');
        $start = $day->copy()->startOfDay()->setTimeFromTimeString((string) config('booking.work_start'));
        $end = $day->copy()->startOfDay()->setTimeFromTimeString((string) config('booking.work_end'));

        $slots = [];
        $cursor = $start->copy();

        while ($cursor->copy()->addMinutes($duration)->lte($end)) {
            $slots[] = $cursor->copy();
            $cursor->addMinutes($duration);
        }

        return $slots;
    }

    public function isWorkDay(CarbonInterface $date): bool
    {
        return in_array(
            Carbon::parse($date, $this->timezone())->dayOfWeekIso,
            config('booking.work_days'),
            true
        );
    }

    /**
     * Слот из формы: рабочий день, сетка часов, не в прошлом, в горизонте записи.
     */
    public function isValidSlot(CarbonInterface $slot): bool
    {
        $tz = $this->timezone();
        $slot = Carbon::parse($slot, $tz)->seconds(0);
        $duration = (int) config('booking.slot_duration');

        if ($slot->minute % $duration !== 0) {
            return false;
        }

        if (! $this->isWorkDay($slot)) {
            return false;
        }

        $start = $slot->copy()->setTimeFromTimeString((string) config('booking.work_start'));
        $end = $slot->copy()->setTimeFromTimeString((string) config('booking.work_end'));

        if ($slot->lt($start) || $slot->copy()->addMinutes($duration)->gt($end)) {
            return false;
        }

        if ($slot->lt($this->now()->addHours((int) config('booking.min_hours_ahead')))) {
            return false;
        }

        if ($slot->gt($this->now()->addDays((int) config('booking.max_days_ahead'))->endOfDay())) {
            return false;
        }

        return true;
    }

    public function isOccupied(CarbonInterface $slot): bool
    {
        $normalized = Carbon::parse($slot, $this->timezone())->seconds(0)->format('Y-m-d H:i:s');

        return Booking::query()
            ->active()
            ->where('slot', $normalized)
            ->exists();
    }
}
