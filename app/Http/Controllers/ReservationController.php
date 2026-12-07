<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Contract;
use App\Models\ContractService;
use App\Models\OrganService;
use App\Models\Reservation;
use App\Models\ReservationFinancial;
use App\Models\ReservationMedia;
use App\Models\ReservationService;
use App\Models\User;
use App\Services\AvailableSlotService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReservationController extends Controller
{
    protected $slotService;

    public function __construct(AvailableSlotService $slotService)
    {
        $this->slotService = $slotService;
    }



    public function store(Request $request)
    {
        $request->merge([
            'operator_id' => $request->input('operator_id') === 'null'
                ? null
                : $request->input('operator_id'),
        ]);

        $request->validate([
            'operator_id' => 'nullable|exists:users,id',
            'organ_service_id' => 'required|exists:organ_services,id',
            'date' => 'required|date',
            'start_at' => 'required|date_format:Y-m-d H:i:s',
            'end_at' => 'required|date_format:Y-m-d H:i:s|after:start_at',
            'reference_image' => 'nullable|image|max:5120',
        ]);

        $user = Auth::user();

        $organService = OrganService::with(['service', 'organ'])
            ->findOrFail($request->organ_service_id);

        DB::beginTransaction();

        try {

            $date = Carbon::parse($request->date);
            $durationMinutes = $this->getServiceDuration($organService);

            $operators = User::whereHasRole('operator')
                ->where('organ_id', $organService->organ_id)
                ->whereHas('services', function ($query) use ($organService) {
                    $query->where('services.id', $organService->service_id);
                })
                ->when($request->filled('operator_id'), function ($query) use ($request) {
                    $query->where('id', $request->operator_id);
                })
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $availableOperators = collect();

            foreach ($operators as $operator) {

                $slots = $this->slotService->forOperator(
                    operatorId: $operator->id,
                    date: $date->copy(),
                    durationMinutes: $durationMinutes,
                );

                $isAvailable = collect($slots)->contains(function ($slot) use ($request) {
                    return $slot['start_at'] === $request->start_at
                        && $slot['end_at'] === $request->end_at
                        && $slot['is_available'] === true;
                });

                if ($isAvailable) {
                    $availableOperators->push($operator);
                }
            }

            if ($availableOperators->isEmpty()) {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'این ساعت برای هیچ آرایشگری آزاد نیست. لطفاً ساعت دیگری انتخاب کنید.'
                ], 422);
            }

            $bookingType = $request->filled('operator_id')
                ? 'manual'
                : 'automatic';

            if ($bookingType === 'automatic') {

                $operatorCounts = $availableOperators->map(function ($operator) use ($date) {

                    $count = Reservation::where('operator_id', $operator->id)
                        ->whereDate('start_at', $date->toDateString())
                        ->where('booking_type', 'automatic')
                        ->whereIn('status', ['pending', 'paid', 'done'])
                        ->where(function ($query) {
                            $query->where('status', '!=', 'pending')
                                ->orWhereNull('reserved_until')
                                ->orWhere('reserved_until', '>', now());
                        })
                        ->count();

                    return [
                        'operator' => $operator,
                        'count' => $count,
                    ];
                });

                $minimumCount = $operatorCounts->min('count');

                $selectedOperator = $operatorCounts
                    ->where('count', $minimumCount)
                    ->random()['operator'];

            } else {

                $selectedOperator = $availableOperators->first();
            }

            $operatorId = $selectedOperator->id;

            $conflict = Reservation::where('operator_id', $operatorId)
                ->whereIn('status', ['pending', 'paid'])
                ->where('start_at', '<', $request->end_at)
                ->where('end_at', '>', $request->start_at)
                ->where(function ($query) {
                    $query->where('status', '!=', 'pending')
                        ->orWhereNull('reserved_until')
                        ->orWhere('reserved_until', '>', now());
                })
                ->lockForUpdate()
                ->first();

            if ($conflict) {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'این ساعت همین الان رزرو شد. لطفاً ساعت دیگری انتخاب کنید.'
                ], 422);
            }

            $cart = Cart::where('user_id', $user->id)
                ->where('status', 'active')
                ->first();

            if (!$cart) {
                $cart = new Cart();
                $cart->user_id = $user->id;
                $cart->status = 'active';
                $cart->save();
            }

            $reservation = new Reservation();
            $reservation->user_id = $user->id;
            $reservation->operator_id = $operatorId;
            $reservation->organ_id = $organService->organ_id;
            $reservation->start_at = $request->start_at;
            $reservation->end_at = $request->end_at;
            $reservation->booking_type = $bookingType;
            $reservation->status = 'pending';
            $reservation->pricing_status = $organService->price_max
                ? 'min_paid_waiting_service'
                : 'fixed';
            $reservation->total_price = null;
            $reservation->cart_id = $cart->id;
            $reservation->reserved_until = now()->addMinutes(20);
            $reservation->save();

            $pricingMode = $organService->price_max ? 'ranged_min' : 'fixed';
            $basePrice = $organService->price ?? 0;

            $reservationService = new ReservationService();
            $reservationService->reservation_id = $reservation->id;
            $reservationService->organ_service_id = $organService->id;
            $reservationService->duration_minutes = $durationMinutes;
            $reservationService->base_price = $basePrice;
            $reservationService->final_price = $pricingMode === 'fixed'
                ? $basePrice
                : null;
            $reservationService->pricing_mode = $pricingMode;
            $reservationService->save();

            $salonShare = 0;
            $operatorShare = 0;

            $salonContract = Contract::where(
                'to_user_id',
                $organService->organ->Manager->id
            )
                ->where('status', 'approved')
                ->first();

            if ($salonContract) {
                $salonShare = intval(
                    ($basePrice * $salonContract->template->percentage) / 100
                );
            }

            $operatorContract = Contract::where('to_user_id', $operatorId)
                ->where('organ_id', $organService->organ_id)
                ->where('status', 'approved')
                ->first();

            if ($operatorContract) {

                $type = $operatorContract->template->type;

                if ($type === 'fixed') {

                    $salonShare = $basePrice;
                    $operatorShare = 0;

                } elseif ($type === 'chair_rent') {

                    $operatorShare = $basePrice;
                    $salonShare = 0;

                } else {

                    $contractService = ContractService::where(
                        'contract_template_id',
                        $operatorContract->template_id
                    )
                        ->where('service_id', $organService->service_id)
                        ->first();

                    $percentage = $contractService
                        ? $contractService->percentage
                        : $operatorContract->template->percentage;

                    $operatorShare = intval(
                        ($basePrice * $percentage) / 100
                    );
                }
            }

            $platformFee = $basePrice - $salonShare - $operatorShare;

            $reservationFinancial = new ReservationFinancial();
            $reservationFinancial->reservation_id = $reservation->id;
            $reservationFinancial->min_paid_amount = $basePrice;
            $reservationFinancial->final_total_amount = $pricingMode === 'fixed'
                ? $basePrice
                : null;
            $reservationFinancial->salon_share = $salonShare;
            $reservationFinancial->operator_share = $operatorShare;
            $reservationFinancial->platform_fee = $platformFee;
            $reservationFinancial->salon_contract_id = $salonContract->id ?? null;
            $reservationFinancial->operator_contract_id = $operatorContract->id ?? null;
            $reservationFinancial->pricing_locked_at = now();
            $reservationFinancial->save();

            if ($request->hasFile('reference_image')) {

                $file = $request->file('reference_image');
                $path = $file->store('reservation_media', 'public');

                $reservationMedia = new ReservationMedia();
                $reservationMedia->reservation_id = $reservation->id;
                $reservationMedia->type = 'reference_image';
                $reservationMedia->path = $path;
                $reservationMedia->save();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'tracking_code' => $reservation->tracking_code,
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            Log::error('RESERVATION ERROR', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'خطا در ثبت رزرو'
            ], 500);
        }
    }



    private function getServiceDuration(OrganService $service): int
    {
        if ($service->duration_minutes && $service->duration_minutes > 0) {
            return $service->duration_minutes;
        }

        if ($service->time) {
            try {
                $time = Carbon::createFromFormat('H:i:s', $service->time);

                return ($time->hour * 60) + $time->minute;

            } catch (\Exception $e) {
                // فرمت زمان نامعتبر است.
            }
        }

        return 30;
    }
}
