@extends('dashboard.layout.master')

@section('onvan')
    جزئیات نوبت
@endsection

@section('title')
    <title>مدیریت نوبت #{{ $reservation->id }}</title>
@endsection

@section('body')
    @php
        $statuses = [
            'pending' => 'در انتظار پرداخت',
            'paid' => 'پرداخت شده',
            'canceled' => 'لغو شده',
            'done' => 'انجام شده',
        ];

        $statusColors = [
            'pending' => '#f59e0b',
            'paid' => '#10b981',
            'canceled' => '#ef4444',
            'done' => '#6366f1',
        ];

        $currentStatus = $reservation->status ?? 'pending';
        $statusColor = $statusColors[$currentStatus] ?? '#64748b';

        $startAt = $reservation->start_at
            ? \Carbon\Carbon::parse($reservation->start_at)->format('Y-m-d\TH:i')
            : '';

        $endAt = $reservation->end_at
            ? \Carbon\Carbon::parse($reservation->end_at)->format('Y-m-d\TH:i')
            : '';
    @endphp

    <style>
        .reservation-page {
            --rp-bg: #f5f6fa;
            --rp-card: #ffffff;
            --rp-text: #1e293b;
            --rp-muted: #8993a5;
            --rp-border: #e9edf3;
            --rp-primary: #6366f1;
            --rp-radius: 20px;

            padding: 25px;
            color: var(--rp-text);
            direction: rtl;
            font-family: inherit;
        }

        .reservation-page * {
            box-sizing: border-box;
        }

        .rp-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .rp-header-title {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .rp-header-icon {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            background: #eeefff;
            color: var(--rp-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .rp-header-title h2 {
            margin: 0 0 6px;
            font-size: 23px;
            font-weight: 800;
        }

        .rp-header-title p {
            margin: 0;
            color: var(--rp-muted);
            font-size: 13px;
        }

        .rp-back-btn {
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: white;
            color: #475569;
            border: 1px solid var(--rp-border);
            border-radius: 12px;
            padding: 11px 17px;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .rp-back-btn:hover {
            background: #f8fafc;
            color: #1e293b;
            transform: translateY(-1px);
        }

        .rp-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            gap: 20px;
            align-items: start;
        }

        .rp-main,
        .rp-sidebar {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .rp-card {
            background: var(--rp-card);
            border: 1px solid var(--rp-border);
            border-radius: var(--rp-radius);
            padding: 24px;
            box-shadow: 0 5px 20px rgba(30, 41, 59, .025);
        }

        .rp-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 22px;
        }

        .rp-card-heading {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .rp-card-heading h3 {
            font-size: 16px;
            margin: 0;
            font-weight: 800;
        }

        .rp-card-heading p {
            color: var(--rp-muted);
            font-size: 12px;
            margin: 5px 0 0;
        }

        .rp-section-icon {
            width: 40px;
            height: 40px;
            border-radius: 13px;
            background: #f1f2ff;
            color: var(--rp-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        /* اطلاعات نوبت */

        .rp-booking-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--rp-border);
            margin-bottom: 20px;
        }

        .rp-tracking-label {
            font-size: 12px;
            color: var(--rp-muted);
            margin-bottom: 7px;
        }

        .rp-tracking-code {
            direction: ltr;
            font-weight: 900;
            font-size: 22px;
            letter-spacing: 1px;
            color: #27334b;
        }

        .rp-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border-radius: 10px;
            padding: 9px 12px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
            color: {{ $statusColor }};
            background: {{ $statusColor }}14;
        }

        .rp-status-dot {
            width: 7px;
            height: 7px;
            background: {{ $statusColor }};
            border-radius: 50%;
        }

        .rp-info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .rp-info-item {
            padding: 15px;
            border-radius: 14px;
            background: #f8f9fc;
            border: 1px solid #f0f2f6;
            min-width: 0;
        }

        .rp-info-label {
            display: flex;
            align-items: center;
            gap: 7px;
            color: var(--rp-muted);
            font-size: 11px;
            margin-bottom: 9px;
        }

        .rp-info-value {
            font-size: 14px;
            font-weight: 800;
            color: #29354b;
            overflow-wrap: anywhere;
        }

        /* خدمات */

        .rp-services {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .rp-service-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 15px;
            border: 1px solid var(--rp-border);
            border-radius: 13px;
            transition: .2s;
        }

        .rp-service-item:hover {
            border-color: #d7d9ff;
            background: #fafaff;
        }

        .rp-service-name {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 700;
        }

        .rp-service-number {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #f1f2ff;
            color: var(--rp-primary);
            font-size: 12px;
            flex-shrink: 0;
        }

        .rp-service-label {
            font-size: 11px;
            color: #94a3b8;
        }

        /* فرم */

        .rp-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .rp-field {
            min-width: 0;
        }

        .rp-field-full {
            grid-column: 1 / -1;
        }

        .rp-field label {
            display: block;
            font-size: 12px;
            font-weight: 800;
            color: #475569;
            margin-bottom: 9px;
        }

        .rp-input-wrap {
            position: relative;
        }

        .rp-input {
            width: 100%;
            min-height: 46px;
            border: 1px solid #e5e9f0;
            background: #fbfcfe;
            border-radius: 12px;
            outline: none;
            padding: 12px 14px;
            font-size: 13px;
            color: #27334b;
            transition: .2s;
            font-family: inherit;
        }

        .rp-input:focus {
            border-color: #9295ff;
            background: white;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .08);
        }

        .rp-input[type="datetime-local"] {
            direction: ltr;
            text-align: left;
        }

        .rp-input[type="number"] {
            direction: ltr;
            text-align: left;
        }

        select.rp-input {
            cursor: pointer;
        }

        .rp-input-hint {
            font-size: 10px;
            color: #9aa4b2;
            margin-top: 7px;
        }

        .rp-input-unit {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 11px;
            color: #94a3b8;
            pointer-events: none;
        }

        .rp-input.has-unit {
            padding-left: 45px;
        }

        .rp-price-box {
            background: #f8f9fc;
            border: 1px solid #edf0f5;
            border-radius: 15px;
            padding: 18px;
        }

        .rp-price-box label {
            color: #475569;
        }

        .rp-save-btn {
            border: none;
            outline: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            min-height: 48px;
            border-radius: 13px;
            background: #6366f1;
            color: white;
            font-family: inherit;
            font-weight: 800;
            font-size: 13px;
            transition: .2s;
            box-shadow: 0 5px 12px rgba(99, 102, 241, .15);
        }

        .rp-save-btn:hover {
            background: #5558df;
            transform: translateY(-1px);
            box-shadow: 0 7px 17px rgba(99, 102, 241, .2);
        }

        /* سایدبار */

        .rp-customer-avatar {
            width: 65px;
            height: 65px;
            border-radius: 20px;
            background: linear-gradient(135deg, #e8e9ff, #f1e9ff);
            color: #6865dd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            font-weight: 900;
            margin-bottom: 15px;
        }

        .rp-customer-name {
            font-size: 17px;
            font-weight: 900;
            margin-bottom: 7px;
            color: #27334b;
        }

        .rp-customer-phone {
            direction: ltr;
            text-align: right;
            font-size: 13px;
            color: #8993a5;
        }

        .rp-side-divider {
            height: 1px;
            background: var(--rp-border);
            margin: 20px 0;
        }

        .rp-side-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 15px;
        }

        .rp-side-row:last-child {
            margin-bottom: 0;
        }

        .rp-side-label {
            font-size: 12px;
            color: var(--rp-muted);
        }

        .rp-side-value {
            font-size: 12px;
            font-weight: 800;
            color: #334155;
            text-align: left;
        }

        .rp-price-summary {
            background: #f7f8ff;
            border: 1px solid #ececff;
            border-radius: 16px;
            padding: 17px;
        }

        .rp-price-summary-title {
            font-size: 11px;
            color: #8a8cae;
            margin-bottom: 8px;
        }

        .rp-price-summary-value {
            font-size: 22px;
            font-weight: 900;
            color: #5558d9;
        }

        .rp-price-summary-unit {
            font-size: 11px;
            color: #888bb4;
            margin-right: 4px;
        }

        .rp-delete-card {
            border: 1px solid #fee2e2;
            background: #fffafa;
        }

        .rp-delete-title {
            font-size: 14px;
            font-weight: 900;
            color: #b91c1c;
            margin-bottom: 8px;
        }

        .rp-delete-description {
            font-size: 11px;
            line-height: 1.9;
            color: #9b6b6b;
            margin-bottom: 16px;
        }

        .rp-delete-btn {
            width: 100%;
            min-height: 43px;
            border-radius: 12px;
            border: 1px solid #fecaca;
            background: white;
            color: #dc2626;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
            font-weight: 800;
            transition: .2s;
        }

        .rp-delete-btn:hover {
            background: #dc2626;
            color: white;
            border-color: #dc2626;
        }

        /* پیام‌ها */

        .rp-alert {
            padding: 14px 17px;
            border-radius: 13px;
            margin-bottom: 20px;
            font-size: 13px;
            font-weight: 700;
        }

        .rp-alert-success {
            background: #ecfdf5;
            border: 1px solid #bbf7d0;
            color: #15803d;
        }

        .rp-alert-danger {
            background: #fff1f2;
            border: 1px solid #fecdd3;
            color: #be123c;
        }

        .rp-alert ul {
            padding-right: 20px;
            margin: 8px 0 0;
        }

        @media(max-width: 1100px) {
            .rp-grid {
                grid-template-columns: minmax(0, 1fr) 290px;
            }
        }

        @media(max-width: 900px) {
            .rp-grid {
                grid-template-columns: 1fr;
            }

            .rp-sidebar {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                align-items: start;
            }
        }

        @media(max-width: 600px) {
            .reservation-page {
                padding: 12px;
            }

            .rp-card {
                padding: 17px;
                border-radius: 17px;
            }

            .rp-header-title h2 {
                font-size: 19px;
            }

            .rp-header-icon {
                width: 45px;
                height: 45px;
            }

            .rp-header {
                align-items: flex-start;
            }

            .rp-back-btn {
                width: 100%;
                justify-content: center;
            }

            .rp-info-grid,
            .rp-form-grid,
            .rp-sidebar {
                grid-template-columns: 1fr;
            }

            .rp-field-full {
                grid-column: auto;
            }

            .rp-booking-top {
                flex-direction: column;
            }
        }
    </style>

    <div class="reservation-page">

        {{-- Header --}}
        <div class="rp-header">
            <div class="rp-header-title">
                <div class="rp-header-icon">
                    ♧
                </div>

                <div>
                    <h2>جزئیات نوبت</h2>
                    <p>مشاهده و مدیریت اطلاعات رزرو مشتری</p>
                </div>
            </div>

            <a href="{{ route('customers.index') }}" class="rp-back-btn">
                <span>←</span>
                بازگشت به لیست نوبت‌ها
            </a>
        </div>

        {{-- Alerts --}}
        @if(session('success'))
            <div class="rp-alert rp-alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if(session('fail'))
            <div class="rp-alert rp-alert-danger">
                {{ session('fail') }}
            </div>
        @endif

        @if($errors->any())
            <div class="rp-alert rp-alert-danger">
                اطلاعات وارد شده معتبر نیست:
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rp-grid">

            {{-- Main --}}
            <div class="rp-main">

                {{-- Reservation Information --}}
                <div class="rp-card">

                    <div class="rp-card-header">
                        <div class="rp-card-heading">
                            <div class="rp-section-icon">▣</div>
                            <div>
                                <h3>اطلاعات رزرو</h3>
                                <p>مشخصات اصلی نوبت ثبت شده</p>
                            </div>
                        </div>
                    </div>

                    <div class="rp-info-grid">

                        <div class="rp-info-item">
                            <div class="rp-info-label">♙ مشتری</div>
                            <div class="rp-info-value">
                                {{ $reservation->costumer->name ?? 'نامشخص' }}
                            </div>
                        </div>

                        <div class="rp-info-item">
                            <div class="rp-info-label">☎ شماره تماس</div>
                            <div class="rp-info-value">
                                {{ $reservation->costumer->mobile ?? $reservation->costumer->phone ?? 'ثبت نشده' }}
                            </div>
                        </div>

                        <div class="rp-info-item">
                            <div class="rp-info-label">♧ سالن</div>
                            <div class="rp-info-value">
                                {{ $reservation->organ->name ?? 'نامشخص' }}
                            </div>
                        </div>

                        <div class="rp-info-item">
                            <div class="rp-info-label">♙ آرایشگر</div>
                            <div class="rp-info-value">
                                {{ $reservation->operator->name ?? 'نامشخص' }}
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Services --}}
                <div class="rp-card">

                    <div class="rp-card-header">
                        <div class="rp-card-heading">
                            <div class="rp-section-icon">✧</div>
                            <div>
                                <h3>خدمات رزرو شده</h3>
                                <p>خدماتی که برای این نوبت ثبت شده‌اند</p>
                            </div>
                        </div>

                        <span class="rp-service-label">
                            {{ $reservation->services->count() }} خدمت
                        </span>
                    </div>

                    <div class="rp-services">
                        @forelse($reservation->services as $service)
                            <div class="rp-service-item">
                                <div class="rp-service-name">
                                    <span class="rp-service-number">
                                        {{ $loop->iteration }}
                                    </span>

                                    {{ $service->organService->service->name ?? 'خدمت حذف شده' }}
                                </div>
                            </div>
                        @empty
                            <div style="text-align:center;padding:20px;color:#94a3b8;font-size:13px">
                                هیچ خدماتی برای این نوبت ثبت نشده است.
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Edit Form --}}
                <div class="rp-card">

                    <div class="rp-card-header">
                        <div class="rp-card-heading">
                            <div class="rp-section-icon">✎</div>
                            <div>
                                <h3>ویرایش نوبت</h3>
                                <p>تغییر زمان، وضعیت و قیمت رزرو</p>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('customers.reservation.update', $reservation->id) }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        <div class="rp-form-grid">

                            {{-- Start --}}
                            <div class="rp-field">
                                <label for="start_at">زمان شروع</label>
                                <input
                                    type="datetime-local"
                                    id="start_at"
                                    name="start_at"
                                    class="rp-input"
                                    value="{{ old('start_at', $startAt) }}"
                                    required
                                >
                            </div>

                            {{-- End --}}
                            <div class="rp-field">
                                <label for="end_at">زمان پایان</label>
                                <input
                                    type="datetime-local"
                                    id="end_at"
                                    name="end_at"
                                    class="rp-input"
                                    value="{{ old('end_at', $endAt) }}"
                                    required
                                >
                            </div>

                            {{-- Status --}}
                            <div class="rp-field rp-field-full">
                                <label for="status">وضعیت نوبت</label>
                                <select id="status" name="status" class="rp-input" required>
                                    @foreach($statuses as $key => $label)
                                        <option value="{{ $key }}"
                                            {{ old('status', $reservation->status) == $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Total price --}}
                            <div class="rp-field">
                                <div class="rp-price-box">
                                    <label for="total_price">مبلغ مورد تایید مدیر سالن</label>

                                    <div class="rp-input-wrap">
                                        <input
                                            type="text"
                                            inputmode="numeric"
                                            id="total_price"
                                            name="total_price"
                                            class="rp-input has-unit price-input"
                                            value="{{ old('total_price', $reservation->total_price ?? 0) }}"
                                            required
                                        >
                                        <span class="rp-input-unit">تومان</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Operator price --}}
                            <div class="rp-field">
                                <div class="rp-price-box">
                                    <label for="oprator_price">مبلغ پیشنهادی ارایشگر</label>

                                    <div class="rp-input-wrap">
                                        <input
                                            type="text"
                                            inputmode="numeric"
                                            id="oprator_price"
                                            name="oprator_price"
                                            class="rp-input has-unit price-input"
                                            value="{{ old('oprator_price', $reservation->oprator_price ?? 0) }}"
                                        >
                                        <span class="rp-input-unit">تومان</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Submit --}}
                            <div class="rp-field rp-field-full">
                                <button type="submit" class="rp-save-btn">
                                    ✓
                                    ذخیره تغییرات نوبت
                                </button>
                            </div>

                        </div>
                    </form>
                </div>

            </div>

            {{-- Sidebar --}}
            <div class="rp-sidebar">

                {{-- Customer card --}}
                <div class="rp-card">

                    <div class="rp-customer-avatar">
                        {{ mb_substr($reservation->costumer->name ?? 'م', 0, 1) }}
                    </div>

                    <div class="rp-customer-name">
                        {{ $reservation->costumer->name ?? 'مشتری نامشخص' }}
                    </div>

                    <div class="rp-customer-phone">
                        {{ $reservation->costumer->mobile ?? $reservation->costumer->phone ?? 'شماره تماس ثبت نشده' }}
                    </div>

                    <div class="rp-side-divider"></div>

                    <div class="rp-side-row">
                        <span class="rp-side-label">شناسه رزرو</span>
                        <span class="rp-side-value">#{{ $reservation->id }}</span>
                    </div>

                    <div class="rp-side-row">
                        <span class="rp-side-label">کد پیگیری</span>
                        <span class="rp-side-value">{{ $reservation->tracking_code }}</span>
                    </div>

                    <div class="rp-side-row">
                        <span class="rp-side-label">تعداد خدمات</span>
                        <span class="rp-side-value">{{ $reservation->services->count() }} خدمت</span>
                    </div>

                    <div class="rp-side-row">
                        <span class="rp-side-label">وضعیت</span>
                        <span class="rp-side-value" style="color:{{ $statusColor }}">
                            {{ $statuses[$currentStatus] ?? $currentStatus }}
                        </span>
                    </div>

                    <div class="rp-side-divider"></div>

                    <div class="rp-price-summary">
                        <div class="rp-price-summary-title">
                            مبلغ کل رزرو
                        </div>

                        <div class="rp-price-summary-value">
                            {{ number_format($reservation->total_price ?? 0) }}
                            <span class="rp-price-summary-unit">تومان</span>
                        </div>
                    </div>

                </div>

                {{-- Salon / Operator --}}
                <div class="rp-card">

                    <div class="rp-card-header">
                        <div class="rp-card-heading">
                            <div class="rp-section-icon">♧</div>
                            <div>
                                <h3>اطلاعات سالن</h3>
                            </div>
                        </div>
                    </div>

                    <div class="rp-side-row">
                        <span class="rp-side-label">نام سالن</span>
                        <span class="rp-side-value">
                            {{ $reservation->organ->name ?? 'نامشخص' }}
                        </span>
                    </div>

                    <div class="rp-side-row">
                        <span class="rp-side-label">آرایشگر</span>
                        <span class="rp-side-value">
                            {{ $reservation->operator->name ?? 'نامشخص' }}
                        </span>
                    </div>

                    <div class="rp-side-row">
                        <span class="rp-side-label">سهم آرایشگر</span>
                        <span class="rp-side-value">
                            {{ number_format($reservation->oprator_price ?? 0) }} تومان
                        </span>
                    </div>

                </div>

                {{-- Delete --}}
                <div class="rp-card rp-delete-card">

                    <div class="rp-delete-title">
                        حذف نوبت
                    </div>

                    <div class="rp-delete-description">
                        با حذف این نوبت، رزرو از سیستم حذف خواهد شد.
                        این عملیات ممکن است قابل بازگشت نباشد.
                    </div>

                    <form
                        action="{{ route('customers.reservation.delete', $reservation->id) }}"
                        method="POST"
                        onsubmit="return confirm('آیا مطمئن هستید که می‌خواهید این نوبت را حذف کنید؟');"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="rp-delete-btn">
                            ✕ حذف این نوبت
                        </button>
                    </form>

                </div>

            </div>

        </div>
    </div>

    <script>
        // فرمت اعداد قیمت
        document.querySelectorAll('.price-input').forEach(input => {
            input.addEventListener('input', function () {
                let value = this.value.replace(/[^\d]/g, '');

                if (value) {
                    this.value = Number(value).toLocaleString('en-US');
                } else {
                    this.value = '';
                }
            });
        });

        // قبل از ارسال فرم، کاماهای قیمت حذف شوند
        document.querySelectorAll('.price-input').forEach(input => {
            input.closest('form').addEventListener('submit', function () {
                input.value = input.value.replace(/,/g, '');
            });
        });
    </script>
@endsection
