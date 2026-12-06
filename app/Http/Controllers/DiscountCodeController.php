<?php

namespace App\Http\Controllers;

use App\Models\DiscountCode;
use App\Models\Organ;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Morilog\Jalali\CalendarUtils;

class DiscountCodeController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $isAdmin = $user->hasRole('admin');
        $isManager = $user->hasRole('manager');

        if (!$isAdmin && !$isManager) {
            abort(403);
        }

        $query = DiscountCode::with([
            'user',
            'organ',
            'operator',
        ]);

        if ($isManager) {
            if (!$user->organ_id) {
                abort(403, 'برای حساب شما سالنی ثبت نشده است.');
            }

            $query->where('user_id', $user->id);
        }

        $discountCodes = $query->latest()->get();

        $organs = collect();

        $operators = $isManager
            ? User::where('organ_id', $user->organ_id)
                ->get()
                ->filter(fn($operator) => $operator->hasRole('operator'))
                ->values()
            : collect();

        return view('dashboard.discount-codes.index', compact(
            'discountCodes',
            'organs',
            'operators',
            'isAdmin',
            'isManager'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $isAdmin = $user->hasRole('admin');
        $isManager = $user->hasRole('manager');

        if (!$isAdmin && !$isManager) {
            abort(403);
        }

        $validated = $this->validateData($request);

        try {
            $startsAt = $this->convertJalaliDate(
                $validated['starts_at']
            )->startOfDay();

            $expiresAt = $this->convertJalaliDate(
                $validated['expires_at']
            )->endOfDay();

            if ($expiresAt->lt($startsAt)) {
                return response()->json([
                    'success' => false,
                    'message' => 'تاریخ پایان باید بعد از تاریخ شروع باشد.',
                ], 422);
            }

            $organId = $isManager
                ? $user->organ_id
                : null;

            $operatorId = $isManager
                ? ($validated['operator_id'] ?? null)
                : null;

            $this->validateOperatorOrgan($organId, $operatorId);

            $discountCode = new DiscountCode();

            $discountCode->user_id = $user->id;
            $discountCode->organ_id = $organId;
            $discountCode->operator_id = $operatorId;
            $discountCode->code = strtoupper(trim($validated['code']));
            $discountCode->type = $validated['type'];
            $discountCode->value = $validated['value'];
            $discountCode->starts_at = $startsAt;
            $discountCode->expires_at = $expiresAt;
            $discountCode->usage_limit = $validated['usage_limit'] ?? null;
            $discountCode->usage_count = 0;
            $discountCode->is_active = $validated['is_active'];

            $discountCode->save();

            return response()->json([
                'success' => true,
                'message' => 'کد تخفیف با موفقیت ایجاد شد.',
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function update(Request $request, DiscountCode $discountCode)
    {
        $validated = $this->validateData(
            $request,
            $discountCode->id
        );

        try {
            $isAdmin = Auth::user()->hasRole('admin');

            $startsAt = $this->convertJalaliDate(
                $validated['starts_at']
            )->startOfDay();

            $expiresAt = $this->convertJalaliDate(
                $validated['expires_at']
            )->endOfDay();

            if ($expiresAt->lt($startsAt)) {
                return response()->json([
                    'success' => false,
                    'message' => 'تاریخ پایان باید بعد از تاریخ شروع باشد.',
                ], 422);
            }

            // ادمین به سالن و آرایشگر دسترسی ندارد؛
            // بنابراین مقادیر قبلی این دو فیلد حفظ می‌شوند.
            if (!$isAdmin) {
                $organId = $validated['organ_id'] ?? null;
                $operatorId = $validated['operator_id'] ?? null;

                $this->validateOperatorOrgan($organId, $operatorId);

                $discountCode->organ_id = $organId;
                $discountCode->operator_id = $operatorId;
            }

            $discountCode->code = strtoupper(trim($validated['code']));
            $discountCode->type = $validated['type'];
            $discountCode->value = $validated['value'];
            $discountCode->starts_at = $startsAt;
            $discountCode->expires_at = $expiresAt;
            $discountCode->usage_limit = $validated['usage_limit'] ?? null;
            $discountCode->is_active = $validated['is_active'];

            $discountCode->save();

            return response()->json([
                'success' => true,
                'message' => 'کد تخفیف با موفقیت ویرایش شد.',
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function destroy(DiscountCode $discountCode)
    {
        $user = Auth::user();

        if (
            !$user->hasRole('admin') &&
            (
                !$user->hasRole('manager') ||
                $discountCode->user_id != $user->id
            )
        ) {
            abort(403);
        }

        $discountCode->delete();

        return response()->json([
            'success' => true,
            'message' => 'کد تخفیف با موفقیت حذف شد.',
        ]);
    }

    private function validateData(Request $request, $id = null)
    {
        $isAdmin = Auth::user()->hasRole('admin');

        $valueRule = 'required|numeric|min:1';

        if ($request->input('type') === 'percent') {
            $valueRule .= '|max:100';
        }

        return $request->validate([
            'code' => [
                'required',
                'string',
                'max:255',
                'regex:/^[A-Za-z0-9]+$/',
                Rule::unique('discount_codes', 'code')->ignore($id),
            ],

            'type' => 'required|in:fixed,percent',

            'value' => $valueRule,

            'organ_id' => $isAdmin
                ? 'prohibited'
                : 'nullable|exists:organs,id',

            'operator_id' => $isAdmin
                ? 'prohibited'
                : 'nullable|exists:users,id',

            'starts_at' => 'required|string',
            'expires_at' => 'required|string',

            'usage_limit' => 'nullable|integer|min:1',

            'is_active' => 'required|boolean',

        ], [
            'code.required' => 'کد تخفیف را وارد کنید.',
            'code.unique' => 'این کد تخفیف قبلاً ثبت شده است.',
            'code.regex' => 'کد تخفیف فقط می‌تواند شامل حروف انگلیسی و اعداد باشد.',
            'code.max' => 'طول کد تخفیف نباید بیشتر از ۲۵۵ کاراکتر باشد.',

            'type.required' => 'نوع تخفیف را انتخاب کنید.',
            'type.in' => 'نوع تخفیف معتبر نیست.',

            'value.required' => 'مقدار تخفیف را وارد کنید.',
            'value.numeric' => 'مقدار تخفیف باید عددی باشد.',
            'value.min' => 'مقدار تخفیف باید بیشتر از صفر باشد.',
            'value.max' => 'درصد تخفیف نمی‌تواند بیشتر از ۱۰۰ باشد.',

            'organ_id.exists' => 'سالن انتخاب‌شده معتبر نیست.',
            'operator_id.exists' => 'آرایشگر انتخاب‌شده معتبر نیست.',

            'starts_at.required' => 'تاریخ شروع را وارد کنید.',
            'expires_at.required' => 'تاریخ پایان را وارد کنید.',

            'usage_limit.integer' => 'محدودیت استفاده باید عددی باشد.',
            'usage_limit.min' => 'محدودیت استفاده باید بیشتر از صفر باشد.',
        ]);
    }

    private function convertJalaliDate(string $date): Carbon
    {
        $date = strtr(trim($date), [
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

            '٠' => '0',
            '١' => '1',
            '٢' => '2',
            '٣' => '3',
            '٤' => '4',
            '٥' => '5',
            '٦' => '6',
            '٧' => '7',
            '٨' => '8',
            '٩' => '9',
        ]);

        if (!preg_match('/^(\d{4})\/(\d{1,2})\/(\d{1,2})$/', $date, $matches)) {
            throw new \InvalidArgumentException('فرمت تاریخ شمسی صحیح نیست.');
        }

        $year = (int) $matches[1];
        $month = (int) $matches[2];
        $day = (int) $matches[3];

        if ($month < 1 || $month > 12 || $day < 1 || $day > 31) {
            throw new \InvalidArgumentException('تاریخ شمسی معتبر نیست.');
        }

        $gregorian = CalendarUtils::toGregorian(
            $year,
            $month,
            $day
        );

        $jalali = CalendarUtils::toJalali(
            $gregorian[0],
            $gregorian[1],
            $gregorian[2]
        );

        if (
            (int) $jalali[0] !== $year ||
            (int) $jalali[1] !== $month ||
            (int) $jalali[2] !== $day
        ) {
            throw new \InvalidArgumentException('تاریخ شمسی معتبر نیست.');
        }

        return Carbon::create(
            $gregorian[0],
            $gregorian[1],
            $gregorian[2]
        );
    }

    private function validateOperatorOrgan($organId, $operatorId): void
    {
        if (!$operatorId) {
            return;
        }

        if (!$organId) {
            throw new \InvalidArgumentException(
                'برای انتخاب آرایشگر، ابتدا باید سالن را انتخاب کنید.'
            );
        }

        $operator = User::where('id', $operatorId)
            ->where('organ_id', $organId)
            ->first();

        if (!$operator || !$operator->hasRole('operator')) {
            throw new \InvalidArgumentException(
                'آرایشگر انتخاب‌شده متعلق به سالن انتخاب‌شده نیست.'
            );
        }
    }
}
