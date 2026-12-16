<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContractTemplateRequest;
use App\Models\ContractTemplate;
use App\Models\Organ;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Morilog\Jalali\Jalalian;

class ContractTemplateController extends Controller
{
    public function index()
    {
        $templates = ContractTemplate::where('created_by', auth()->id())->get();
        return view('dashboard.contract_templates.list', compact('templates'));
    }

    public function create()
    {
        $user = User::findOrFail(auth()->id());

        if ($user->hasRole('manager')) {
            $organ = Organ::findOrFail($user->organ_id);

            $operators = User::where('organ_id', $organ->id)
                ->whereHasRole('operator')
                ->whereNotIn('id', ContractTemplate::where('organ_id', $organ->id)
                    ->where('target_role', 'operator')
                    ->whereNotNull('user_id')
                    ->pluck('user_id'))
                ->get();

            return view('dashboard.contract_templates.create_operator', compact('organ', 'operators'));
        }

        return view('dashboard.contract_templates.create_organ');
    }

    public function store(StoreContractTemplateRequest $request)
    {
        $user = Auth::user();
        $organ = null;
        $operator = null;

        if ($user->hasRole('manager')) {
            $organ = Organ::findOrFail($user->organ_id);

            // بررسی اینکه آرایشگر متعلق به همین سالن باشد و قبلاً قرارداد نداشته باشد
            $operator = User::where('id', $request->user_id)
                ->where('organ_id', $organ->id)
                ->whereHasRole('operator')
                ->whereNotIn('id', ContractTemplate::where('organ_id', $organ->id)
                    ->where('target_role', 'operator')
                    ->whereNotNull('user_id')
                    ->pluck('user_id'))
                ->first();

            if (!$operator) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'user_id' => 'آرایشگر انتخاب‌شده معتبر نیست یا قبلاً قرارداد دارد.'
                    ]);
            }
        }

        $data = $request->validated();

        // تبدیل اعداد فارسی به انگلیسی
        $persianNumbers = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $englishNumbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        $startDateRaw = str_replace($persianNumbers, $englishNumbers, $request->start_date);
        $endDateRaw = str_replace($persianNumbers, $englishNumbers, $request->end_date);

        $startDate = Jalalian::fromFormat('Y/m/d', $startDateRaw)
            ->toCarbon()->format('Y-m-d') . ' 00:00:00';

        $endDate = Jalalian::fromFormat('Y/m/d', $endDateRaw)
            ->toCarbon()->format('Y-m-d') . ' 00:00:00';

        if ($endDate < $startDate) {
            return back()->withInput()->with('fail', 'تاریخ پایان باید بعد از تاریخ شروع باشد');
        }

        $contract = new ContractTemplate();

        $contract->created_by = $user->id;
        $contract->user_id = $operator?->id;
        $contract->organ_id = $organ?->id;
        $contract->title = $request->title;
        $contract->target_role = $request->target_role;
        $contract->type = $request->target_role === 'operator' ? $request->type : null;
        $contract->text = $request->text;
        $contract->amount = $request->amount;
        $contract->start_date = $startDate;
        $contract->end_date = $endDate;

        $contract->save();

        if ($contract->type === 'percentage' && isset($data['service']) && is_array($data['service'])) {
            $serviceData = [];

            foreach ($data['service'] as $serviceId => $percentage) {
                $serviceData[$serviceId] = ['percentage' => $percentage];
            }

            $contract->services()->sync($serviceData);
        }

        return redirect()->route('contract-templates.index')
            ->with('success', 'قرارداد ذخیره شد.');
    }
    public function edit(ContractTemplate $contractTemplate)
    {

        return view('dashboard.contract_templates.edit', compact('contractTemplate'));
    }

    public function update(StoreContractTemplateRequest $request, ContractTemplate $contractTemplate)
    {
        $data = $request->validated();

        $contractTemplate->update([
            'title' => $data['title'],
            'target_role' => $data['target_role'],
            'type' => $request->target_role === 'operator' ? $request->type : null,
            'text' => $data['text'],
            'percentage' => $data['percentage'] ?? null,
            'amount' => $data['amount'] ?? null,
        ]);

        if ($contractTemplate->type === 'percentage') {
            $serviceData = [];

            foreach ($request->input('service', []) as $serviceId => $percentage) {
                $serviceData[$serviceId] = [
                    'percentage' => $percentage,
                ];
            }

            $contractTemplate->services()->sync($serviceData);
        } else {
            $contractTemplate->services()->detach();
        }

        return redirect()
            ->route('contract-templates.index')
            ->with('success', 'قرارداد با موفقیت ویرایش شد.');
    }

    public function destroy(ContractTemplate $contractTemplate)
    {
        $contractTemplate->delete();
        return back()->with('success', 'قرارداد حذف شد.');
    }
}
