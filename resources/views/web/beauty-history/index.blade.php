@extends('web.layouts.master')

@section('head')
    <style>
        .history-page {
            max-width: 650px;
            margin: auto;
            padding: 20px 15px 100px;
        }

        .history-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
        }

        .history-header a {
            color: #333;
            font-size: 20px;
        }

        .history-header h5 {
            margin: 0;
            font-weight: 700;
        }

        .history-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #fff;
            border: 1px solid #eee;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 12px;
            color: #333;
            text-decoration: none;
            transition: .2s;
        }

        .history-card:hover {
            border-color: #C79493;
            color: #333;
            transform: translateY(-2px);
        }

        .history-info h6 {
            font-weight: 700;
            margin-bottom: 8px;
        }

        .history-info p {
            font-size: 13px;
            color: #777;
            margin-bottom: 5px;
        }

        .history-date {
            font-size: 12px;
            color: #888;
        }

        .history-arrow {
            color: #C79493;
            font-size: 18px;
        }

        .history-empty {
            text-align: center;
            padding: 50px 20px;
            background: #fff;
            border-radius: 16px;
            color: #888;
        }

        .history-empty i {
            font-size: 45px;
            color: #C79493;
            display: block;
            margin-bottom: 15px;
        }

        .history-status {
            display: inline-block;
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 20px;
            margin-top: 5px;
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
    </style>
@endsection

@section('content')
    <div class="history-page">

        <div class="history-header">
            <a href="{{ route('profile') }}">
                <i class="bi bi-arrow-right"></i>
            </a>
            <h5>سوابق زیبایی</h5>
        </div>

        <div class="mb-3 text-muted" style="font-size: 13px;">
            تمام نوبت‌های ثبت‌شده شما
        </div>

        @forelse($reservations as $reservation)
            <a href="{{ route('beauty-history.show', $reservation->id) }}"
                class="history-card">

                <div class="history-info">
                    <h6>
                        {{ $reservation->organ->name ?? 'سالن نامشخص' }}
                    </h6>

                    <p>
                        <i class="bi bi-person"></i>
                        {{ $reservation->operator->name ?? 'آرایشگر نامشخص' }}
                    </p>

                    <p>
                        <i class="bi bi-calendar3"></i>
                        {{ Jdate($reservation->start_at)->format('%d %B %Y') }}
                    </p>

                    <span class="history-status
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
                </div>

                <div class="text-end">
                    <div class="history-date">
                        {{ Jdate($reservation->start_at)->format('H:i') }}
                    </div>

                    <div class="history-arrow mt-3">
                        <i class="bi bi-chevron-left"></i>
                    </div>
                </div>

            </a>
        @empty
            <div class="history-empty">
                <i class="bi bi-calendar-x"></i>
                <h6>هنوز سابقه‌ای ندارید</h6>
                <p class="mb-0">نوبت‌های ثبت‌شده شما در این قسمت نمایش داده می‌شوند.</p>
            </div>
        @endforelse

    </div>
@endsection