<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\FAQ;
use App\Models\Reservation;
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

        $salons = $this->salons->presentFor(auth()->user());
        $currentSalon = collect($salons)->firstWhere('is_current', true);

        $canSwitchSalon = $currentSalon && count($salons) > 1;

        $faqs = FAQ::latest()->get();

        return view('web.profile', compact('cities', 'salons', 'currentSalon', 'canSwitchSalon', 'faqs'));
    }

    public function beautyHistory()
    {
        $reservations = auth()->user()
            ->reservations()
            ->with([
                'operator',
                'organ',
                'services.organService.service',
                'financial',
            ])
            ->latest('start_at')
            ->get();

        return view('web.beauty-history.index', compact('reservations'));
    }

    public function beautyHistoryShow(Reservation $reservation)
    {
        abort_unless($reservation->user_id == auth()->id(), 403);

        $reservation->load([
            'operator',
            'organ',
            'services.organService.service',
            'financial',
        ]);

        return view('web.beauty-history.show', compact('reservation'));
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
            'message' => 'سالن فعال شما به «' . $organ->name . '» تغییر کرد',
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
                    ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'],
                    ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
                    $request->birthDate
                ),
            ]);
        }
    }

    public function update(Request $request)
    {
        $this->prepareForValidation($request);

        $rules = [
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'mobile' => 'required|regex:/^09\d{9}$/',
            'birthDate' => ['nullable', 'regex:/^\d{4}\\/\d{1,2}\\/\d{1,2}$/'],
            'address' => 'nullable|string|max:500',
            'address_details' => 'nullable|string|max:200',
            'image' => 'nullable|image',
        ];

        $messages = [
            'name.required' => 'لطفا نام خود را وارد کنید.',
            'last_name.required' => 'لطفا نام خانوادگی خود را وارد کنید.',
            'mobile.required' => 'شماره موبایل خود را وارد کنید.',
            'mobile.regex' => 'شماره موبایل باید 11 رقمی باشد و با 09 شروع شود.',
            'birthDate.regex' => 'فرمت تاریخ تولد صحیح نیست. (مثال: 1404/01/11)',
            'address.max' => 'آدرس نباید بیشتر از ۵۰۰ کاراکتر باشد.',
            'address_details.max' => 'ادامه‌ی آدرس نباید بیشتر از ۲۰۰ کاراکتر باشد.',
            'image.image' => 'فایل انتخاب‌شده باید تصویر باشد.',
            'image.mimes' => 'فرمت تصویر باید JPG، PNG یا WEBP باشد.',
            'image.max' => 'حجم تصویر نباید بیشتر از ۵ مگابایت باشد.',
        ];

        if (!auth()->user()->hasRole('user')) {
            $rules['meliCode'] = 'required';
            $messages['meliCode.required'] = 'کدملی خود را وارد کنید.';
        }

        $request->validate($rules, $messages);

        $user = User::findOrFail(auth()->id());

        $user->name = $request->name;
        $user->last_name = $request->last_name;
        $user->mobile = $request->mobile;

        if (!$user->hasRole('user')) {
            $user->meliCode = $request->meliCode;
        }

        $user->address = $request->address;
        $user->address_details = $request->address_details;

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

        // آپلود تصویر پروفایل
        if ($request->hasFile('image')) {
            $directory = 'uploads/users';

            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            $oldImage = $user->image;

            $file = $request->file('image');
            $filename = uniqid('user_') . '.' . $file->extension();

            $file->move($directory, $filename);

            $user->image = 'uploads/users/' . $filename;

            // حذف تصویر قبلی
            if ($oldImage && str_starts_with($oldImage, 'uploads/users/')) {
                if (file_exists($oldImage)) {
                    unlink($oldImage);
                }
            }
        }

        $user->save();

        return redirect()->route('home')->with('success', 'پروفایل با موفقیت ویرایش شد.');
    }
}