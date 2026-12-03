<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrganRequest;
use App\Models\Contract;
use App\Models\ContractTemplate;
use App\Models\Organ;
use App\Models\Request as ModelsRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Morilog\Jalali\Jalalian;

class OrganController extends Controller
{
    public function updateOwnOrgan(Request $request, $id)
    {
        $organ = Organ::where('id', $id)
            ->where('manager_id', Auth::id())
            ->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'mobile' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'postalCode' => 'nullable|string|max:20',
            'address' => 'required|string',
            'address_details' => 'nullable|string',
            'description' => 'nullable|string',
            'instagram' => 'nullable|string|max:255',
            'telegram' => 'nullable|string|max:255',
            'whatsapp' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'eitaa' => 'nullable|string|max:255',
            'rubika' => 'nullable|string|max:255',
            'needs_intern' => 'required|boolean',
            'needs_hairdresser' => 'required|boolean',
            'image' => 'nullable|image',
        ]);

        unset($validated['image']);

        $oldImage = $organ->image;

        if ($request->hasFile('image')) {
            $directory = ('uploads/organs');

            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            $file = $request->file('image');
            $filename = uniqid('organ_') . '.' . $file->getClientOriginalExtension();

            $file->move($directory, $filename);

            $organ->image = 'uploads/organs/' . $filename;
        }

        $organ->fill($validated);
        $organ->save();

        // حذف تصویر قبلی بعد از ذخیره تصویر جدید
        if (
            $request->hasFile('image') &&
            $oldImage &&
            str_starts_with($oldImage, 'uploads/organs/')
        ) {
            $oldImagePath = ($oldImage);

            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }

        return back()->with('success', 'اطلاعات سالن با موفقیت ویرایش شد.');
    }
    public function list()
    {
        $organs = Organ::paginate(20);

        return view('dashboard.organs.list', compact('organs'));
    }

    public function create()
    {
        $contracts = ContractTemplate::where('target_role', 'manager')->get();

        return view('dashboard.organs.create', compact('contracts'));
    }

    public function adminStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contract' => 'required|exists:contract_templates,id',
            'phone' => 'required|string|max:20',
            'mobile' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'postalCode' => 'nullable|string|max:20',
            'date' => 'required|string',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'address_details' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:5120',
            'instagram' => 'nullable|string|max:255',
            'telegram' => 'nullable|string|max:255',
            'whatsapp' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'eitaa' => 'nullable|string|max:255',
            'rubika' => 'nullable|string|max:255',
        ]);

        $date = str_replace(
            ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'],
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            $request->date
        );

        try {
            $gregorianDate = Jalalian::fromFormat('Y/m/d', $date)
                ->toCarbon()
                ->format('Y-m-d');
        } catch (\Throwable $e) {
            Log::error('Organ date conversion failed', [
                'original_date' => $request->date,
                'normalized_date' => $date,
                'error' => $e->getMessage(),
            ]);

            return back()->withInput()->withErrors([
                'date' => 'تاریخ واردشده معتبر نیست.'
            ]);
        }
        $template = ContractTemplate::where('target_role', 'manager')
            ->findOrFail($validated['contract']);

        DB::beginTransaction();

        try {
            $organ = new Organ;
            $organ->name = $validated['name'];
            $organ->manager_id = Auth::id();
            $organ->status = 1;
            $organ->phone = $validated['phone'];
            $organ->mobile = $validated['mobile'];
            $organ->email = $validated['email'] ?? null;
            $organ->postalCode = $validated['postalCode'] ?? null;
            $organ->RegistrationDate = $gregorianDate;
            $organ->description = $validated['description'] ?? null;
            $organ->address = $validated['address'];
            $organ->address_details = $validated['address_details'] ?? null;

            foreach (['instagram', 'telegram', 'whatsapp', 'linkedin', 'eitaa', 'rubika'] as $field) {
                if (!empty($validated[$field])) {
                    $organ->{$field} = $validated[$field];
                }
            }

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(('files/organs/image'), $name);
                $organ->image = 'files/organs/image/' . $name;
            }

            $organ->save();

            $manager = Auth::user();
            $manager->organs()->syncWithoutDetaching([$organ->id]);

            $contract = new Contract;
            $contract->template_id = $template->id;
            $contract->from_user_id = $template->created_by;
            $contract->to_user_id = $manager->id;
            $contract->organ_id = $organ->id;
            $contract->status = 'pending';
            $contract->start_date = now();
            $contract->end_date = now()->addYear();
            $contract->signed_at = null;
            $contract->save();

            DB::commit();

            return redirect()->route('organ.list')
                ->with('success', 'سالن با موفقیت ایجاد شد.');
        } catch (\Throwable $e) {
            DB::rollBack();

            report($e);

            return back()->withInput()
                ->with('fail', 'خطا در ایجاد سالن. لطفاً دوباره تلاش کنید.');
        }
    }
    public function store(OrganRequest $request)
    {
        $user = User::findOrFail(Auth::id());

        if ($user->requests_owner()->count() >= 3) {
            return redirect()->route('my.requests')
                ->with('fail', 'شما حداکثر مجاز به ثبت ۳ درخواست همکاری هستید.');
        }

        if ($user->requests_owner()->where('status', 0)->count() >= 3) {
            return redirect()->route('my.requests')
                ->with('fail', 'شما ۳ درخواست در انتظار بررسی دارید.');
        }

        if ($request->cooperation_type === 'operator') {
            return $this->storeOperatorRequest($request);
        }

        if ($request->cooperation_type === 'organ') {
            return $this->storeOrganRequest($request);
        }

        if ($request->cooperation_type === 'trainee') {
            return $this->storeTraineeRequest($request);
        }

        return back()->withInput()->with('fail', 'این نوع همکاری هنوز فعال نشده است.');
    }
    /* ═══════════════════════════════════════════════════════════
   فرم کارآموز
═══════════════════════════════════════════════════════════ */
    private function storeTraineeRequest(OrganRequest $request)
    {
        $user = User::find(Auth::id());

        if ($user->requests_owner()->where('status', 0)->exists()) {
            return back()->withInput()->with(
                'fail',
                'شما درخواست در انتظار دارید. لطفاً تا تعیین وضعیت درخواست قبلی صبر کنید.'
            );
        }

        $details = [
            'postal_code' => $request->postalCode,
            'address' => $request->trainee_address,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ];

        $traineeRequest = new ModelsRequest;

        $traineeRequest->title = 'درخواست همکاری کارآموز';
        $traineeRequest->status = 0;

        $traineeRequest->description = Str::limit(
            'درخواست همکاری ' . ($user->name ?: $user->mobile) . ' به‌عنوان کارآموز',
            250
        );

        $traineeRequest->user_id = $user->id;
        $traineeRequest->details = $details;
        $traineeRequest->skills = array_map(
            'intval',
            $request->input('service_ids', [])
        );

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(('files/join-requests/resumes'), $name);

            $traineeRequest->file = 'files/join-requests/resumes/' . $name;
        }
        $traineeRequest->save();

        return redirect('/')->with(
            'success',
            'درخواست کارآموزی شما با موفقیت ثبت شد. کد پیگیری: ' . $traineeRequest->id
        );
    }

    /* ═══════════════════════════════════════════════════════════
       فرم آرایشگر
    ═══════════════════════════════════════════════════════════ */
    private function storeOperatorRequest(OrganRequest $request)
    {
        $user = User::find(Auth::id());

        $withoutOrgan = $request->boolean('without_organ');
        $organ = null;

        // بررسی آرایشگاه
        if (!$withoutOrgan) {
            $organ = Organ::where('id', $request->organ_code)
                ->where('status', 1)
                ->first();

            if (!$organ) {
                return back()->withInput()->withErrors([
                    'organ_code' => 'آرایشگاهی با این شناسه پیدا نشد یا فعال نیست.',
                ]);
            }

            if ((int) $organ->manager_id === (int) $user->id) {
                return back()->withInput()->withErrors([
                    'organ_code' => 'شما مدیر این آرایشگاه هستید.',
                ]);
            }

            if ($organ->users()
                ->where('users.id', $user->id)
                ->wherePivot('status', 1)
                ->exists()
            ) {
                return back()->withInput()->withErrors([
                    'organ_code' => 'شما قبلاً در این آرایشگاه عضو هستید.',
                ]);
            }

            if (ModelsRequest::pendingOperatorJoin($organ->id)
                ->where('user_id', $user->id)
                ->exists()
            ) {
                return back()->withInput()->with(
                    'fail',
                    'شما قبلاً برای این آرایشگاه درخواست ثبت کرده‌اید و در انتظار بررسی است.'
                );
            }
        }

        // تبدیل تاریخ
        try {
            $gregorianDate = Jalalian::fromFormat('Y/m/d', $request->date)
                ->toCarbon()
                ->format('Y-m-d');
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors([
                'date' => 'تاریخ نامعتبر است.'
            ]);
        }

        // ساخت details
        $details = [
            'phone' => $request->phone,
            'mobile' => $request->mobile,
            'email' => $request->email,
            'postal_code' => $request->postalCode,
            'date' => $gregorianDate,
            'date_jalali' => $request->date,
            'description' => $request->description,
            'address' => $request->address,
            'address_details' => $request->address_details,
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move('files/join-requests', $name);
            $details['image'] = 'files/join-requests/' . $name;
        }

        // ساخت درخواست
        $joinRequest = new ModelsRequest;
        $joinRequest->title = ModelsRequest::OPERATOR_JOIN_TITLE;
        $joinRequest->status = 0;
        $joinRequest->user_id = $user->id;
        $joinRequest->details = $details;
        $joinRequest->skills = array_map(
            'intval',
            $request->input('service_ids', [])
        );

        $joinRequest->organ_id = $withoutOrgan ? 0 : $organ->id;

        $joinRequest->description = Str::limit(
            $withoutOrgan
                ? 'درخواست همکاری ' . ($user->name ?: $user->mobile) . ' به‌عنوان آرایشگر مستقل (بدون آرایشگاه)'
                : 'درخواست عضویت ' . ($user->name ?: $user->mobile) . ' به‌عنوان آرایشگر در آرایشگاه ' . $organ->name,
            250
        );

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(('files/join-requests/resumes'), $name);

            $joinRequest->file = 'files/join-requests/resumes/' . $name;
        }

        $joinRequest->save();

        // اتصال به آرایشگاه فقط در صورت انتخاب آرایشگاه
        if ($organ) {
            $organ->requests()->save($joinRequest);
        }

        return redirect('/')->with(
            'success',
            ($withoutOrgan
                ? 'درخواست همکاری مستقل شما با موفقیت ثبت شد.'
                : 'درخواست همکاری شما برای «' . $organ->name . '» ارسال شد و پس از تایید مدیر فعال می‌شود.')
                . ' کد پیگیری: ' . $joinRequest->id
        );
    }

    /* ═══════════════════════════════════════════════════════════
       فرم آرایشگاه
    ═══════════════════════════════════════════════════════════ */
    private function storeOrganRequest(OrganRequest $request)
    {
        $user = User::find(Auth::id());

        // تبدیل تاریخ
        try {
            $gregorianDate = Jalalian::fromFormat('Y/m/d', $request->date)
                ->toCarbon()
                ->format('Y-m-d');
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['date' => 'تاریخ نامعتبر است.']);
        }

        // ساخت سالن
        $organ = new Organ;
        $organ->name = $request->name;
        $organ->status = 0;
        $organ->phone = $request->phone;
        $organ->mobile = $request->mobile;
        $organ->address = $request->address;
        $organ->address_details = $request->address_details;
        $organ->postalCode = $request->postalCode;
        $organ->description = $request->description;
        $organ->email = $request->email;
        $organ->RegistrationDate = $gregorianDate;

        // راه‌های ارتباطی
        if ($request->filled('instagram')) $organ->instagram = $request->instagram;
        if ($request->filled('telegram')) $organ->telegram = $request->telegram;
        if ($request->filled('whatsapp')) $organ->whatsapp = $request->whatsapp;
        if ($request->filled('linkedin')) $organ->linkedin = $request->linkedin;
        if ($request->filled('eitaa')) $organ->eitaa = $request->eitaa;
        if ($request->filled('rubika')) $organ->rubika = $request->rubika;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = time() . '.' . $file->getClientOriginalExtension();
            $file->move('files/organs/image', $name);
            $organ->image = 'files/organs/image/' . $name;
        }

        // ذخیره با manager_id
        $user->OrganManaging()->save($organ);

        // اتصال به pivot organ_users
        $user->organs()->attach($organ);

        // درخواست تایید سالن
        $organRequest = new ModelsRequest([
            'title' => ModelsRequest::ORGAN_JOIN_TITLE,
            'status' => 0,
            'description' => 'درخواست همکاری آقا/خانم ' . $user->name . ' با صنف ' . $organ->name,
        ]);
        $organ->requests()->save($organRequest);
        $organRequest->user_id = $user->id;
        $organRequest->save();

        // ساخت قرارداد
        $template = ContractTemplate::findOrFail($request->contract);

        $contract = new Contract;
        $contract->template_id = $template->id;
        $contract->from_user_id = $template->created_by;
        $contract->to_user_id = auth()->id();
        $contract->organ_id = $organ->id;
        $contract->status = 'pending';
        $contract->start_date = now();
        $contract->end_date = now()->addYear();
        $contract->signed_at = null;
        $contract->save();

        return redirect('/')->with(
            'success',
            'درخواست همکاری با موفقیت ارسال شد. کد پیگیری: ' . $organRequest->id
        );
    }

    public function delete($id)
    {
        $Organ = Organ::find($id);

        if ($Organ) {
            $Organ->delete();
        }

        return redirect()->back()->with('success', 'ارگان با موفقیت حذف شد');
    }

    public function update($id, OrganRequest $request)
    {
        $Organ = Organ::find($id);

        $Organ->name = $request->name;
        $Organ->phone = $request->phone;
        $Organ->addres = $request->addres;
        $Organ->description = $request->description;
        $Organ->manager_id = $request->manager_id;
        $Organ->mobail = $request->mobail;
        $Organ->email = $request->email;

        // راه‌های ارتباطی
        if ($request->filled('instagram')) $Organ->instagram = $request->instagram;
        if ($request->filled('telegram')) $Organ->telegram = $request->telegram;
        if ($request->filled('whatsapp')) $Organ->whatsapp = $request->whatsapp;
        if ($request->filled('linkedin')) $Organ->linkedin = $request->linkedin;
        if ($request->filled('eitaa')) $Organ->eitaa = $request->eitaa;
        if ($request->filled('rubika')) $Organ->rubika = $request->rubika;
        $Organ->save();

        return redirect()->back()->with('success', 'ارگان با موفقیت ویرایش شد');
    }

    public function status(Organ $organ, Request $request)
    {
        $organ->status = $request->status;
        $organ->save();

        return redirect()->back()->with('success', 'وضعیت سالن با موفقیت ویرایش شد.');
    }

    public function profile(Organ $organ)
    {
        return view('dashboard.organs.show', compact('organ'));
    }

    public function search(Request $request)
    {
        $keyword = $request->query('q');

        $organ = Organ::with(['services', 'contractTemplate.services'])
            ->where('name', $keyword)
            ->orWhere('id', $keyword)
            ->get();

        if ($organ->isEmpty()) {
            return response()->json(['error' => 'ارگانی یافت نشد.']);
        }

        return response()->json($organ);
    }
}
