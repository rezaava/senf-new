@extends('web.layouts.master')

@section('head')
    <style>
        .history-detail {
            max-width: 650px;
            margin: auto;
            padding: 20px 15px 100px;
        }

        .detail-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
        }

        .detail-header a {
            color: #333;
            font-size: 20px;
        }

        .detail-header h5 {
            margin: 0;
            font-weight: 700;
        }

        .detail-card {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 15px;
        }

        .detail-title {
            font-weight: 700;
            font-size: 15px;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #eee;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .detail-row:last-child {
            margin-bottom: 0;
        }

        .detail-label {
            color: #888;
        }

        .detail-value {
            font-weight: 600;
            text-align: left;
        }

        .service-item {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 0;
            border-bottom: 1px solid #f1f1f1;
            font-size: 13px;
        }

        .service-item:last-child {
            border-bottom: none;
        }

        .detail-status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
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

        .tracking-code {
            direction: ltr;
            color: #C79493;
            font-weight: 700;
        }
    </style>
@endsection

@section('content')
    <div class="history-detail">

        <div class="detail-header">
            <a href="{{ route('beauty-history') }}">
                <i class="bi bi-arrow-right"></i>
            </a>
            <h5>جزئیات نوبت</h5>
        </div>

        {{-- اطلاعات سالن --}}
        <div class="detail-card">
            <div class="detail-title">
                <i class="bi bi-shop me-1"></i>
                اطلاعات سالن
            </div>

            <div class="detail-row">
                <span class="detail-label">نام سالن</span>
                <span class="detail-value">
                    {{ $reservation->organ->name ?? '-' }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">آدرس سالن</span>
                <span class="detail-value">
                    {{ $reservation->organ->address ?? '-' }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">آرایشگر</span>
                <span class="detail-value">
                    {{ $reservation->operator->name ?? '-' }}
                </span>
            </div>
        </div>

        {{-- اطلاعات نوبت --}}
        <div class="detail-card">
            <div class="detail-title">
                <i class="bi bi-calendar-check me-1"></i>
                اطلاعات نوبت
            </div>

            <div class="detail-row">
                <span class="detail-label">تاریخ</span>
                <span class="detail-value">
                    {{ Jdate($reservation->start_at)->format('%d %B %Y') }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">ساعت شروع</span>
                <span class="detail-value">
                    {{ Jdate($reservation->start_at)->format('H:i') }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">ساعت پایان</span>
                <span class="detail-value">
                    {{ Jdate($reservation->end_at)->format('H:i') }}
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">وضعیت نوبت</span>
                <span class="detail-value">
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

            <div class="detail-row">
                <span class="detail-label">کد پیگیری</span>
                <span class="detail-value tracking-code">
                    {{ $reservation->tracking_code }}
                </span>
            </div>
        </div>

        {{-- خدمات --}}
        <div class="detail-card">
            <div class="detail-title">
                <i class="bi bi-stars me-1"></i>
                خدمات نوبت
            </div>

            @forelse($reservation->services as $item)
                <div class="service-item">
                    <span>
                        {{ $item->organService->service->name ?? 'خدمت نامشخص' }}
                    </span>
                </div>
            @empty
                <div class="text-center text-muted py-2">
                    خدمتی برای این نوبت ثبت نشده است.
                </div>
            @endforelse
        </div>

        {{-- مبلغ --}}
        <div class="detail-card">
            <div class="detail-title">
                <i class="bi bi-wallet2 me-1"></i>
                اطلاعات مالی
            </div>

            <div class="detail-row">
                <span class="detail-label">مبلغ نوبت</span>
                <span class="detail-value">
                    {{ number_format($reservation->total_price ?? 0) }}
                    تومان
                </span>
            </div>
        </div>

    </div>
@endsection