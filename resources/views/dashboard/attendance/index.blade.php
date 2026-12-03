@extends('dashboard.layout.master')

@section('title')
    <title>حضور و غیاب آرایشگران</title>

    <style>
        :root {
            --primary-color: #C79493;
            --secondary-color: #B57F7E;
            --accent-color: #F0DEDD;
            --main-bg: #FBF5F4;
            --card-border: #E6D2D1;
            --text-main: #6B4544;
            --text-secondary: #B57F7E;
        }

        .attendance-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .attendance-title {
            color: var(--text-main);
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .attendance-title::before {
            content: '';
            width: 5px;
            height: 23px;
            border-radius: 5px;
            background: var(--primary-color);
        }

        .attendance-date {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .attendance-date input {
            border: 1px solid var(--card-border);
            border-radius: 10px;
            padding: 9px 12px;
            outline: none;
            color: var(--text-main);
        }

        .attendance-date input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(199, 148, 147, 0.12);
        }

        .attendance-card {
            border: 1px solid var(--card-border);
            border-radius: 15px;
            padding: 16px;
            margin-bottom: 12px;
            transition: 0.2s;
        }

        .attendance-card:hover {
            background: var(--main-bg);
        }

        .attendance-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .attendance-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: var(--accent-color);
            color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 17px;
            flex-shrink: 0;
        }

        .attendance-user-name {
            color: var(--text-main);
            font-weight: 700;
            font-size: 14px;
        }

        .attendance-user-mobile {
            color: var(--text-secondary);
            font-size: 12px;
            margin-top: 4px;
        }

        .attendance-select,
        .attendance-description {
            border: 1px solid var(--card-border);
            border-radius: 10px;
            padding: 9px 12px;
            width: 100%;
            outline: none;
            color: var(--text-main);
            background: white;
            font-size: 13px;
        }

        .attendance-select:focus,
        .attendance-description:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(199, 148, 147, 0.12);
        }

        .attendance-save {
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 11px;
            padding: 11px 25px;
            font-weight: 700;
            transition: 0.3s;
        }

        .attendance-save:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
        }

        .attendance-save:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .attendance-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-present {
            background: #E8F5E9;
            color: #2E7D32;
        }

        .status-absent {
            background: #FFEBEE;
            color: #C62828;
        }

        .status-leave {
            background: #FFF3E0;
            color: #E65100;
        }

        .attendance-empty {
            text-align: center;
            padding: 55px 15px;
            color: var(--text-secondary);
        }

        @media(max-width: 768px) {
            .attendance-card {
                padding: 13px;
            }
        }
    </style>
@endsection

@section('onvan')
    حضور و غیاب
@endsection

@section('body')

    <div class="col px-5">

        <div class="row mt-4 p-4 rounded-4 shadow bg-white">

            <div class="attendance-header">

                <h5 class="attendance-title">
                    حضور و غیاب آرایشگران
                </h5>

                {{-- <form action="{{ route('attendance.index') }}" method="GET" class="attendance-date">

                    <label for="attendanceDate" class="mb-0">
                        <i class="fa-solid fa-calendar-days ms-1"></i>
                        تاریخ:
                    </label>

                    <input type="date" name="date" id="attendanceDate"
                        value="{{ $date }}">

                    <button type="submit" class="btn btn-sm"
                        style="background:var(--accent-color);color:var(--text-main);border-radius:10px;padding:9px 15px;">
                        نمایش
                    </button>

                </form> --}}

            </div>

            <div class="d-flex flex-wrap gap-2 mb-4">

                <span class="attendance-status status-present">
                    حاضر
                </span>

                <span class="attendance-status status-absent">
                    غایب
                </span>

                <span class="attendance-status status-leave">
                    مرخصی
                </span>

            </div>

            @if ($users->isEmpty())

                <div class="attendance-empty">
                    <i class="fa-solid fa-users-slash fa-3x mb-3"></i>

                    <p class="mb-0">
                        هنوز آرایشگری برای این سالن ثبت نشده است.
                    </p>
                </div>

            @else

                <form action="{{ route('attendance.store') }}" method="POST">

                    @csrf

                    <input type="hidden" name="date" value="{{ $date }}">

                    @foreach ($users as $user)

                        @php
                            $record = $attendanceRecords->get($user->id);
                        @endphp

                        <div class="attendance-card">

                            <div class="row align-items-center g-3">

                                <div class="col-lg-3 col-md-4">

                                    <div class="attendance-user">

                                        <div class="attendance-avatar">
                                            {{ mb_substr($user->name ?? '؟', 0, 1) }}
                                        </div>

                                        <div>
                                            <div class="attendance-user-name">
                                                {{ $user->name }}
                                            </div>

                                            <div class="attendance-user-mobile">
                                                {{ $user->mobile ?? 'شماره موبایل ثبت نشده' }}
                                            </div>
                                        </div>

                                    </div>

                                </div>

                                <div class="col-lg-3 col-md-4">

                                    <label class="form-label small mb-1">
                                        وضعیت حضور
                                    </label>

                                    <select name="attendances[{{ $user->id }}][status]"
                                        class="attendance-select" required>

                                        <option value="">
                                            انتخاب وضعیت
                                        </option>

                                        <option value="present"
                                            {{ $record?->status == 'present' ? 'selected' : '' }}>
                                            حاضر
                                        </option>

                                        <option value="absent"
                                            {{ $record?->status == 'absent' ? 'selected' : '' }}>
                                            غایب
                                        </option>

                                        <option value="leave"
                                            {{ $record?->status == 'leave' ? 'selected' : '' }}>
                                            مرخصی
                                        </option>

                                    </select>

                                </div>

                                <div class="col-lg-6 col-md-4">

                                    <label class="form-label small mb-1">
                                        توضیحات
                                    </label>

                                    <input type="text"
                                        name="attendances[{{ $user->id }}][description]"
                                        class="attendance-description"
                                        placeholder="توضیحات اختیاری..."
                                        value="{{ old("attendances.{$user->id}.description", $record?->description) }}">

                                </div>

                            </div>

                        </div>

                    @endforeach

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

                        <span class="text-muted small">
                            تعداد آرایشگران: {{ $users->count() }}
                        </span>

                        <button type="submit" class="attendance-save">
                            <i class="fa-solid fa-floppy-disk ms-1"></i>
                            ثبت حضور و غیاب
                        </button>

                    </div>

                </form>

            @endif

        </div>

    </div>

@endsection

@section('javaScript')
@endsection