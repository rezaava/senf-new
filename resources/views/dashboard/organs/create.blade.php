@extends('dashboard.layout.master')

@section('onvan')
    سالن جدید
@endsection

@section('title')
    <title>ایجاد سالن جدید</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/persian-datepicker@1.2.0/dist/css/persian-datepicker.min.css">
    <style>
        .submit-btn {
            background-color: #003652;
            color: #fff;
        }

        .submit-btn:hover {
            background-color: #005071;
            color: #fff;
        }
    </style>
@endsection

@section('body')
    <div class="col px-3">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('fail'))
            <div class="alert alert-danger">{{ session('fail') }}</div>
        @endif

        <div class="row g-0 mt-4 p-3 rounded-4 shadow bg-white pb-3">
            <div class="clearfix mt-2">
                <h5 class="float-end">ایجاد سالن جدید</h5>
                <a href="{{ route('organ.list') }}" class="btn btn-secondary float-start">بازگشت</a>
            </div>

            <form action="{{ route('organ.admin.store') }}" method="POST" enctype="multipart/form-data" class="px-4 mt-4">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">نام سالن <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" value="{{ old('name') }}"
                            placeholder="نام سالن">
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">قرارداد <span class="text-danger">*</span></label>
                        <select name="contract" class="form-select">
                            <option value="">انتخاب قرارداد</option>
                            @foreach ($contracts as $contract)
                                <option value="{{ $contract->id }}"
                                    {{ old('contract') == $contract->id ? 'selected' : '' }}>
                                    {{ $contract->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('contract')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">تاریخ شروع <span class="text-danger">*</span></label>
                        <input type="text" class="form-control persian-datepicker" name="date"
                            value="{{ old('date') }}" placeholder="انتخاب تاریخ" readonly>
                        @error('date')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">شماره تلفن <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="phone" value="{{ old('phone') }}"
                            placeholder="شماره تلفن">
                        @error('phone')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">شماره موبایل <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="mobile" value="{{ old('mobile') }}"
                            placeholder="09xxxxxxxxx">
                        @error('mobile')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">ایمیل</label>
                        <input type="email" class="form-control" name="email" value="{{ old('email') }}"
                            placeholder="example@gmail.com">
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">کد پستی</label>
                        <input type="text" class="form-control" name="postalCode" value="{{ old('postalCode') }}"
                            placeholder="کد پستی">
                        @error('postalCode')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">آدرس <span class="text-danger">*</span></label>
                        <textarea name="address" class="form-control" rows="3">{{ old('address') }}</textarea>
                        @error('address')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">ادامه آدرس</label>
                        <input type="text" class="form-control" name="address_details"
                            value="{{ old('address_details') }}" placeholder="پلاک، طبقه، واحد و ...">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">توضیحات</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">لوگوی سالن</label>
                        <input type="file" class="form-control" name="image" accept="image/*">
                        @error('image')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <hr class="my-3">

                    <h6 class="mb-3">راه‌های ارتباطی</h6>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">اینستاگرام</label>
                        <input type="text" class="form-control" name="instagram" value="{{ old('instagram') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">تلگرام</label>
                        <input type="text" class="form-control" name="telegram" value="{{ old('telegram') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">واتساپ</label>
                        <input type="text" class="form-control" name="whatsapp" value="{{ old('whatsapp') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">لینکدین</label>
                        <input type="text" class="form-control" name="linkedin" value="{{ old('linkedin') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">ایتا</label>
                        <input type="text" class="form-control" name="eitaa" value="{{ old('eitaa') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">روبیکا</label>
                        <input type="text" class="form-control" name="rubika" value="{{ old('rubika') }}">
                    </div>
                </div>

                <div class="d-flex justify-content-center mt-4">
                    <button type="submit" class="btn submit-btn w-25 rounded-pill shadow">
                        ایجاد سالن
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/persian-date@1.0.0/dist/persian-date.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/persian-datepicker@1.2.0/dist/js/persian-datepicker.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.persian-datepicker').persianDatepicker({
                format: 'YYYY/MM/DD',
                autoClose: true,
                persianDigit: false,
                toolbox: {
                    calendarSwitch: {
                        enabled: false
                    }
                }
            });
        });
    </script>
@endsection
