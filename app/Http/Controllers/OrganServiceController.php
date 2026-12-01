<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Organ;
use App\Models\OrganService;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrganServiceController extends Controller
{
    private function currentOrgan()
    {
        $user = User::find(Auth::user()->id);
        return Organ::find($user->OrganManaging()->first()->id);
    }

    public function index()
    {
        $organ = $this->currentOrgan();
        $organServices = OrganService::with('service')->where('organ_id', $organ->id)->latest()->get();

        return view('dashboard.service.index', compact('organServices'));
    }

    public function create()
    {
        $organ = $this->currentOrgan();

        // فقط خدماتی از کاتالوگ که این آرایشگاه هنوز انتخاب نکرده
        $alreadySelectedIds = OrganService::where('organ_id', $organ->id)->pluck('service_id');
        $services = Service::whereNotIn('id', $alreadySelectedIds)->get();

        return view('dashboard.service.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'price' => 'required|numeric',
            'price_max' => 'nullable|numeric',
            'off' => 'nullable|numeric',
            'description' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'service_id.required' => 'انتخاب خدمت الزامی است.',
            'service_id.exists' => 'خدمت انتخاب‌شده معتبر نیست.',
            'price.required' => 'وارد کردن قیمت الزامی است.',
            'price.numeric' => 'قیمت باید عددی باشد.',
            'off.numeric' => 'مقدار تخفیف باید عددی باشد.',
            'description.string' => 'توضیحات باید رشته باشد.',
            'images.*.image' => 'فایل انتخاب‌شده باید تصویر باشد.',
            'images.*.mimes' => 'فرمت تصویر باید jpeg، png، jpg یا webp باشد.',
            'images.*.max' => 'حجم هر تصویر نباید بیشتر از ۵ مگابایت باشد.',
        ]);

        $organ = $this->currentOrgan();

        if (!$organ) {
            return redirect()->back()->with('fail', 'صنف معتبر نمی‌باشد');
        }

        // جلوگیری از انتخاب تکراری
        $exists = OrganService::where('organ_id', $organ->id)->where('service_id', $request->service_id)->exists();
        if ($exists) {
            return redirect()->back()->with('fail', 'این خدمت قبلاً برای صنف شما ثبت شده است');
        }

        $organService = new OrganService();
        $organService->organ_id = $organ->id;
        $organService->service_id = $request->service_id;
        $organService->price = $request->price;
        $organService->price_max = $request->price_max;
        $organService->off_type = $request->off_type;
        $organService->off = filled($request->off) ? $request->off : 0;
        $organService->description = $request->description;

        if ($request->off_type == 1 and $request->off) {
            $organService->off_price = $request->price - ($request->price * $request->off / 100);
        } elseif ($request->off_type == 2) {
            $organService->off_price = $request->price - $request->off;
        } else {
            $organService->off_price = $request->price;
        }

        $organService->save();

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move('files/services', $imageName);

                $gallery = new Gallery();
                $gallery->title = $organService->service->name;
                $gallery->type = 'image';
                $gallery->path = 'files/services/' . $imageName;
                $gallery->organ_id = $organ->id;
                $gallery->usable_id = $organService->id;
                $gallery->usable_type = OrganService::class;
                $gallery->save();
            }
        }

        return redirect()->route('service.list')->with('success', 'خدمت با موفقیت اضافه شد');
    }

    public function edit(OrganService $organService)
    {
        return view('dashboard.service.edit', compact('organService'));
    }

    public function update(Request $request, OrganService $organService)
    {
        $request->validate([
            'price' => 'required|numeric',
            'price_max' => 'nullable|numeric',
            'off' => 'nullable|numeric',
            'description' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'price.required' => 'وارد کردن قیمت الزامی است.',
            'price.numeric' => 'قیمت باید عددی باشد.',
            'off.numeric' => 'مقدار تخفیف باید عددی باشد.',
            'description.string' => 'توضیحات باید رشته باشد.',
            'images.*.image' => 'فایل انتخاب‌شده باید تصویر باشد.',
            'images.*.mimes' => 'فرمت تصویر باید jpeg، png، jpg یا webp باشد.',
            'images.*.max' => 'حجم هر تصویر نباید بیشتر از ۵ مگابایت باشد.',
        ]);

        $organService->price = $request->price;
        $organService->price_max = $request->price_max;
        $organService->off_type = $request->off_type;
        $organService->off = filled($request->off) ? $request->off : 0;
        $organService->description = $request->description;

        if ($request->off_type == 1 and $request->off) {
            $organService->off_price = $request->price - ($request->price * $request->off / 100);
        } elseif ($request->off_type == 2) {
            $organService->off_price = $request->price - $request->off;
        } else {
            $organService->off_price = $request->price;
        }

        $organService->save();

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move('files/services', $imageName);

                $gallery = new Gallery();
                $gallery->title = $organService->service->name;
                $gallery->type = 'image';
                $gallery->path = 'files/services/' . $imageName;
                $gallery->organ_id = $organService->organ_id;
                $gallery->usable_id = $organService->id;
                $gallery->usable_type = OrganService::class;
                $gallery->save();
            }
        }

        return redirect()->route('service.list')->with('success', 'خدمت با موفقیت ویرایش شد');
    }

    public function destroy(OrganService $organService)
    {
        $organService->delete();
        return redirect()->route('service.list')->with('success', 'خدمت با موفقیت حذف شد');
    }

    public function deleteImage($galleryId)
    {
        $gallery = Gallery::findOrFail($galleryId);

        if (file_exists(public_path($gallery->path))) {
            unlink(public_path($gallery->path));
        }

        $gallery->delete();

        return redirect()->back()->with('success', 'عکس با موفقیت حذف شد');
    }
}