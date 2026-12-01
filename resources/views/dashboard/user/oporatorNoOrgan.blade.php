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

        /* جدول */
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

        /* آواتار + نام */
        .user-cell {
            display: flex;
            align-items: center;
            gap: 10px;
            justify-content: flex-start;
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
        }

        /* نقش */
        .role-badge {
            background: var(--accent-color);
            color: var(--primary-color);
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            display: inline-block;
        }

        /* وضعیت */
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .status-pending {
            background: #FFF8E1;
            color: #B8860B;
        }

        .status-approved {
            background: #E8F5E9;
            color: #2E7D32;
        }

        .status-rejected {
            background: #FFEBEE;
            color: #C62828;
        }

        .status-none {
            background: #F5F5F5;
            color: #999;
        }

        /* دکمه‌های عملیات */
        .action-btn {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            transition: 0.3s;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-view {
            background: #E3F2FD;
            color: #1565C0;
        }

        .btn-view:hover {
            background: #1565C0;
            color: white;
        }

        .btn-edit {
            background: #E8F5E9;
            color: #2E7D32;
        }

        .btn-edit:hover {
            background: #2E7D32;
            color: white;
        }

        .btn-delete {
            background: #FFEBEE;
            color: #C62828;
        }

        .btn-delete:hover {
            background: #C62828;
            color: white;
        }

        .btn-hours {
            background: #FFF3E0;
            color: #E65100;
            padding: 0 10px;
            width: auto;
            gap: 4px;
            font-size: 11px;
            font-weight: 600;
        }

        .btn-hours:hover {
            background: #E65100;
            color: white;
        }

        .action-cell {
            display: flex;
            gap: 6px;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
        }
    </style>
@endsection

@section('onvan')
    کاربران
@endsection
@section('body')
    <div class="col px-5">
        <div class="row mt-4 p-4 rounded-4 shadow bg-white">
            {{-- هدر صفحه --}}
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

            {{-- جدول --}}
            @if ($users->isEmpty())
                <div class="text-center py-5">
                    <i class="fa-solid fa-users-slash fa-3x mb-3" style="color: var(--there-color);"></i>
                    <p style="color: var(--text-secondary); margin: 0;">هنوز اپراتوری ثبت نشده است</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>نام</th>
                                <th>شماره تلفن</th>
                                <th>ایمیل</th>
                                <th>کد پستی</th>
                                <th>آدرس</th>
                                <th>عرض جغرافیایی</th>
                                <th>طول جغرافیایی</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $key => $user)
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
                                            <span class="user-name">{{ $user->name ?? '-' }}</span>
                                        </div>
                                    </td>

                                    <td>{{ $user->mobile ?? '-' }}</td>

                                    <td>{{ $user->email ?? '—' }}</td>

                                    <td>{{ $details['postal_code'] ?? '-' }}</td>

                                    <td style="min-width: 250px; max-width: 350px; white-space: normal;">
                                        {{ $details['address'] ?? '-' }}
                                    </td>

                                    <td>{{ $details['latitude'] ?? '-' }}</td>

                                    <td>{{ $details['longitude'] ?? '-' }}</td>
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
