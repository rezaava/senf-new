@extends('web.layouts.master')

@section('head')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/persian-datepicker@1.2.0/dist/css/persian-datepicker.min.css">
    <link rel="stylesheet" href="https://lib.arvancloud.ir/leaflet/1.9.4/leaflet.css">

    <style>
        .cooperation-card {
            background: #fff;
            border-radius: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .08);
            padding: 1.5rem 1.25rem;
        }

        .cooperation-card .form-label {
            font-weight: 600;
            color: #444;
        }

        .cooperation-card .form-control,
        .cooperation-card .form-select {
            border-radius: .9rem;
            border: 1px solid #e6d6d5;
            padding: .6rem 1rem;
        }

        .cooperation-card .form-control:focus,
        .cooperation-card .form-select:focus {
            border-color: #C79493;
            box-shadow: 0 0 0 .2rem rgba(199, 148, 147, .25);
        }

        .cooperation-submit-btn {
            background-color: #C79493;
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: .7rem 0;
            font-weight: 600;
            transition: background-color .2s ease;
        }

        .cooperation-submit-btn:hover {
            background-color: #b57f7e;
            color: #fff;
        }

        .cooperation-header h5 {
            color: #333;
            font-weight: 700;
        }

        .cooperation-cancel-btn {
            color: #C79493;
            border: 1px solid #C79493;
            border-radius: 50px;
        }

        .cooperation-cancel-btn:hover {
            background-color: #C79493;
            color: #fff;
        }

        .cooperation-type-option {
            flex: 1;
            min-width: 100px;
        }

        .cooperation-type-btn {
            width: 100%;
            border: 2px solid #e6d6d5;
            border-radius: 1rem;
            padding: .8rem .5rem;
            color: #888;
            text-align: center;
            font-size: .85rem;
            font-weight: 600;
        }

        .cooperation-type-btn i {
            font-size: 1.3rem;
        }

        .btn-check:checked+.cooperation-type-btn {
            border-color: #C79493;
            background-color: #FBF5F4;
            color: #C79493;
        }

        .service-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            border: 1px solid #e6d6d5;
            border-radius: 12px;
            cursor: pointer;
            transition: .2s;
            height: 100%;
        }

        .service-option:has(input:checked) {
            border-color: #C79493;
            background: #FBF5F4;
        }

        .service-option input {
            accent-color: #C79493;
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .service-option span {
            color: #444;
            font-size: .9rem;
        }

        .location-address {
            min-height: 75px;
            resize: none;
            background: #fff !important;
        }
    </style>
@endsection

@section('content')
    @php
        $authUser = \Illuminate\Support\Facades\Auth::user();
    @endphp

    <div class="container py-3">

        @if ($errors->any())
            <div class="alert alert-danger rounded-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('fail'))
            <div class="alert alert-danger rounded-4">{{ session('fail') }}</div>
        @endif

        @if (session('success'))
            <div class="alert alert-success rounded-4">{{ session('success') }}</div>
        @endif

        <div class="cooperation-card">

            <div class="cooperation-header d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0">درخواست همکاری</h5>
                <a href="{{ route('profile') }}" class="btn cooperation-cancel-btn btn-sm px-3">انصراف</a>
            </div>

            <form action="{{ route('organ.store') }}" method="POST" enctype="multipart/form-data" id="cooperationForm">
                @csrf

                {{-- نوع همکاری --}}
                <div class="mb-4">
                    <label class="form-label d-block mb-2">
                        نوع همکاری <span class="text-danger">*</span>
                    </label>

                    <div class="d-flex gap-2 flex-wrap">

                        <div class="cooperation-type-option">
                            <input type="radio" class="btn-check" name="cooperation_type" id="typeOrgan" value="organ"
                                autocomplete="off" {{ old('cooperation_type') === 'organ' ? 'checked' : '' }}>

                            <label class="btn cooperation-type-btn" for="typeOrgan">
                                <i class="bi bi-shop d-block mb-1"></i>
                                آرایشگاه
                            </label>
                        </div>

                        <div class="cooperation-type-option">
                            <input type="radio" class="btn-check" name="cooperation_type" id="typeOperator"
                                value="operator" autocomplete="off"
                                {{ old('cooperation_type', 'operator') === 'operator' ? 'checked' : '' }}>

                            <label class="btn cooperation-type-btn" for="typeOperator">
                                <i class="bi bi-scissors d-block mb-1"></i>
                                آرایشگر
                            </label>
                        </div>

                        <div class="cooperation-type-option">
                            <input type="radio" class="btn-check" name="cooperation_type" id="typeTrainee" value="trainee"
                                autocomplete="off" {{ old('cooperation_type') === 'trainee' ? 'checked' : '' }}>

                            <label class="btn cooperation-type-btn" for="typeTrainee">
                                <i class="bi bi-mortarboard d-block mb-1"></i>
                                کارآموز
                            </label>
                        </div>

                    </div>

                    @error('cooperation_type')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- فرم آرایشگر --}}
                <div id="operatorFormSection">

                    <div class="mb-3">
                        <label for="organ_code" class="form-label">
                            شناسه آرایشگاه <span class="text-danger" id="organCodeRequired">*</span>
                        </label>

                        <div class="input-group" dir="ltr">
                            <span class="input-group-text fw-bold"
                                style="background:#FBF5F4;border:1px solid #e6d6d5;border-radius: .9rem 0 0 .9rem;color:#C79493;">
                                SA
                            </span>

                            <input type="text" class="form-control" id="organ_code" name="organ_code"
                                placeholder="مثلاً 1234" inputmode="numeric" autocomplete="off"
                                value="{{ old('cooperation_type') === 'operator' ? preg_replace('/^OG/i', '', old('organ_code')) : '' }}"
                                style="border-radius:0 .9rem .9rem 0;">
                        </div>

                        <div id="organLookupResult" class="small mt-2"></div>

                        <div class="form-check mt-3">
                            <input type="checkbox" class="form-check-input" name="without_organ" id="without_organ"
                                value="1" {{ old('without_organ') ? 'checked' : '' }}>

                            <label class="form-check-label" for="without_organ">
                                بدون آرایشگاه
                            </label>
                        </div>

                        @error('organ_code')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label d-block mb-2">
                            مهارت‌ها و خدمات قابل ارائه <span class="text-danger">*</span>
                        </label>

                        <p class="text-muted small mb-3">
                            خدماتی را که در آن‌ها مهارت دارید انتخاب کنید.
                        </p>

                        <div class="row g-2">
                            @forelse ($services as $service)
                                <div class="col-12 col-sm-6 col-md-4">
                                    <label class="service-option">
                                        <input type="checkbox" name="service_ids[]" value="{{ $service->id }}"
                                            {{ old('cooperation_type') === 'operator' && in_array($service->id, old('service_ids', [])) ? 'checked' : '' }}>
                                        <span>{{ $service->name }}</span>
                                    </label>
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="alert alert-warning rounded-4 mb-0">
                                        در حال حاضر مهارتی برای انتخاب وجود ندارد.
                                    </div>
                                </div>
                            @endforelse
                        </div>

                        @error('service_ids')
                            <small class="text-danger d-block mt-2">{{ $message }}</small>
                        @enderror

                        @error('service_ids.*')
                            <small class="text-danger d-block mt-2">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="op_phone" class="form-label">
                            شماره تلفن <span class="text-danger">*</span>
                        </label>

                        <input type="tel" class="form-control" id="op_phone" name="phone"
                            placeholder="شماره تلفن" maxlength="11" inputmode="numeric"
                            value="{{ old('cooperation_type') === 'operator' ? old('phone', $authUser?->mobile) : $authUser?->mobile }}">

                        @error('phone')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="op_mobile" class="form-label">
                            شماره موبایل <span class="text-danger">*</span>
                        </label>

                        <input type="tel" class="form-control" id="op_mobile" name="mobile"
                            placeholder="09xxxxxxxxx" maxlength="11" inputmode="numeric"
                            value="{{ old('cooperation_type') === 'operator' ? old('mobile', $authUser?->mobile ?? '09') : $authUser?->mobile ?? '09' }}">

                        @error('mobile')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="op_email" class="form-label">ایمیل</label>

                        <input type="email" class="form-control" id="op_email" name="email"
                            placeholder="example@gmail.com"
                            value="{{ old('cooperation_type') === 'operator' ? old('email', $authUser?->email) : $authUser?->email }}">

                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="op_postalCode" class="form-label">
                            کد پستی <span class="text-danger">*</span>
                        </label>

                        <input type="tel" class="form-control" id="op_postalCode" name="postalCode"
                            placeholder="کد پستی ۱۰ رقمی" maxlength="10" inputmode="numeric"
                            value="{{ old('cooperation_type') === 'operator' ? old('postalCode') : '' }}">

                        @error('postalCode')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="op_date" class="form-label">
                            تاریخ شروع همکاری <span class="text-danger">*</span>
                        </label>

                        <input type="text" class="form-control persian-datepicker" id="op_date" name="date"
                            placeholder="از روی تقویم انتخاب کنید" readonly
                            value="{{ old('cooperation_type') === 'operator' ? old('date') : '' }}">

                        @error('date')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="op_description" class="form-label">توضیحات</label>

                        <textarea name="description" id="op_description" class="form-control">{{ old('cooperation_type') === 'operator' ? old('description', $authUser?->bio) : $authUser?->bio }}</textarea>

                        @error('description')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <label for="op_address" class="form-label mb-0">
                                آدرس <span class="text-danger">*</span>
                            </label>

                            <button type="button" class="btn btn-sm cooperation-cancel-btn px-3 openMapBtn">
                                <i class="bi bi-geo-alt me-1"></i>
                                انتخاب از نقشه
                            </button>
                        </div>

                        <textarea name="address" id="op_address" class="form-control mt-2 location-address" readonly>{{ old('cooperation_type') === 'operator' ? old('address', $authUser?->address) : $authUser?->address }}</textarea>

                        @error('address')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="op_address_details" class="form-label">ادامه‌ی آدرس</label>

                        <input type="text" class="form-control" id="op_address_details" name="address_details"
                            placeholder="مثلاً پلاک ۱۲، طبقه ۳، واحد ۷" maxlength="200"
                            value="{{ old('cooperation_type') === 'operator' ? old('address_details', $authUser?->address_details) : $authUser?->address_details }}">

                        @error('address_details')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="op_image" class="form-label">عکس پرسنلی</label>
                        <input type="file" class="form-control" id="op_image" name="image" accept="image/*">

                        @error('image')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="op_file" class="form-label">آپلود رزومه</label>
                        <input type="file" class="form-control" id="op_file" name="file">
                        @error('file')
                            <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                {{-- فرم آرایشگاه --}}
                <div id="organFormSection" class="d-none">

                    <h5 class="mt-2 mb-3">اطلاعات سالن ارایشگاه</h5>
                    <div class="mb-3">
                        <label for="organ_name" class="form-label">
                            نام سالن آرایش <span class="text-danger">*</span>
                        </label>

                        <input type="text" class="form-control" id="organ_name" name="name"
                            placeholder="نام سالن آرایش"
                            value="{{ old('cooperation_type') === 'organ' ? old('name', $authUser?->name) : $authUser?->name }}">

                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <label for="organ_contract" class="form-label mb-0">
                                انتخاب قرارداد <span class="text-danger">*</span>
                            </label>

                            <button type="button" class="btn btn-sm cooperation-cancel-btn px-3" id="showPackageGuide">
                                <i class="bi bi-info-circle me-1"></i>
                                راهنمای پکیج‌ها
                            </button>
                        </div>

                        <select name="contract" id="organ_contract" class="form-select mt-2">
                            <option value="" selected disabled>انتخاب کنید</option>

                            @foreach ($contracts as $contract)
                                <option value="{{ $contract->id }}" data-percentage="{{ $contract->percentage }}"
                                    {{ old('cooperation_type') === 'organ' && old('contract') == $contract->id ? 'selected' : '' }}>
                                    {{ $contract->title }}
                                </option>
                            @endforeach
                        </select>

                        @error('contract')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        <div class="mt-3 d-none" id="contract_text">
                            <a href="#" id="viewContractLink" target="_blank"
                                class="d-inline-flex align-items-center gap-1"
                                style="color:#C79493;font-size:.88rem;font-weight:600;">
                                <i class="bi bi-file-earmark-text"></i>
                                مشاهده متن کامل قرارداد (<span id="contract_percentage"></span>% سهم)
                            </a>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="org_phone" class="form-label">
                            شماره تلفن <span class="text-danger">*</span>
                        </label>

                        <input type="tel" class="form-control" id="org_phone" name="phone"
                            placeholder="شماره تلفن" maxlength="11" inputmode="numeric"
                            value="{{ old('cooperation_type') === 'organ' ? old('phone', $authUser?->mobile) : $authUser?->mobile }}">
                    </div>

                    <div class="mb-3">
                        <label for="org_mobile" class="form-label">
                            شماره موبایل <span class="text-danger">*</span>
                        </label>

                        <input type="tel" class="form-control" id="org_mobile" name="mobile"
                            placeholder="09xxxxxxxxx" maxlength="11" inputmode="numeric"
                            value="{{ old('cooperation_type') === 'organ' ? old('mobile', $authUser?->mobile ?? '09') : $authUser?->mobile ?? '09' }}">
                    </div>

                    <div class="mb-3">
                        <label for="org_email" class="form-label">ایمیل</label>

                        <input type="email" class="form-control" id="org_email" name="email"
                            placeholder="example@gmail.com"
                            value="{{ old('cooperation_type') === 'organ' ? old('email', $authUser?->email) : $authUser?->email }}">
                    </div>

                    <div class="mb-3">
                        <label for="org_postalCode" class="form-label">
                            کد پستی <span class="text-danger">*</span>
                        </label>

                        <input type="tel" class="form-control" id="org_postalCode" name="postalCode"
                            placeholder="کد پستی ۱۰ رقمی" maxlength="10" inputmode="numeric"
                            value="{{ old('cooperation_type') === 'organ' ? old('postalCode') : '' }}">
                    </div>

                    <div class="mb-3">
                        <label for="org_date" class="form-label">
                            تاریخ شروع <span class="text-danger">*</span>
                        </label>

                        <input type="text" class="form-control persian-datepicker" id="org_date" name="date"
                            placeholder="از روی تقویم انتخاب کنید" readonly
                            value="{{ old('cooperation_type') === 'organ' ? old('date') : '' }}">
                    </div>

                    <div class="mb-3">
                        <label for="org_description" class="form-label">توضیحات</label>

                        <textarea name="description" id="org_description" class="form-control">{{ old('cooperation_type') === 'organ' ? old('description', $authUser?->bio) : $authUser?->bio }}</textarea>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <label for="org_address" class="form-label mb-0">
                                آدرس <span class="text-danger">*</span>
                            </label>

                            <button type="button" class="btn btn-sm cooperation-cancel-btn px-3 openMapBtn">
                                <i class="bi bi-geo-alt me-1"></i>
                                انتخاب از نقشه
                            </button>
                        </div>

                        <textarea name="address" id="org_address" class="form-control mt-2 location-address" readonly>{{ old('cooperation_type') === 'organ' ? old('address', $authUser?->address) : $authUser?->address }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="org_address_details" class="form-label">ادامه‌ی آدرس</label>

                        <input type="text" class="form-control" id="org_address_details" name="address_details"
                            placeholder="مثلاً پلاک ۱۲، طبقه ۳، واحد ۷" maxlength="200"
                            value="{{ old('cooperation_type') === 'organ' ? old('address_details', $authUser?->address_details) : $authUser?->address_details }}">
                    </div>

                    <div class="mb-3">
                        <label for="org_image" class="form-label">لوگوی سالن</label>
                        <input type="file" class="form-control" id="org_image" name="image" accept="image/*">
                    </div>

                </div>

                {{-- فرم کارآموز --}}
                <div id="comingSoonSection" class="d-none">
                    <div class="mb-3">
                        <label for="trainee_file" class="form-label">آپلود رزومه</label>
                        <input type="file" class="form-control" id="trainee_file" name="file">
                        @error('file')
                            <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label d-block mb-2">
                            مهارت‌ها و علاقه‌مندی‌ها <span class="text-danger">*</span>
                        </label>

                        <p class="text-muted small mb-3">
                            خدماتی را که علاقه‌مند به یادگیری یا فعالیت در آن‌ها هستید انتخاب کنید.
                        </p>

                        <div class="row g-2">
                            @forelse ($services as $service)
                                <div class="col-12 col-sm-6 col-md-4">
                                    <label class="service-option">
                                        <input type="checkbox" name="service_ids[]" value="{{ $service->id }}"
                                            {{ old('cooperation_type') === 'trainee' && in_array($service->id, old('service_ids', [])) ? 'checked' : '' }}>
                                        <span>{{ $service->name }}</span>
                                    </label>
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="alert alert-warning rounded-4">
                                        در حال حاضر خدمتی برای انتخاب وجود ندارد.
                                    </div>
                                </div>
                            @endforelse
                        </div>

                        @error('service_ids')
                            <small class="text-danger d-block mt-2">{{ $message }}</small>
                        @enderror

                        @error('service_ids.*')
                            <small class="text-danger d-block mt-2">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <label for="trainee_address" class="form-label mb-0">
                                محدوده موردنظر برای همکاری <span class="text-danger">*</span>
                            </label>

                            <button type="button" class="btn btn-sm cooperation-cancel-btn px-3 openMapBtn">
                                <i class="bi bi-geo-alt me-1"></i>
                                انتخاب از نقشه
                            </button>
                        </div>

                        <textarea name="trainee_address" id="trainee_address" class="form-control mt-2 location-address" readonly>{{ old('cooperation_type') === 'trainee' ? old('trainee_address', $authUser?->address) : $authUser?->address }}</textarea>

                        <input type="hidden" name="latitude" id="trainee_latitude"
                            value="{{ old('cooperation_type') === 'trainee' ? old('latitude') : '' }}">

                        <input type="hidden" name="longitude" id="trainee_longitude"
                            value="{{ old('cooperation_type') === 'trainee' ? old('longitude') : '' }}">

                        @error('trainee_address')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        @error('latitude')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        @error('longitude')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="alert alert-light rounded-4 small">
                        <i class="bi bi-info-circle me-1"></i>
                        موقعیت انتخاب‌شده برای پیشنهاد آرایشگاه‌های نزدیک به شما استفاده خواهد شد.
                    </div>

                </div>

                {{-- قوانین --}}
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="agreeTerms" name="agree_terms" value="1"
                        {{ old('agree_terms') ? 'checked' : '' }}>

                    <label class="form-check-label" for="agreeTerms">
                        با
                        <a href="#" id="showTermsGuide" class="fw-bold" style="color:#C79493;">
                            قوانین و مقررات
                        </a>
                        موافقم
                    </label>

                    @error('agree_terms')
                        <br>
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex justify-content-center mt-4">
                    <button type="submit" class="btn cooperation-submit-btn w-50" id="submitBtn">
                        ارسال درخواست
                    </button>
                </div>

            </form>
        </div>
    </div>

    {{-- مودال نقشه --}}
    <div class="modal fade" id="mapModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius:1.25rem;overflow:hidden;">

                <div class="modal-header">
                    <h6 class="modal-title mb-0">انتخاب موقعیت روی نقشه</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-0">
                    <div style="position:relative;">
                        <div id="mapContainer" style="width:100%;height:400px;"></div>

                        <div
                            style="position:absolute;top:50%;left:50%;transform:translate(-50%,-100%);pointer-events:none;z-index:1000;">
                            <i class="bi bi-geo-alt-fill" style="font-size:2.2rem;color:#C79493;"></i>
                        </div>
                    </div>

                    <div class="p-3">
                        <div class="mb-2" style="font-size:.85rem;color:#888;">
                            آدرس انتخاب‌شده:
                        </div>

                        <div id="selectedAddressText" class="fw-bold">
                            موقعیت موردنظر را انتخاب کنید.
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        انصراف
                    </button>

                    <button type="button" class="btn" id="confirmMapLocationBtn"
                        style="background:#C79493;color:#fff;border:none;">
                        تایید موقعیت
                    </button>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/persian-date@1.0.0/dist/persian-date.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/persian-datepicker@1.2.0/dist/js/persian-datepicker.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://lib.arvancloud.ir/leaflet/1.9.4/leaflet.js"></script>

    {{-- تقویم شمسی --}}
    <script>
        $(document).ready(function() {
            $('.persian-datepicker').persianDatepicker({
                format: "YYYY/MM/DD",
                autoClose: true,
                persianDigit: false,
                toolbox: {
                    calendarSwitch: {
                        enabled: false
                    }
                }
            });
        });
    </script>

    {{-- سوئیچ فرم‌ها --}}
    <script>
        function toggleForms(type) {
            const sections = {
                operator: '#operatorFormSection',
                organ: '#organFormSection',
                trainee: '#comingSoonSection'
            };

            Object.entries(sections).forEach(([key, selector]) => {
                const active = key === type;

                $(selector).toggleClass('d-none', !active);
                $(selector).find(':input').prop('disabled', !active);
            });

            $('#submitBtn').prop('disabled', !sections[type]);
        }

        $(document).ready(function() {
            $('input[name="cooperation_type"]').on('change', function() {
                toggleForms($(this).val());
            });

            toggleForms($('input[name="cooperation_type"]:checked').val() || 'operator');
        });
    </script>

    {{-- جستجوی شناسه آرایشگاه --}}
    <script>
        $(document).ready(function() {
            const esc = s => $('<div>').text(s ?? '').html();
            let lookupTimer = null;

            const $input = $('#organ_code');
            const $result = $('#organLookupResult');

            $input.on('input', function() {
                this.value = this.value.replace(/\D/g, '').slice(0, 10);

                const code = this.value.trim();

                clearTimeout(lookupTimer);
                $result.html('');

                if (!code) return;

                $result.html(
                    '<span class="text-muted"><i class="bi bi-hourglass-split"></i> در حال جست‌وجو...</span>'
                );

                lookupTimer = setTimeout(function() {
                    $.get("{{ route('organ.lookup') }}", {
                            code: code
                        })
                        .done(function(res) {
                            if ($input.val().trim() !== code) return;

                            if (res.found) {
                                $result.html(
                                    '<div class="p-2 rounded-3" style="background:#FBF5F4;border:1px solid #E6D2D1;">' +
                                    '<div class="fw-bold" style="color:#C79493;"><i class="bi bi-shop"></i> ' +
                                    esc(res.name) + '</div>' +
                                    '<div class="text-muted" style="font-size:.82rem;"><i class="bi bi-geo-alt"></i> ' +
                                    esc(res.short_address) + '</div>' +
                                    '</div>'
                                );
                            } else {
                                $result.html(
                                    '<span class="text-danger"><i class="bi bi-x-circle"></i> آرایشگاهی با این شناسه پیدا نشد</span>'
                                );
                            }
                        })
                        .fail(function() {
                            $result.html('<span class="text-danger">خطا در جست‌وجو</span>');
                        });
                }, 400);
            });

            if ($input.val()) {
                $input.trigger('input');
            }

            $('#without_organ').on('change', function() {
                const withoutOrgan = $(this).is(':checked');

                $('#organ_code')
                    .prop('disabled', withoutOrgan)
                    .prop('required', !withoutOrgan)
                    .val('');

                $('#organCodeRequired').toggle(!withoutOrgan);

                $('#organLookupResult').html('');

                if (withoutOrgan) {
                    $('#organ_code').attr('placeholder', 'بدون آرایشگاه');
                } else {
                    $('#organ_code').attr('placeholder', 'مثلاً 1234');
                }
            });

            $('#without_organ').trigger('change');
        });
    </script>

    {{-- اعتبارسنجی کامل سمت کاربر مطابق Controller --}}
    <script>
        $(document).ready(function() {

            // ─────────────────────────────────────────────
            // ابزارهای کمکی
            // ─────────────────────────────────────────────
            const $form = $('#cooperationForm');
            const $submitBtn = $('#submitBtn');

            function alertError(title, text) {
                Swal.fire({
                    icon: 'error',
                    title: title,
                    text: text,
                    confirmButtonText: 'باشه',
                    confirmButtonColor: '#C79493',
                    width: 420
                });
            }

            function alertSuccessThen(title, text, callback) {
                Swal.fire({
                    icon: 'success',
                    title: title,
                    text: text,
                    confirmButtonText: 'ادامه',
                    confirmButtonColor: '#C79493',
                    width: 420
                }).then(callback);
            }

            function isDigits(str, len) {
                if (!str) return false;

                str = String(str).trim()
                    .replace(/[۰-۹]/g, d => '۰۱۲۳۴۵۶۷۸۹'.indexOf(d))
                    .replace(/[٠-٩]/g, d => '٠١٢٣٤٥٦٧٨٩'.indexOf(d));

                return /^\d+$/.test(str) && str.length === len;
            }

            function isMobile(str) {
                if (!str) return false;
                str = String(str).trim();
                return /^09\d{9}$/.test(str);
            }

            function markInvalid($field) {
                $field.addClass('is-invalid');
                $field.one('input change', function() {
                    $(this).removeClass('is-invalid');
                });
                $field.focus();
            }

            function clearInvalid() {
                $form.find('.is-invalid').removeClass('is-invalid');
            }

            // ─────────────────────────────────────────────
            // اعتبارسنجی فرم آرایشگر
            // ─────────────────────────────────────────────
            function validateOperator() {
                const withoutOrgan = $('#without_organ').is(':checked');

                // organ_code
                if (!withoutOrgan) {
                    const code = $.trim($('#organ_code').val());
                    if (!code) {
                        alertError('شناسه آرایشگاه',
                            'لطفاً شناسه آرایشگاه را وارد کنید یا «بدون آرایشگاه» را انتخاب کنید.');
                        markInvalid($('#organ_code'));
                        return false;
                    }
                    // اگر lookup قبلاً نتیجه «پیدا نشد» داده بود
                    const $lookup = $('#organLookupResult');
                    if ($lookup.find('.text-danger').length) {
                        alertError('شناسه آرایشگاه',
                        'آرایشگاهی با این شناسه پیدا نشد. لطفاً شناسه صحیح وارد کنید.');
                        markInvalid($('#organ_code'));
                        return false;
                    }
                }

                // skills
                const skills = $('input[name="service_ids[]"]:checked').length;
                if (skills === 0) {
                    alertError('مهارت‌ها', 'حداقل یک مهارت/خدمت باید انتخاب شود.');
                    return false;
                }

                // phone
                if (!isDigits($('#op_phone').val(), 11)) {
                    alertError('شماره تلفن', 'شماره تلفن باید ۱۱ رقم باشد.');
                    markInvalid($('#op_phone'));
                    return false;
                }

                // mobile
                if (!isMobile($('#op_mobile').val())) {
                    alertError('شماره موبایل', 'شماره موبایل باید با ۰۹ شروع شود و ۱۱ رقم باشد.');
                    markInvalid($('#op_mobile'));
                    return false;
                }

                // email (اختیاری، ولی اگر پر شد باید معتبر باشد)
                const email = $.trim($('#op_email').val());
                if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    alertError('ایمیل', 'ایمیل وارد شده معتبر نیست.');
                    markInvalid($('#op_email'));
                    return false;
                }

                // postalCode
                if (!isDigits($('#op_postalCode').val(), 10)) {
                    alertError('کد پستی', 'کد پستی باید ۱۰ رقم باشد.');
                    markInvalid($('#op_postalCode'));
                    return false;
                }

                // date
                if (!$.trim($('#op_date').val())) {
                    alertError('تاریخ شروع', 'تاریخ شروع همکاری را انتخاب کنید.');
                    markInvalid($('#op_date'));
                    return false;
                }

                // address
                if (!$.trim($('#op_address').val())) {
                    alertError('آدرس', 'آدرس را از نقشه انتخاب کنید.');
                    markInvalid($('#op_address'));
                    return false;
                }

                return true;
            }

            // ─────────────────────────────────────────────
            // اعتبارسنجی فرم آرایشگاه
            // ─────────────────────────────────────────────
            function validateOrgan() {
                // name
                if (!$.trim($('#organ_name').val())) {
                    alertError('نام سالن', 'نام سالن آرایش را وارد کنید.');
                    markInvalid($('#organ_name'));
                    return false;
                }

                // contract
                if (!$('#organ_contract').val()) {
                    alertError('قرارداد', 'لطفاً یک قرارداد انتخاب کنید.');
                    markInvalid($('#organ_contract'));
                    return false;
                }

                // phone
                if (!isDigits($('#org_phone').val(), 11)) {
                    alertError('شماره تلفن', 'شماره تلفن باید ۱۱ رقم باشد.');
                    markInvalid($('#org_phone'));
                    return false;
                }

                // mobile
                if (!isMobile($('#org_mobile').val())) {
                    alertError('شماره موبایل', 'شماره موبایل باید با ۰۹ شروع شود و ۱۱ رقم باشد.');
                    markInvalid($('#org_mobile'));
                    return false;
                }

                // email (اختیاری)
                const email = $.trim($('#org_email').val());
                if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    alertError('ایمیل', 'ایمیل وارد شده معتبر نیست.');
                    markInvalid($('#org_email'));
                    return false;
                }

                // postalCode
                if (!isDigits($('#org_postalCode').val(), 10)) {
                    alertError('کد پستی', 'کد پستی باید ۱۰ رقم باشد.');
                    markInvalid($('#org_postalCode'));
                    return false;
                }

                // date
                if (!$.trim($('#org_date').val())) {
                    alertError('تاریخ شروع', 'تاریخ شروع را انتخاب کنید.');
                    markInvalid($('#org_date'));
                    return false;
                }

                // address
                if (!$.trim($('#org_address').val())) {
                    alertError('آدرس', 'آدرس را از نقشه انتخاب کنید.');
                    markInvalid($('#org_address'));
                    return false;
                }

                return true;
            }

            // ─────────────────────────────────────────────
            // اعتبارسنجی فرم کارآموز
            // ─────────────────────────────────────────────
            function validateTrainee() {
                const skills = $('input[name="service_ids[]"]:checked').length;
                if (skills === 0) {
                    alertError('مهارت‌ها', 'حداقل یک مهارت/علاقه‌مندی انتخاب کنید.');
                    return false;
                }

                if (!$.trim($('#trainee_address').val())) {
                    alertError('محدوده همکاری', 'محدوده موردنظر را از نقشه انتخاب کنید.');
                    markInvalid($('#trainee_address'));
                    return false;
                }

                return true;
            }

            // ─────────────────────────────────────────────
            // هندلر اصلی submit
            // ─────────────────────────────────────────────
            $form.on('submit', function(e) {
                clearInvalid();

                const type = $('input[name="cooperation_type"]:checked').val();

                if (!type) {
                    e.preventDefault();
                    alertError('نوع همکاری', 'لطفاً نوع همکاری را انتخاب کنید.');
                    return false;
                }

                // agree_terms
                if (!$('#agreeTerms').is(':checked')) {
                    e.preventDefault();
                    alertError('قوانین', 'برای ارسال درخواست باید قوانین و مقررات را بپذیرید.');
                    $('#agreeTerms').focus();
                    return false;
                }

                let valid = true;

                if (type === 'operator') valid = validateOperator();
                else if (type === 'organ') valid = validateOrgan();
                else if (type === 'trainee') valid = validateTrainee();
                else {
                    e.preventDefault();
                    alertError('نوع همکاری', 'این نوع همکاری هنوز فعال نشده است.');
                    return false;
                }

                if (!valid) {
                    e.preventDefault();
                    return false;
                }

                // اگر همه چیز درست بود → دکمه غیرفعال و ارسال
                $submitBtn
                    .prop('disabled', true)
                    .html('<span class="spinner-border spinner-border-sm me-1"></span> در حال ارسال...');
            });

            // ─────────────────────────────────────────────
            // پاک کردن is-invalid هنگام تایپ
            // ─────────────────────────────────────────────
            $form.on('input change', 'input, select, textarea', function() {
                $(this).removeClass('is-invalid');
            });
        });
    </script>

    {{-- انتخاب قرارداد --}}
    <script>
        $(document).ready(function() {
            function updateContract() {
                const $option = $('#organ_contract').find('option:selected');

                if (!$option.val()) {
                    $('#contract_text').addClass('d-none');
                    return;
                }

                $('#viewContractLink').attr('href', '/contract/' + $option.val() + '/preview');
                $('#contract_percentage').text($option.data('percentage'));
                $('#contract_text').removeClass('d-none');
            }

            $('#organ_contract').on('change', updateContract);
            updateContract();
        });
    </script>

    {{-- راهنمای پکیج‌ها --}}
    <script>
        $(document).ready(function() {
            function showPackageDetail(packageKey) {
                const packages = {
                    gold: {
                        title: '🥇 پکیج طلایی',
                        html: `<div style="text-align:right;">
                            <p><strong>قیمت:</strong> ۲٬۰۰۰٬۰۰۰ تومان / ماه (تستی)</p>
                            <p><strong>سهم صنف:</strong> ۹۰٪</p>
                            <p><strong>امکانات:</strong></p>
                            <ul style="padding-right:18px;">
                                <li>اولویت نمایش در لیست</li>
                                <li>پشتیبانی ۲۴ ساعته</li>
                                <li>گزارش‌گیری پیشرفته</li>
                            </ul>
                        </div>`
                    },
                    silver: {
                        title: '🥈 پکیج نقره‌ای',
                        html: `<div style="text-align:right;">
                            <p><strong>قیمت:</strong> ۱٬۰۰۰٬۰۰۰ تومان / ماه (تستی)</p>
                            <p><strong>سهم صنف:</strong> ۸۰٪</p>
                            <ul style="padding-right:18px;">
                                <li>نمایش استاندارد</li>
                                <li>پشتیبانی اداری</li>
                            </ul>
                        </div>`
                    },
                    bronze: {
                        title: '🥉 پکیج برنزی',
                        html: `<div style="text-align:right;">
                            <p><strong>قیمت:</strong> رایگان (تستی)</p>
                            <p><strong>سهم صنف:</strong> ۷۰٪</p>
                            <ul style="padding-right:18px;">
                                <li>امکانات پایه</li>
                            </ul>
                        </div>`
                    }
                };

                const pkg = packages[packageKey];

                Swal.fire({
                    title: pkg.title,
                    html: pkg.html,
                    confirmButtonText: 'بازگشت',
                    confirmButtonColor: '#C79493',
                    width: 420
                });
            }

            $('#showPackageGuide').on('click', function() {
                Swal.fire({
                    title: 'راهنمای پکیج‌ها',
                    html: `
                        <div style="text-align:right;font-size:.95rem;">
                            <div style="background:#FBF5F4;border-radius:12px;padding:12px;margin-bottom:10px;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong style="color:#C79493;">🥇 پکیج طلایی</strong>
                                        <p style="margin:6px 0 0;">مناسب سالن‌های پرمشتری.</p>
                                    </div>
                                    <button type="button" class="btn btn-sm package-detail-btn" data-package="gold"
                                        style="background:#C79493;color:#fff;border:none;border-radius:20px;padding:4px 12px;">
                                        جزئیات
                                    </button>
                                </div>
                            </div>

                            <div style="background:#FBF5F4;border-radius:12px;padding:12px;margin-bottom:10px;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong style="color:#C79493;">🥈 پکیج نقره‌ای</strong>
                                        <p style="margin:6px 0 0;">مناسب سالن‌های متوسط.</p>
                                    </div>
                                    <button type="button" class="btn btn-sm package-detail-btn" data-package="silver"
                                        style="background:#C79493;color:#fff;border:none;border-radius:20px;padding:4px 12px;">
                                        جزئیات
                                    </button>
                                </div>
                            </div>

                            <div style="background:#FBF5F4;border-radius:12px;padding:12px;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong style="color:#C79493;">🥉 پکیج برنزی</strong>
                                        <p style="margin:6px 0 0;">مناسب شروع همکاری.</p>
                                    </div>
                                    <button type="button" class="btn btn-sm package-detail-btn" data-package="bronze"
                                        style="background:#C79493;color:#fff;border:none;border-radius:20px;padding:4px 12px;">
                                        جزئیات
                                    </button>
                                </div>
                            </div>
                        </div>`,
                    confirmButtonText: 'متوجه شدم',
                    confirmButtonColor: '#C79493',
                    width: 420,
                    didOpen: () => {
                        document.querySelectorAll('.package-detail-btn').forEach(button => {
                            button.addEventListener('click', function() {
                                showPackageDetail(this.dataset.package);
                            });
                        });
                    }
                });
            });
        });
    </script>

    {{-- قوانین و مقررات --}}
    <script>
        $(document).ready(function() {
            $('#showTermsGuide').on('click', function(e) {
                e.preventDefault();

                Swal.fire({
                    title: 'قوانین و مقررات همکاری',
                    html: `<div style="text-align:right;font-size:.9rem;line-height:1.9;max-height:400px;overflow-y:auto;">
                        <p><strong>۱.</strong> این متن تستی است.</p>
                        <p><strong>۲.</strong> صنف متعهد به ارائه اطلاعات صحیح است.</p>
                        <p><strong>۳.</strong> پلتفرم حق لغو در صورت تخلف را دارد.</p>
                        <p><strong>۴.</strong> تسویه طبق قرارداد انجام می‌شود.</p>
                    </div>`,
                    confirmButtonText: 'متوجه شدم و می‌پذیرم',
                    confirmButtonColor: '#C79493',
                    width: 480
                });
            });
        });
    </script>

    {{-- نقشه --}}
    <script>
        const MAPIR_API_KEY =
            "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiIsImp0aSI6IjNjNGJmN2JhZDRjODE2OGM5ODQ4MDEzODczZTRmYjRjYjNkZDkyYWRhNjRkNTE2YjMwYjc4NDY2OTFiN2Q1Yzg4YjBkYzY5YTc4MWJkODQzIn0.eyJhdWQiOiI0NDM5MiIsImp0aSI6IjNjNGJmN2JhZDRjODE2OGM5ODQ4MDEzODczZTRmYjRjYjNkZDkyYWRhNjRkNTE2YjMwYjc4NDY2OTFiN2Q1Yzg4YjBkYzY5YTc4MWJkODQzIiwiaWF0IjoxNzkxMDUxNzk3LCJuYmYiOjE3OTEwNTE3OTcsImV4cCI6MTc5MzU1NzM5Nywic3ViIjoiIiwic2NvcGVzIjpbImJhc2ljIl19.qbZcds42FNtAkDxRq0Mwnip4YpHgEYjWaWuiPJCPx5clW2cp1QnFM4warLhG6nxjQIzzCrct-5HPJ1vpUAbmA5w4hw4dqlsvV_HCXD7fDhu0r3M5bXouW6gqUvUIcO_Up2iGVHHLibuTUh290uHnVcUJaL7dMicdjBSaTcuRr0DHbIqzB8IjoxkC_vFH4lUOR7FDEsarHl8h2t_SiZ_rRX_d2BXemhIHJ81GMQarO1hh56EmDbcb9HDaSFpHSj7TwlidMkIH_ioJgKCGmH9rrTZmveEELh4vE1cWuK3-YA35uUtvXjREEbj3AzKE5HxfuFLi04a0rTBPR5w5O3nypA";

        let profileMap = null;
        let profileCurrentLat = 35.6997;
        let profileCurrentLng = 51.3380;

        let activeAddressField = null;
        let activeLatitudeField = null;
        let activeLongitudeField = null;

        function initProfileMap() {
            if (profileMap) {
                profileMap.invalidateSize();
                return;
            }

            profileMap = L.map('mapContainer', {
                zoomControl: true,
            }).setView([profileCurrentLat, profileCurrentLng], 15);

            L.tileLayer.wms('https://map.ir/shiveh', {
                layers: 'Shiveh:ShivehGSLD256',
                format: 'image/png',
                transparent: false,
                attribution: 'نقشه از Map.ir',
                maxZoom: 18,
                'x-api-key': MAPIR_API_KEY,
            }).addTo(profileMap);

            profileMap.on('moveend', function() {
                const center = profileMap.getCenter();
                profileCurrentLat = center.lat;
                profileCurrentLng = center.lng;
                fetchProfileAddress(profileCurrentLat, profileCurrentLng);
            });

            fetchProfileAddress(profileCurrentLat, profileCurrentLng);
        }

        function fetchProfileAddress(lat, lng) {
            $('#selectedAddressText').text('در حال دریافت آدرس...');

            fetch(`https://map.ir/reverse?lat=${lat}&lon=${lng}`, {
                    headers: {
                        'x-api-key': MAPIR_API_KEY,
                    }
                })
                .then(res => res.json())
                .then(data => {
                    const address = data.address || 'آدرسی یافت نشد';

                    $('#selectedAddressText').text(address);
                    $('#selectedAddressText').data('address', address);
                })
                .catch(() => {
                    $('#selectedAddressText').text('خطا در دریافت آدرس، لطفاً دوباره تلاش کنید');
                });
        }

        function tryProfileGeolocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    profileCurrentLat = position.coords.latitude;
                    profileCurrentLng = position.coords.longitude;

                    if (profileMap) {
                        profileMap.setView([profileCurrentLat, profileCurrentLng], 15);
                    }
                }, function() {
                    // در صورت عدم دسترسی، موقعیت پیش‌فرض استفاده می‌شود.
                });
            }
        }

        $(document).ready(function() {

            // باز کردن نقشه
            $('.openMapBtn').on('click', function() {
                const container = $(this).closest('.mb-3');

                activeAddressField = container.find('textarea').first();
                activeLatitudeField = container.find('input[name="latitude"]');
                activeLongitudeField = container.find('input[name="longitude"]');

                $('#mapModal').modal('show');
            });

            // بارگذاری نقشه
            $('#mapModal').on('shown.bs.modal', function() {
                initProfileMap();

                if (!activeAddressField || !activeAddressField.val()) {
                    tryProfileGeolocation();
                }
            });

            // ثبت موقعیت انتخاب‌شده
            $('#confirmMapLocationBtn').on('click', function() {
                const address = $('#selectedAddressText').data('address') ||
                    $('#selectedAddressText').text();

                if (activeAddressField && address) {
                    activeAddressField.val(address);
                }

                if (activeLatitudeField && activeLatitudeField.length) {
                    activeLatitudeField.val(profileCurrentLat);
                }

                if (activeLongitudeField && activeLongitudeField.length) {
                    activeLongitudeField.val(profileCurrentLng);
                }

                $('#mapModal').modal('hide');
            });

        });
    </script>
@endsection
