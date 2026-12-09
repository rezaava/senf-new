
@extends('web.layouts.master')

@section('head')
    <style>
        .history-detail {
            max-width: 750px;
            margin: 30px auto;
            padding: 20px 15px 100px;
            color: #333;
        }

        .invoice {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, .04);
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding-bottom: 25px;
            margin-bottom: 25px;
            border-bottom: 2px dashed #eee;
        }

        .invoice-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .invoice-icon {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            background: #f8eeee;
            color: #C79493;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .invoice-brand h4 {
            font-size: 18px;
            font-weight: 800;
            margin: 0 0 5px;
        }

        .invoice-brand p {
            margin: 0;
            font-size: 12px;
            color: #999;
        }

        .invoice-label {
            color: #C79493;
            font-weight: 700;
            font-size: 14px;
            background: #fbf3f3;
            padding: 8px 15px;
            border-radius: 30px;
        }

        .invoice-section {
            margin-bottom: 25px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 18px;
            color: #333;
        }

        .section-title i {
            color: #C79493;
            font-size: 17px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .info-box {
            background: #fafafa;
            border: 1px solid #f1f1f1;
            border-radius: 12px;
            padding: 13px;
            min-width: 0;
        }

        .info-label {
            display: block;
            font-size: 11px;
            color: #999;
            margin-bottom: 7px;
        }

        .info-value {
            display: block;
            font-size: 13px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .detail-status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-paid,
        .status-done {
            background: #e7f7ed;
            color: #198754;
        }

        .status-pending {
            background: #fff4dc;
            color: #b78103;
        }

        .status-canceled {
            background: #fde8e8;
            color: #dc3545;
        }

        .tracking-box {
            background: #fbf3f3;
            border: 1px dashed #d9aaaa;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            margin-bottom: 25px;
        }

        .tracking-box span {
            display: block;
            font-size: 11px;
            color: #999;
            margin-bottom: 8px;
        }

        .tracking-code {
            direction: ltr;
            display: block;
            color: #C79493;
            font-weight: 800;
            font-size: 19px;
            letter-spacing: 1px;
        }

        .service-list {
            border: 1px solid #eee;
            border-radius: 12px;
            overflow: hidden;
        }

        .service-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 14px;
            border-bottom: 1px solid #f1f1f1;
            font-size: 13px;
        }

        .service-item:last-child {
            border-bottom: none;
        }

        .service-item i {
            color: #C79493;
            margin-left: 6px;
        }

        .empty-services {
            padding: 18px;
            text-align: center;
            color: #999;
            font-size: 13px;
        }

        .price-box {
            background: #fafafa;
            border: 1px solid #eee;
            border-radius: 14px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .price-box span:first-child {
            font-size: 13px;
            color: #777;
        }

        .price-value {
            color: #C79493;
            font-size: 20px;
            font-weight: 800;
        }

        .invoice-footer {
            text-align: center;
            border-top: 2px dashed #eee;
            padding-top: 20px;
            margin-top: 30px;
            color: #999;
            font-size: 11px;
            line-height: 2;
        }

        .invoice-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        .print-btn {
            border: none;
            background: #C79493;
            color: #fff;
            border-radius: 12px;
            padding: 12px 25px;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .print-btn:hover {
            background: #ad7776;
            color: #fff;
        }

        .back-btn {
            background: #f3f3f3;
            color: #555;
            border-radius: 12px;
            padding: 12px 20px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        @media(max-width: 576px) {
            .history-detail {
                margin: 10px auto;
                padding: 10px 10px 50px;
            }

            .invoice {
                padding: 18px 14px;
                border-radius: 14px;
            }

            .invoice-header {
                align-items: flex-start;
            }

            .invoice-label {
                font-size: 11px;
                padding: 7px 10px;
            }

            .invoice-brand h4 {
                font-size: 15px;
            }

            .info-grid {
                gap: 8px;
            }

            .info-box {
                padding: 10px;
            }

            .info-value {
                font-size: 12px;
            }

            .price-value {
                font-size: 17px;
            }
        }

        @media print {
            @page {
                size: A4;
                margin: 15mm;
            }

            body {
                background: #fff !important;
            }

            body * {
                visibility: hidden !important;
            }

            .invoice,
            .invoice * {
                visibility: visible !important;
            }

            .history-detail {
                max-width: 100%;
                margin: 0;
                padding: 0;
            }

            .invoice {
                position: absolute;
                top: 0;
                right: 0;
                left: 0;
                width: 100%;
                border: none;
                box-shadow: none;
                padding: 0;
            }

            .invoice-actions {
                display: none !important;
            }

            .info-box,
            .price-box,
            .tracking-box,
            .invoice-label {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
@endsection

@section('content')
    <div class="history-detail">

        <div class="invoice">

            {{-- سربرگ فاکتور --}}
            <div class="invoice-header">
                <div class="invoice-brand">
                    <div class="invoice-icon">
                        <i class="bi bi-receipt"></i>
                    </div>

                    <div>
                        <h4>فاکتور نوبت</h4>
                        <p>جزئیات و اطلاعات رزرو شما</p>
                    </div>
                </div>

                <span class="invoice-label">
                    فاکتور رزرو
                </span>
            </div>

            {{-- کد پیگیری --}}
            <div class="tracking-box">
                <span>کد پیگیری نوبت</span>
                <strong class="tracking-code">
                    {{ $reservation->tracking_code }}
                </strong>
            </div>

            {{-- اطلاعات سالن --}}
            <div class="invoice-section">
                <div class="section-title">
                    <i class="bi bi-shop"></i>
                    اطلاعات سالن و آرایشگر
                </div>

                <div class="info-grid">
                    <div class="info-box">
                        <span class="info-label">نام سالن</span>
                        <span class="info-value">
                            {{ $reservation->organ->name ?? '-' }}
                        </span>
                    </div>

                    <div class="info-box">
                        <span class="info-label">آرایشگر</span>
                        <span class="info-value">
                            {{ $reservation->operator->name ?? '-' }}
                        </span>
                    </div>

                    <div class="info-box" style="grid-column: 1 / -1;">
                        <span class="info-label">آدرس سالن</span>
                        <span class="info-value">
                            {{ $reservation->organ->address ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- اطلاعات نوبت --}}
            <div class="invoice-section">
                <div class="section-title">
                    <i class="bi bi-calendar-check"></i>
                    اطلاعات نوبت
                </div>

                <div class="info-grid">
                    <div class="info-box">
                        <span class="info-label">تاریخ نوبت</span>
                        <span class="info-value">
                            {{ Jdate($reservation->start_at)->format('%d %B %Y') }}
                        </span>
                    </div>

                    <div class="info-box">
                        <span class="info-label">وضعیت نوبت</span>
                        <span class="info-value">
                            <span class="detail-status
                                @if ($reservation->status == 'paid') status-paid
                                @elseif($reservation->status == 'done') status-done
                                @elseif($reservation->status == 'pending') status-pending
                                @elseif($reservation->status == 'canceled') status-canceled
                                @else status-pending @endif">

                                @switch($reservation->status)
                                    @case('pending')
                                        در انتظار پرداخت
                                        @break

                                    @case('paid')
                                        تأیید شده
                                        @break

                                    @case('done')
                                        تکمیل شده
                                        @break

                                    @case('canceled')
                                        لغو شده
                                        @break

                                    @default
                                        نامشخص
                                @endswitch
                            </span>
                        </span>
                    </div>

                    <div class="info-box">
                        <span class="info-label">ساعت شروع</span>
                        <span class="info-value">
                            {{ Jdate($reservation->start_at)->format('H:i') }}
                        </span>
                    </div>

                    <div class="info-box">
                        <span class="info-label">ساعت پایان</span>
                        <span class="info-value">
                            {{ Jdate($reservation->end_at)->format('H:i') }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- خدمات --}}
            <div class="invoice-section">
                <div class="section-title">
                    <i class="bi bi-stars"></i>
                    خدمات رزرو شده
                </div>

                <div class="service-list">
                    @forelse($reservation->services as $item)
                        <div class="service-item">
                            <span>
                                <i class="bi bi-check-circle"></i>
                                {{ $item->organService->service->name ?? 'خدمت نامشخص' }}
                            </span>
                        </div>
                    @empty
                        <div class="empty-services">
                            خدمتی برای این نوبت ثبت نشده است.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- مبلغ --}}
            <div class="invoice-section">
                <div class="section-title">
                    <i class="bi bi-wallet2"></i>
                    اطلاعات مالی
                </div>

                <div class="price-box">
                    <span>مبلغ نوبت</span>

                    <strong class="price-value">
                        {{ number_format($reservation->total_price ?? 0) }}
                        تومان
                    </strong>
                </div>
            </div>

            {{-- فوتر --}}
            <div class="invoice-footer">
                این فاکتور شامل اطلاعات رزرو ثبت‌شده شماست.
                <br>
                لطفاً هنگام مراجعه، کد پیگیری نوبت را همراه داشته باشید.
            </div>

        </div>

        {{-- دکمه‌ها --}}
        <div class="invoice-actions">
            <a href="{{ route('beauty-history') }}" class="back-btn">
                <i class="bi bi-arrow-right"></i>
                بازگشت
            </a>

            <button type="button" class="print-btn" onclick="window.print()">
                <i class="bi bi-printer me-1"></i>
                چاپ فاکتور
            </button>
        </div>

    </div>
@endsection
