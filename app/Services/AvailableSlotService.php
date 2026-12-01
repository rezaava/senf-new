<?php

namespace App\Services;

use App\Models\OperatorManualBlock;
use App\Models\OperatorTimeOff;
use App\Models\OperatorWorkingHour;
use App\Models\Reservation;
use Carbon\Carbon;

class AvailableSlotService
{
    public function forOperator(int $operatorId, Carbon $date, int $durationMinutes): array
    {
        $dayOfWeek = $this->persianDayOfWeek($date);

        $workingHour = OperatorWorkingHour::query()
            ->where('user_id', $operatorId)
            ->where('day_of_week', $dayOfWeek)
            ->first();

        if (! $workingHour) {
            return [];
        }

        // دریافت بازه‌های کاری
        $workingRanges = [];

        if ($workingHour->start_time && $workingHour->end_time) {
            $workingRanges[] = [
                'start' => $workingHour->start_time,
                'end' => $workingHour->end_time,
            ];
        }

        if ($workingHour->start_time_2 && $workingHour->end_time_2) {
            $workingRanges[] = [
                'start' => $workingHour->start_time_2,
                'end' => $workingHour->end_time_2,
            ];
        }

        if (empty($workingRanges)) {
            return [];
        }

        $reservations = Reservation::query()
            ->where('operator_id', $operatorId)
            ->whereDate('start_at', $date)
            ->whereIn('status', ['pending', 'paid'])
            ->get(['start_at', 'end_at']);

        $manualBlocks = OperatorManualBlock::where('user_id', $operatorId)
            ->whereDate('start_at', $date)
            ->get(['start_at', 'end_at']);

        $timeOffs = OperatorTimeOff::where('user_id', $operatorId)
            ->whereDate('start_at', '<=', $date)
            ->whereDate('end_at', '>=', $date)
            ->get(['start_at', 'end_at']);

        $allBlocks = $manualBlocks->merge($timeOffs);

        $slots = [];

        $nowRounded = now()->copy()->addHour()->startOfHour();

        foreach ($workingRanges as $range) {
            $workStart = Carbon::parse($date->toDateString() . ' ' . $range['start']);
            $workEnd = Carbon::parse($date->toDateString() . ' ' . $range['end']);

            $cursor = $workStart->copy();

            // برای امروز از ساعت فعلی به بعد
            if ($date->isToday()) {
                $cursor = $workStart->copy()->max($nowRounded);
            }

            while ($cursor->lt($workEnd)) {
                $slotStart = $cursor->copy();
                $slotEnd = $slotStart->copy()->addMinutes($durationMinutes);

                if ($slotEnd->gt($workEnd)) {
                    break;
                }

                $conflictReservation = $reservations->first(function ($res) use ($slotStart, $slotEnd) {
                    return $slotStart < Carbon::parse($res->end_at) &&
                           $slotEnd > Carbon::parse($res->start_at);
                });

                $conflictBlock = $allBlocks->first(function ($block) use ($slotStart, $slotEnd) {
                    return $slotStart < Carbon::parse($block->end_at) &&
                           $slotEnd > Carbon::parse($block->start_at);
                });

                if (! $conflictBlock) {
                    $slots[] = [
                        'start' => $slotStart->format('H:i'),
                        'end' => $slotEnd->format('H:i'),
                        'start_at' => $slotStart->toDateTimeString(),
                        'end_at' => $slotEnd->toDateTimeString(),
                        'duration_minutes' => $durationMinutes,
                        'is_available' => ! $conflictReservation,
                    ];
                }

                $cursor->addMinutes(30);
            }
        }

        // مرتب‌سازی تمام اسلات‌های دو بازه بر اساس ساعت
        usort($slots, function ($a, $b) {
            return strcmp($a['start_at'], $b['start_at']);
        });

        return $slots;
    }

    /**
     * تبدیل روز هفته کربن به مدل شنبه‌محور
     * 0 = شنبه ... 6 = جمعه
     */
    public function persianDayOfWeek(Carbon $date): int
    {
        return match ($date->dayOfWeek) {
            Carbon::SATURDAY => 0,
            Carbon::SUNDAY => 1,
            Carbon::MONDAY => 2,
            Carbon::TUESDAY => 3,
            Carbon::WEDNESDAY => 4,
            Carbon::THURSDAY => 5,
            Carbon::FRIDAY => 6,
        };
    }
}