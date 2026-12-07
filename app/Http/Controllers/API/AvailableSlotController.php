<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\OrganService;
use App\Models\Service;
use App\Models\User;
use App\Services\AvailableDayService;
use App\Services\AvailableSlotService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AvailableSlotController extends Controller
{
    private AvailableSlotService $slotService;

    private AvailableDayService $dayService;

    public function __construct(AvailableSlotService $slotService, AvailableDayService $dayService)
    {
        $this->slotService = $slotService;
        $this->dayService = $dayService;
    }

    public function index(Request $request)
    {
        $request->validate([
            'operator_id' => 'nullable|exists:users,id',
            'date' => 'required|date',
            'organ_service_id' => 'required|exists:organ_services,id',
        ]);

        $organService = OrganService::findOrFail($request->organ_service_id);
        $durationMinutes = $this->getServiceDuration($organService);
        $date = Carbon::parse($request->date);

        $operators = User::whereHasRole('operator')
            ->where('organ_id', $organService->organ_id)
            ->whereHas('services', function ($query) use ($organService) {
                $query->where('services.id', $organService->service_id);
            })
            ->when($request->filled('operator_id'), function ($query) use ($request) {
                $query->where('id', $request->operator_id);
            })
            ->get(['id', 'name']);

        $allSlots = $operators->map(function ($operator) use ($date, $durationMinutes) {
            $slots = $this->slotService->forOperator(
                operatorId: $operator->id,
                date: $date->copy(),
                durationMinutes: $durationMinutes,
            );

            return collect($slots)->map(function ($slot) use ($operator) {
                $slot['operator'] = [
                    'id' => $operator->id,
                    'name' => $operator->name,
                ];

                return $slot;
            });
        })->flatten(1);

        $slots = $allSlots
            ->groupBy('start_at')
            ->map(function ($operatorSlots) {
                $availableSlots = $operatorSlots->where('is_available', true);

                if ($availableSlots->isEmpty()) {
                    return null;
                }

                $slot = $availableSlots->first();

                $slot['operators'] = $availableSlots
                    ->pluck('operator')
                    ->unique('id')
                    ->values();

                unset($slot['operator']);

                return $slot;
            })
            ->filter()
            ->values();

        return response()->json([
            'success' => true,
            'data' => [
                'date' => $date->toDateString(),
                'slots' => $slots,
                'total_slots' => $slots->count(),
            ],
        ]);
    }

    public function days(Request $request)
    {
        $request->validate([
            'operator_id' => 'nullable|exists:users,id',
            'organ_service_id' => 'required|exists:organ_services,id',
            'from' => 'required|date',
            'days_count' => 'sometimes|integer|min:1|max:60',
        ]);

        $organService = OrganService::findOrFail($request->organ_service_id);

        $durationMinutes = $this->getServiceDuration($organService);

        // دریافت آرایشگرهای واجد شرایط این خدمت در همین سالن
        $operators = User::whereHasRole('operator')
            ->where('organ_id', $organService->organ_id)
            ->whereHas('services', function ($query) use ($organService) {
                $query->where('services.id', $organService->service_id);
            })
            // اگر آرایشگر مشخص شده باشد، فقط همان بررسی شود
            ->when($request->filled('operator_id'), function ($query) use ($request) {
                $query->where('id', $request->operator_id);
            })
            ->get(['id']);

        $from = Carbon::parse($request->from);
        $daysCount = $request->input('days_count', 30);

        // اگر آرایشگری برای این خدمت وجود نداشت
        if ($operators->isEmpty()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'days' => [],
                    'available_dates' => [],
                    'total_days' => 0,
                    'from' => $from->toDateString(),
                    'to_date' => $from->copy()->addDays($daysCount - 1)->toDateString(),
                ],
            ]);
        }

        // دریافت وضعیت روزهای تمام آرایشگرها
        $allOperatorDays = $operators->map(function ($operator) use ($durationMinutes, $from, $daysCount) {
            return $this->dayService->statusesForOperator(
                operatorId: $operator->id,
                serviceDurationMinutes: $durationMinutes,
                from: $from->copy(),
                daysToCheck: $daysCount
            );
        })->flatten(1);

        // ادغام روزهای تکراری
        $days = $allOperatorDays
            ->groupBy('date')
            ->map(function ($operatorDays, $date) {
                $status = match (true) {
                    $operatorDays->contains('status', 'available') => 'available',
                    $operatorDays->contains('status', 'full') => 'full',
                    default => 'off',
                };

                return [
                    'date' => $date,
                    'status' => $status,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'data' => [
                'days' => $days,
                'available_dates' => $days
                    ->where('status', 'available')
                    ->pluck('date')
                    ->values(),
                'total_days' => $days->count(),
                'from' => $from->toDateString(),
                'to_date' => $from->copy()->addDays($daysCount - 1)->toDateString(),
            ],
        ]);
    }
    public function operators(Request $request)
    {
        $query = User::whereHasRole('operator');

        if ($request->has('organ_service_id')) {
            $organService = OrganService::findOrFail($request->input('organ_service_id'));

            // فقط آرایشگرهای همون آرایشگاه
            $query->where('organ_id', $organService->organ_id);

            // فقط آرایشگرهایی که مهارت انجام این خدمت (کاتالوگ) رو دارن
            $query->whereHas('services', function ($q) use ($organService) {
                $q->where('services.id', $organService->service_id);
            });
        }

        $operators = $query->get(['id', 'name', 'image']);

        return response()->json([
            'success' => true,
            'data' => $operators->map(function ($operator) {
                return [
                    'id' => $operator->id,
                    'name' => $operator->name,
                    'full_name' => $operator->name,
                    'profile_image' => $operator->image ? asset($operator->image) : asset('files/no-image.png'),
                ];
            }),
        ]);
    }

    /**
     * محاسبه مدت زمان سرویس به دقیقه
     */
    private function getServiceDuration(OrganService $service): int
    {
        // اولویت با duration_minutes
        if ($service->duration_minutes && $service->duration_minutes > 0) {
            return $service->duration_minutes;
        }

        // سپس time
        if ($service->time) {
            try {
                $time = Carbon::createFromFormat('H:i:s', $service->time);

                return ($time->hour * 60) + $time->minute;
            } catch (\Exception $e) {
                // اگر فرمت time اشتباه بود
            }
        }

        // پیش‌فرض
        return 30;
    }
}
