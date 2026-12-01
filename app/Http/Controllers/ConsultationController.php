<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\OrganService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsultationController extends Controller
{
    public function create(OrganService $organService)
    {
        return view('web.consultation', compact('organService'));
    }

    public function store(Request $request, OrganService $organService)
    {
        $request->validate([
            'description' => 'required|string|max:2000',
    
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
    
            'video' => 'nullable|mimes:mp4,mov,avi,webm|max:51200',
    
        ], [
            'description.required' => 'لطفاً توضیحات خود را وارد کنید.',
    
            'image.image' => 'فایل انتخاب‌شده باید تصویر باشد.',
            'image.mimes' => 'فرمت تصویر باید jpeg، png، jpg یا webp باشد.',
            'image.max' => 'حجم تصویر نباید بیشتر از ۵ مگابایت باشد.',
    
            'video.mimes' => 'فرمت ویدیو باید mp4، mov، avi یا webm باشد.',
            'video.max' => 'حجم ویدیو نباید بیشتر از ۵۰ مگابایت باشد.',
        ]);
    
    
        $consultation = new Consultation();
    
        $consultation->user_id = Auth::id();
        $consultation->organ_id = $organService->organ_id;
        $consultation->organ_service_id = $organService->id;
        $consultation->description = $request->description;
    
    
        if ($request->hasFile('image')) {
    
            $image = $request->file('image');
    
            $imageName = time() . '_' . uniqid() . '.' .
                $image->getClientOriginalExtension();
    
            $image->move('files/consultations', $imageName);
    
            $consultation->image =
                'files/consultations/' . $imageName;
        }
    
        if ($request->hasFile('video')) {
    
            $video = $request->file('video');
    
            $videoName = time() . '_' . uniqid() . '.' .
                $video->getClientOriginalExtension();
    
            $video->move('files/consultations', $videoName);
    
            $consultation->video =
                'files/consultations/' . $videoName;
        }
    
    
        $consultation->status = 'pending';
    
        $consultation->save();
    
    
        return redirect()->back()
            ->with('success', 'درخواست مشاوره شما با موفقیت ارسال شد');
    }
}