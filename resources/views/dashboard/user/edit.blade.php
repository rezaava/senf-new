@extends('dashboard.layout.master')
@section('onvan')
    ویرایش کاربر
@endsection
@section('title')
    <title>ویرایش کاربر</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/persian-datepicker@1.2.0/dist/css/persian-datepicker.min.css">

    <style>
        :root {
            --primary-color: #C79493;
            --secondary-color: #B57F7E;
            --accent-color: #F0DEDD;
            --main-bg: #FBF5F4;
            --card-border: #E6D2D1;
            --text-main: #6B4544;
            --text-secondary: #B57F7E;
            --input-border: #E0BFBE;
            --input-focus-border: #C79493;
            --input-focus-shadow: rgba(199, 148, 147, 0.25);
        }

        .page-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 22px;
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

        .btn-back {
            background: #fff;
            color: var(--text-secondary);
            border: 1px solid var(--card-border);
            border-radius: 10px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-back:hover {
            background: var(--accent-color);
            color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .form-section {
            background: var(--main-bg);
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid var(--card-border);
        }

        .form-section-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-section-title i {
            color: var(--primary-color);
            font-size: 16px;
        }

        .form-label {
            color: var(--text-main);
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .form-control {
            border: 1px solid var(--input-border);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 14px;
            color: var(--text-main);
            background: #fff;
            transition: 0.2s;
            height: auto;
        }

        .form-control:focus {
            border-color: var(--input-focus-border);
            box-shadow: 0 0 0 3px var(--input-focus-shadow);
            outline: none;
        }

        .form-control::placeholder {
            color: #C9A19F;
            font-size: 13px;
        }

        .form-control.is-invalid {
            border-color: #dc3545;
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.15);
        }

        .error-box {
            background: #FFEBEE;
            border: 1px solid #FFCDD2;
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 20px;
            color: #C62828;
        }

        .error-box ul {
            margin: 0;
            padding-right: 20px;
            font-size: 13px;
        }

        .error-text {
            color: #C62828;
            font-size: 12px;
            margin-top: 4px;
            display: block;
        }

        .form-actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 28px;
        }

        .btn-submit {
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 11px 40px;
            font-size: 14px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
            cursor: pointer;
        }

        .btn-submit:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(199, 148, 147, 0.35);
        }

        .btn-cancel {
            background: #fff;
            color: var(--text-secondary);
            border: 1px solid var(--card-border);
            border-radius: 12px;
            padding: 11px 30px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: 0.3s;
        }

        .btn-cancel:hover {
            background: var(--main-bg);
            color: var(--text-main);
            border-color: var(--primary-color);
        }

        .user-meta {
            background: #fff;
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 20px;
            border: 1px solid var(--card-border);
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            font-size: 12px;
            color: var(--text-secondary);
        }

        .user-meta strong {
            color: var(--text-main);
        }
    </style>
@endsection

@section('body')
    <div class="col px-5">
        <div class="row mt-4 p-4 rounded-4 shadow bg-white">
            {{-- هدر --}}
            <div class="page-head">
                <h5 class="page-title">ویرایش اطلاعات کاربر</h5>
                <a href="{{ route('user.list') }}" class="btn-back">
                    <i class="fa-solid fa-arrow-right"></i> بازگشت
                </a>
            </div>

            {{-- اطلاعات خلاصه --}}
            <div class="user-meta">
                <span>شناسه: <strong>#{{ $user->id }}</strong></span>
                <span>وضعیت: <strong>
                        @if ($user->status == 0)
                            در انتظار
                        @elseif ($user->status == 1)
                            تایید شده
                        @elseif ($user->status == 2)
                            رد شده
                        @else
                            —
                        @endif
                    </strong></span>
                <span>نقش: <strong>{{ $user->roles()->first()?->display_name ?? 'بدون نقش' }}</strong></span>
            </div>

            {{-- خطاها --}}
            @if ($errors->any())
                <div class="error-box">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li><i class="fa-solid fa-circle-exclamation"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('user.editPost', ['id' => $user->id]) }}" method="POST" autocomplete="off"
                enctype="multipart/form-data">
                @csrf

                {{-- اطلاعات شخصی --}}
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fa-solid fa-user"></i> اطلاعات شخصی
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">
                                نام و نام خانوادگی <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" value="{{ old('name') ?? $user->name }}" required>
                            @error('name')
                                <small class="error-text">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="mobile" class="form-label">
                                شماره موبایل <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('mobile') is-invalid @enderror" id="mobile"
                                name="mobile" maxlength="11" value="{{ old('mobile') ?? $user->mobile }}" required>
                            @error('mobile')
                                <small class="error-text">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="meliCode" class="form-label">کد ملی</label>
                            <input type="text" class="form-control @error('meliCode') is-invalid @enderror"
                                id="meliCode" name="meliCode" maxlength="10" inputmode="numeric"
                                value="{{ old('meliCode') ?? $user->meliCode }}">
                            @error('meliCode')
                                <small class="error-text">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="birthDate" class="form-label">تاریخ تولد</label>
                            <input type="text" class="form-control @error('birthDate') is-invalid @enderror"
                                id="birthDate" name="birthDate" readonly placeholder="روی تقویم کلیک کنید"
                                value="{{ old('birthDate') ?? ($user->birthDate ? \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($user->birthDate))->format('Y/m/d') : '') }}">
                            @error('birthDate')
                                <small class="error-text">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="image" class="form-label">تصویر پروفایل</label>

                            <div class="mb-2">
                                <img id="imagePreview"
                                    src="{{ $user->image ? asset($user->image) : asset('files/no-image.png') }}"
                                    style="width:100px;height:100px;object-fit:cover;border-radius:12px;border:1px solid #E6D2D1">
                            </div>

                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image"
                                name="image">

                            @error('image')
                                <small class="error-text">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- اطلاعات حساب --}}
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fa-solid fa-lock"></i> اطلاعات حساب کاربری
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">ایمیل</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                name="email" dir="ltr" value="{{ old('email') ?? $user->email }}">
                            @error('email')
                                <small class="error-text">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">
                                رمز ورود جدید
                                <small style="color: var(--text-secondary); font-weight: 400;">
                                    (خالی بگذارید تا تغییر نکند)
                                </small>
                            </label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                id="password" name="password" dir="ltr" placeholder="حداقل ۸ کاراکتر">
                            @error('password')
                                <small class="error-text">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- دکمه‌ها --}}
                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <i class="fa-solid fa-check"></i> ذخیره تغییرات
                    </button>
                    <a href="{{ route('user.list') }}" class="btn-cancel">
                        <i class="fa-solid fa-xmark"></i> انصراف
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('javaScript')
    {{-- jQuery (اگه توی master نیست، اینجا لود کن) --}}
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>

    {{-- Persian Date + Datepicker --}}
    <script src="https://cdn.jsdelivr.net/npm/persian-date@1.1.0/dist/persian-date.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/persian-datepicker@1.2.0/dist/js/persian-datepicker.min.js"></script>

    <script>
        $(document).ready(function() {
            $("#birthDate").persianDatepicker({
                format: "YYYY/MM/DD",
                autoClose: true,
                initialValue: false,
                persianDigit: false,
                toolbox: {
                    calendarSwitch: {
                        enabled: false
                    }
                }
            });
        });
        $('#image').on('change', function() {
            const file = this.files[0];

            if (file) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    $('#imagePreview').attr('src', e.target.result);
                };

                reader.readAsDataURL(file);
            }
        });
    </script>
@endsection
