<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ContractTemplate;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ServiceCatalogController extends Controller
{
    public function index()
    {
        $services = Service::with('category')->latest()->get();

        return view('dashboard.service-catalog.index', compact('services'));
    }

    public function create()
    {
        $categories = Category::whereNotNull('parent_id')->get();

        $contractTemplates = ContractTemplate::where('created_by', auth()->id())->get();

        return view('dashboard.service-catalog.create', compact(
            'categories',
            'contractTemplates'
        ));
    }

    public function store(Request $request)
    {
        $contractTemplates = ContractTemplate::where('created_by', Auth::user()->id)->get();

        $rules = [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'prepayment_percentage' => 'required|integer|min:0|max:100',
            'base_price' => 'required|numeric|min:0',
            'contract_percentages' => 'required|array',
        ];

        foreach ($contractTemplates as $template) {
            $rules["contract_percentages.{$template->id}"] = [
                'required',
                'integer',
                'min:0',
                'max:100',
            ];
        }

        $messages = [
            'name.required' => 'وارد کردن نام خدمت الزامی است.',
            'category_id.required' => 'انتخاب دسته‌بندی الزامی است.',
            'category_id.exists' => 'دسته‌بندی انتخاب‌شده معتبر نیست.',
            'prepayment_percentage.required' => 'وارد کردن درصد پیش‌پرداخت الزامی است.',
            'prepayment_percentage.integer' => 'درصد پیش‌پرداخت باید عدد صحیح باشد.',
            'prepayment_percentage.min' => 'درصد پیش‌پرداخت نمی‌تواند کمتر از صفر باشد.',
            'prepayment_percentage.max' => 'درصد پیش‌پرداخت نمی‌تواند بیشتر از ۱۰۰ باشد.',
            'base_price.required' => 'وارد کردن قیمت پایه الزامی است.',
            'base_price.numeric' => 'قیمت پایه باید عددی باشد.',
            'base_price.min' => 'قیمت پایه نمی‌تواند منفی باشد.',
        ];

        foreach ($contractTemplates as $template) {
            $messages["contract_percentages.{$template->id}.required"] =
                "وارد کردن درصد خدمت برای قرارداد {$template->title} الزامی است.";

            $messages["contract_percentages.{$template->id}.integer"] =
                'درصد قرارداد باید عدد صحیح باشد.';

            $messages["contract_percentages.{$template->id}.min"] =
                'درصد قرارداد نمی‌تواند کمتر از صفر باشد.';

            $messages["contract_percentages.{$template->id}.max"] =
                'درصد قرارداد نمی‌تواند بیشتر از ۱۰۰ باشد.';
        }

        $request->validate($rules, $messages);

        DB::transaction(function () use ($request, $contractTemplates) {

            $service = new Service();

            $service->name = $request->name;
            $service->category_id = $request->category_id;
            $service->prepayment_percentage = $request->prepayment_percentage;
            $service->base_price = $request->base_price;

            $service->save();

            $contractData = [];

            foreach ($contractTemplates as $template) {
                $contractData[$template->id] = [
                    'percentage' => $request->contract_percentages[$template->id],
                ];
            }

            $service->contractTemplates()->sync($contractData);
        });

        return redirect()
            ->route('service-catalog.index')
            ->with('success', 'خدمت با موفقیت به کاتالوگ اضافه شد.');
    }

    public function edit(Service $service)
    {
        $categories = Category::whereNotNull('parent_id')->get();

        $contractTemplates = ContractTemplate::where('created_by', auth()->id())->get();

        $service->load('contractTemplates');

        return view('dashboard.service-catalog.edit', compact(
            'service',
            'categories',
            'contractTemplates'
        ));
    }

    public function update(Request $request, Service $service)
    {
        $contractTemplates = ContractTemplate::where('created_by', auth()->id())->get();

        $rules = [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'prepayment_percentage' => 'required|integer|min:0|max:100',
            'base_price' => 'required|numeric|min:0',
            'contract_percentages' => 'required|array',
        ];

        foreach ($contractTemplates as $template) {
            $rules["contract_percentages.{$template->id}"] = [
                'required',
                'integer',
                'min:0',
                'max:100',
            ];
        }

        $messages = [
            'name.required' => 'وارد کردن نام خدمت الزامی است.',
            'category_id.required' => 'انتخاب دسته‌بندی الزامی است.',
            'category_id.exists' => 'دسته‌بندی انتخاب‌شده معتبر نیست.',
            'prepayment_percentage.required' => 'وارد کردن درصد پیش‌پرداخت الزامی است.',
            'prepayment_percentage.integer' => 'درصد پیش‌پرداخت باید عدد صحیح باشد.',
            'prepayment_percentage.min' => 'درصد پیش‌پرداخت نمی‌تواند کمتر از صفر باشد.',
            'prepayment_percentage.max' => 'درصد پیش‌پرداخت نمی‌تواند بیشتر از ۱۰۰ باشد.',
            'base_price.required' => 'وارد کردن قیمت پایه الزامی است.',
            'base_price.numeric' => 'قیمت پایه باید عددی باشد.',
            'base_price.min' => 'قیمت پایه نمی‌تواند منفی باشد.',
        ];

        foreach ($contractTemplates as $template) {
            $messages["contract_percentages.{$template->id}.required"] =
                "وارد کردن درصد خدمت برای قرارداد {$template->title} الزامی است.";

            $messages["contract_percentages.{$template->id}.integer"] =
                'درصد قرارداد باید عدد صحیح باشد.';

            $messages["contract_percentages.{$template->id}.min"] =
                'درصد قرارداد نمی‌تواند کمتر از صفر باشد.';

            $messages["contract_percentages.{$template->id}.max"] =
                'درصد قرارداد نمی‌تواند بیشتر از ۱۰۰ باشد.';
        }

        $request->validate($rules, $messages);

        DB::transaction(function () use ($request, $service, $contractTemplates) {

            $service->name = $request->name;
            $service->category_id = $request->category_id;
            $service->prepayment_percentage = $request->prepayment_percentage;
            $service->base_price = $request->base_price;

            $service->save();

            $contractData = [];

            foreach ($contractTemplates as $template) {
                $contractData[$template->id] = [
                    'percentage' => $request->contract_percentages[$template->id],
                ];
            }

            $service->contractTemplates()->syncWithoutDetaching($contractData);
        });

        return redirect()
            ->route('service-catalog.index')
            ->with('success', 'خدمت با موفقیت ویرایش شد.');
    }
    public function destroy(Service $service)
    {
        // جلوگیری از حذف اگه آرایشگاهی این خدمت رو انتخاب کرده باشه
        if ($service->organServices()->count() > 0) {
            return redirect()->back()->with('fail', 'این خدمت توسط یک یا چند آرایشگاه انتخاب شده و قابل حذف نیست');
        }

        $service->delete();

        return redirect()->route('service-catalog.index')->with('success', 'خدمت با موفقیت حذف شد');
    }
}
