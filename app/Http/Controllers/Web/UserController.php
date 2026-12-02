<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\User;
use App\Services\OperatorSalonService;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;

class UserController extends Controller
{
    public function __construct(protected OperatorSalonService $salons) {}

    public function profile()
    {
        $cities = City::where('parent', null)->get();

        // سالن‌هایی که کاربر در آن‌ها عضو فعال است + سالن انتخاب‌شده‌ی فعلی
        $salons = $this->salons->presentFor(auth()->user());
        $currentSalon = collect($salons)->firstWhere('is_current', true);

        // دکمه‌ی «تغییر سالن» فقط وقتی معنا دارد که کاربر الان داخل یک سالن باشد
        // و بیش از یک سالن هم در دسترسش باشد.
        $canSwitchSalon = $currentSalon && count($salons) > 1;

        return view('web.profile', compact('cities', 'salons', 'currentSalon', 'canSwitchSalon'));
    }

    /**
     * تغییر سالن فعال از داخل صفحه‌ی پروفایل.
     *
     * برخلاف انتخاب سالن هنگام ورود، اینجا نقش انتخابی کاربر دست‌نخورده
     * می‌ماند و فقط سالن فعال (users.organ_id) عوض می‌شود.
     */
    public function switchSalon(Request $request)
    {
        $request->validate([
            'salon_id' => ['required', 'integer'],
        ]);

        $user = auth()->user();

        if (! $this->salons->canAccess($user, $request->salon_id)) {
            return response()->json([
                'errors' => ['salon_id' => ['شما به این سالن دسترسی ندارید']],
            ], 403);
        }

        $organ = $this->salons->select($user, $request->salon_id);

        return response()->json([
            'success' => true,
            'salon' => ['id' => $organ->id, 'name' => $organ->name],
            'message' => 'سالن فعال شما به «'.$organ->name.'» تغییر کرد',
        ]);
    }

    public function getCitiesByProvince($provinceId)
    {
        $cities = City::where('parent', $provinceId)->get();

        return response()->json(['data' => $cities]);
    }

    protected function prepareForValidation(Request $request)
    {
        if ($request->filled('birthDate')) {
            $request->merge([
                'birthDate' => str_replace(
                    ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'],
                    ['0','1','2','3','4','5','6','7','8','9'],
                    $request->birthDate
                ),
            ]);
        }
    }

    public function update(Request $request)
    {
        // اول اعداد فارسی رو تبدیل کن
        $this->prepareForValidation($request);

        $rules = [
            'name' => 'required|string',
            'mobile' => 'required|regex:/^09\d{9}$/',
            'birthDate' => ['nullable', 'regex:/^\d{4}\/\d{1,2}\/\d{1,2}$/'],
            'address' => 'nullable|string|max:500',
            'address_details' => 'nullable|string|max:200',
        ];

        $messages = [
            'name.required' => 'لطفا نام خود را وارد کنید.',
            'mobile.required' => 'شماره موبایل خود را وارد کنید.',
            'mobile.regex' => 'شماره موبایل باید 11 رقمی باشد و با 09 شروع شود.',
            'birthDate.regex' => 'فرمت تاریخ تولد صحیح نیست. (مثال: 1404/01/11)',
            'address.max' => 'آدرس نباید بیشتر از ۵۰۰ کاراکتر باشد.',
            'address_details.max' => 'ادامه‌ی آدرس نباید بیشتر از ۲۰۰ کاراکتر باشد.',
        ];

        if (!auth()->user()->hasRole('user')) {
            $rules['meliCode'] = 'required';
            $messages['meliCode.required'] = 'کدملی خود را وارد کنید.';
        }

        $request->validate($rules, $messages);

        $user = User::find(auth()->id());

        $user->name = $request->name;
        $user->mobile = $request->mobile;

        // فقط نقش‌های غیر user اجازه تغییر کد ملی دارند
        if (!$user->hasRole('user')) {
            $user->meliCode = $request->meliCode;
        }

        $user->address = $request->address;
        $user->address_details = $request->address_details;

        // تبدیل تاریخ شمسی به میلادی
        if ($request->filled('birthDate')) {
            try {
                $user->birthDate = Jalalian::fromFormat('Y/m/d', $request->birthDate)
                    ->toCarbon()
                    ->format('Y-m-d');
            } catch (\Exception $e) {
                return redirect()->back()
                    ->withErrors(['birthDate' => 'تاریخ تولد نامعتبر است.'])
                    ->withInput();
            }
        } else {
            $user->birthDate = null;
        }

        $user->save();

        return redirect()->route('home')->with('success', 'پروفایل با موفقیت تکمیل شد.');
    }
}
