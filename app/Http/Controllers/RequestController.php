<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contract;
use App\Models\ContractTemplate;
use App\Models\Organ;
use App\Models\OrganUserRequest;
use App\Models\Request as ModelsRequest;
use App\Models\Service;
use App\Models\User;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RequestController extends Controller
{
    /**
     * ارسال درخواست همکاری از طرف مدیر سالن به آرایشگر
     */
    public function sendRequest($id)
    {
        $manager = Auth::user();

        abort_unless($manager->organ_id, 403);

        $independentRequest = ModelsRequest::where('id', $id)
            ->where('organ_id', 0)
            ->where('status', 3)
            ->firstOrFail();

        if (!$independentRequest->user_id) {
            return back()->with('error', 'کاربر ثبت‌کننده درخواست مشخص نیست.');
        }

        $organRequest = DB::transaction(function () use ($manager, $independentRequest) {

            $existingRequest = OrganUserRequest::where(
                'source_request_id',
                $independentRequest->id
            )
                ->where('organ_id', $manager->organ_id)
                ->where('user_id', $independentRequest->user_id)
                ->lockForUpdate()
                ->first();

            if ($existingRequest) {
                return null;
            }

            return OrganUserRequest::create([
                'source_request_id' => $independentRequest->id,
                'organ_id' => $manager->organ_id,
                'user_id' => $independentRequest->user_id,
                'manager_id' => $manager->id,
                'manager_status' => 'approved',
                'user_status' => 'pending',
                'status' => 'pending_user',
                'manager_responded_at' => now(),
            ]);
        });

        if (!$organRequest) {
            return back()->with(
                'error',
                'این درخواست قبلاً برای این آرایشگر ارسال شده است.'
            );
        }

    return redirect()->route('manager.independent-operators')->with('success', 'درخواست همکاری برای کاربر ارسال شد.');
    }

    public function availableIndependentOperators()
    {
        $requests = ModelsRequest::with('user')
            ->where('organ_id', 0)
            ->where('status', 3)
            ->latest()
            ->take(3)
            ->get();

        return view('dashboard.request.available-independent-operators', compact('requests'));
    }

    public function showIndependentOperator(ModelsRequest $request)
    {
        abort_unless(
            $request->organ_id == 0 && $request->status == 3,
            404
        );

        $request->load('user');

        $details = is_array($request->details)
            ? $request->details
            : (json_decode($request->details ?? '{}', true) ?: []);

        $skillIds = is_array($request->skills)
            ? $request->skills
            : (json_decode($request->skills ?? '[]', true) ?: []);

        $skills = Service::whereIn('id', $skillIds)
            ->pluck('name');

        $organRequest = OrganUserRequest::where('source_request_id', $request->id)
            ->where('organ_id', Auth::user()->organ_id)
            ->where('user_id', $request->user_id)
            ->first();

        return view(
            'dashboard.request.independent-operator-details',
            compact(
                'request',
                'details',
                'skills',
                'organRequest'
            )
        );
    }
    public function independentOperators()
    {
        $users = ModelsRequest::with('user')
            ->where('organ_id', 0)
            ->latest()
            ->get();

        return view('dashboard.request.independent-operators', compact('users'));
    }

    public function continueIndependentOperator($id)
    {
        $request = ModelsRequest::where('organ_id', 0)
            ->findOrFail($id);
        $request->status = 3;
        $request->save();

        return back()->with('success', 'وضعیت درخواست با موفقیت تغییر کرد.');
    }
    public function cooperation()
    {
        $user = User::findOrFail(Auth::id());

        if (!$user->birthDate) {
            return redirect()->route('profile')
                ->with('fail', 'لطفا ابتدا پروفایل خود را تکمیل کنید');
        }

        if ($user->requests_owner()->count() >= 3) {
            return redirect()->route('my.requests')
                ->with('fail', 'شما حداکثر مجاز به ثبت ۳ درخواست همکاری هستید.');
        }
        if ($user->requests_owner()->where('status', 0)->count() >= 3) {
            return redirect()->route('my.requests')
                ->with('fail', 'شما ۳ درخواست در انتظار دارید. لطفاً تا تعیین تکلیف درخواست‌های قبلی صبر کنید.');
        }

        $categories = Category::get();
        $contracts = ContractTemplate::where('target_role', 'manager')->get();
        $services = Service::get();

        return view('web.cooperation', compact('categories', 'contracts', 'services'));
    }
    public function myRequests()
    {
        $user = User::findOrFail(Auth::id());

        $requests = $user->requests_owner()
            ->latest()
            ->get();

        $requestCount = $requests->count();

        return view('web.my-requests', compact('requests', 'requestCount'));
    }
    public function deleteMyRequest($request)
    {
        $joinRequest = ModelsRequest::where('id', $request)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($joinRequest->status != 0) {
            return back()->with('fail', 'فقط درخواست‌های در انتظار بررسی قابل حذف هستند.');
        }

        $joinRequest->delete();

        return back()->with('success', 'درخواست با موفقیت حذف شد.');
    }

    public function lookup2(Request $request)
    {
        $code = trim($request->query('code', ''));

        if (!$code || !ctype_digit($code)) {
            return response()->json(['found' => false]);
        }

        $organ = \App\Models\Organ::find($code);

        if (!$organ) {
            return response()->json(['found' => false]);
        }

        $addressWords = preg_split('/\s+/u', trim($organ->address ?? ''));
        $shortAddress = implode(' ', array_slice($addressWords, 0, 2));

        return response()->json([
            'found' => true,
            'id' => $organ->id,
            'name' => $organ->name,
            'short_address' => $shortAddress,
        ]);
    }

    public function show_c(ContractTemplate $contract)
    {
        return view('web.contract-preview', compact('contract'));
    }

    public function lookup($id)
    {
        $organ = Organ::find($id);

        if (!$organ) {
            return response()->json(['found' => false]);
        }

        return response()->json([
            'found' => true,
            'name' => $organ->name,
        ]);
    }

    public function list()
    {
        $user = User::find(Auth::user()->id);
        if ($user->hasRole('manager')) {
            $requests = $user->OrganManaging()->first()->requests_owner;
        } elseif ($user->hasRole('admin')) {
            $requests = ModelsRequest::whereNull('organ_id')->paginate(20);
        } else {
            $requests = $user->requests_owner;
        }

        return view('dashboard.request.list', compact('requests'));
    }

    public function show($id)
    {
        $request = ModelsRequest::with(['user', 'requestable'])->findOrFail($id);

        $isTrainee = $request->title === 'درخواست همکاری کارآموز';

        $organ = $request->requestable;
        $contract_template = null;
        $details = [];

        // details (مشترک برای هر دو نوع)
        $details = is_array($request->details)
            ? $request->details
            : (json_decode($request->details ?? '{}', true) ?: []);

        // skills (مشترک برای هر دو نوع) — IDها را به نام تبدیل کن
        $skillIds = is_array($request->skills)
            ? $request->skills
            : (json_decode($request->skills ?? '[]', true) ?: []);

        $skills = Service::whereIn('id', $skillIds)->pluck('name');

        // قرارداد فقط برای غیر کارآموز
        if (!$isTrainee) {
            $contract = null;

            if ($request->requestable_type === 'App\\Models\\Organ' && $organ) {
                $contract = $organ->contracts()->first();
            } elseif ($request->requestable_type === 'App\\Models\\User' && $organ) {
                $contract = $organ->receivedContracts()->first();
            }

            $contract_template = $contract?->template;
        }

        return view('dashboard.request.show', compact(
            'request',
            'organ',
            'contract_template',
            'isTrainee',
            'details',
            'skills'
        ));
    }

    public function status(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:0,1', // یا هر مقادیری که داری
            'reject' => 'required_if:status,0',
        ], [
            'status.required' => 'وارد کردن نوع الزامی است.',
            'status.in' => 'نوع انتخاب شده معتبر نیست.',
            'reject.required_if' => 'در صورت رد درخواست فیلد دلیل رد الزامی است.',
        ]);
        $requestModel = ModelsRequest::find($id);
        $requestOwner = $requestModel->requestable;
        if ($requestOwner instanceof Organ) {
            $organ = Organ::find($requestOwner->id);
            $user = User::find($organ->manager_id);
            if ($request->status == 0) {
                $requestModel->update([
                    'status' => 2,
                    'reject' => $request->reject,
                ]);
                $organ->status = 2;
                $contract = Contract::find($organ->contracts()->first()->id);
                $contract->status = 'rejected';
                $contract->save();
                $organ->save();
                $user->organs()->updateExistingPivot($requestOwner->id, [
                    'status' => 2,
                ]);
                $user->receivedContracts();
                $user->save();

                return redirect()->route('request.list')->with('success', 'درخواست با موفقیت رد شد');
            } elseif ($request->status == 1) {
                $requestModel->update([
                    'status' => 1,
                ]);
                $organ->status = 1;
                $contract = Contract::find($organ->contracts()->first()->id);
                $contract->status = 'approved';
                $contract->save();
                $organ->save();
                $user->organs()->updateExistingPivot($requestOwner->id, [
                    'status' => 1,
                ]);
                $user->save();
                $user->syncRoles(['manager']);

                return redirect()->route('request.list')->with('success', 'درخواست با موفقیت تایید شد');
            }
        } elseif ($requestOwner instanceof User) {
            $user = User::find($requestOwner->id);
            if ($request->status == 0) {
                $requestModel->update([
                    'status' => 2,
                    'reject' => $request->reject,
                ]);
                $user->organs()->updateExistingPivot($requestModel->organ->id, [
                    'status' => 2,
                ]);
                $user->save();

                return redirect()->route('request.list')->with('success', 'درخواست با موفقیت رد شد');
            } elseif ($request->status == 1) {
                $requestModel->update([
                    'status' => 1,
                ]);
                $user->organs()->updateExistingPivot($requestModel->organ->id, [
                    'status' => 1,
                ]);
                $user->save();
                $user->syncRoles(['operator']);

                return redirect()->route('request.list')->with('success', 'درخواست با موفقیت تایید شد');
            }
        }
    }

    public function operatorRequest()
    {
        $user = User::find(Auth::user()->id);
        if (!$user->birthDate) {
            return redirect()->route('user.profile')->with('fail', 'لطفا ابتدا پروفایل خود را تکمیل کنید');
        } else {
            if ($user->requests()->whereIn('status', [0])->count() >= 3) {
                return back()->with('fail', 'شما ۳ درخواست در انتظار دارید. لطفاً تا تعیین تکلیف درخواست‌های قبلی صبر کنید');
            }
            $organs = Organ::all();

            return view('dashboard.request.operator', compact('organs'));
        }
    }

    public function operatorStore(Request $request)
    {
        $user = User::find(Auth::user()->id);
        $request->validate([
            'organs' => 'required|array',
            'organs.*' => 'exists:organs,id',
            'services' => 'nullable|array',
            'services.*' => 'exists:services,id',
            'contract.*' => 'required',
        ]);
        // Sync organs and services
        $user->organs()->sync($request->organs);
        $user->services()->sync($request->services ?? []);

        foreach ($request->organs as $key => $organId) {
            // ساخت یک درخواست جدید برای هر ارگان
            $organ = Organ::find($organId);
            $requestChalor = new ModelsRequest([
                'title' => 'درخواست اپراتور شدن',
                'status' => 0,
                'description' => 'درخواست اپراتور شدن توسط ' . $user->name,
                'organ_id' => $organId, // اگر مدل request فیلد organ_id داره
            ]);

            // اتصال درخواست به کاربر درخواست‌دهنده
            $user->requests()->save($requestChalor);

            // اگر کاربر owner هست (یا کاربری که درخواست براش فرستاده شده)، ارتباط رو برقرار کن
            $owner = User::find(Auth::user()->id);
            $requestChalor->organ()->associate($organ);
            $requestChalor->user()->associate($owner->id);
            $requestChalor->save();

            // contract
            $template = ContractTemplate::findOrFail($request->contract[$key]);
            $contract = new Contract;
            $contract->template_id = $template->id;
            $contract->from_user_id = $template->creator->id;           // کسی که قرارداد رو ایجاد می‌کنه
            $contract->to_user_id = auth()->id();            // طرف دوم قرارداد
            $contract->organ_id = $organId;              // سالن طرف قرارداد
            $contract->status = 'pending';              // حالت اولیه
            $contract->start_date = now();                   // یا از فرم دریافت کن
            $contract->end_date = now()->addYear();        // یا تاریخ سفارشی
            $contract->signed_at = null;                    // وقتی تایید شد می‌زنیم
            $contract->save();
        }

        return redirect(Route('request.list'))->with('success', 'درخواست با موفقیت ثبت شد.\\n لطفا منتظر تایید سالن باشید.');
    }
}
