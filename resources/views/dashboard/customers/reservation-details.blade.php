@extends('dashboard.layout.master')

@section('onvan')
    جزئیات نوبت
@endsection

@section('title')
    <title>پیش‌فاکتور {{ $reservation->tracking_code }}</title>
@endsection

@section('body')
    @php
        $statuses = [
            'pending' => ['در انتظار', 'warning'],
            'paid' => ['پرداخت شده', 'success'],
            'canceled' => ['لغو شده', 'danger'],
            'done' => ['انجام شده', 'primary'],
        ];

        $status = $statuses[$reservation->status] ?? ['نامشخص', 'secondary'];

        $jalaliDate = $reservation->start_at
            ? \Morilog\Jalali\Jalalian::fromCarbon($reservation->start_at)->format('Y/m/d')
            : '-';

        $service = $reservation->services->first();
    @endphp

    <div class="col px-3 invoice-page">

        {{-- نوار ابزار --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 mb-3 no-print">
            <div>
                <h5 class="fw-bold mb-1">جزئیات نوبت</h5>
                <small class="text-muted">مشاهده و دریافت پیش‌فاکتور مشتری</small>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('customers.show', $customer->id) }}" class="btn btn-light border rounded-3 px-3">
                    <i class="fa fa-arrow-right ms-1"></i>
                    بازگشت
                </a>

                <button type="button" onclick="window.print()" class="btn btn-primary rounded-3 px-3">
                    <i class="fa fa-print ms-1"></i>
                    چاپ / دریافت PDF
                </button>
            </div>
        </div>

        {{-- پیش‌فاکتور --}}
        <div id="invoice" class="invoice-card">

            {{-- سربرگ --}}
            <div class="invoice-header">
                <div class="text-start">
                    <div class="invoice-title">پیش‌فاکتور</div>
                    <div class="invoice-number">
                        شماره پیگیری: {{ $reservation->tracking_code ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="invoice-accent"></div>

            {{-- تاریخ و وضعیت --}}
            <div class="invoice-meta">
                <div>
                    <span>تاریخ صدور</span>
                    <strong>{{ \Morilog\Jalali\Jalalian::now()->format('Y/m/d') }}</strong>
                </div>

                <div>
                    <span>تاریخ نوبت</span>
                    <strong>{{ $jalaliDate }}</strong>
                </div>

                <div>
                    <span>وضعیت نوبت</span>
                    <strong>
                        <span class="badge bg-{{ $status[1] }}">
                            {{ $status[0] }}
                        </span>
                    </strong>
                </div>
            </div>

            {{-- اطلاعات مشتری --}}
            <div class="invoice-section">
                <div class="section-heading">
                    <span class="section-icon">
                        <i class="fa fa-user"></i>
                    </span>
                    اطلاعات مشتری
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <span>نام و نام خانوادگی</span>
                        <strong>{{ $customer->name ?? '-' }}</strong>
                    </div>

                    <div class="info-item">
                        <span>شماره موبایل</span>
                        <strong>{{ $customer->mobile ?? '-' }}</strong>
                    </div>

                    <div class="info-item">
                        <span>ایمیل</span>
                        <strong>{{ $customer->email ?? '-' }}</strong>
                    </div>
                </div>
            </div>

            {{-- اطلاعات سالن --}}
            <div class="invoice-section">
                <div class="section-heading">
                    <span class="section-icon">
                        <i class="fa fa-building"></i>
                    </span>
                    اطلاعات سالن و آرایشگر
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <span>نام سالن</span>
                        <strong>{{ $reservation->organ->name ?? '-' }}</strong>
                    </div>

                    <div class="info-item">
                        <span>آرایشگر</span>
                        <strong>{{ $reservation->operator->name ?? '-' }}</strong>
                    </div>

                    <div class="info-item full-width">
                        <span>آدرس سالن</span>
                        <strong>{{ $reservation->organ->address ?? '-' }}</strong>
                    </div>
                </div>
            </div>

            {{-- اطلاعات نوبت --}}
            <div class="invoice-section">
                <div class="section-heading">
                    <span class="section-icon">
                        <i class="fa fa-calendar-check"></i>
                    </span>
                    اطلاعات نوبت
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <span>تاریخ مراجعه</span>
                        <strong>{{ $jalaliDate }}</strong>
                    </div>

                    <div class="info-item">
                        <span>ساعت شروع</span>
                        <strong>{{ $reservation->start_at?->format('H:i') ?? '-' }}</strong>
                    </div>

                    <div class="info-item">
                        <span>ساعت پایان</span>
                        <strong>{{ $reservation->end_at?->format('H:i') ?? '-' }}</strong>
                    </div>
                </div>
            </div>

            {{-- خدمت --}}
            <div class="invoice-section">
                <div class="section-heading">
                    <span class="section-icon">
                        <i class="fa fa-scissors"></i>
                    </span>
                    خدمت انتخاب‌شده
                </div>

                <div class="service-box">
                    <div>
                        <span>عنوان خدمت</span>
                        <strong>
                            {{ $service->organService->service->name ?? '-' }}
                        </strong>
                    </div>

                    <div class="service-price">
                        <span>مبلغ نهایی</span>
                        <strong>
                            {{ number_format($reservation->total_price ?? 0) }}
                            <small>تومان</small>
                        </strong>
                    </div>
                </div>
            </div>

            {{-- مبلغ کل --}}
            <div class="invoice-total">
                <div>
                    <span>مبلغ قابل پرداخت</span>
                    <small>مبلغ نهایی نوبت</small>
                </div>

                <div class="total-price">
                    {{ number_format($reservation->total_price ?? 0) }}
                    <span>تومان</span>
                </div>
            </div>
        </div>

        {{-- تصاویر قبل و بعد --}}
        <div class="invoice-card before-after-card no-print">

            <div class="section-heading mb-3">
                <span class="section-icon">
                    <i class="fa fa-images"></i>
                </span>
                تصاویر قبل و بعد از خدمت
            </div>

            <form action="{{ route('customers.reservations.images.upload', [$customer->id, $reservation->id]) }}"
                method="POST" enctype="multipart/form-data">

                @csrf

                <div class="row g-4">

                    {{-- تصویر قبل --}}
                    <div class="col-md-6">
                        <div class="before-after-item">

                            <h6 class="fw-bold mb-3">
                                <i class="fa fa-arrow-right text-muted ms-1"></i>
                                Before - قبل از خدمت
                            </h6>

                            <div class="image-preview">
                                @if($reservation->before_image)
                                    <img src="{{ asset($reservation->before_image) }}" id="beforePreview" alt="Before">
                                @else
                                    <div class="empty-image" id="beforeEmpty">
                                        <i class="fa fa-image"></i>
                                        <span>تصویری ثبت نشده است</span>
                                    </div>
                                    <img id="beforePreview" class="d-none" alt="Before">
                                @endif
                            </div>

                            <label class="btn btn-outline-primary rounded-3 w-100 mt-3">
                                <i class="fa fa-upload ms-1"></i>
                                انتخاب تصویر قبل
                                <input type="file" name="before_image" accept="image/*" class="d-none"
                                    onchange="previewImage(this, 'beforePreview', 'beforeEmpty')">
                            </label>

                            @error('before_image')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>
                    </div>

                    {{-- تصویر بعد --}}
                    <div class="col-md-6">
                        <div class="before-after-item">

                            <h6 class="fw-bold mb-3">
                                <i class="fa fa-arrow-left text-success ms-1"></i>
                                After - بعد از خدمت
                            </h6>

                            <div class="image-preview">
                                @if($reservation->after_image)
                                    <img src="{{ asset($reservation->after_image) }}" id="afterPreview" alt="After">
                                @else
                                    <div class="empty-image" id="afterEmpty">
                                        <i class="fa fa-image"></i>
                                        <span>تصویری ثبت نشده است</span>
                                    </div>
                                    <img id="afterPreview" class="d-none" alt="After">
                                @endif
                            </div>

                            <label class="btn btn-outline-success rounded-3 w-100 mt-3">
                                <i class="fa fa-upload ms-1"></i>
                                انتخاب تصویر بعد
                                <input type="file" name="after_image" accept="image/*" class="d-none"
                                    onchange="previewImage(this, 'afterPreview', 'afterEmpty')">
                            </label>

                            @error('after_image')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>
                    </div>

                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary rounded-3 px-4">
                        <i class="fa fa-save ms-1"></i>
                        ذخیره تصاویر
                    </button>
                </div>

            </form>
        </div>
    </div>

    <style>
        .invoice-page {
            padding-bottom: 20px;
        }

        .invoice-card {
            max-width: 1000px;
            margin: 0 auto 20px;
            padding: 25px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, .05);
            color: #252536;
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .invoice-brand {
            font-size: 24px;
            font-weight: 900;
            letter-spacing: 3px;
            color: #6d3358;
        }

        .invoice-brand-subtitle {
            font-size: 9px;
            letter-spacing: 2px;
            color: #999;
        }

        .invoice-title {
            font-size: 21px;
            font-weight: 800;
        }

        .invoice-number {
            font-size: 11px;
            color: #888;
            margin-top: 5px;
        }

        .invoice-accent {
            height: 3px;
            border-radius: 10px;
            background: linear-gradient(90deg, #6d3358, #c79493);
            margin: 16px 0;
        }

        .invoice-meta {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            background: #faf7f9;
            border: 1px solid #f0e7ed;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 18px;
        }

        .invoice-meta div,
        .info-item,
        .service-box>div {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .invoice-meta span,
        .info-item span,
        .service-box span {
            color: #888;
            font-size: 11px;
        }

        .invoice-meta strong,
        .info-item strong,
        .service-box strong {
            font-size: 12px;
            font-weight: 700;
        }

        .invoice-section {
            margin-bottom: 17px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 10px;
            color: #35303a;
        }

        .section-icon {
            width: 29px;
            height: 29px;
            border-radius: 8px;
            background: #f7eef3;
            color: #6d3358;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            padding: 14px 16px;
            border: 1px solid #eee9ed;
            border-radius: 10px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .service-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 14px 16px;
            border: 1px solid #eee9ed;
            border-radius: 10px;
            background: #fdfcfd;
        }

        .service-price {
            text-align: left;
        }

        .service-price strong {
            color: #6d3358;
            font-size: 15px;
        }

        .service-price small {
            font-size: 10px;
            font-weight: 500;
        }

        .invoice-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            background: #6d3358;
            color: #fff;
            border-radius: 10px;
            padding: 16px 20px;
            margin-top: 20px;
        }

        .invoice-total>div:first-child {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .invoice-total small {
            color: rgba(255, 255, 255, .7);
            font-size: 11px;
        }

        .total-price {
            font-size: 21px;
            font-weight: 900;
            white-space: nowrap;
        }

        .total-price span {
            font-size: 11px;
            font-weight: 500;
        }

        .invoice-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            border-top: 1px dashed #ddd;
            margin-top: 18px;
            padding-top: 13px;
        }

        .footer-message {
            font-size: 11px;
            color: #888;
        }

        .footer-message i {
            color: #6d3358;
            margin-left: 5px;
        }

        .footer-brand {
            color: #6d3358;
            font-weight: 900;
            letter-spacing: 2px;
        }

        @media(max-width: 768px) {
            .invoice-card {
                padding: 20px;
            }

            .invoice-meta,
            .info-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .invoice-header {
                align-items: flex-start;
            }

            .invoice-title {
                font-size: 19px;
            }
        }

        @media(max-width: 480px) {

            .invoice-meta,
            .info-grid {
                grid-template-columns: 1fr;
            }

            .invoice-header {
                flex-direction: column;
            }

            .service-box,
            .invoice-total {
                align-items: flex-start;
                flex-direction: column;
            }

            .service-price {
                text-align: right;
            }
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 10mm;
            }

            html,
            body {
                width: 100%;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
            }

            body * {
                visibility: hidden !important;
            }

            #invoice,
            #invoice * {
                visibility: visible !important;
            }

            #invoice {
                position: absolute;
                top: 0;
                right: 0;
                width: 100%;
                max-width: none;
                margin: 0 !important;
                padding: 0 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                color: #252536 !important;
            }

            #invoice .invoice-section {
                margin-bottom: 13px;
            }

            #invoice .invoice-meta {
                margin-bottom: 15px;
            }

            #invoice .invoice-total {
                margin-top: 15px;
            }

            #invoice .invoice-accent {
                margin: 12px 0;
            }

            #invoice .invoice-footer {
                margin-top: 15px;
                padding-top: 10px;
            }

            #invoice .invoice-total,
            #invoice .invoice-accent,
            #invoice .section-icon,
            #invoice .invoice-meta,
            #invoice .badge {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            #invoice .invoice-section,
            #invoice .invoice-meta,
            #invoice .service-box,
            #invoice .invoice-total {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }

        .before-after-card {
            margin-top: 20px;
        }

        .before-after-item {
            border: 1px solid #eee9ed;
            border-radius: 12px;
            padding: 16px;
            height: 100%;
        }

        .before-after-item h6 {
            font-size: 13px;
            color: #35303a;
        }

        .image-preview {
            width: 100%;
            height: 280px;
            background: #faf7f9;
            border: 1px dashed #d9cbd3;
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .image-preview img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .empty-image {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            color: #aaa;
            font-size: 12px;
        }

        .empty-image i {
            font-size: 40px;
        }

        @media(max-width: 576px) {
            .image-preview {
                height: 220px;
            }
        }
    </style>
    <script>
        <script>
            function previewImage(input, previewId, emptyId) {
            if (!input.files || !input.files[0]) return;

            const preview = document.getElementById(previewId);
            const empty = document.getElementById(emptyId);

            preview.src = URL.createObjectURL(input.files[0]);
            preview.classList.remove('d-none');

            if (empty) {
                empty.classList.add('d-none');
            }
        }
    </script>
    </script>
@endsection