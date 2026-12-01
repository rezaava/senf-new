<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Organ;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrganGalleryController extends Controller
{
    private function currentOrgan(): Organ
    {
        $user = User::find(Auth::user()->id);
        return Organ::find($user->OrganManaging()->first()->id);
    }

    public function index()
    {
        $organ = $this->currentOrgan();

        $salonPhotos = Gallery::where('organ_id', $organ->id)
            ->whereNull('operator_id')
            ->where('gallery_type', 'salon_photo')
            ->latest()
            ->get();

        $portfolioPhotos = Gallery::where('organ_id', $organ->id)
            ->whereNull('operator_id')
            ->where('gallery_type', 'portfolio')
            ->latest()
            ->get();

        return view('dashboard.gallery.index', compact('salonPhotos', 'portfolioPhotos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'gallery_type' => 'required|in:salon_photo,portfolio',
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'images.required' => 'حداقل یک تصویر انتخاب کنید.',
            'images.*.image' => 'فایل انتخاب‌شده باید تصویر باشد.',
            'images.*.mimes' => 'فرمت تصویر باید jpeg، png، jpg یا webp باشد.',
            'images.*.max' => 'حجم هر تصویر نباید بیشتر از ۵ مگابایت باشد.',
        ]);

        $organ = $this->currentOrgan();

        foreach ($request->file('images') as $image) {
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move('files/organs/gallery', $imageName);

            $gallery = new Gallery();
            $gallery->title = $organ->name;
            $gallery->type = 'image';
            $gallery->gallery_type = $request->gallery_type;
            $gallery->path = 'files/organs/gallery/' . $imageName;
            $gallery->organ_id = $organ->id;
            $gallery->usable_id = $organ->id;
            $gallery->usable_type = Organ::class;
            $gallery->save();
        }

        return redirect()->back()->with('success', 'تصاویر با موفقیت اضافه شدند');
    }

    public function destroy($galleryId)
    {
        $organ = $this->currentOrgan();

        $gallery = Gallery::where('id', $galleryId)
            ->where('organ_id', $organ->id)
            ->firstOrFail();

        if (file_exists(public_path($gallery->path))) {
            unlink(public_path($gallery->path));
        }

        $gallery->delete();

        return redirect()->back()->with('success', 'تصویر با موفقیت حذف شد');
    }
}