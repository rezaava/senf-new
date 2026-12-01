<?php

namespace App\Http\Controllers;

use App\Models\OrganService;
use App\Models\Reservation;
use App\Models\SlotRequest;
use App\Models\User;
use App\Services\AvailableSlotService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SlotRequestController extends Controller
{
    public function store(Request $request, AvailableSlotService $slotService)
    {
        $data = $request->validate([
            'organ_service_id' => 'required|exists:organ_services,id',
            'operator_id' => 'required|exists:users,id',
            'start_at' => 'required|date_format:Y-m-d H:i:s',
            'description' => 'required|string|min:5|max:500',
        ], [
            'description.required' => 'لطفاً توضیح درخواست را بنویسید.',
            'description.min' => 'توضیح خیلی کوتاه است.',
            'description.max' => 'توضیح نباید بیشتر از ۵۰۰ کاراکتر باشد.',
        ]);

        $user = Auth::user();
        $organService = OrganService::findOrFail($data['organ_service_id']);

        $operatorBelongs = User::whereHasRole('operator')
            ->where('id', $data['operator_id'])
            ->where('organ_id', $organService->organ_id)
            ->whereHas('services', fn($q) => $q->where('services.id', $organService->service_id))
            ->exists();

        if (! $operatorBelongs) {
            return $this->fail('آرایشگر انتخاب‌شده این خدمت را ارائه نمی‌دهد.');
        }

        $start = Carbon::createFromFormat('Y-m-d H:i:s', $data['start_at']);
        $duration = $organService->slotDuration();
        $end = $start->copy()->addMinutes($duration);

        $reservationCount = Reservation::where('operator_id', $data['operator_id'])
            ->whereIn('status', ['pending', 'paid'])
            ->where('start_at', '<', $end)
            ->where('end_at', '>', $start)
            ->count();

        if ($reservationCount >= 5) {
            return $this->fail('ظرفیت این بازه تکمیل شده است و امکان ثبت درخواست جدید وجود ندارد.');
        }

        $slot = collect($slotService->forOperator(
            (int) $data['operator_id'],
            $start->copy()->startOfDay(),
            $duration
        ))->firstWhere('start_at', $start->toDateTimeString());

        if (! $slot) {
            return $this->fail('این ساعت معتبر نیست.');
        }

        if ($slot['is_available']) {
            return $this->fail('این ساعت خالی است؛ می‌توانید مستقیم رزرو کنید.');
        }

        if (SlotRequest::where('user_id', $user->id)
            ->where('status', SlotRequest::STATUS_WAITING)
            ->count() >= 5
        ) {
            return $this->fail('تعداد درخواست‌های در انتظار شما به حد مجاز رسیده است.');
        }

        $duplicate = SlotRequest::where('user_id', $user->id)
            ->where('operator_id', $data['operator_id'])
            ->where('start_at', $start)
            ->where('status', SlotRequest::STATUS_WAITING)
            ->exists();

        if ($duplicate) {
            return $this->fail('برای این ساعت قبلاً درخواست ثبت کرده‌اید.');
        }

        $slotRequest = new SlotRequest();
        $slotRequest->user_id = $user->id;
        $slotRequest->organ_id = $organService->organ_id;
        $slotRequest->organ_service_id = $organService->id;
        $slotRequest->operator_id = $data['operator_id'];
        $slotRequest->start_at = $start;
        $slotRequest->end_at = $end;
        $slotRequest->description = trim($data['description']);
        $slotRequest->status = SlotRequest::STATUS_WAITING;
        $slotRequest->save();

        return response()->json([
            'success' => true,
            'message' => 'درخواست شما برای مدیر سالن ارسال شد. پس از بررسی، نتیجه به شما اطلاع داده می‌شود.',
        ]);
    }

    private function fail(string $message)
    {
        return response()->json(['success' => false, 'message' => $message], 422);
    }


    public function index(Request $request)
    {
        $user = User::find(Auth::id());
        abort_unless($user->hasRole('manager'), 403);

        // مثل زنگوله‌ی داشبورد: علاوه بر نقش، باید واقعاً مدیر همین سالن باشد
        $organ = $user->organSelected;
        abort_unless($organ && (int) $organ->manager_id === (int) $user->id, 403);

        $status = in_array($request->query('status'), ['0', '1', '2'], true)
            ? (int) $request->query('status')
            : null;

        $counts = SlotRequest::where('organ_id', $organ->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $slotRequests = SlotRequest::with(['user', 'operator', 'organService.service'])
            ->where('organ_id', $organ->id)
            ->when($status !== null, fn($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('dashboard.slot-requests.index', compact('slotRequests', 'counts', 'status'));
    }
}
