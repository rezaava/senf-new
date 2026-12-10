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
        $user = User::find(auth()->id());
        if ($user->hasRole('manager')) {
            $organ = Organ::findOrFail(Auth::user()->organ_id);
            return view('dashboard.contract_templates.create_operator', compact('organ'));
        }
        return view('dashboard.contract_templates.create_organ');
    }

    public function store(StoreContractTemplateRequest $request)
    {
        $user = User::find(Auth::user()->id);
        if ($user->hasRole('manager')) {
            $organ = Organ::find($user->organSelected->id);
        }
        $data = $request->validated();

        // تبدیل اعداد فارسی به انگلیسی و تبدیل تاریخ شمسی به میلادی
        $persianNumbers = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $englishNumbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        $startDateRaw = str_replace($persianNumbers, $englishNumbers, $request->start_date);
        $endDateRaw = str_replace($persianNumbers, $englishNumbers, $request->end_date);

        $startDate = Jalalian::fromFormat('Y/m/d', $startDateRaw)->toCarbon()->format('Y-m-d') . ' 00:00:00';
        $endDate = Jalalian::fromFormat('Y/m/d', $endDateRaw)->toCarbon()->format('Y-m-d') . ' 00:00:00';

        if ($endDate < $startDate) {
            return redirect()->back()->withInput()->with('fail', 'تاریخ پایان باید بعد از تاریخ شروع باشد');
        }

        $contract = new ContractTemplate();
        $contract->created_by = auth()->id();
        $contract->organ_id = $organ->id ?? null;
        $contract->title = $request->title;
        $contract->target_role = $request->target_role;
        $contract->type = $request->target_role === 'operator' ? $request->type : null;
        $contract->text = $request->text;
        // $contract->percentage = $request->percentage;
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

        return redirect()->route('contract-templates.index')->with('success', 'قرارداد ذخیره شد.');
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
