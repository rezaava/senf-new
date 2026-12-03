<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    /**
     * نمایش صفحه حضور و غیاب
     */
    public function index(Request $request)
    {
        abort_unless(Auth::user()->hasRole('manager'), 403);

        $organId = Auth::user()->organSelected?->id;

        if (!$organId) {
            return back()->with('error', 'ابتدا یک سالن انتخاب کنید.');
        }

        $request->validate([
            'date' => 'nullable|date',
        ]);

        $date = $request->date ?? now()->format('Y-m-d');

        // دریافت آرایشگران همین سالن
        $users = User::where('organ_id', $organId)
            ->get()
            ->filter(function ($user) {
                return $user->hasRole('operator');
            })
            ->values();

        // دریافت سوابق حضور و غیاب روز انتخاب‌شده
        $attendanceRecords = Attendance::where('organ_id', $organId)
            ->whereDate('date', $date)
            ->get()
            ->keyBy('user_id');

        return view('dashboard.attendance.index', compact(
            'users',
            'date',
            'attendanceRecords'
        ));
    }

    /**
     * ثبت یا ویرایش حضور و غیاب
     */
    public function store(Request $request)
    {
        abort_unless(Auth::user()->hasRole('manager'), 403);

        $organId = Auth::user()->organSelected?->id;

        if (!$organId) {
            return back()->with('error', 'ابتدا یک سالن انتخاب کنید.');
        }

        $validator = Validator::make($request->all(), [
            'date' => 'required|date',

            'attendances' => 'required|array|min:1',

            'attendances.*.status' => [
                'required',
                Rule::in(['present', 'absent', 'leave']),
            ],

            'attendances.*.description' => 'nullable|string|max:1000',
        ], [
            'date.required' => 'تاریخ را انتخاب کنید.',
            'attendances.required' => 'اطلاعات حضور و غیاب ارسال نشده است.',
            'attendances.*.status.required' => 'وضعیت حضور تمام آرایشگران را مشخص کنید.',
            'attendances.*.status.in' => 'وضعیت انتخاب‌شده معتبر نیست.',
            'attendances.*.description.max' => 'توضیحات نباید بیشتر از ۱۰۰۰ کاراکتر باشد.',
        ]);

        $validated = $validator->validate();

        // دریافت آرایشگرهای مجاز همین سالن
        $users = User::where('organ_id', $organId)
            ->get()
            ->filter(function ($user) {
                return $user->hasRole('operator');
            })
            ->keyBy('id');

        // بررسی اینکه تمام شناسه‌های ارسالی متعلق به همین سالن باشند
        foreach (array_keys($validated['attendances']) as $userId) {
            if (!$users->has($userId)) {
                abort(403, 'شما اجازه ثبت حضور و غیاب این کاربر را ندارید.');
            }
        }

        DB::transaction(function () use ($validated, $organId) {

            foreach ($validated['attendances'] as $userId => $data) {

                // بررسی وجود رکورد قبلی
                $attendance = Attendance::where('organ_id', $organId)
                    ->where('user_id', $userId)
                    ->whereDate('date', $validated['date'])
                    ->first();

                // در صورت نبود رکورد، ساخت مدل جدید
                if (!$attendance) {
                    $attendance = new Attendance();
                    $attendance->organ_id = $organId;
                    $attendance->user_id = $userId;
                    $attendance->date = $validated['date'];
                }

                $attendance->status = $data['status'];
                $attendance->description = $data['description'] ?? null;

                // ذخیره اطلاعات
                $attendance->save();
            }
        });

        return redirect()
            ->route('attendance.index', ['date' => $validated['date']])
            ->with('success', 'حضور و غیاب آرایشگران با موفقیت ثبت شد.');
    }
}