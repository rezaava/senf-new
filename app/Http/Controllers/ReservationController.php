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
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'operator_id' => 'required|exists:users,id',
            'organ_service_id' => 'required|exists:organ_services,id',
            'date' => 'required|date',
            'start_at' => 'required|date_format:Y-m-d H:i:s',
            'end_at' => 'required|date_format:Y-m-d H:i:s|after:start_at',
            'reference_image' => 'nullable|image|max:5120',
        ]);
    
        $user = Auth::user();
        $organService = OrganService::with(['service', 'organ'])->findOrFail($request->organ_service_id);
    

      

        DB::beginTransaction();
    
        try {


            $conflict = Reservation::where('operator_id', $request->operator_id)
            ->whereIn('status', ['pending', 'paid'])
            ->where('start_at', '<', $request->end_at)
            ->where('end_at', '>', $request->start_at)
            ->lockForUpdate()
            ->first();
        
        if ($conflict) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'این ساعت همین الان رزرو شد. لطفاً ساعت دیگری انتخاب کنید.'], 422);
        }
        
    
            // 🛒 Cart
            $cart = Cart::where('user_id', $user->id)->where('status', 'active')->first();
            if (!$cart) {
                $cart = new Cart();
                $cart->user_id = $user->id;
                $cart->status = 'active';
                $cart->save();
            }
    
            // 📅 Reservation
            $reservation = new Reservation();
            $reservation->user_id = $user->id;
            $reservation->operator_id = $request->operator_id;
            $reservation->organ_id = $organService->organ_id;
            $reservation->start_at = $request->start_at;
            $reservation->end_at = $request->end_at;
            $reservation->status = 'pending';
            $reservation->pricing_status = $organService->price_max ? 'min_paid_waiting_service' : 'fixed';
            $reservation->total_price = null;
            $reservation->cart_id = $cart->id;
            $reservation->reserved_until = now()->addMinutes(20);
            $reservation->save();
    
            // 🧾 Reservation Service
            $pricingMode = $organService->price_max ? 'ranged_min' : 'fixed';
            $basePrice = $organService->price ?? 0;
            $time_minutes = $this->getServiceDuration($organService);
    
            $reservationService = new ReservationService();
            $reservationService->reservation_id = $reservation->id;
            $reservationService->organ_service_id = $organService->id;
            $reservationService->duration_minutes = $time_minutes;
            $reservationService->base_price = $basePrice;
            $reservationService->final_price = $pricingMode === 'fixed' ? $basePrice : null;
            $reservationService->pricing_mode = $pricingMode;
            $reservationService->save();
    
            // 💰 Financial
            $salonShare = 0;
            $operatorShare = 0;
    
            $salonContract = Contract::where('to_user_id', $organService->organ->Manager->id)
                ->where('status', 'approved')
                ->first();
    
            if ($salonContract) {
                $salonShare = intval(($basePrice * $salonContract->template->percentage) / 100);
            }
    
            $operatorContract = Contract::where('to_user_id', $request->operator_id)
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
                    $contractService = ContractService::where('contract_template_id', $operatorContract->template_id)
                        ->where('service_id', $organService->service_id)
                        ->first();
    
                    $percentage = $contractService
                        ? $contractService->percentage
                        : $operatorContract->template->percentage;
    
                    $operatorShare = intval(($basePrice * $percentage) / 100);
                }
            }
    
            $platformFee = $basePrice - $salonShare - $operatorShare;
    
            $reservationFinancial = new ReservationFinancial();
            $reservationFinancial->reservation_id = $reservation->id;
            $reservationFinancial->min_paid_amount = $basePrice;
            $reservationFinancial->final_total_amount = $pricingMode === 'fixed' ? $basePrice : null;
            $reservationFinancial->salon_share = $salonShare;
            $reservationFinancial->operator_share = $operatorShare;
            $reservationFinancial->platform_fee = $platformFee;
            $reservationFinancial->salon_contract_id = $salonContract->id ?? null;
            $reservationFinancial->operator_contract_id = $operatorContract->id ?? null;
            $reservationFinancial->pricing_locked_at = now();
            $reservationFinancial->save();
    
            // 🖼 Media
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
    
            Log::error('Reservation store failed', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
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
                // فرمت اشتباه بود
            }
        }
    
        return 30;
    }
}
