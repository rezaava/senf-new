
@extends('dashboard.layout.master')

@section('onvan')
    نوبت‌های مشتری
@endsection

@section('title')
    <title>نوبت‌های {{ $customer->name }}</title>
@endsection

@section('body')
    @php
        $statuses = [
            'pending' => ['در انتظار', 'warning'],
            'paid' => ['پرداخت شده', 'success'],
            'canceled' => ['لغو شده', 'danger'],
            'done' => ['انجام شده', 'primary'],
        ];
    @endphp

    <div class="col px-3">

        {{-- اطلاعات مشتری --}}
        <div class="row g-0 mt-4 p-4 rounded-4 shadow bg-white">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h5 class="mb-0">اطلاعات مشتری</h5>

                <a href="{{ route('customers.index') }}" class="btn btn-light rounded-3">
                    <i class="fa fa-arrow-right ms-1"></i>
                    بازگشت به مشتریان
                </a>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <small class="text-muted">نام مشتری</small>
                    <div class="fw-bold">{{ $customer->name ?? '-' }}</div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">شماره موبایل</small>
                    <div class="fw-bold">{{ $customer->mobile ?? '-' }}</div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">ایمیل</small>
                    <div class="fw-bold">{{ $customer->email ?? '-' }}</div>
                </div>
            </div>
        </div>

        {{-- نوبت‌های مشتری --}}
        <div class="row g-0 mt-4 p-3 rounded-4 shadow bg-white">
            <h5 class="mb-3">تاریخچه نوبت‌ها</h5>

            <div class="table-responsive">
                <table class="table text-center align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>کد پیگیری</th>
                            <th>سالن</th>
                            <th>آدرس سالن</th>
                            <th>آرایشگر</th>
                            <th>خدمات</th>
                            <th>تاریخ</th>
                            <th>ساعت</th>
                            <th>مبلغ</th>
                            <th>وضعیت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($reservations as $key => $reservation)
                            @php
                                $status = $statuses[$reservation->status] ?? ['نامشخص', 'secondary'];

                                $servicesText = $reservation->services
                                    ->map(fn($service) => $service->organService->service->name ?? '-')
                                    ->implode('، ');

                                $jalaliDate = $reservation->start_at
                                    ? \Morilog\Jalali\Jalalian::fromCarbon($reservation->start_at)->format('Y/m/d')
                                    : '-';
                            @endphp

                            <tr>
                                <td>{{ $key + 1 }}</td>

                                <td>{{ $reservation->tracking_code }}</td>

                                <td>{{ $reservation->organ->name ?? '-' }}</td>

                                <td style="min-width:180px;white-space:normal">
                                    {{ $reservation->organ->address ?? '-' }}
                                </td>

                                <td>{{ $reservation->operator->name ?? '-' }}</td>

                                <td style="min-width:150px;white-space:normal">
                                    {{ $servicesText ?: '-' }}
                                </td>

                                <td>{{ $jalaliDate }}</td>

                                <td>
                                    {{ $reservation->start_at?->format('H:i') ?? '-' }}
                                    تا
                                    {{ $reservation->end_at?->format('H:i') ?? '-' }}
                                </td>

                                <td>
                                    {{ number_format($reservation->total_price ?? 0) }}
                                    تومان
                                </td>

                                <td>
                                    <span class="badge bg-{{ $status[1] }}">
                                        {{ $status[0] }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('customers.reservations.show', [
                                        'customer' => $customer->id,
                                        'reservation' => $reservation->id,
                                    ]) }}" class="btn btn-sm btn-outline-primary rounded-3 text-nowrap">
                                        <i class="fa fa-eye ms-1"></i>
                                        جزئیات / پیش‌فاکتور
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-muted py-4">
                                    هیچ نوبتی برای این مشتری ثبت نشده است.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
