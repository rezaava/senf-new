@extends('dashboard.layout.master')

@section('title', 'جزئیات درخواست آرایشگر')
@section('onvan', 'جزئیات درخواست آرایشگر')

@section('body')

    <div class="mb-3">
        <a href="{{ route('manager.independent-operators') }}" class="btn btn-light">
            <i class="fa-solid fa-arrow-right ms-1"></i>
            بازگشت به درخواست‌ها
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">اطلاعات درخواست</h5>

            <span class="badge bg-success">
                مجاز به ادامه
            </span>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">شماره درخواست</small>
                    <strong>{{ $request->id }}</strong>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">عنوان درخواست</small>
                    <strong>{{ $request->title }}</strong>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">تاریخ ثبت</small>
                    <strong>{{ $request->created_at?->format('Y/m/d - H:i') }}</strong>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">نام ثبت‌کننده</small>
                    <strong>{{ $request->user?->name ?? 'نامشخص' }}</strong>
                </div>

                <div class="col-md-8">
                    <small class="text-muted d-block mb-1">توضیحات درخواست</small>
                    <strong>{{ $request->description ?: 'توضیحی ثبت نشده است.' }}</strong>
                </div>

            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">اطلاعات تماس و شخصی</h5>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">شماره تلفن</small>
                    <strong>{{ $details['phone'] ?? 'ثبت نشده' }}</strong>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">شماره موبایل</small>
                    <strong>{{ $details['mobile'] ?? 'ثبت نشده' }}</strong>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">ایمیل</small>
                    <strong>{{ $details['email'] ?? 'ثبت نشده' }}</strong>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">کد پستی</small>
                    <strong>{{ $details['postal_code'] ?? 'ثبت نشده' }}</strong>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">تاریخ موردنظر</small>
                    <strong>{{ $details['date_jalali'] ?? $details['date'] ?? 'ثبت نشده' }}</strong>
                </div>

            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">اطلاعات آدرس</h5>
        </div>

        <div class="card-body">
            <div class="mb-3">
                <small class="text-muted d-block mb-1">آدرس</small>
                <strong>{{ $details['address'] ?? 'ثبت نشده' }}</strong>
            </div>

            <div>
                <small class="text-muted d-block mb-1">جزئیات آدرس</small>
                <strong>{{ $details['address_details'] ?? 'ثبت نشده' }}</strong>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">مهارت‌ها و تخصص‌ها</h5>
        </div>

        <div class="card-body">
            @forelse($skills as $skill)
                <span class="badge bg-light text-dark border p-2 m-1">
                    {{ $skill }}
                </span>
            @empty
                <span class="text-muted">مهارتی ثبت نشده است.</span>
            @endforelse
        </div>
    </div>

    @if(!empty($details['description']))
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">توضیحات تکمیلی</h5>
            </div>

            <div class="card-body">
                {{ $details['description'] }}
            </div>
        </div>
    @endif

    @if($request->file)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">رزومه و فایل‌های پیوست</h5>
            </div>

            <div class="card-body">
                <a href="{{ asset($request->file) }}"
                   target="_blank"
                   class="btn btn-outline-primary">
                    <i class="fa-solid fa-file-arrow-down ms-1"></i>
                    مشاهده / دانلود رزومه
                </a>
            </div>
        </div>
    @endif

@endsection