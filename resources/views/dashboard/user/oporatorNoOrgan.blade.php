@extends('dashboard.layout.master')

@section('title')
    <title>اپراتورها</title>

    <style>
        :root {
            --primary-color: #C79493;
            --secondary-color: #B57F7E;
            --there-color: #D9AFAE;
            --accent-color: #F0DEDD;
            --main-bg: #FBF5F4;
            --card-bg: #FFFFFF;
            --card-border: #E6D2D1;
            --text-main: #6B4544;
            --text-secondary: #B57F7E;
            --hover-color: #F5E7E6;
        }

        .page-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .page-title {
            color: var(--text-main);
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .page-title::before {
            content: '';
            width: 5px;
            height: 22px;
            border-radius: 4px;
            background: var(--primary-color);
        }

        .btn-add {
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 9px 18px;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-add:hover {
            background: var(--secondary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(199, 148, 147, 0.35);
        }

        .stat-badge {
            background: var(--accent-color);
            color: var(--primary-color);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .modern-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .modern-table thead th {
            background: var(--main-bg);
            color: var(--text-main);
            font-weight: 700;
            font-size: 13px;
            padding: 14px 12px;
            border-bottom: 2px solid var(--card-border);
            white-space: nowrap;
        }

        .modern-table thead th:first-child {
            border-radius: 0 12px 0 0;
        }

        .modern-table thead th:last-child {
            border-radius: 12px 0 0 0;
        }

        .modern-table tbody tr {
            transition: 0.3s;
        }

        .modern-table tbody tr:hover {
            background: var(--hover-color);
        }

        .modern-table tbody td {
            padding: 14px 12px;
            border-bottom: 1px solid var(--card-border);
            font-size: 13px;
            color: var(--text-main);
            vertical-align: middle;
        }

        .user-cell {
            display: flex;
            align-items: center;
            gap: 10px;
            justify-content: flex-start;
            min-width: 150px;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--accent-color);
            color: var(--primary-color);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }

        .user-name {
            font-weight: 600;
            color: var(--text-main);
            white-space: nowrap;
        }

        .table-text {
            min-width: 120px;
            white-space: nowrap;
        }

        .address-text {
            min-width: 280px;
            max-width: 450px;
            white-space: normal;
            line-height: 2;
        }

        .description-text {
            min-width: 180px;
            max-width: 300px;
            white-space: normal;
            line-height: 2;
        }

        .empty-value {
            color: #BDBDBD;
        }
    </style>
@endsection

@section('onvan')
    کاربران
@endsection

@section('body')
    <div class="col px-5">
        <div class="row mt-4 p-4 rounded-4 shadow bg-white">

            <div class="page-head">
                <h5 class="page-title">اپراتورها</h5>

                <div class="d-flex align-items-center gap-3">
                    <span class="stat-badge">
                        {{ number_format($users->count()) }} اپراتور
                    </span>

                    @if (Auth::user()->hasRole('admin'))
                        <a href="{{ route('user.create') }}" class="btn-add">
                            <i class="fa-solid fa-plus"></i>
                            اپراتور جدید
                        </a>
                    @endif
                </div>
            </div>

            @if ($users->isEmpty())
                <div class="text-center py-5">
                    <i class="fa-solid fa-users-slash fa-3x mb-3"
                        style="color: var(--there-color);"></i>
                    <p style="color: var(--text-secondary); margin: 0;">
                        هنوز اپراتوری ثبت نشده است
                    </p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>نام</th>
                                <th>شماره تلفن</th>
                                <th>موبایل</th>
                                <th>ایمیل</th>
                                <th>کد پستی</th>
                                <th>تاریخ میلادی</th>
                                <th>تاریخ شمسی</th>
                                <th>توضیحات</th>
                                <th>آدرس</th>
                                <th>جزئیات آدرس</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($users as $user)
                                @php
                                    $details = is_array($user->details)
                                        ? $user->details
                                        : json_decode($user->details ?? '{}', true);

                                    $details = is_array($details) ? $details : [];
                                @endphp

                                <tr>
                                    <td>
                                        <div class="user-cell">
                                            <span class="user-avatar">
                                                {{ mb_substr($user->name ?? '؟', 0, 1) }}
                                            </span>

                                            <span class="user-name">
                                                {{ $user->user->name ?? '-' }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="table-text">
                                            {{ $details['phone'] ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="table-text">
                                            {{ $details['mobile'] ?? $user->mobile ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="table-text">
                                            {{ $details['email'] ?? $user->email ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="table-text">
                                            {{ $details['postal_code'] ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="table-text">
                                            {{ $details['date'] ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="table-text">
                                            {{ $details['date_jalali'] ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="description-text">
                                            {{ $details['description'] ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="address-text">
                                            {{ $details['address'] ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="address-text">
                                            {{ $details['address_details'] ?? '-' }}
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

        </div>
    </div>
@endsection

@section('javaScript')
@endsection