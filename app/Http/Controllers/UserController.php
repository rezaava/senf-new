<?php

namespace App\Http\Controllers;

use App\Http\Requests\EditUserRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\Organ;
use App\Models\Request as ModelsRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Morilog\Jalali\Jalalian;
use Psy\Command\EditCommand;

class UserController extends Controller
{
    public function profile($id = null)
    {
        if ($id) {
            $user = User::findOrFail($id);
        } else {
            $user = User::find(Auth::user()->id);
        }
        return view("dashboard.user.profile", compact("user"));
    }
    public function list($id = null)
    {
        if ($id) {
            $organ = Organ::find($id);
            $users = $organ->users()->whereHasRole('operator')->get();
        } else {

            $user = User::find(Auth::user()->id);
            if ($user->hasRole('manager')) {
                $organ = $user->OrganManaging()->first();
                $users = $organ->users()->whereHasRole('operator')->get();
            } else {
                $users = User::whereHasRole('operator')->get();
            }
        }
        return view("dashboard.user.list", compact("users"));
    }

    public function oporatorNoOrganList()
    {
        $users = ModelsRequest::latest()->where('organ_id', 0)->get();

        return view("dashboard.user.oporatorNoOrgan", compact("users"));
    }
    public function new()
    {
        $organs = Organ::all();
        return view("dashboard.user.new", compact('organs'));
    }
    public function newPost(RegisterRequest $request)
    {
        $request->validate([
            'organ' => 'required|array|min:1',
            'organ.*' => 'required|exists:organs,id',
        ]);

        $organs = Organ::whereIn('id', $request->organ)->get();

        // تبدیل اعداد فارسی
        $persianNumbers = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $englishNumbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        $time = str_replace($persianNumbers, $englishNumbers, $request->birthDate);

        // تبدیل تاریخ شمسی به میلادی
        $gregorianDate = null;

        if ($time) {
            try {
                $gregorianDate = Jalalian::fromFormat('Y/m/d', $time)
                    ->toCarbon()
                    ->format('Y-m-d');
            } catch (\Exception $e) {
                return back()->withErrors([
                    'birthDate' => 'تاریخ تولد نامعتبر است.'
                ])->withInput();
            }
        }

        // چک تکراری بودن موبایل
        if (User::where('mobile', $request->mobile)->exists()) {
            return back()->withErrors([
                'mobile' => 'این شماره موبایل قبلاً ثبت شده است.'
            ])->withInput();
        }

        // ساخت کاربر
        $user = new User();
        $user->name = $request->name;
        $user->mobile = $request->mobile;
        $user->meliCode = $request->meliCode;
        $user->birthDate = $gregorianDate;
        $user->password = $request->password;
        $user->email = $request->email;
        $user->status = 0;
        $user->organ_id = $organs->first()->id;
        $user->save();

        // اتصال کاربر به تمام سالن‌های انتخاب شده
        $user->organs()->sync($request->organ);

        // دادن نقش operator
        $user->syncRoles(['operator']);

        // ساخت درخواست تایید برای هر سالن
        foreach ($organs as $organ) {
            $requestModel = new \App\Models\Request([
                'title' => 'درخواست تایید اپراتور',
                'status' => 0,
                'description' => 'درخواست تایید اپراتور ' . $user->name .
                    ' برای صنف ' . $organ->name .
                    ' توسط آقا/خانم ' . Auth::user()->name,
                'user_id' => Auth::id(),
            ]);

            $organ->requests()->save($requestModel);
        }

        return redirect()
            ->route('user.list')
            ->with('success', 'اپراتور با موفقیت اضافه شد. لطفا منتظر تایید ادمین باشید!');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        if (!Auth::user()->hasRole('admin')) {
            // چک کن کاربر عضو سالن مدیر فعلی باشه
            $organId = Auth::user()->organSelected->id;
            $isMember = $user->organs()->where('organ_id', $organId)->exists();

            if (!$isMember) {
                abort(403, 'شما به این کاربر دسترسی ندارید.');
            }
        }

        return view("dashboard.user.edit", compact("user"));
    }
    public function editPost($id, \Illuminate\Http\Request $request)
    {
        // تبدیل اعداد فارسی به انگلیسی قبل از ولیدیشن
        $persianNumbers = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $englishNumbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        $request->merge([
            'mobile'    => $request->mobile ? str_replace($persianNumbers, $englishNumbers, $request->mobile) : null,
            'meliCode'  => $request->meliCode ? str_replace($persianNumbers, $englishNumbers, $request->meliCode) : null,
            'birthDate' => $request->birthDate ? str_replace($persianNumbers, $englishNumbers, $request->birthDate) : null,
        ]);

        // ولیدیشن
        $request->validate([
            'name'      => 'required|string|max:255',
            'mobile'    => [
                'required',
                'regex:/^09\d{9}$/',
                Rule::unique('users', 'mobile')->ignore($id)->whereNull('deleted_at'),
            ],
            'email'     => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($id)->whereNull('deleted_at'),
            ],
            'meliCode'  => [
                'nullable',
                'regex:/^\d{10}$/',
                Rule::unique('users', 'meliCode')->ignore($id)->whereNull('deleted_at'),
            ],
            'birthDate' => [
                'nullable',
                'regex:/^\d{4}\/\d{1,2}\/\d{1,2}$/',
            ],
            'password'  => 'nullable|string|min:8|max:255',
            'image' => 'nullable|image',
        ], [
            'name.required'    => 'نام کاربر را وارد کنید.',
            'name.max'         => 'نام نباید بیشتر از ۲۵۵ کاراکتر باشد.',

            'mobile.required'  => 'شماره موبایل را وارد کنید.',
            'mobile.regex'     => 'شماره موبایل باید ۱۱ رقم باشد و با 09 شروع شود.',
            'mobile.unique'    => 'این شماره موبایل قبلاً ثبت شده است.',

            'email.email'      => 'ایمیل وارد شده معتبر نیست.',
            'email.unique'     => 'این ایمیل قبلاً ثبت شده است.',

            'meliCode.regex'   => 'کد ملی باید ۱۰ رقم باشد.',
            'meliCode.unique'  => 'این کد ملی قبلاً ثبت شده است.',

            'birthDate.regex'  => 'فرمت تاریخ تولد صحیح نیست. (مثلاً: 1370/05/12)',

            'password.min'     => 'رمز عبور باید حداقل ۸ کاراکتر باشد.',
        ]);

