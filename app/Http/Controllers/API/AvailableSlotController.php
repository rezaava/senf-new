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
            'operator_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'organ_service_id' => 'required|exists:organ_services,id',
        ]);
    
        $organService = OrganService::findOrFail($request->organ_service_id);
        $durationMinutes = $this->getServiceDuration($organService);
    
        $date = Carbon::parse($request->date);
        $slots = $this->slotService->forOperator(
            operatorId: $request->operator_id,
            date: $date,
            durationMinutes: $durationMinutes,
        );
    
        return response()->json([
            'success' => true,
            'data' => [
                'date' => $date->toDateString(),
                'slots' => $slots,
                'total_slots' => count($slots),
            ],
        ]);
    }

    public function days(Request $request)
    {
        $request->validate([
            'operator_id' => 'required|exists:users,id',
            'organ_service_id' => 'required|exists:organ_services,id',
            'from' => 'required|date',
            'days_count' => 'sometimes|integer|min:1|max:60',
        ]);
    
        $organService = OrganService::findOrFail($request->organ_service_id);
        $durationMinutes = $this->getServiceDuration($organService);
    
        $from = Carbon::parse($request->from);
        $daysCount = $request->input('days_count', 30);
    
        $days = $this->dayService->statusesForOperator(
            operatorId: $request->operator_id,
            serviceDurationMinutes: $durationMinutes,
            from: $from,
            daysToCheck: $daysCount
        );
        
        return response()->json([
            'success' => true,
            'data' => [
                'days' => $days,
                'available_dates' => collect($days)->where('status', 'available')->pluck('date')->values(),
                'total_days' => count($days),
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
