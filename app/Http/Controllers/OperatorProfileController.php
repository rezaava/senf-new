<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OperatorProfileController extends Controller
{
    public const MAX_MEDIA = 30;

    private function operator(): User
    {
        $user = User::find(Auth::id());
        abort_unless($user && $user->hasRole('operator'), 403);

        return $user;
    }

    public function edit()
    {
        $user = $this->operator();
        $media = $user->gallery()->latest()->get();
        $max = self::MAX_MEDIA;

        return view('dashboard.operator-profile.edit', compact('user', 'media', 'max'));
    }

    public function update(Request $request)
    {
        $user = $this->operator();

        $request->validate([
            'bio'     => 'nullable|string|max:2000',
            'media'   => 'nullable|array|max:10',
            'media.*' => ['bail', 'file', 'mimes:jpeg,png,jpg,webp,mp4,webm,mov', function ($attribute, $file, $fail) {
                $isVideo = str_starts_with((string) $file->getMimeType(), 'video/');
                if ($file->getSize() > ($isVideo ? 50 : 5) * 1024 * 1024) {
                    $fail($isVideo ? 'حجم هر ویدیو نباید بیشتر از ۵۰ مگابایت باشد.' : 'حجم هر عکس نباید بیشتر از ۵ مگابایت باشد.');
                }
            }],
        ], [
            'bio.max'          => 'متن نباید بیشتر از ۲۰۰۰ کاراکتر باشد.',
            'media.max'        => 'در هر بار آپلود حداکثر ۱۰ فایل مجاز است.',
            'media.*.mimes'    => 'فقط عکس (jpg، png، webp) و ویدیو (mp4، webm، mov) مجاز است.',
            'media.*.uploaded' => 'آپلود یکی از فایل‌ها ناموفق بود (احتمالاً حجمش از حد مجاز سرور بیشتر است).',
        ]);

        $files = $request->file('media', []);
        $existing = $user->gallery()->count();

        if ($existing + count($files) > self::MAX_MEDIA) {
            return back()->withInput()->withErrors([
                'media' => 'حداکثر ' . self::MAX_MEDIA . ' فایل مجاز است. فعلاً ' . $existing . ' فایل دارید.',
            ]);
        }

        $user->bio = filled($request->bio) ? trim($request->bio) : null;
        $user->save();

        foreach ($files as $file) {
            $isVideo = str_starts_with((string) $file->getMimeType(), 'video/');
            $name = time() . '_' . uniqid() . '.' . $file->extension();
            $file->move('files/operators/gallery', $name);

            $gallery = new \App\Models\Gallery();
            $gallery->title = $user->name ?: $user->mobile;
            $gallery->type = $isVideo ? 'video' : 'image';
            $gallery->path = 'files/operators/gallery/' . $name;
            $gallery->operator_id = $user->id;
            $gallery->usable_id = $user->id;
            $gallery->usable_type = User::class;
            $gallery->save();
        }

        return back()->with('success', 'رزومه شما ذخیره شد.');
    }

    public function destroyMedia($id)
    {
        $user = $this->operator();

        // فقط فایل‌های خود همین آرایشگر
        $media = $user->gallery()->where('id', $id)->firstOrFail();

        $path = public_path($media->path);
        if (is_file($path)) {
            @unlink($path);
        }
        $media->delete();

        return back()->with('success', 'فایل حذف شد.');
    }

    public function show(User $operator)
    {
        abort_unless($operator->hasRole('operator'), 404);

        $media = $operator->gallery()->latest()->get();

        $salons = $operator->organs()
            ->wherePivot('status', 1)
            ->where('organs.status', 1)
            ->get(['organs.id', 'organs.name']);

        return view('web.operator-profile', compact('operator', 'media', 'salons'));
    }
}