        $user = User::findOrFail($id);


        $organId = Auth::user()->organSelected?->id;
        if ($organId && !$user->organs()->where('organ_id', $organId)->exists()) {
            abort(403, 'شما به این کاربر دسترسی ندارید.');
        }


        $gregorianDate = $user->birthDate;
        if ($request->filled('birthDate')) {
            try {
                $gregorianDate = Jalalian::fromFormat('Y/m/d', $request->birthDate)
                    ->toCarbon()
                    ->format('Y-m-d');
            } catch (\Exception $e) {
                return back()
                    ->withErrors(['birthDate' => 'تاریخ تولد نامعتبر است.'])
                    ->withInput();
            }
        }

        // آپدیت فیلدها
        $user->name      = $request->name;
        $user->mobile    = $request->mobile;
        $user->email     = $request->email;
        $user->meliCode  = $request->meliCode;
        $user->birthDate = $gregorianDate;

        if ($request->hasFile('image')) {
            $directory = public_path('uploads/users');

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
                $oldImagePath = public_path($oldImage);

                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
        }
        
        if ($request->filled('password')) {
            $user->password = $request->password;
        }

        $user->save();

        return redirect()
            ->route('user.list')
            ->with('success', 'اطلاعات اپراتور با موفقیت ویرایش شد.');
    }
    public function delete($id)
    {
        $user = User::findOrFail($id);
        if ($user) {
            $user->delete();
        }
        return redirect()->back()->with('success', 'کاربر با موفقیت حذف شد');
    }
}
