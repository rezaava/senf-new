@extends('web.layouts.master')

@section('head')
<style>
    .request-card {
        background: #fff;
        border: 1px solid #f0e4e3;
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0 4px 18px rgba(0,0,0,.04);
        transition: .2s;
    }

    .request-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 25px rgba(0,0,0,.07);
    }

    .request-icon {
        width: 52px;
        height: 52px;
        border-radius: 15px;
        background: #fbf5f4;
        color: #C79493;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .request-btn {
        border-radius: 12px;
        padding: 9px 18px;
        font-weight: 600;
    }

    .request-new-btn {
        background: #C79493;
        color: #fff;
        border: none;
    }

    .request-new-btn:hover {
        background: #b57f7e;
        color: #fff;
    }

    .request-delete-btn {
        border-radius: 10px;
    }

    .request-badge {
        border-radius: 30px;
        padding: 7px 13px;
        font-size: .8rem;
    }

    .empty-requests {
        background: #fff;
        border: 1px dashed #e6d6d5;
        border-radius: 20px;
        padding: 50px 20px;
    }
</style>
@endsection

@section('content')

<div class="container py-4">

    {{-- پیام‌ها --}}
    @if(session('success'))
        <div class="alert alert-success rounded-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('fail'))
        <div class="alert alert-danger rounded-4">
            {{ session('fail') }}
        </div>
    @endif

    {{-- هدر --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <h4 class="fw-bold mb-2">درخواست‌های همکاری من</h4>
            <p class="text-muted mb-0">
                مشاهده و مدیریت درخواست‌های همکاری ثبت‌شده
            </p>
            <a href="{{ route('operator.organ-requests') }}"
   class="btn request-btn"
   style="background:#f8eeee;color:#9e6665;border:1px solid #e8cccc;">
    <i class="bi bi-envelope-check me-1"></i>
    دیدن جواب سالن‌ها
</a>
        </div>

        <div class="d-flex align-items-center gap-2">

            <span class="badge bg-light text-dark rounded-pill px-3 py-2">
                {{ $requestCount }} از ۳ درخواست
            </span>

            @if($requestCount < 3)
                <a href="{{ route('cooperation') }}"
                   class="btn request-btn request-new-btn">
                    <i class="bi bi-plus-lg me-1"></i>
                    درخواست جدید
                </a>
            @endif

        </div>
    </div>

    {{-- تعداد درخواست --}}
    <div class="progress mb-4" style="height:8px;border-radius:20px;background:#f3e8e7;">
        <div class="progress-bar"
             role="progressbar"
             style="width: {{ min(($requestCount / 3) * 100, 100) }}%;background:#C79493;border-radius:20px;">
        </div>
    </div>

    {{-- لیست درخواست‌ها --}}
    @forelse($requests as $request)

        @php
            $title = $request->title ?? 'درخواست همکاری';

            if (str_contains($title, 'کارآموز')) {
                $icon = 'bi-mortarboard';
            } elseif (str_contains($title, 'آرایشگر')) {
                $icon = 'bi-scissors';
            } elseif (str_contains($title, 'آرایشگاه')) {
                $icon = 'bi-shop';
            } else {
                $icon = 'bi-file-earmark-text';
            }

            switch ((int) $request->status) {
                case 0:
                    $statusText = 'در انتظار بررسی';
                    $statusClass = 'bg-warning text-dark';
                    break;

                case 1:
                    $statusText = 'تایید شده';
                    $statusClass = 'bg-success text-white';
                    break;

                case 2:
                    $statusText = 'رد شده';
                    $statusClass = 'bg-danger text-white';
                    break;

                default:
                    $statusText = 'نامشخص';
                    $statusClass = 'bg-secondary text-white';
            }
        @endphp

        <div class="request-card mb-3">

            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">

                {{-- اطلاعات --}}
                <div class="d-flex align-items-start gap-3">

                    <div class="request-icon">
                        <i class="bi {{ $icon }}"></i>
                    </div>

                    <div>
                        <h6 class="fw-bold mb-2">
                            {{ $title }}
                        </h6>

                        <div class="text-muted small mb-2">
                            کد پیگیری:
                            <span class="fw-bold text-dark">#{{ $request->id }}</span>
                        </div>

                        <div class="text-muted small">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $request->created_at->format('Y/m/d') }}
                        </div>
                    </div>

                </div>

                {{-- وضعیت و حذف --}}
                <div class="d-flex flex-wrap align-items-center gap-2">

                    <span class="badge request-badge {{ $statusClass }}">
                        {{ $statusText }}
                    </span>

                    @if((int) $request->status === 0)
                        <form action="{{ route('my.requests.delete', $request->id) }}"
                              method="POST"
                              onsubmit="return confirm('آیا از حذف این درخواست اطمینان دارید؟');">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-outline-danger btn-sm request-delete-btn">
                                <i class="bi bi-trash me-1"></i>
                                حذف
                            </button>
                        </form>
                    @endif

                </div>

            </div>

            @if($request->description)
                <div class="mt-3 pt-3 border-top text-muted small">
                    {{ $request->description }}
                </div>
            @endif

        </div>

    @empty

        <div class="empty-requests text-center">

            <div class="request-icon mx-auto mb-3" style="width:70px;height:70px;font-size:28px;">
                <i class="bi bi-file-earmark-plus"></i>
            </div>

            <h5 class="fw-bold mb-2">هنوز درخواستی ثبت نکرده‌اید</h5>

            <p class="text-muted mb-4">
                برای شروع همکاری، اولین درخواست خود را ثبت کنید.
            </p>

            <a href="{{ route('cooperation') }}"
               class="btn request-btn request-new-btn">
                <i class="bi bi-plus-lg me-1"></i>
                ثبت درخواست همکاری
            </a>

        </div>

    @endforelse

    {{-- رسیدن به سقف --}}
    @if($requestCount >= 3)
        <div class="alert alert-warning rounded-4 mt-4">
            <i class="bi bi-info-circle me-1"></i>
            شما سقف ۳ درخواست همکاری را ثبت کرده‌اید و امکان ثبت درخواست جدید ندارید.
        </div>
    @endif

</div>

@endsection