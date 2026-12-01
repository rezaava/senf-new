<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Organ;
use App\Models\OrganService;
use App\Models\OrganUser;
use App\Models\ServiceUser;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class ServiceController extends Controller
{
    public function index()
    {
        $user = User::find(Auth::user()->id);
        if($user->hasRole('manager')){

            $organ = $user->OrganManaging()->first();
            $services = $organ->services;
        }elseif($user->hasRole('admin')){
            
        }

        return view('dashboard.service.index', compact('services'));
    }
    public function create()
    {
        $user = User::find(Auth::user()->id);
        $organ = Organ::find($user->OrganManaging()->first()->id);
        $categories = $organ->Categories; 

        return view('dashboard.service.create',compact('categories'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric',
            'price_max' => 'nullable|numeric',
            'off' => 'nullable|numeric',
            'description' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120', // هر عکس حداکثر 5 مگابایت
        ], [
            'name.required' => 'وارد کردن نام سرویس الزامی است.',
            'name.string' => 'نام سرویس باید رشته باشد.',
            'name.max' => 'نام سرویس نباید بیشتر از ۲۵۵ کاراکتر باشد.',
            'category_id.required' => 'انتخاب دسته‌بندی الزامی است.',
            'category_id.exists' => 'دسته‌بندی انتخاب‌شده معتبر نیست.',
            'price.required' => 'وارد کردن قیمت سرویس الزامی است.',
            'price.numeric' => 'قیمت سرویس باید عددی باشد.',
            'off.numeric' => 'مقدار تخفیف باید عددی باشد.',
            'description.string' => 'توضیحات باید رشته باشد.',
            'images.*.image' => 'فایل انتخاب‌شده باید تصویر باشد.',
            'images.*.mimes' => 'فرمت تصویر باید jpeg، png، jpg یا webp باشد.',
            'images.*.max' => 'حجم هر تصویر نباید بیشتر از ۵ مگابایت باشد.',
        ]);
    
        $user = User::find(Auth::user()->id);
        $organ = Organ::find($user->OrganManaging()->first()->id);
    
        if (!$organ) {
            return redirect()->back()->with('fail', 'صنف معتبر نمی‌باشد');
        }
    
        $service = new Service();
        $service->name = $request->name;
        $service->category_id = $request->category_id;
        $service->price = $request->price;
        $service->price_max = $request->price_max;
        $service->off_type = $request->off_type;
        $service->off = filled($request->off) ? $request->off : 0;
        $service->description = $request->description;
    
        if ($request->off_type == 1 and $request->off) {
            $service->off_price = $request->price - ($request->price * $request->off / 100);
        } elseif ($request->off_type == 2) {
            $service->off_price = $request->price - $request->off;
        } else {
            $service->off_price = $request->price;
        }
    
        $organ->services()->save($service);
    
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move('files/services', $imageName);
        
                $gallery = new Gallery();
                $gallery->title = $service->name;
                $gallery->type = 'image';
                $gallery->path = 'files/services/' . $imageName;
                $gallery->organ_id = $organ->id;
                $gallery->usable_id = $service->id;
                $gallery->usable_type = Service::class;
                $gallery->save();
            }
        }
    
        return redirect()->route('service.list')->with('success', 'خدمت با موفقیت اضافه شد');
    }

    public function show($id)
    {
        $service = Service::with('organ')->findOrFail($id);
        return response()->json($service);
    }
    public function edit($id)
    {
        $service = Service::findOrFail($id);
        $user = User::find(Auth::user()->id);
        $organ = Organ::find($user->OrganManaging()->first()->id);
        $categories = $organ->Categories;
    
        return view('dashboard.service.edit', compact('service', 'categories'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric',
            'price_max' => 'nullable|numeric',
            'off' => 'nullable|numeric',
            'description' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'name.required' => 'وارد کردن نام سرویس الزامی است.',
            'name.string' => 'نام سرویس باید رشته باشد.',
            'name.max' => 'نام سرویس نباید بیشتر از ۲۵۵ کاراکتر باشد.',
            'category_id.required' => 'انتخاب دسته‌بندی الزامی است.',
            'category_id.exists' => 'دسته‌بندی انتخاب‌شده معتبر نیست.',
            'price.required' => 'وارد کردن قیمت سرویس الزامی است.',
            'price.numeric' => 'قیمت سرویس باید عددی باشد.',
            'off.numeric' => 'مقدار تخفیف باید عددی باشد.',
            'description.string' => 'توضیحات باید رشته باشد.',
            'images.*.image' => 'فایل انتخاب‌شده باید تصویر باشد.',
            'images.*.mimes' => 'فرمت تصویر باید jpeg، png، jpg یا webp باشد.',
            'images.*.max' => 'حجم هر تصویر نباید بیشتر از ۵ مگابایت باشد.',
        ]);
    
        $service = Service::findOrFail($id);
        $user = User::find(Auth::user()->id);
        $organ = Organ::find($user->OrganManaging()->first()->id);
    
        $service->name = $request->name;
        $service->category_id = $request->category_id;
        $service->price = $request->price;
        $service->price_max = $request->price_max;
        $service->off_type = $request->off_type;
        $service->off = filled($request->off) ? $request->off : 0;
        $service->description = $request->description;
    
        if ($request->off_type == 1 and $request->off) {
            $service->off_price = $request->price - ($request->price * $request->off / 100);
        } elseif ($request->off_type == 2) {
            $service->off_price = $request->price - $request->off;
        } else {
            $service->off_price = $request->price;
        }
    
        $service->save();
    
        // اضافه کردن عکس‌های جدید به گالری
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move('files/services', $imageName);
    
                $gallery = new Gallery();
                $gallery->title = $service->name;
                $gallery->type = 'image';
                $gallery->path = 'files/services/' . $imageName;
                $gallery->organ_id = $organ->id;
                $gallery->usable_id = $service->id;
                $gallery->usable_type = Service::class;
                $gallery->save();
            }
        }
    
        return redirect()->route('service.list')->with('success', 'خدمت با موفقیت ویرایش شد');
    }

    public function deleteImage($galleryId)
{
    $gallery = Gallery::findOrFail($galleryId);

    // حذف فایل فیزیکی از سرور
    if (file_exists(public_path($gallery->path))) {
        unlink(public_path($gallery->path));
    }

    $gallery->delete();

    return redirect()->back()->with('success', 'عکس با موفقیت حذف شد');
}

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        if ($service->image && file_exists($service->image)) {
            unlink($service->image);
        }
        $service->delete();
        return redirect()->route('service.list')->with('success', 'خدمت با موفقیت حذف شد');
    }
    public function myServices()
    {
        $user = User::find(Auth::id());
        $organ = $user->organSelected;
    
        if (!$organ) {
            return back()->with('fail', 'شما به هیچ سالنی متصل نیستید.');
        }
    
        
        $userServiceIds = $user->services()->pluck('services.id')->toArray();
    
       
        $organ_services = OrganService::with('service')
            ->where('organ_id', $organ->id)
            ->get();
    
        
        $services = $organ_services->whereIn('service_id', $userServiceIds);
    
        return view('dashboard.service.MyServices', compact('services', 'organ_services'));
    }

    public function addMyService(Request $req){

        $exists = ServiceUser::where('user_id', Auth::user()->id)->where('service_id', $req->service)->first();

        if ($exists) {
            return back()->with('error', 'این خدمت قبلاً انتخاب شده است');
        }

        $service = new ServiceUser();

        $service->user_id = Auth::user()->id;
        $service->service_id = $req->service;
        $service->save();

        return back()->with('success', 'خدمت با موفقیت اضافه شد');
    }
}
