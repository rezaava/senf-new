<?php

namespace App\Http\Controllers;

use App\Models\OperatorTimeOff;
use App\Models\Organ;
use App\Models\OrganService;
use App\Models\Reservation;
use App\Models\ReservationService;
use App\Models\SlotRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SalonCalendarController extends Controller
{
    public function transfer(Request $request)
    {
        abort_unless(auth()->user()->hasRole('manager'), 403);

        $request->validate([
            'date' => 'required|date_format:Y-m-d',
            'source_operator_id' => 'required|integer',
            'target_operator_id' => 'required|integer|different:source_operator_id',
        ]);

        $organ = $this->currentOrgan();

        if (!$organ) {
            return response()->json([
                'success' => false,
                'message' => 'سالن انتخاب نشده است.',
            ], 422);
        }

        $sourceOperator = User::where('id', $request->source_operator_id)
            ->where('organ_id', $organ->id)
            ->first();

        $targetOperator = User::where('id', $request->target_operator_id)
            ->where('organ_id', $organ->id)
            ->first();

        if (
            !$sourceOperator ||
            !$targetOperator ||
            !$sourceOperator->hasRole('operator') ||
            !$targetOperator->hasRole('operator')
        ) {
            return response()->json([
                'success' => false,
                'message' => 'آرایشگر انتخاب‌شده معتبر نیست.',
            ], 422);
        }

        $transferredCount = DB::table('reservations')
            ->where('organ_id', $organ->id)
            ->where('operator_id', $sourceOperator->id)
            ->whereDate('start_at', $request->date)
            ->count();

        if ($transferredCount === 0) {
            return response()->json([
                'success' => false,
                'message' => 'برای این آرایشگر در تاریخ انتخاب‌شده نوبتی وجود ندارد.',
            ], 422);
        }

        DB::table('reservations')
            ->where('organ_id', $organ->id)
            ->where('operator_id', $sourceOperator->id)
            ->whereDate('start_at', $request->date)
            ->update([
                'operator_id' => $targetOperator->id,
            ]);

        return response()->json([
            'success' => true,
            'message' => $transferredCount . ' نوبت با موفقیت منتقل شد.',
            'count' => $transferredCount,
        ]);
    }
    public function approveRequest($id)
    {
        $manager = User::findOrFail(Auth::id());
        $organ = Organ::findOrFail($manager->OrganManaging()->first()->id);

        try {
            $reservation = DB::transaction(function () use ($id, $organ) {

                $slotRequest = SlotRequest::where('id', $id)
                    ->where('organ_id', $organ->id)
                    ->where('status', 0)
                    ->lockForUpdate()
                    ->firstOrFail();

                // بررسی آرایشگر
                $operator = User::whereHasRole('operator')
                    ->where('organ_id', $organ->id)
                    ->where('id', $slotRequest->operator_id)
                    ->firstOrFail();

                // بررسی خدمت
                $organService = OrganService::where('id', $slotRequest->organ_service_id)
                    ->where('organ_id', $organ->id)
                    ->firstOrFail();

                // محاسبه قیمت خدمت
                $price = $organService->off_price ?? $organService->price;

                // مدت نوبت بر اساس زمان درخواست
                $duration = Carbon::parse($slotRequest->start_at)
                    ->diffInMinutes(Carbon::parse($slotRequest->end_at));

                if ($duration <= 0) {
                    throw new \Exception('مدت زمان درخواست معتبر نیست.');
                }

                // ساخت نوبت جدید
                $reservation = new Reservation();

                $reservation->user_id = $slotRequest->user_id;
                $reservation->cart_id = null;
                $reservation->organ_id = $organ->id;
                $reservation->operator_id = $operator->id;
                $reservation->start_at = $slotRequest->start_at;
                $reservation->end_at = $slotRequest->end_at;
                $reservation->status = 'pending';
                $reservation->pricing_status = 'fixed';
                $reservation->total_price = $price;

                $reservation->save();

                $reservationService = new ReservationService();
                $reservationService->reservation_id = $reservation->id;
                $reservationService->organ_service_id = $organService->id;
                $reservationService->duration_minutes = $duration;
                $reservationService->base_price = $organService->price;
                $reservationService->final_price = $price;
                $reservationService->pricing_mode = 'fixed';
                $reservationService->save();

                // تأیید درخواست
                $slotRequest->status = 1;
                $slotRequest->save();

                return $reservation;
            });

            return response()->json([
                'success' => true,
                'message' => 'درخواست تأیید شد و نوبت با موفقیت ثبت شد.',
                'reservation_id' => $reservation->id,
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {

            return response()->json([
                'success' => false,
                'message' => 'درخواست پیدا نشد یا قبلاً بررسی شده است.',
            ], 404);
        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function rejectRequest($id)
    {
        $manager = User::findOrFail(Auth::id());
        $organ = Organ::findOrFail($manager->OrganManaging()->first()->id);

        $slotRequest = SlotRequest::where('id', $id)
            ->where('organ_id', $organ->id)
            ->where('status', 0)
            ->first();

        if (!$slotRequest) {
            return response()->json([
                'success' => false,
                'message' => 'درخواست پیدا نشد یا قبلاً بررسی شده است.',
            ], 404);
        }

        $slotRequest->delete();

        return response()->json([
            'success' => true,
            'message' => 'درخواست با موفقیت رد و حذف شد.',
        ]);
    }
    public function data(Request $request)
    {
        $request->validate([
            'date' => 'required|date_format:Y-m-d',
        ]);

        $date = $request->date;

        $start = Carbon::parse($date)->startOfDay();
        $end = Carbon::parse($date)->endOfDay();

        $manager = User::findOrFail(Auth::id());
        $organ = Organ::findOrFail($manager->OrganManaging()->first()->id);

        // آرایشگرهای همین سالن
        $stylists = User::whereHasRole('operator')
            ->where('organ_id', $organ->id)
            ->get(['id', 'name']);

        $operatorIds = $stylists->pluck('id');

        // نوبت‌های همان روز
        $reservations = Reservation::with([
            'costumer',
            'services.organService.service'
        ])
            ->whereBetween('start_at', [$start, $end])
            ->whereIn('status', ['paid', 'pending'])
            ->whereIn('operator_id', $operatorIds)
            ->get();

        // مرخصی‌های آرایشگرها
        $timeOffs = OperatorTimeOff::whereBetween('start_at', [$start, $end])
            ->whereIn('user_id', $operatorIds)
            ->get();

        // درخواست‌های منتظر بررسی برای زمان‌های رزروشده
        $slotRequests = SlotRequest::with([
            'user',
            'operator',
            'organService.service'
        ])
            ->where('organ_id', $organ->id)
            ->whereIn('operator_id', $operatorIds)
            ->where('status', SlotRequest::STATUS_WAITING)
            ->whereBetween('start_at', [$start, $end])
            ->get();

        return response()->json([
            'stylists' => $stylists,
            'events' => $reservations,
            'time_offs' => $timeOffs,
            'slot_requests' => $slotRequests,
        ]);
    }
    private function hasConflict(int $operatorId, Carbon $start, Carbon $end, ?int $ignoreReservationId = null): bool
    {
        $reservationConflict = Reservation::where('operator_id', $operatorId)
            ->whereIn('status', ['pending', 'paid'])
            ->when($ignoreReservationId, fn($q) => $q->where('id', '!=', $ignoreReservationId))
            ->where('start_at', '<', $end)
            ->where('end_at', '>', $start)
            ->exists();

        if ($reservationConflict) {
            return true;
        }

        return $this->hasLeaveConflict($operatorId, $start, $end);
    }

    private function hasLeaveConflict(int $operatorId, Carbon $start, Carbon $end): bool
    {
        return OperatorTimeOff::where('user_id', $operatorId)
            ->where('start_at', '<', $end)
            ->where('end_at', '>', $start)
            ->exists();
    }

    public function userLookup($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['found' => false]);
        }
        return response()->json([
            'found' => true,
            'name' => $user->name,
            'last_name' => $user->last_name,
            'mobile_masked' => $user->mobile,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'nullable|integer|exists:users,id',
            'name' => 'required_without:user_id|nullable|string|max:255',
            'mobile' => ['required_without:user_id', 'nullable', 'regex:/^09\d{9}$/'],
            'organ_service_id' => 'required|exists:organ_services,id',
            'stylist_id' => 'required|exists:users,id',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
        ], [
            'user_id.exists' => 'کاربری با این شناسه پیدا نشد.',
            'name.required_without' => 'نام مشتری را وارد کنید.',
            'mobile.required_without' => 'شماره موبایل را وارد کنید.',
            'mobile.regex' => 'شماره موبایل باید ۱۱ رقم باشد و با 09 شروع شود.',
            'organ_service_id.required' => 'خدمت را انتخاب کنید.',
            'organ_service_id.exists' => 'خدمت انتخاب‌شده معتبر نیست.',
            'stylist_id.required' => 'آرایشگر را انتخاب کنید.',
            'end_at.after' => 'ساعت پایان باید بعد از ساعت شروع باشد.',
        ]);

        $organ = $this->currentOrgan();

        $organService = OrganService::where('id', $request->organ_service_id)
            ->where('organ_id', $organ->id)
            ->firstOrFail();

        $stylistBelongsToOrgan = User::whereHasRole('operator')
            ->where('organ_id', $organ->id)
            ->where('id', $request->stylist_id)
            ->exists();

        if (!$stylistBelongsToOrgan) {
            return response()->json(['success' => false, 'message' => 'آرایشگر انتخاب‌شده متعلق به این سالن نیست'], 422);
        }

        $start = Carbon::parse($request->start_at);
        $end = Carbon::parse($request->end_at);

        if ($this->hasLeaveConflict((int) $request->stylist_id, $start, $end)) {
            return response()->json([
                'success' => false,
                'message' => 'آرایشگر در این بازه زمانی مرخصی دارد.'
            ], 422);
        }

        // مشتری: یا با شناسه، یا با موبایل (اگر نبود، کاربر جدید ساخته می‌شود)
        if ($request->filled('user_id')) {
            $customer = User::findOrFail($request->user_id);
        } else {
            $customer = User::where('mobile', $request->mobile)->first();

            if (!$customer) {
                $customer = new User;
                $customer->name = $request->name;
                $customer->last_name = $request->last_name;
                $customer->mobile = $request->mobile;
                $customer->password = null;
                $customer->save();
                $customer->addRole('user'); // مثل ثبت‌نام با OTP
            }
        }

        $price = $organService->off_price ?? $organService->price;

        $reservation = new Reservation;
        $reservation->user_id = $customer->id;
        $reservation->operator_id = $request->stylist_id;
        $reservation->organ_id = $organ->id;
        $reservation->start_at = $start;
        $reservation->end_at = $end;
        $reservation->status = 'pending';
        $reservation->pricing_status = 'fixed';
        $reservation->total_price = $price;
        $reservation->save();

        $line = new ReservationService;
        $line->reservation_id = $reservation->id;
        $line->organ_service_id = $organService->id;
        $line->duration_minutes = $start->diffInMinutes($end);
        $line->base_price = $organService->price;
        $line->final_price = $price;
        $line->pricing_mode = 'fixed';
        $line->save();

        return response()->json(['success' => true, 'event' => $reservation]);
    }

    private function currentOrgan(): Organ
    {
        $organ = User::find(Auth::id())->OrganManaging()->first();

        abort_if(!$organ, 403, 'صنف معتبر نمی‌باشد');

        return $organ;
    }

    public function update(Request $request, Reservation $reservation)
    {
        $organ = $this->currentOrgan();

        // if ((int) $reservation->organ_id !== (int) $organ->id) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'شما اجازه ویرایش این نوبت را ندارید',
        //     ], 403);
        // }

        if (!in_array($reservation->status, ['pending', 'paid'])) {
            return response()->json([
                'success' => false,
                'message' => 'این نوبت دیگر قابل ویرایش نیست',
            ], 422);
        }

        $isOperator = Auth::user()->hasRole('operator');

        $rules = [
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
            'next_reminder_at' => 'nullable',
        ];

        if ($isOperator) {
            $rules['oprator_price'] = 'required|numeric|min:0';
        } else {
            $rules['stylist_id'] = 'required|integer|exists:users,id';
            $rules['organ_service_id'] = 'required|exists:organ_services,id';
            $rules['total_price'] = 'required|numeric|min:0';
        }

        $request->validate($rules);

        // تبدیل تاریخ شمسی یادآور به میلادی
        $nextReminderAt = null;
        if ($request->filled('next_reminder_at')) {
            try {
                $inputDate = trim($request->next_reminder_at);

                // تبدیل ارقام فارسی به انگلیسی
                $inputDate = strtr($inputDate, [
                    '۰' => '0',
                    '۱' => '1',
                    '۲' => '2',
                    '۳' => '3',
                    '۴' => '4',
                    '۵' => '5',
                    '۶' => '6',
                    '۷' => '7',
                    '۸' => '8',
                    '۹' => '9',
                ]);

                $parts = explode('/', $inputDate);

                if (count($parts) !== 3) {
                    throw new \InvalidArgumentException('Invalid date format');
                }

                [$year, $month, $day] = array_map('intval', $parts);

                $nextReminderAt = \Morilog\Jalali\CalendarUtils::toGregorian(
                    $year,
                    $month,
                    $day
                );

                $nextReminderAt = \Carbon\Carbon::create(
                    $nextReminderAt[0],
                    $nextReminderAt[1],
                    $nextReminderAt[2]
                )->startOfDay();

            } catch (\Throwable $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'تاریخ یادآور معتبر نیست',
                    'error' => $e->getMessage(),
                ], 422);
            }
        }
        $start = Carbon::parse($request->start_at);
        $end = Carbon::parse($request->end_at);

        // آرایشگر فعلی؛ فقط مدیر سالن می‌تواند آن را تغییر دهد
        $targetOperatorId = $isOperator
            ? $reservation->operator_id
            : (int) $request->stylist_id;

        if (!$isOperator) {
            $targetOperator = User::where('id', $targetOperatorId)
                ->where('organ_id', $organ->id)
                ->first();

            if (!$targetOperator || !$targetOperator->hasRole('operator')) {
                return response()->json([
                    'success' => false,
                    'message' => 'آرایشگر انتخاب‌شده متعلق به این سالن نیست',
                ], 422);
            }
        }

        // بررسی تداخل زمانی برای آرایشگر انتخاب‌شده
        if (
            $this->hasConflict(
                $targetOperatorId,
                $start,
                $end,
                $reservation->id
            )
        ) {
            return response()->json([
                'success' => false,
                'message' => 'این بازه برای آرایشگر انتخاب‌شده پر است یا در مرخصی قرار دارد',
            ], 422);
        }

        $reservation->start_at = $start;
        $reservation->end_at = $end;

        // ذخیره تاریخ یادآور
        if ($request->has('next_reminder_at')) {
            $reservation->next_reminder_at = $nextReminderAt;
        }

        if (!$isOperator) {
            // تغییر آرایشگر نوبت توسط مدیر سالن
            $reservation->operator_id = $targetOperatorId;

            $organService = OrganService::where('id', $request->organ_service_id)
                ->where('organ_id', $organ->id)
                ->firstOrFail();

            $line = $reservation->services()->first();

            $serviceChanged = !$line ||
                (int) $line->organ_service_id !== (int) $organService->id;

            if (
                $serviceChanged &&
                $line &&
                ($reservation->status === 'paid' || $reservation->financial()->exists())
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'برای این نوبت فقط زمان، آرایشگر و مبلغ قابل تغییر است',
                ], 422);
            }

            $price = $organService->off_price ?? $organService->price;

            $reservation->total_price = $request->total_price;
            $reservation->oprator_price = $request->oprator_price;

            $line = $line ?: new ReservationService();

            $line->reservation_id = $reservation->id;
            $line->organ_service_id = $organService->id;
            $line->duration_minutes = $start->diffInMinutes($end);

            if ($serviceChanged) {
                $line->base_price = $organService->price;
                $line->final_price = $price;
                $line->pricing_mode = 'fixed';
            } else {
                $line->final_price = $request->total_price;
            }

            $line->save();

        } else {
            // آرایشگر فقط مبلغ پیشنهادی خودش را تغییر می‌دهد
            $reservation->oprator_price = $request->oprator_price;
        }

        $reservation->save();

        return response()->json([
            'success' => true,
            'message' => 'تغییرات با موفقیت ذخیره شد',
        ]);
    }
    public function destroy(Reservation $reservation)
    {
        $organ = $this->currentOrgan();
        abort_if((int) $reservation->organ_id !== (int) $organ->id, 403);

        if (!in_array($reservation->status, ['pending', 'paid'])) {
            return response()->json(['success' => false, 'message' => 'این نوبت قبلاً لغو یا تکمیل شده است'], 422);
        }

        $reservation->status = 'canceled';
        $reservation->save();

        return response()->json(['success' => true]);
    }
}
