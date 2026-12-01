@extends('dashboard.layout.master')

@section('onvan')
    ویرایش خدمت
@endsection

@section('body')
    <div class="service-page">

        @if ($errors->any())
            <div class="alert alert-danger rounded-3 border-0 shadow-sm mb-2 py-2">
                <div class="fw-bold mb-1">
                    <i class="fas fa-exclamation-circle ms-1"></i>
                    لطفاً خطاهای زیر را بررسی کنید:
                </div>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="service-card">

            <div class="card-header-custom">
                <div>
                    <h5 class="fw-bold mb-1">ویرایش خدمت</h5>
                    <p class="text-muted small mb-0">
                        اطلاعات خدمت و درصد اختصاصی آن در قراردادهای مختلف را ویرایش کنید.
                    </p>
                </div>

                <a href="{{ route('service-catalog.index') }}" class="btn cancel-btn">
                    <i class="fas fa-arrow-right ms-1"></i>
                    بازگشت
                </a>
            </div>

            <form action="{{ route('service-catalog.update', $service->id) }}" method="POST" id="serviceForm">

                @csrf

                {{-- اطلاعات اصلی خدمت --}}
                <div class="form-section">

                    <div class="section-title">
                        <span class="section-icon">
                            <i class="fas fa-concierge-bell"></i>
                        </span>

                        <div>
                            <h6>اطلاعات خدمت</h6>
                            <small>مشخصات اصلی خدمت را ویرایش کنید.</small>
                        </div>
                    </div>

                    <div class="row">

                        {{-- نام خدمت --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                نام خدمت <span class="text-danger">*</span>
                            </label>

                            <input type="text" class="form-control" name="name" placeholder="مثلاً کوتاهی مو"
                                value="{{ old('name', $service->name) }}">

                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- دسته بندی --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                دسته‌بندی <span class="text-danger">*</span>
                            </label>

                            <select name="category_id" class="form-select">
                                <option value="">انتخاب دسته‌بندی</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $service->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('category_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- قیمت پایه --}}
                        <div class="col-md-6 mb-2">
                            <label class="form-label">
                                قیمت پایه <span class="text-danger">*</span>
                            </label>

                            <div class="input-group custom-input-group">
                                <input type="text" class="form-control" id="base_price" placeholder="مثلاً ۵۰۰,۰۰۰"
                                    inputmode="numeric" autocomplete="off"
                                    value="{{ old('base_price', $service->base_price) ? number_format(old('base_price', $service->base_price)) : '' }}">

                                <span class="input-group-text">تومان</span>
                            </div>

                            <input type="hidden" name="base_price" id="base_price_value"
                                value="{{ old('base_price', $service->base_price) }}">

                            @error('base_price')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- درصد پیش پرداخت --}}
                        <div class="col-md-6 mb-2">
                            <label class="form-label">
                                درصد پیش‌پرداخت <span class="text-danger">*</span>
                            </label>

                            <div class="input-group custom-input-group">
                                <input type="number" class="form-control" name="prepayment_percentage" min="0"
                                    max="100" step="1" placeholder="مثلاً ۳۰"
                                    value="{{ old('prepayment_percentage', $service->prepayment_percentage) }}">

                                <span class="input-group-text">٪</span>
                            </div>

                            @error('prepayment_percentage')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- قراردادها --}}
                <div class="form-section contract-section">

                    <div class="section-title">

                        <span class="section-icon contract-icon">
                            <i class="fas fa-file-contract"></i>
                        </span>

                        <div>
                            <h6>درصد خدمت در قراردادها</h6>
                            <small>
                                درصد اختصاصی این خدمت را در هر قالب قرارداد مشخص کنید.
                            </small>
                        </div>

                        <span class="contract-count">
                            {{ $contractTemplates->count() }} قرارداد
                        </span>

                    </div>

                    <div class="contract-list">

                        @forelse ($contractTemplates as $template)
                            @php
                                $existingContract = $service->contractTemplates->firstWhere('id', $template->id);
                                $existingPercentage = $existingContract ? $existingContract->pivot->percentage : 0;
                            @endphp

                            <div class="contract-item">

                                <div class="contract-info">

                                    <div class="contract-name">
                                        {{ $template->title }}
                                    </div>
                                </div>

                                <div class="contract-percentage">
                                    <div class="input-group custom-input-group">

                                        <input type="tel" class="form-control"
                                            name="contract_percentages[{{ $template->id }}]" min="0" max="100"
                                            step="1" placeholder="۰"
                                            value="{{ old('contract_percentages.' . $template->id, $existingPercentage) }}">

                                        <span class="input-group-text">٪</span>

                                    </div>

                                    @error('contract_percentages.' . $template->id)
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                </div>

                            </div>

                        @empty

                            <div class="empty-contracts">
                                <i class="fas fa-file-circle-exclamation"></i>
                                <p class="mb-0">هنوز هیچ قالب قراردادی ثبت نشده است.</p>
                            </div>
                        @endforelse

                    </div>

                </div>

                {{-- دکمه ها --}}
                <div class="form-footer">

                    <a href="{{ route('service-catalog.index') }}" class="btn cancel-btn">
                        انصراف
                    </a>

                    <button type="submit" class="btn submit-btn">
                        <i class="fas fa-save ms-2"></i>
                        ذخیره تغییرات
                    </button>

                </div>

            </form>

        </div>
    </div>

    <style>
        .service-page {
            height: calc(100vh - 105px);
            overflow: hidden;
            padding: 0 12px;
        }

        .service-card {
            height: 100%;
            background: #fff;
            border-radius: 18px;
            padding: 20px 24px;
            box-shadow: 0 3px 18px rgba(0, 0, 0, .04);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .card-header-custom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 14px;
            border-bottom: 1px solid #f0eded;
            margin-bottom: 14px;
            flex-shrink: 0;
        }

        .card-header-custom h5 {
            color: #343039;
            font-size: 17px;
        }

        #serviceForm {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-height: 0;
            overflow: hidden;
        }

        .form-section {
            margin-bottom: 12px;
            flex-shrink: 0;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }

        .section-title h6 {
            font-weight: 700;
            margin-bottom: 4px;
            color: #38323a;
            font-size: 14px;
        }

        .section-title small {
            color: #999;
            font-size: 12px;
        }

        .section-icon {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: #f9eeee;
            color: #C79493;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .contract-icon {
            background: #f2eef7;
            color: #80649d;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #514b54;
            margin-bottom: 7px;
        }

        .form-control,
        .form-select {
            border: 1px solid #e8e4e5;
            border-radius: 10px;
            padding: 9px 13px;
            font-size: 13px;
            min-height: 40px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #C79493;
            box-shadow: 0 0 0 3px rgba(199, 148, 147, .10);
        }

        .custom-input-group {
            border: 1px solid #e8e4e5;
            border-radius: 10px;
            overflow: hidden;
            transition: .2s;
        }

        .custom-input-group:focus-within {
            border-color: #C79493;
            box-shadow: 0 0 0 3px rgba(199, 148, 147, .10);
        }

        .custom-input-group .form-control {
            border: none;
            box-shadow: none;
            direction: ltr;
        }

        .custom-input-group .input-group-text {
            background: #faf6f6;
            border: none;
            color: #986f6e;
            font-size: 12px;
            font-weight: 600;
            padding: 0 15px;
        }

        .contract-section {
            padding-top: 14px;
            border-top: 1px solid #f0eded;
            display: flex;
            flex-direction: column;
            flex: 1;
            min-height: 0;
            margin-bottom: 10px;
        }

        .contract-section .section-title {
            flex-shrink: 0;
        }

        .contract-count {
            margin-right: auto;
            background: #f8f1f1;
            color: #a57978;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .contract-list {
            overflow-y: auto;
            min-height: 0;
            padding: 2px 4px 2px 8px;
            scrollbar-width: thin;
            scrollbar-color: #d8b9b8 #f8f5f5;

            /* ← این سه خط اضافه شود */
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 8px;
            align-content: start;
        }

        .contract-list::-webkit-scrollbar {
            width: 5px;
        }

        .contract-list::-webkit-scrollbar-thumb {
            background: #d8b9b8;
            border-radius: 10px;
        }

        .contract-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 10px 14px;
            border: 1px solid #eee9e9;
            background: #fdfcfc;
            border-radius: 11px;
            margin-bottom: 8px;
            transition: .2s;
        }

        .contract-item:hover {
            border-color: #d9b5b4;
            background: #fffafa;
        }

        .contract-info {
            flex: 1;
            min-width: 0;
        }

        .contract-name {
            font-weight: 700;
            font-size: 13px;
            color: #39333b;
            margin-bottom: 7px;
        }

        .contract-details {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .detail-badge {
            background: #f2eff3;
            color: #796b80;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 10px;
        }

        .contract-description {
            color: #999;
            font-size: 11px;
            margin-top: 7px;
            line-height: 1.8;
        }

        .contract-percentage {
            width: 150px;
            flex-shrink: 0;
        }

        .empty-contracts {
            text-align: center;
            padding: 25px 15px;
            background: #faf8f8;
            border-radius: 12px;
            color: #999;
        }

        .empty-contracts i {
            font-size: 26px;
            margin-bottom: 10px;
            color: #c5a3a3;
        }

        .form-footer {
            border-top: 1px solid #f0eded;
            padding-top: 12px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            flex-shrink: 0;
        }

        .submit-btn {
            background: #C79493;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 9px 28px;
            font-size: 13px;
            font-weight: 700;
        }

        .submit-btn:hover {
            background: #ad7776;
            color: white;
        }

        .cancel-btn {
            border: 1px solid #e8dada;
            color: #987675;
            background: #fff;
            border-radius: 10px;
            padding: 8px 18px;
            font-size: 13px;
        }

        .cancel-btn:hover {
            background: #faf3f3;
            color: #8d6261;
        }

        @media(max-width: 768px) {
            .service-page {
                height: calc(100vh - 90px);
            }

            .service-card {
                padding: 14px;
            }

            .contract-item {
                gap: 10px;
            }

            .contract-percentage {
                width: 110px;
            }

            .section-title {
                flex-wrap: wrap;
            }

            .contract-count {
                margin-right: 0;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const priceInput = document.getElementById('base_price');
            const priceValue = document.getElementById('base_price_value');

            function formatPrice(value) {
                const number = value.replace(/[^\d]/g, '');
                return number ? Number(number).toLocaleString('en-US') : '';
            }

            priceInput.addEventListener('input', function() {

                const cursorPosition = this.selectionStart;
                const oldLength = this.value.length;

                this.value = formatPrice(this.value);

                const newLength = this.value.length;
                const newPosition = Math.max(
                    0,
                    cursorPosition + newLength - oldLength
                );

                this.setSelectionRange(newPosition, newPosition);

                priceValue.value = this.value.replace(/,/g, '');

            });

            document.getElementById('serviceForm').addEventListener('submit', function() {
                priceValue.value = priceInput.value.replace(/,/g, '');
            });

            if (priceInput.value) {
                priceInput.value = formatPrice(priceInput.value);
                priceValue.value = priceInput.value.replace(/,/g, '');
            }

        });
    </script>

@endsection
