<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * تبدیل اعداد فارسی/عربی به انگلیسی قبل از ولیدیشن
     */
    protected function prepareForValidation(): void
    {
        $fa = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $ar = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        $merge = [];
        foreach (['organ_code', 'phone', 'mobile', 'postalCode', 'date'] as $field) {
            if (is_string($this->input($field))) {
                $merge[$field] = str_replace(
                    $ar,
                    $en,
                    str_replace($fa, $en, trim($this->input($field)))
                );
            }
        }
        $this->merge($merge);
    }

    public function rules(): array
    {
        $type = $this->input('cooperation_type');

        // ═══════════════════════════════════════
        // فرم آرایشگر
        // ═══════════════════════════════════════
        if ($type === 'operator') {
            $withoutOrgan = $this->boolean('without_organ');

            return [
                'cooperation_type' => 'required|in:organ,operator,trainee',

                'without_organ' => 'nullable|boolean',

                'organ_code' => $withoutOrgan
                    ? ['nullable']
                    : [
                        'required',
                        'integer',
                        Rule::exists('organs', 'id')->where('status', 1),
                    ],

                'phone' => ['required', 'digits_between:8,11'],
                'mobile' => ['required', 'regex:/^09\d{9}$/'],
                'email' => 'nullable|email|max:255',
                'postalCode' => ['required', 'digits:10'],
                'date' => ['required', 'regex:/^\d{4}\/\d{1,2}\/\d{1,2}$/'],
                'description' => 'nullable|string|max:500',
                'address' => 'required|string|max:500',
                'address_details' => 'nullable|string|max:200',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
                'agree_terms' => 'required|accepted',
            ];
        }
        // ═══════════════════════════════════════
        // فرم کارآموز
        // ═══════════════════════════════════════
        if ($type === 'trainee') {
            return [
                'cooperation_type' => 'required|in:organ,operator,trainee',
                'postalCode' => ['nullable', 'digits:10'],
                'address' => 'nullable|string|max:1000',
                'latitude' => 'nullable|numeric|between:-90,90',
                'longitude' => 'nullable|numeric|between:-180,180',
                'skills' => 'nullable|array',
                'agree_terms' => 'required|accepted',
            ];
        }

        // ═══════════════════════════════════════
        // فرم آرایشگاه
        // ═══════════════════════════════════════
        return [
            'cooperation_type' => 'required|in:organ,operator,trainee',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'address' => 'required|string|max:555',
            'address_details' => 'nullable|string|max:200',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'mobile' => 'required|string|digits:11|unique:organs,mobile',
            'postalCode' => 'required|string|max:10',
            'date' => 'required|string',
            'contract' => 'required|exists:contract_templates,id',
            'agree_terms' => 'required|accepted',
        ];
    }

    public function messages(): array
    {
        return [
            // مشترک
            'cooperation_type.required' => 'انتخاب نوع همکاری الزامی است.',
            'cooperation_type.in' => 'نوع همکاری نامعتبر است.',
            'agree_terms.required' => 'پذیرفتن قوانین و شرایط الزامی است.',
            'agree_terms.accepted' => 'برای ثبت درخواست باید قوانین را بپذیرید.',

            // آرایشگر
            'organ_code.required' => 'وارد کردن شناسه آرایشگاه الزامی است.',
            'organ_code.integer' => 'شناسه آرایشگاه باید عدد باشد.',
            'organ_code.exists' => 'آرایشگاهی با این شناسه پیدا نشد یا فعال نیست.',
            'phone.required' => 'شماره تلفن الزامی است.',
            'phone.digits_between' => 'شماره تلفن معتبر نیست.',
            'mobile.required' => 'شماره موبایل الزامی است.',
            'mobile.regex' => 'شماره موبایل باید ۱۱ رقم باشد و با 09 شروع شود.',
            'email.email' => 'فرمت ایمیل معتبر نیست.',
            'email.max' => 'ایمیل نباید بیشتر از ۲۵۵ کاراکتر باشد.',
            'postalCode.required' => 'کد پستی را وارد کنید.',
            'postalCode.digits' => 'کد پستی باید ۱۰ رقم باشد.',
            'date.required' => 'تاریخ شروع همکاری الزامی است.',
            'date.regex' => 'تاریخ را از روی تقویم انتخاب کنید.',
            'description.max' => 'توضیحات نباید بیشتر از ۵۰۰ کاراکتر باشد.',
            'address.required' => 'آدرس الزامی است.',
            'address.max' => 'آدرس نباید بیشتر از ۵۰۰ کاراکتر باشد.',
            'address_details.max' => 'ادامه‌ی آدرس نباید بیشتر از ۲۰۰ کاراکتر باشد.',
            'image.image' => 'فرمت عکس نامعتبر است.',
            'image.mimes' => 'عکس باید JPG، PNG یا WebP باشد.',
            'image.max' => 'حجم عکس نباید بیشتر از ۵ مگابایت باشد.',

            // آرایشگاه
            'name.required' => 'نام سالن الزامی است.',
            'name.max' => 'نام نباید بیشتر از ۲۵۵ کاراکتر باشد.',
            'mobile.digits' => 'شماره موبایل باید ۱۱ رقم باشد.',
            'mobile.unique' => 'این شماره موبایل قبلاً ثبت شده است.',
            'contract.required' => 'انتخاب قرارداد الزامی است.',
            'contract.exists' => 'قرارداد انتخاب‌شده معتبر نیست.',
        ];
    }
}
