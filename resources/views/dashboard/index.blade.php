@extends('dashboard.layout.master')

@section('onvan')
    داشبورد مدیریت
@endsection

@section('title')
    <title>داشبورد مدیریت</title>
@endsection

@section('head')
    <style>
        .dashboard-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border: 1px solid #f0f0f0;
            padding: 1.5rem;
            transition: all 0.3s ease;
            height: 100%;
        }

        .dashboard-card:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .profile-card {
            text-align: center;
            padding: 2rem 1.5rem;
        }

        .profile-card img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: #f8f9fa;
            padding: 15px;
            border: 3px solid #f0f0f0;
            margin-bottom: 1rem;
        }

        .profile-card .profile-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 1.5rem;
        }

        .profile-card .info-list {
            list-style: none;
            padding: 0;
            margin: 0;
            text-align: right;
        }

        .profile-card .info-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f5f5f5;
            font-size: 0.9rem;
        }

        .profile-card .info-list li:last-child {
            border-bottom: none;
        }

        .profile-card .info-list li strong {
            color: #666;
            font-weight: 500;
        }

        .profile-card .info-list li span {
            color: #333;
            font-weight: 600;
        }

        .table-card {
            padding: 1.5rem;
        }

        .table-card .card-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 1.25rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #f5f5f5;
        }

        .table-card .table {
            margin-bottom: 0;
            font-size: 0.9rem;
        }

        .table-card .table thead th {
            border: none;
            background: #f8f9fa;
            color: #666;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 0.75rem;
            white-space: nowrap;
            border-radius: 10px;
        }

        .table-card .table tbody td {
            border: none;
            border-bottom: 1px solid #f5f5f5;
            padding: 0.75rem;
            vertical-align: middle;
            color: #444;
        }

        .table-card .table tbody tr:last-child td {
            border-bottom: none;
        }

        .table-card .table tbody tr:hover {
            background: #fafafa;
        }

        .status-badge {
            display: inline-block;
            padding: 0.35rem 0.85rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-badge.reserved {
            background: #fff3cd;
            color: #856404;
        }

        .status-badge.done {
            background: #d1e7dd;
            color: #0f5132;
        }

        .action-link {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            color: var(--color-primary, #0d6efd);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0.35rem 0.85rem;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .action-link:hover {
            background: rgba(13, 110, 253, 0.08);
            color: var(--color-primary, #0d6efd);
        }

        .chart-card {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 350px;
        }

        .chart-card canvas {
            max-width: 100%;
        }

        .chart-title {
            font-size: 1rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #f5f5f5;
            width: 100%;
            text-align: right;
        }

        .dashboard-section {
            margin-bottom: 1.5rem;
        }

        .tedad-reserve {
            text-decoration: none;
            color: black;
        }

        .tedad-reserve:hover {
            color: burlywood;
        }

        .bell-btn {
            position: relative;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            border: 0;
            background: #fff;
            color: #555;
            font-size: 19px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .08);
        }

        .bell-btn:hover {
            color: var(--color-primary, #C79493);
        }

        .bell-badge {
            position: absolute;
            top: -4px;
            left: -4px;
            min-width: 20px;
            height: 20px;
            padding: 0 5px;
            border-radius: 10px;
            background: #dc3545;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .join-req-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border: 1px solid #f0e5e4;
            border-radius: 14px;
            margin-bottom: 10px;
        }

        .join-req-name {
            font-weight: 700;
        }

        .join-req-meta {
            font-size: 12px;
            color: #888;
            margin: 2px 0;
            word-break: break-word;
        }

        .join-req-text {
            font-size: 13px;
            color: #555;
        }

        .join-req-actions {
            display: flex;
            gap: 6px;
            flex-shrink: 0;
        }

        .join-detail-modal .modal-content {
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }

        .join-detail-modal .modal-header {
            background: #faf6f5;
            border-bottom: 1px solid #f0e5e4;
            padding: 18px 22px;
        }

        .join-detail-modal .modal-title {
            font-weight: 700;
            color: #333;
        }

        .join-detail-modal .modal-body {
            padding: 22px;
            max-height: 65vh;
            overflow-y: auto;
        }

        .join-detail-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: #faf7f6;
            border-radius: 15px;
            margin-bottom: 20px;
        }

        .join-detail-profile img,
        .join-detail-avatar {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
        }

        .join-detail-avatar {
            background: #f0dedc;
            color: #c79493;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
        }

        .join-detail-profile h6 {
            font-weight: 700;
            margin-bottom: 5px;
        }

        .join-detail-profile small {
            color: #888;
        }

        .detail-section {
            margin-bottom: 20px;
        }

        .detail-section-title {
            font-size: 14px;
            font-weight: 700;
            color: #555;
            padding-bottom: 10px;
            margin-bottom: 12px;
            border-bottom: 1px solid #eee;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .detail-field {
            background: #fafafa;
            border: 1px solid #f0f0f0;
            border-radius: 10px;
            padding: 12px;
            min-width: 0;
        }

        .detail-field.full-width {
            grid-column: 1 / -1;
        }

        .detail-field span {
            display: block;
            color: #999;
            font-size: 12px;
            margin-bottom: 6px;
        }

        .detail-field strong {
            display: block;
            color: #444;
            font-size: 13px;
            font-weight: 600;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }

        .join-detail-actions {
            display: flex;
            gap: 10px;
            padding: 15px 22px;
            border-top: 1px solid #eee;
        }

        .join-detail-actions button {
            flex: 1;
            padding: 10px;
            border-radius: 10px;
        }

        @media (max-width: 576px) {
            .join-req-item {
                align-items: flex-start;
                flex-direction: column;
            }

            .join-req-actions {
                width: 100%;
            }

            .join-req-actions button {
                flex: 1;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .detail-field.full-width {
                grid-column: auto;
            }
        }
    </style>
@endsection

@section('body')
    <div class="col px-4 pb-5">
        @if (Auth::user())
            @if (Auth::user()->hasRole(['operator']))
                <div class="row mt-4 g-3">
                    <div class="col-md-4">
                        <div class="dashboard-card profile-card">
                            <img src="{{ asset('files/user.svg') }}" alt="profile">
                            <div class="profile-name">{{ Auth::user()->name }}</div>

                            <ul class="info-list">
                                <li>
                                    <strong>سالن :</strong>
                                    <span>{{ Auth::user()->organSelected->name }}</span>
                                </li>
                                <li>
                                    <strong>کیف پول :</strong>
                                    <span>{{ number_format(Auth::user()->wallet) }} <small>تومان</small></span>
                                </li>
                                <li>
                                    <strong>تعداد رزرو امروز :</strong>
                                    <span>{{ $todayReservationsCount }}</span>
                                </li>
                                <li>
                                    <strong>شماره موبایل :</strong>
                                    <span>{{ Auth::user()->mobile }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="dashboard-card table-card">
                            <div class="card-title">نوبت‌های امروز</div>
                            <div class="table-responsive">
                                <table class="table text-center">
                                    <thead>
                                        <tr>
                                            <th>خدمت</th>
                                            <th>مشتری</th>
                                            <th>ساعت</th>
                                            <th>مبلغ</th>
                                            <th>وضعیت</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($todayReservations as $reservation)
                                            <tr>
                                                <td>{{ $reservation->services->first()?->organService?->service?->name ?? '-' }}
                                                </td>
                                                <td>{{ $reservation->costumer->name ?? '-' }}</td>
                                                <td>
                                                    {{ \Carbon\Carbon::parse($reservation->start_at)->format('H:i') }} -
                                                    {{ \Carbon\Carbon::parse($reservation->end_at)->format('H:i') }}
                                                </td>
                                                <td>{{ number_format($reservation->total_price) }} تومان</td>
                                                <td>
                                                    @if ($reservation->status == 'pending')
                                                        <span class="status-badge reserved">در انتظار</span>
                                                    @elseif ($reservation->status == 'paid')
                                                        <span class="status-badge reserved">پرداخت‌شده</span>
                                                    @elseif ($reservation->status == 'done')
                                                        <span class="status-badge done">انجام شده</span>
                                                    @else
                                                        <span class="status-badge">{{ $reservation->status }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-muted py-4">نوبتی برای امروز ثبت نشده است
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if (Auth::user()->hasRole(['manager']))
                <div class="row mt-4 g-3">
                    <div class="col-md-4">
                        <div class="dashboard-card profile-card">
                            <img src="{{ asset('files/user.svg') }}" alt="profile">
                            <div class="profile-name">{{ Auth::user()->name }}</div>

                            <ul class="info-list">
                                <li>
                                    <strong>سالن :</strong>
                                    <span>{{ Auth::user()->organSelected->name }}</span>
                                </li>
                                <li>
                                    <strong>کیف پول :</strong>
                                    <span>{{ number_format(Auth::user()->wallet) }} <small>تومان</small></span>
                                </li>
                                <li>
                                    <a href="{{ route('calende.organ', Auth::user()->organSelected) }}"
                                        class="tedad-reserve">تعداد رزرو امروز :</a>
                                    <a href="{{ route('calende.organ', Auth::user()->organSelected) }}"
                                        class="tedad-reserve">{{ $todayReservationsCount }}</a>
                                </li>
                                @php
                                    $managerOrgan = Auth::user()->OrganManaging->first();
                                @endphp

                                @if ($managerOrgan)
                                    <button type="button" class="btn btn-sm mt-2"
                                        style="background:#C79493;color:white;border-radius:10px" data-bs-toggle="modal"
                                        data-bs-target="#editOrganModal">
                                        <i class="fa-solid fa-pen ms-1"></i>
                                        ویرایش اطلاعات سالن
                                    </button>
                                @endif
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="dashboard-card table-card">
                            <div class="card-title">نوبت‌های امروز</div>
                            <div class="table-responsive">
                                <table class="table text-center">
                                    <thead>
                                        <tr>
                                            <th>خدمت</th>
                                            <th>مشتری</th>
                                            <th>آرایشگر</th>
                                            <th>ساعت</th>
                                            <th>مبلغ</th>
                                            <th>وضعیت</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($todayReservations as $reservation)
                                            <tr>
                                                <td>{{ $reservation->services->first()?->organService?->service?->name ?? '-' }}
                                                </td>
                                                <td>{{ $reservation->costumer->name ?? '-' }}</td>
                                                <td>{{ $reservation->operator->name ?? '-' }}</td>
                                                <td>
                                                    {{ \Carbon\Carbon::parse($reservation->start_at)->format('H:i') }} -
                                                    {{ \Carbon\Carbon::parse($reservation->end_at)->format('H:i') }}
                                                </td>
                                                <td>{{ number_format($reservation->total_price) }} تومان</td>
                                                <td>
                                                    @if ($reservation->status == 'pending')
                                                        <span class="status-badge reserved">در انتظار</span>
                                                    @elseif ($reservation->status == 'paid')
                                                        <span class="status-badge reserved">پرداخت‌شده</span>
                                                    @elseif ($reservation->status == 'done')
                                                        <span class="status-badge done">انجام شده</span>
                                                    @else
                                                        <span class="status-badge">{{ $reservation->status }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-muted py-4">نوبتی برای امروز ثبت نشده است
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- نمودارها --}}
            <div class="row mt-4 g-3">
                <div class="col-md-6">
                    <div class="dashboard-card chart-card">
                        <div class="chart-title">مراجعین در ماه های اخیر</div>
                        <canvas id="myChart" style="width:100%;max-height:400px;"></canvas>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="dashboard-card chart-card">
                        <div class="chart-title">روند رزروها</div>
                        <canvas id="linechart" style="width:100%;min-height:200px;max-height:400px"></canvas>
                    </div>
                </div>
            </div>

            <div class="row mt-4 g-3">
                <div class="col-md-6">
                    <div class="dashboard-card chart-card">
                        <canvas id="myChart2" style="width:100%;max-width:300px"></canvas>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="dashboard-card chart-card">
                        <canvas id="myChart3" style="width:100%;max-width:300px"></canvas>
                    </div>
                </div>
            </div>
        @endif
    </div>

                                    @php
                                    $managerOrgan = Auth::user()->OrganManaging->first();
                                @endphp

    @if ($managerOrgan)
        <div class="modal fade" id="editOrganModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content" style="border:0;border-radius:18px;overflow:hidden">
                    <div class="modal-header" style="background:#faf6f5">
                        <h5 class="modal-title">ویرایش اطلاعات سالن</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <form action="{{ route('dashboard.organ.update', $managerOrgan->id) }}" method="POST">
                        @csrf

                        <div class="modal-body text-start" style="max-height:65vh;overflow-y:auto">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">نام سالن *</label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ $managerOrgan->name }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">شماره تلفن</label>
                                    <input type="text" name="phone" class="form-control"
                                        value="{{ $managerOrgan->phone }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">شماره موبایل *</label>
                                    <input type="text" name="mobile" class="form-control"
                                        value="{{ $managerOrgan->mobile }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">ایمیل</label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ $managerOrgan->email }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">کد پستی</label>
                                    <input type="text" name="postalCode" class="form-control"
                                        value="{{ $managerOrgan->postalCode }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">اینستاگرام</label>
                                    <input type="text" name="instagram" class="form-control"
                                        value="{{ $managerOrgan->instagram }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">تلگرام</label>
                                    <input type="text" name="telegram" class="form-control"
                                        value="{{ $managerOrgan->telegram }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">واتساپ</label>
                                    <input type="text" name="whatsapp" class="form-control"
                                        value="{{ $managerOrgan->whatsapp }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">لینکدین</label>
                                    <input type="text" name="linkedin" class="form-control"
                                        value="{{ $managerOrgan->linkedin }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">ایتا</label>
                                    <input type="text" name="eitaa" class="form-control"
                                        value="{{ $managerOrgan->eitaa }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">روبیکا</label>
                                    <input type="text" name="rubika" class="form-control"
                                        value="{{ $managerOrgan->rubika }}">
                                </div>

                                <div class="col-12">
                                    <label class="form-label">آدرس</label>
                                    <textarea name="address" class="form-control" rows="2" required>{{ $managerOrgan->address }}</textarea>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">ادامه آدرس</label>
                                    <textarea name="address_details" class="form-control" rows="2">{{ $managerOrgan->address_details }}</textarea>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">توضیحات سالن</label>
                                    <textarea name="description" class="form-control" rows="3">{{ $managerOrgan->description }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                انصراف
                            </button>
                            <button type="submit" class="btn" style="background:#C79493;color:white">
                                <i class="fa-solid fa-check ms-1"></i>
                                ذخیره تغییرات
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('javaScript')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>

    <script>
        if (document.getElementById("myChart")) {
            new Chart("myChart", {
                type: "bar",
                data: {
                    labels: ['label1', 'label2', 'label3', 'label4', 'label5', 'label6'],
                    datasets: [{
                        data: ['1', '2', '3', '4', '5', '6'],
                        label: 'مراجع',
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.2)',
                            'rgba(255, 159, 64, 0.2)',
                            'rgba(255, 205, 86, 0.2)',
                            'rgba(75, 192, 192, 0.2)',
                            'rgba(54, 162, 235, 0.2)',
                            'rgba(54, 162, 235, 0.2)',
                        ],
                        borderColor: [
                            'rgb(255, 99, 132)',
                            'rgb(255, 159, 64)',
                            'rgb(255, 205, 86)',
                            'rgb(75, 192, 192)',
                            'rgb(54, 162, 235)',
                            'rgb(54, 162, 235)',
                        ],
                        borderWidth: 1,
                        borderRadius: 8,
                    }]
                },
                options: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: false
                    },
                    scales: {
                        xAxes: [{
                            ticks: {
                                fontColor: "#000"
                            },
                            gridLines: {
                                display: false
                            }
                        }],
                        yAxes: [{
                            ticks: {
                                fontColor: "#000",
                                beginAtZero: true,
                            },
                            gridLines: {
                                color: '#f0f0f0'
                            }
                        }],
                    },
                }
            });
        }

        if (document.getElementById("linechart")) {
            new Chart("linechart", {
                type: 'line',
                data: {
                    labels: ['فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور'],
                    datasets: [{
                        label: 'نمودار خطی',
                        data: [10, 20, 15, 25, 30, 20],
                        borderColor: 'rgba(100, 200, 255, 1)',
                        borderWidth: 2.5,
                        pointBackgroundColor: 'rgba(100, 200, 255, 0.8)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 1.5,
                        fill: true,
                        pointRadius: 3,
                        backgroundColor: 'rgba(100, 200, 255, 0.15)',
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: {
                        display: false
                    },
                    scales: {
                        yAxes: [{
                            ticks: {
                                min: 0,
                                max: 50,
                                stepSize: 10,
                                fontFamily: 'dana',
                                fontSize: '10',
                            },
                            gridLines: {
                                color: '#f0f0f0'
                            }
                        }],
                        xAxes: [{
                            ticks: {
                                fontFamily: 'dana',
                                fontSize: '10',
                            },
                            gridLines: {
                                display: false
                            }
                        }],
                    }
                }
            });
        }

        if (document.getElementById("myChart2")) {
            var xValues1 = ["درآمد های جانبی", "درآمد از تراکنش ها"];
            var yValues1 = ['1000', '2000'];

            new Chart("myChart2", {
                type: "doughnut",
                data: {
                    labels: xValues1,
                    datasets: [{
                        data: yValues1,
                        backgroundColor: [
                            '#00FFAB',
                            '#14C38E',
                            '#00FF9C',
                        ],
                        hoverOffset: 4,
                        borderWidth: 0,
                    }]
                },
                options: {
                    title: {
                        display: true,
                        text: "نمودار کل درآمد ها",
                        fontFamily: 'dana',
                        fontSize: 14,
                    },
                    legend: {
                        position: 'bottom',
                        labels: {
                            fontFamily: 'dana',
                            fontSize: 12,
                            padding: 15,
                        }
                    }
                }
            });
        }

        if (document.getElementById("myChart3")) {
            new Chart("myChart3", {
                type: "doughnut",
                data: {
                    labels: ['هزینه های جانبی'],
                    datasets: [{
                        data: ['1000'],
                        backgroundColor: [
                            '#F72C5B',
                            'red',
                            '#FF748B',
                        ],
                        hoverOffset: 4,
                        borderWidth: 0,
                    }]
                },
                options: {
                    title: {
                        display: true,
                        text: "نمودار کل هزینه ها",
                        fontFamily: 'dana',
                        fontSize: 14,
                    },
                    legend: {
                        position: 'bottom',
                        labels: {
                            fontFamily: 'dana',
                            fontSize: 12,
                            padding: 15,
                        }
                    }
                }
            });
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection
