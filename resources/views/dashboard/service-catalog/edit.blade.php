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
                        <div class="col-md-3 mb-3">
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
                        <div class="col-md-3 mb-3">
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
                        <div class="col-md-3 mb-2">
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
                        <div class="col-md-3 mb-2">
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
            width: 100%;
            padding: 0 12px 20px;
        }

        .service-card {
            width: 100%;
            height: auto;
            padding: 24px;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 3px 18px rgba(0, 0, 0, .04);
        }

        /* Header */
        .card-header-custom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 16px;
            margin-bottom: 22px;
            border-bottom: 1px solid #f0eded;
        }

        .card-header-custom h5 {
            color: #343039;
            font-size: 17px;
        }

        .card-header-custom p {
            color: #999;
            font-size: 12px;
        }

        /* Form sections */
        .form-section {
            margin-bottom: 24px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .section-title h6 {
            margin-bottom: 4px;
            color: #38323a;
            font-size: 14px;
            font-weight: 700;
        }

        .section-title small {
            color: #999;
            font-size: 12px;
        }

        .section-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 11px;
            background: #f9eeee;
            color: #C79493;
            font-size: 16px;
        }

        .contract-icon {
            background: #f2eef7;
            color: #80649d;
        }

        /* Inputs */
        .form-label {
            margin-bottom: 8px;
            color: #514b54;
            font-size: 13px;
            font-weight: 600;
        }

        .form-control,
        .form-select {
            min-height: 42px;
            padding: 9px 13px;
            border: 1px solid #e8e4e5;
            border-radius: 10px;
            font-size: 13px;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #C79493;
            box-shadow: 0 0 0 3px rgba(199, 148, 147, .10);
        }

        /* Input groups */
        .custom-input-group {
            overflow: hidden;
            border: 1px solid #e8e4e5;
            border-radius: 10px;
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
            padding: 0 15px;
            border: none;
            background: #faf6f6;
            color: #986f6e;
            font-size: 12px;
            font-weight: 600;
        }

        /* Contracts */
        .contract-section {
            padding-top: 20px;
            border-top: 1px solid #f0eded;
        }

        .contract-section .section-title {
            margin-bottom: 16px;
        }

        .contract-count {
            margin-right: auto;
            padding: 6px 12px;
            border-radius: 20px;
            background: #f8f1f1;
            color: #a57978;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .contract-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 10px;
        }

        .contract-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 12px 14px;
            margin: 0;
            border: 1px solid #eee9e9;
            border-radius: 11px;
            background: #fdfcfc;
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
            color: #39333b;
            font-size: 13px;
            font-weight: 700;
        }

        .contract-details {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .detail-badge {
            padding: 5px 9px;
            border-radius: 6px;
            background: #f2eff3;
            color: #796b80;
            font-size: 10px;
        }

        .contract-description {
            margin-top: 7px;
            color: #999;
            font-size: 11px;
            line-height: 1.8;
        }

        .contract-percentage {
            width: 120px;
            flex-shrink: 0;
        }

        /* Empty contracts */
        .empty-contracts {
            grid-column: 1 / -1;
            padding: 30px 15px;
            border-radius: 12px;
            background: #faf8f8;
            color: #999;
            text-align: center;
        }

        .empty-contracts i {
            display: block;
            margin-bottom: 10px;
            color: #c5a3a3;
            font-size: 26px;
        }

        /* Footer */
        .form-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 18px;
            margin-top: 24px;
            border-top: 1px solid #f0eded;
        }

        .submit-btn,
        .cancel-btn {
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .submit-btn {
            padding: 10px 28px;
            border: none;
            background: #C79493;
            color: #fff;
        }

        .submit-btn:hover {
            background: #ad7776;
            color: #fff;
        }

        .cancel-btn {
            padding: 9px 18px;
            border: 1px solid #e8dada;
            background: #fff;
            color: #987675;
        }

        .cancel-btn:hover {
            background: #faf3f3;
            color: #8d6261;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .service-page {
                padding: 0 8px 16px;
            }

            .service-card {
                padding: 16px;
                border-radius: 14px;
            }

            .card-header-custom {
                align-items: flex-start;
            }

            .section-title {
                flex-wrap: wrap;
            }

            .contract-list {
                grid-template-columns: 1fr;
            }

            .contract-count {
                margin-right: auto;
            }

            .contract-percentage {
                width: 100px;
            }

            .form-footer {
                flex-wrap: wrap;
            }
        }

        @media (max-width: 480px) {
            .card-header-custom {
                flex-direction: column;
            }

            .card-header-custom .cancel-btn {
                align-self: flex-start;
            }

            .contract-item {
                gap: 8px;
                padding: 10px;
            }

            .form-footer > * {
                flex: 1;
                text-align: center;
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