<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Reservation;
use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CartController extends Controller
{
    /**
     * محاسبه پیش‌پرداخت یک رزرو
     * بر اساس قیمت پایه و درصد پیش‌پرداخت خدمات
     */
    private function calculateReservationPrepayment($reservation)
    {
        $total = 0;

        foreach ($reservation->services as $reservationService) {

            $service = $reservationService->organService?->service;

            if (!$service) {
                continue;
            }

            $basePrice = (float) $service->base_price;
            $percentage = (float) $service->prepayment_percentage;

            $total += ($basePrice * $percentage) / 100;
        }

        return (int) round($total);
    }

    /**
     * نمایش سبد خرید
     */
    public function index()
    {
        $cart = Cart::with([
            'reservations.services.organService.service',
            'reservations.organ',
            'reservations.operator'
        ])
            ->where('status', 'active')
            ->where('user_id', auth()->id())
            ->first();

        if ($cart) {
            foreach ($cart->reservations as $reservation) {
                $reservation->payment_amount = $this->calculateReservationPrepayment($reservation);
            }
        }

        return view('web.cart', compact('cart'));
    }

    /**
     * حذف نوبت از سبد خرید
     */
    public function remove(Reservation $reservation)
    {
        if ($reservation->user_id != auth()->id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $reservation->delete();

        return response()->json([
            'success' => true,
        ]);
    }

    /**
     * پرداخت با کیف پول
     */
    public function payWithWallet(Request $request)
    {
        try {

            $result = DB::transaction(function () {

                $user = Auth::user();

                // قفل کاربر
                $user = $user->newQuery()
                    ->where('id', $user->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // دریافت سبد فعال کاربر
                $cart = Cart::where('user_id', $user->id)
                    ->where('status', 'active')
                    ->lockForUpdate()
                    ->first();

                if (!$cart) {
                    throw new \Exception('سبد خرید شما خالی است.');
                }

                // دریافت نوبت‌های قابل پرداخت
                $reservations = Reservation::with([
                    'services.organService.service'
                ])
                    ->where('cart_id', $cart->id)
                    ->where('user_id', $user->id)
                    ->where('status', 'pending')
                    ->lockForUpdate()
                    ->get();

                if ($reservations->isEmpty()) {
                    throw new \Exception('هیچ نوبت قابل پرداختی در سبد خرید وجود ندارد.');
                }

                // محاسبه پیش‌پرداخت هر نوبت
                $reservationAmounts = [];

                $totalPrice = 0;

                foreach ($reservations as $reservation) {

                    $paymentAmount = $this->calculateReservationPrepayment($reservation);

                    $reservationAmounts[$reservation->id] = $paymentAmount;

                    $totalPrice += $paymentAmount;
                }

                if ($totalPrice <= 0) {
                    throw new \Exception('مبلغ پیش‌پرداخت معتبر نیست.');
                }

                // بررسی موجودی کیف پول
                if ($user->wallet < $totalPrice) {
                    throw new \Exception('موجودی کیف پول شما کافی نیست.');
                }

                // کسر مبلغ کل
                $user->wallet -= $totalPrice;
                $user->save();

                $remainingWallet = $user->wallet;

                // ثبت تراکنش برای هر رزرو
                foreach ($reservations as $reservation) {

                    $paymentAmount = $reservationAmounts[$reservation->id];

                    $transaction = new Transaction;

                    $transaction->user_id = $user->id;
                    $transaction->organ_id = $reservation->organ_id;
                    $transaction->operator_id = $reservation->operator_id;

                    // مبلغ پیش‌پرداخت محاسبه‌شده، نه total_price رزرو
                    $transaction->price = $paymentAmount;

                    $remainingWallet -= $paymentAmount;

                    $transaction->remain = $remainingWallet;

                    $transaction->description = 'پرداخت پیش‌پرداخت نوبت با کیف پول - کد پیگیری: '
                        . $reservation->tracking_code;

                    $transaction->status = 2;
                    $transaction->payment_id = Str::random(32);
                    $transaction->transaction_id = Str::uuid();

                    $transaction->invoice_details = json_encode([
                        'reservation_id' => $reservation->id,
                        'tracking_code' => $reservation->tracking_code,
                        'prepayment_amount' => $paymentAmount,
                        'payment_method' => 'wallet',
                    ], JSON_UNESCAPED_UNICODE);

                    $transaction->save();

                    // نهایی کردن رزرو
                    $reservation->status = 'paid';
                    $reservation->cart_id = null;
                    $reservation->save();
                }

                return [
                    'total_price' => $totalPrice,
                    'wallet' => $user->wallet,
                    'count' => $reservations->count(),
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'پرداخت با موفقیت انجام شد.',
                'data' => $result,
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}