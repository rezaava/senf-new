@extends('web.layouts.master')
@section('head')
    <link rel="stylesheet" href="{{ asset('asset/css/organ.css') }}">
    <link rel="stylesheet" href="https://lib.arvancloud.ir/Swiper/9.0.5/swiper-bundle.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .star {
            font-size: 26px;
            color: #ccc;
            cursor: pointer;
        }

        .star.active {
            color: #f5c518;
        }

        .profile-bg {
            border-radius: 0 0 24px 24px;
        }

        .sec-head {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
        }

        .sec-head::before {
            content: '';
            width: 5px;
            height: 20px;
            border-radius: 4px;
            background: var(--color-primary);
        }

        .sec-head h6 {
            margin: 0;
            font-weight: 700;
        }

        .salon-cta-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--color-primary);
            color: #fff;
            text-decoration: none;
            border-radius: 14px;
            padding: 12px 16px;
            margin-top: 16px;
        }

        .salon-cta-btn:hover {
            color: #fff;
            opacity: .92;
        }

        .salon-cta-btn strong {
            display: block;
            font-size: 15px;
        }

        .salon-cta-btn small {
            opacity: .85;
            font-size: 12px;
        }

        .salon-cta-btn i {
            font-size: 20px;
        }

        .about-text {
            line-height: 2;
            color: #555;
            font-size: 14px;
            margin: 0;
        }

        /* گالری */
        .media-filters {
            display: flex;
            gap: 8px;
            margin-bottom: 12px;
            overflow-x: auto;
        }

        .media-filter-btn {
            border: 1px solid #e3e3e3;
            background: #fff;
            color: #666;
            border-radius: 20px;
            padding: 6px 14px;
            font-size: 13px;
            white-space: nowrap;
        }

        .media-filter-btn.active {
            background: var(--color-primary);
            border-color: var(--color-primary);
            color: #fff;
        }

        .media-filter-btn small {
            opacity: .8;
        }

        .media-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }

        .media-item {
            position: relative;
            aspect-ratio: 1 / 1;
            border-radius: 12px;
            overflow: hidden;
            cursor: pointer;
            background: #f2f2f2;
        }

        .media-item img,
        .media-item video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .media-play {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 30px;
            background: rgba(0, 0, 0, .25);
            pointer-events: none;
        }

        .media-more-btn {
            width: 100%;
            margin-top: 12px;
            padding: 9px;
            border-radius: 12px;
            border: 1px solid var(--color-primary);
            background: #fff;
            color: var(--color-primary);
            font-weight: 600;
        }

        /* نمایش تمام صفحه عکس و ویدیو گالری */
        #mediaModal {
            padding: 0 !important;
            z-index: 20000;
        }

        #mediaModal .modal-dialog {
            width: 100%;
            max-width: none;
            height: 100%;
            margin: 0;
            padding: 0;
        }

        #mediaModal .modal-content.media-lightbox {
            position: relative;
            width: 100%;
            height: 100%;
            min-height: 100vh;
            min-height: 100dvh;
            background: #000;
            border: 0;
            border-radius: 0;
            overflow: hidden;
        }

        #mediaModal .media-stage {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100vh;
            height: 100dvh;
            min-height: 0;
            max-height: none;
            padding: 55px 55px 60px;
            box-sizing: border-box;
        }

        #mediaModal .media-stage img,
        #mediaModal .media-stage video {
            display: block;
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
        }

        #mediaModal .media-close {
            position: absolute;
            top: 18px;
            left: 18px;
            z-index: 10;
            width: 32px;
            height: 32px;
            opacity: 1;
            background-color: rgba(255, 255, 255, .2);
            border-radius: 50%;
            padding: 8px;
        }

        #mediaModal .media-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 0;
            background: rgba(255, 255, 255, .2);
            color: #fff;
            font-size: 20px;
        }

        #mediaModal .media-prev {
            right: 15px;
        }

        #mediaModal .media-next {
            left: 15px;
        }

        #mediaModal .media-counter {
            position: absolute;
            bottom: 15px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            color: #fff;
            font-size: 13px;
            background: rgba(255, 255, 255, .15);
            padding: 5px 14px;
            border-radius: 20px;
        }

        /* نمایش تمام صفحه تصاویر اسلایدر بالای صفحه */
        .headerSwiper .swiper-slide img {
            cursor: zoom-in;
        }

        #headerImageModal {
            padding: 0 !important;
            z-index: 20001;
        }

        #headerImageModal .modal-dialog {
            width: 100%;
            max-width: none;
            height: 100%;
            margin: 0;
            padding: 0;
        }

        #headerImageModal .modal-content {
            position: relative;
            width: 100%;
            height: 100%;
            min-height: 100vh;
            min-height: 100dvh;
            background: #000;
            border: 0;
            border-radius: 0;
            overflow: hidden;
        }

        #headerImageModal .header-image-stage {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100vh;
            height: 100dvh;
            padding: 55px 55px 60px;
            box-sizing: border-box;
        }

        #headerImageModal .header-image-stage img {
            display: block;
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
        }

        #headerImageModal .header-image-close {
            position: absolute;
            top: 18px;
            left: 18px;
            z-index: 10;
            width: 36px;
            height: 36px;
            padding: 10px;
            opacity: 1;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, .2);
        }

        #headerImageModal .header-image-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, .2);
            color: #fff;
            font-size: 20px;
        }

        #headerImageModal .header-image-prev {
            right: 15px;
        }

        #headerImageModal .header-image-next {
            left: 15px;
        }

        #headerImageModal .header-image-counter {
            position: absolute;
            bottom: 15px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            padding: 5px 14px;
            border-radius: 20px;
            background: rgba(255, 255, 255, .15);
            color: #fff;
            font-size: 13px;
        }

        body.media-modal-open {
            overflow: hidden !important;
        }

        @media (max-width: 576px) {
            .media-grid {
                gap: 5px;
            }

            .media-item {
                border-radius: 8px;
            }

            #mediaModal .media-stage {
                padding: 55px 42px 60px;
            }

            #mediaModal .media-nav {
                width: 34px;
                height: 34px;
                font-size: 16px;
            }

            #mediaModal .media-prev {
                right: 5px;
            }

            #mediaModal .media-next {
                left: 5px;
            }

            #mediaModal .media-close {
                top: 12px;
                left: 12px;
            }

            #headerImageModal .header-image-stage {
                padding: 55px 42px 60px;
            }

            #headerImageModal .header-image-nav {
                width: 34px;
                height: 34px;
                font-size: 16px;
            }

            #headerImageModal .header-image-prev {
                right: 5px;
            }

            #headerImageModal .header-image-next {
                left: 5px;
            }

            #headerImageModal .header-image-close {
                top: 12px;
                left: 12px;
            }
        }

        .profile-avatar,
        .comment-avatar {
            cursor: zoom-in;
        }

        #profileImageModal {
            z-index: 20002;
            padding: 0 !important;
        }

        #profileImageModal .modal-dialog {
            width: 100%;
            max-width: none;
            height: 100%;
            margin: 0;
        }

        #profileImageModal .modal-content {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            min-height: 100vh;
            min-height: 100dvh;
            background: #000;
            border: 0;
            border-radius: 0;
        }

        #profileImageModal .profile-image-full {
            max-width: 95%;
            max-height: 90vh;
            max-height: 90dvh;
            width: auto;
            height: auto;
            object-fit: contain;
        }

        #profileImageModal .profile-image-close {
            position: absolute;
            top: 18px;
            left: 18px;
            z-index: 10;
            padding: 10px;
            opacity: 1;
            background-color: rgba(255, 255, 255, .2);
            border-radius: 50%;
        }

        .discount-card {
            border: 1px dashed #d9b5ca;
            background: linear-gradient(135deg, #fff8fc, #fff);
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 12px;
        }

        .discount-code {
            direction: ltr;
            display: inline-block;
            background: #6d3358;
            color: #fff;
            padding: 7px 13px;
            border-radius: 8px;
            font-weight: 700;
            letter-spacing: 1px;
            font-size: 15px;
        }

        .discount-value {
            color: #6d3358;
            font-weight: 800;
            font-size: 17px;
        }

        .discount-info {
            color: #888;
            font-size: 12px;
        }
    </style>
@endsection

@section('content')
    @php
        $score = $comments->avg('score') ?? 0;
        $imagesCount = $mediaItems->where('type', '!=', 'video')->count();
        $videosCount = $mediaItems->where('type', 'video')->count();
        $about =
            $salon->description ?:
            'این یک متن تستی درباره‌ی سالن است. در این بخش مدیر سالن می‌تواند درباره‌ی سابقه، تخصص‌ها، امکانات و فضای سالن توضیح بنویسد. این متن بعداً از پنل مدیریت قابل ویرایش خواهد بود.';
        $contactPhone = $salon->phone ?: $salon->mobile;
        $fullAddress = trim($salon->address . ($salon->address_details ? '، ' . $salon->address_details : ''));
        $salonSlideCount = $salonPhotos->count() > 0 ? $salonPhotos->count() : 1;
    @endphp

    {{-- اسلایدر بالای صفحه --}}
    <div class="profile-bg w-100 position-relative">
        <div class="swiper headerSwiper">
            <div class="swiper-wrapper">
                @if ($salonPhotos->count() > 0)
                    @foreach ($salonPhotos as $photo)
                        <div class="swiper-slide">
                            <img src="{{ asset($photo->path) }}" alt="{{ $salon->name }}" class="w-100 h-100 object-fit-cover">
                        </div>
                    @endforeach
                @else
                    <div class="swiper-slide">
                        <img src="{{ asset($salon->image ?? 'files/no-image.png') }}" alt="{{ $salon->name }}"
                            class="w-100 h-100 object-fit-cover">
                    </div>
                @endif

                @foreach ($gallery as $item)
                    <div class="swiper-slide">
                        <img src="{{ asset($item->path) }}" alt="{{ $item->title }}" class="w-100 h-100 object-fit-cover">
                    </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
        </div>

        <div
            class="position-absolute top-0 w-100 px-3 pt-2 d-flex justify-content-between align-items-center header-overlay">
            <div class="text-center stat-divider">
                <a href="{{ route('home') }}">
                    <div class="back-search-icon rounded-circle">
                        <i class="bi bi-chevron-right start-0"></i>
                    </div>
                </a>
            </div>
        </div>

        <div class="header-filter-buttons" data-portfolio-start="{{ $salonSlideCount }}">
            <button class="filter-btn active" data-slide-type="salon">عکس سالن</button>
            @if ($gallery->count() > 0)
                <button class="filter-btn" data-slide-type="gallery">نمونه کار</button>
            @endif
        </div>
    </div>

    <div class="container pt-3">
        {{-- اطلاعات سالن --}}
        <div class="card shadow-sm rounded-4 p-3 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-dark m-0">{{ $salon->name }}</h5>
                <img src="{{ asset($salon->image ?? 'files/no-image.png') }}" class="rounded-circle profile-avatar"
                    alt="{{ $salon->name }}">
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                @if ($comments->count() > 0)
                    <div class="d-flex align-items-center gap-1">
                        <i class="bi bi-star-fill text-warning"></i>
                        <strong>{{ number_format($score, 1) }}</strong>
                        <small class="text-muted">({{ number_format($comments->count()) }} نظر)</small>
                    </div>
                @else
                    <small class="text-muted">هنوز دیدگاهی ثبت نشده است</small>
                @endif
                <a href="#comment-section" class="small text-decoration-none" style="color: var(--color-primary);">
                    مشاهده نظرات <i class="bi bi-chevron-left"></i>
                </a>
            </div>

            <div class="d-inline-flex gap-2 flex-wrap">
                <span class="badge organ-badge bg-opacity-10">فعال</span>
                <span class="badge organ-badge bg-opacity-10">ویژه</span>
            </div>

            <a href="{{ route('salon.services', ['salon' => $salon]) }}" class="salon-cta-btn">
                <span>
                    <strong>مشاهده خدمات و رزرو نوبت</strong>
                </span>
                <i class="bi bi-arrow-left"></i>
            </a>
        </div>

        {{-- کدهای تخفیف --}}
        @if($discountCodes->isNotEmpty())
            <div class="card shadow-sm p-3 rounded-4 mb-4">
                <div class="sec-head">
                    <h6>کدهای تخفیف فعال</h6>
                </div>

                <p class="text-muted small mb-3">
                    از کدهای زیر برای دریافت تخفیف استفاده کنید.
                </p>

                @foreach($discountCodes as $discount)
                    <div class="discount-card">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                            <span class="discount-code">
                                {{ $discount->code }}
                            </span>

                            <span class="discount-value">
                                @if($discount->type === 'percent')
                                    {{ number_format($discount->value) }}٪ تخفیف
                                @else
                                    {{ number_format($discount->value) }} تومان تخفیف
                                @endif
                            </span>
                        </div>

                        <div class="discount-info d-flex justify-content-between flex-wrap gap-2">
                            <span>
                                <i class="bi bi-calendar-check"></i>
                                تا {{ Jdate($discount->expires_at)->format('Y/m/d') }}
                            </span>

                            @if($discount->usage_limit)
                                <span>
                                    <i class="bi bi-ticket-perforated"></i>
                                    ظرفیت باقی‌مانده:
                                    {{ max(0, $discount->usage_limit - $discount->usage_count) }}
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
        {{-- درباره سالن --}}
        <div class="card shadow-sm p-3 rounded-4 mb-4">
            <div class="sec-head">
                <h6>درباره سالن</h6>
            </div>
            <p class="about-text">{!! nl2br(e($about)) !!}</p>
        </div>

        {{-- گالری سالن و خدمات --}}
        <div class="card shadow-sm p-3 rounded-4 mb-4">
            <div class="sec-head">
                <h6>گالری سالن</h6>
            </div>

            @if ($galleryItems->isEmpty())
                <p class="text-muted text-center py-3 mb-0">
                    هنوز تصویر یا ویدیویی برای این سالن ثبت نشده است
                </p>
            @else
                @php
                    $imagesCount = $galleryItems->where('type', '!=', 'video')->count();
                    $videosCount = $galleryItems->where('type', 'video')->count();
                @endphp

                <div class="media-filters">
                    <button type="button" class="media-filter-btn active" data-filter="all">
                        همه ({{ $galleryItems->count() }})
                    </button>

                    <button type="button" class="media-filter-btn" data-filter="image">
                        عکس ({{ $imagesCount }})
                    </button>

                    <button type="button" class="media-filter-btn" data-filter="video">
                        ویدیو ({{ $videosCount }})
                    </button>

                    @foreach ($services as $service)
                        @if ($galleryItems->contains('service_filter', 'service-' . $service->id))
                            <button type="button" class="media-filter-btn" data-filter="service-{{ $service->id }}">
                                {{ $service->service->name ?? 'خدمت' }}
                            </button>
                        @endif
                    @endforeach
                </div>

                <div class="media-grid" id="mediaGrid">
                    @foreach ($galleryItems as $item)
                        @php
                            $isVideo = $item->type === 'video';
                            $isServiceImage = isset($item->service_filter);
                            $filterType = $isServiceImage ? $item->service_filter : ($isVideo ? 'video' : 'image');
                        @endphp

                        <div class="media-item d-none" data-type="{{ $isVideo ? 'video' : 'image' }}"
                            data-filter="{{ $filterType }}" data-src="{{ asset($item->path) }}"
                            data-title="{{ $item->title ?? '' }}">

                            @if ($isVideo)
                                <video src="{{ asset($item->path) }}#t=0.1" preload="metadata" muted playsinline></video>
                                <span class="media-play">
                                    <i class="bi bi-play-circle-fill"></i>
                                </span>
                            @else
                                <img src="{{ asset($item->path) }}"
                                    alt="{{ $isServiceImage ? $item->service_name : $item->title ?? 'تصویر سالن' }}" loading="lazy">

                                @if ($isServiceImage)
                                    <span class="service-image-label">
                                        {{ $item->service_name }}
                                    </span>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>

                <div id="mediaEmpty" class="text-muted text-center py-3 d-none">
                    موردی در این دسته وجود ندارد
                </div>

                <button type="button" id="mediaMore" class="media-more-btn d-none">
                    نمایش بیشتر
                </button>
            @endif
        </div>
        {{-- آدرس سالن --}}
<div class="card shadow-sm p-3 rounded-4 mb-4">
    <div class="sec-head">
        <h6>راه‌های ارتباطی با سالن</h6>
    </div>

    <div class="d-flex gap-3 align-items-start mb-3">
        <i class="bi bi-geo-alt-fill"
           style="color: var(--color-primary); font-size: 20px;"></i>

        <div>
            <div>{{ $salon->address ?: 'آدرسی ثبت نشده است' }}</div>

            @if ($salon->address_details)
                <small class="text-muted">{{ $salon->address_details }}</small>
            @endif
        </div>
    </div>

    <div class="d-flex flex-wrap gap-3 align-items-center fs-4 m-auto">

        @if ($salon->phone)
            <a href="tel:{{ $salon->phone }}" title="تلفن ثابت">
                <i class="bi bi-telephone"></i>
            </a>
        @endif

        @if ($salon->mobile)
            <a href="tel:{{ $salon->mobile }}" title="موبایل">
                <i class="bi bi-phone"></i>
            </a>
        @endif

        @if ($salon->email)
            <a href="mailto:{{ $salon->email }}" title="ایمیل">
                <i class="bi bi-envelope"></i>
            </a>
        @endif

        @if ($salon->instagram)
            <a href="{{ Str::startsWith($salon->instagram, ['http://', 'https://']) ? $salon->instagram : 'https://instagram.com/' . ltrim($salon->instagram, '@') }}"
               target="_blank" rel="noopener noreferrer" title="اینستاگرام">
                <i class="bi bi-instagram"></i>
            </a>
        @endif

        @if ($salon->whatsapp)
            <a href="https://wa.me/{{ preg_replace('/\D/', '', $salon->whatsapp) }}"
               target="_blank" rel="noopener noreferrer" title="واتساپ">
                <i class="bi bi-whatsapp"></i>
            </a>
        @endif

        @if ($salon->telegram)
            <a href="{{ Str::startsWith($salon->telegram, ['http://', 'https://']) ? $salon->telegram : 'https://t.me/' . ltrim($salon->telegram, '@') }}"
               target="_blank" rel="noopener noreferrer" title="تلگرام">
                <i class="bi bi-telegram"></i>
            </a>
        @endif

        @if ($salon->linkedin)
            <a href="{{ Str::startsWith($salon->linkedin, ['http://', 'https://']) ? $salon->linkedin : 'https://www.linkedin.com/in/' . ltrim($salon->linkedin, '@') }}"
               target="_blank" rel="noopener noreferrer" title="لینکدین">
                <i class="bi bi-linkedin"></i>
            </a>
        @endif

        @if ($salon->eitaa)
            <a href="{{ Str::startsWith($salon->eitaa, ['http://', 'https://']) ? $salon->eitaa : 'https://eitaa.com/' . ltrim($salon->eitaa, '@') }}"
               target="_blank" rel="noopener noreferrer" title="ایتا">
                <i class="bi bi-chat-dots"></i>
            </a>
        @endif

        @if ($salon->rubika)
            <a href="{{ Str::startsWith($salon->rubika, ['http://', 'https://']) ? $salon->rubika : 'https://rubika.ir/' . ltrim($salon->rubika, '@') }}"
               target="_blank" rel="noopener noreferrer" title="روبیکا">
                <i class="bi bi-chat-square-dots"></i>
            </a>
        @endif

    </div>
</div>
        {{-- نظرات --}}
        <div class="card shadow-sm p-3 rounded-4 mb-4" id="comment-section">
            <div class="section-title pb-3 d-flex justify-content-between">
                <div class="d-flex align-items-center">
                    <span class="vertical-line rounded"
                        style="display: inline-block; width: 5px; height: 20px; background-color: var(--color-primary); margin-left: 10px;"></span>
                    <h6 class="title fw-bold d-inline m-0">دیدگاه کاربران</h6>
                </div>
                <div class="align-content-center">
                    <button class="btn btn-sm btn-main" data-bs-toggle="modal" data-bs-target="#myModal">ارسال
                        دیدگاه</button>
                </div>
            </div>

            <div class="row g-2 mb-2 comments-row ps-1" style="margin-left: 1px;">
                @forelse ($comments as $comment)
                    <div class="comment-card">
                        <div class="comment-header">
                            <img src="{{ asset($comment->user?->image ?? 'files/no-image.png') }}" class="comment-avatar"
                                alt="{{ $comment->name }}">
                            <div class="w-100 d-flex justify-content-between">
                                <h6 class="mb-0">{{ $comment->name }}</h6>
                                <div class="d-flex align-items-center">
                                    @for ($i = 0; $i < 5; $i++)
                                        @if ($i < ($comment->score ?? 0))
                                            <i class="fa-solid fa-star text-warning small"></i>
                                        @else
                                            <i class="fa-regular fa-star text-warning small"></i>
                                        @endif
                                    @endfor
                                    <span class="text-muted small ms-2">{{ Jdate($comment->created_at)->ago() }}</span>
                                </div>
                            </div>
                        </div>
                        <p class="mb-0">{{ $comment->text }}</p>
                    </div>
                @empty
                    <p class="text-muted text-center py-3 mb-0">اولین نفری باشید که دیدگاه ثبت می‌کند</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- مودال ارسال دیدگاه --}}
    <div class="modal fade" id="myModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <div style="direction: ltr;">
                        <div class="p-0 mb-4" dir="rtl">
                            <div class="mb-3 mt-3">
                                <div class="autocomplete" id="autocompleteBoxdescription">
                                    <textarea id="searchInputdescription" name="description" rows="4"
                                        oninput="nameinput('description')"></textarea>
                                    <label for="searchInputdescription" style="top: 10px;">متن دیدگاه</label>
                                    <span class="clear-btn" id="clearBtn_description" onclick="clearInput('description')"
                                        style="top: 23px;">×</span>
                                </div>
                            </div>
                            <div class="mb-3 text-center" dir="ltr">
                                <div id="ratingStars" class="d-flex justify-content-center gap-1">
                                    <i class="fa fa-star star" data-value="1"></i>
                                    <i class="fa fa-star star" data-value="2"></i>
                                    <i class="fa fa-star star" data-value="3"></i>
                                    <i class="fa fa-star star" data-value="4"></i>
                                    <i class="fa fa-star star" data-value="5"></i>
                                </div>
                                <input type="hidden" id="ratingValue" value="0">
                            </div>
                        </div>
                        <div class="d-flex justify-content-start gap-3 align-items-center">
                            <button type="button" class="btn btn-primary d-flex align-items-center px-4 py-2"
                                id="submitComment">ارسال دیدگاه</button>
                            <button type="button" class="btn btn-outline-danger px-4 py-2"
                                data-bs-dismiss="modal">لغو</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- نمایش تمام صفحه عکس و ویدیو گالری --}}
    <div class="modal fade" id="mediaModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content media-lightbox">
                <button type="button" class="btn-close btn-close-white media-close" data-bs-dismiss="modal"
                    aria-label="بستن"></button>

                <div class="media-stage" id="mediaStage"></div>

                <button type="button" class="media-nav media-prev" id="mediaPrev" aria-label="قبلی">
                    <i class="bi bi-chevron-right"></i>
                </button>

                <button type="button" class="media-nav media-next" id="mediaNext" aria-label="بعدی">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <div class="media-counter" id="mediaCounter"></div>
            </div>
        </div>
    </div>

    {{-- نمایش تمام صفحه تصاویر اسلایدر هدر --}}
    <div class="modal fade" id="headerImageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <button type="button" class="btn-close btn-close-white header-image-close" data-bs-dismiss="modal"
                    aria-label="بستن"></button>

                <div class="header-image-stage" id="headerImageStage"></div>

                <button type="button" class="header-image-nav header-image-prev" id="headerImagePrev"
                    aria-label="تصویر قبلی">
                    <i class="bi bi-chevron-right"></i>
                </button>

                <button type="button" class="header-image-nav header-image-next" id="headerImageNext"
                    aria-label="تصویر بعدی">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <div class="header-image-counter" id="headerImageCounter"></div>
            </div>
        </div>
    </div>
    {{-- نمایش تمام صفحه عکس پروفایل --}}
    <div class="modal fade" id="profileImageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <button type="button" class="btn-close btn-close-white profile-image-close" data-bs-dismiss="modal"
                    aria-label="بستن"></button>

                <img src="" alt="تصویر پروفایل" class="profile-image-full" id="profileImageFull">
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://lib.arvancloud.ir/Swiper/9.0.5/swiper-bundle.js"></script>

    {{-- اسلایدر هدر --}}
    <script>
        const headerSwiper = new Swiper(".headerSwiper", {
            slidesPerView: 1,
            spaceBetween: 0,
            loop: false,
            pagination: {
                el: ".headerSwiper .swiper-pagination",
                clickable: true
            },
            keyboard: true,
        });

        const portfolioStartIndex = parseInt(
            document.querySelector('.header-filter-buttons')?.dataset.portfolioStart || 1
        );

        document.querySelectorAll('.header-filter-buttons .filter-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.header-filter-buttons .filter-btn')
                    .forEach(b => b.classList.remove('active'));

                this.classList.add('active');

                headerSwiper.slideTo(
                    this.dataset.slideType === 'salon' ? 0 : portfolioStartIndex
                );
            });
        });

        headerSwiper.on('slideChange', function () {
            document.querySelectorAll('.header-filter-buttons .filter-btn')
                .forEach(b => b.classList.remove('active'));

            const type = headerSwiper.activeIndex < portfolioStartIndex ? 'salon' : 'gallery';

            document.querySelector(
                '.filter-btn[data-slide-type="' + type + '"]'
            )?.classList.add('active');
        });
    </script>

    {{-- نمایش تمام صفحه تصاویر اسلایدر هدر --}}
    <script>
        (function () {
            const modalEl = document.getElementById('headerImageModal');
            const stage = document.getElementById('headerImageStage');
            const counter = document.getElementById('headerImageCounter');

            if (!modalEl || !stage) return;

            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

            let images = [];
            let currentIndex = 0;
            let startX = null;
            let startY = null;

            function collectImages() {
                images = Array.from(
                    document.querySelectorAll('.headerSwiper .swiper-slide img')
                );
            }

            function showImage(index) {
                if (!images.length) return;

                currentIndex = (index + images.length) % images.length;

                const source = images[currentIndex];
                const image = document.createElement('img');

                image.src = source.currentSrc || source.src;
                image.alt = source.alt || '';

                stage.replaceChildren(image);

                counter.textContent = `${currentIndex + 1} / ${images.length}`;

                document.getElementById('headerImagePrev')
                    .classList.toggle('d-none', images.length < 2);

                document.getElementById('headerImageNext')
                    .classList.toggle('d-none', images.length < 2);
            }

            document.querySelectorAll('.headerSwiper .swiper-slide img').forEach(img => {
                img.addEventListener('click', function () {
                    collectImages();

                    const clickedIndex = images.indexOf(this);

                    if (clickedIndex === -1) return;

                    showImage(clickedIndex);
                    modal.show();
                });
            });

            document.getElementById('headerImagePrev').addEventListener('click', function () {
                showImage(currentIndex - 1);
            });

            document.getElementById('headerImageNext').addEventListener('click', function () {
                showImage(currentIndex + 1);
            });

            document.addEventListener('keydown', function (e) {
                if (!modalEl.classList.contains('show')) return;

                if (e.key === 'ArrowLeft') {
                    e.preventDefault();
                    showImage(currentIndex + 1);
                }

                if (e.key === 'ArrowRight') {
                    e.preventDefault();
                    showImage(currentIndex - 1);
                }
            });

            stage.addEventListener('touchstart', function (e) {
                startX = e.changedTouches[0].clientX;
                startY = e.changedTouches[0].clientY;
            }, {
                passive: true
            });

            stage.addEventListener('touchend', function (e) {
                if (startX === null) return;

                const dx = e.changedTouches[0].clientX - startX;
                const dy = e.changedTouches[0].clientY - startY;

                startX = null;
                startY = null;

                if (Math.abs(dx) < 50 || Math.abs(dx) < Math.abs(dy)) return;

                if (dx < 0) {
                    showImage(currentIndex + 1);
                } else {
                    showImage(currentIndex - 1);
                }
            }, {
                passive: true
            });

            modalEl.addEventListener('hidden.bs.modal', function () {
                stage.replaceChildren();
            });
        })();
    </script>

    {{-- گالری سالن: فیلتر، نمایش بیشتر و نمایش تمام صفحه --}}
    <script>
        (function () {
            const items = Array.from(document.querySelectorAll('#mediaGrid .media-item'));
            if (!items.length) return;

            const PAGE_SIZE = 6;
            let filter = 'all';
            let limit = PAGE_SIZE;
            let matched = [];
            let index = 0;

            const moreBtn = document.getElementById('mediaMore');
            const emptyBox = document.getElementById('mediaEmpty');

            function render() {
                matched = items.filter(el => {
                    if (filter === 'all') return true;
                    if (filter === 'image' || filter === 'video') {
                        return el.dataset.type === filter;
                    }
                    return el.dataset.filter === filter;
                });

                items.forEach(el => el.classList.add('d-none'));

                matched.slice(0, limit).forEach(el => {
                    el.classList.remove('d-none');
                });

                moreBtn.classList.toggle('d-none', matched.length <= limit);
                emptyBox.classList.toggle('d-none', matched.length > 0);
            }

            render();

            document.querySelectorAll('.media-filter-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    document.querySelectorAll('.media-filter-btn')
                        .forEach(b => b.classList.remove('active'));

                    this.classList.add('active');
                    filter = this.dataset.filter;
                    limit = PAGE_SIZE;
                    render();
                });
            });

            moreBtn.addEventListener('click', function () {
                limit += PAGE_SIZE;
                render();
            });

            // نمایشگر تمام صفحه گالری
            const modalEl = document.getElementById('mediaModal');
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            const stage = document.getElementById('mediaStage');
            const counter = document.getElementById('mediaCounter');

            function show(i) {
                if (!matched.length) return;

                index = (i + matched.length) % matched.length;

                const el = matched[index];
                stage.innerHTML = '';

                let node;

                if (el.dataset.type === 'video') {
                    node = document.createElement('video');
                    node.src = el.dataset.src;
                    node.controls = true;
                    node.autoplay = true;
                    node.playsInline = true;
                    node.preload = 'metadata';
                } else {
                    node = document.createElement('img');
                    node.src = el.dataset.src;
                    node.alt = el.dataset.title || '';
                }

                stage.appendChild(node);

                counter.textContent = (index + 1) + ' / ' + matched.length;

                document.querySelectorAll('#mediaModal .media-nav').forEach(btn => {
                    btn.classList.toggle('d-none', matched.length < 2);
                });
            }

            items.forEach(el => {
                el.addEventListener('click', function () {
                    const clickedIndex = matched.indexOf(el);
                    if (clickedIndex === -1) return;

                    show(clickedIndex);
                    modal.show();
                });
            });

            document.getElementById('mediaPrev').addEventListener('click', function () {
                show(index - 1);
            });

            document.getElementById('mediaNext').addEventListener('click', function () {
                show(index + 1);
            });

            modalEl.addEventListener('show.bs.modal', function () {
                document.body.classList.add('media-modal-open');
            });

            modalEl.addEventListener('hidden.bs.modal', function () {
                stage.innerHTML = '';
                document.body.classList.remove('media-modal-open');
            });

            document.addEventListener('keydown', function (e) {
                if (!modalEl.classList.contains('show')) return;

                if (e.key === 'ArrowLeft') {
                    e.preventDefault();
                    show(index + 1);
                }

                if (e.key === 'ArrowRight') {
                    e.preventDefault();
                    show(index - 1);
                }
            });

            let startX = null;
            let startY = null;

            stage.addEventListener('touchstart', function (e) {
                startX = e.changedTouches[0].clientX;
                startY = e.changedTouches[0].clientY;
            }, {
                passive: true
            });

            stage.addEventListener('touchend', function (e) {
                if (startX === null || e.target.tagName === 'VIDEO') {
                    startX = null;
                    startY = null;
                    return;
                }

                const dx = e.changedTouches[0].clientX - startX;
                const dy = e.changedTouches[0].clientY - startY;

                startX = null;
                startY = null;

                if (Math.abs(dx) < 50 || Math.abs(dx) < Math.abs(dy)) return;

                if (dx < 0) {
                    show(index + 1);
                } else {
                    show(index - 1);
                }
            }, {
                passive: true
            });
        })();
    </script>

    {{-- دیدگاه‌ها --}}
    <script>
        function nameinput(id) {
            const input = document.getElementById("searchInput" + id);
            const box = document.getElementById("autocompleteBox" + id);
            const clearBtn = document.getElementById("clearBtn_" + id);

            if (input.value.length > 0) {
                box.classList.add("filled");
                clearBtn.style.display = "block";
            } else {
                box.classList.remove("filled");
                clearBtn.style.display = "none";
            }
        }

        function clearInput(id) {
            const box = document.getElementById("autocompleteBox" + id);
            const input = document.getElementById("searchInput" + id);

            box.classList.remove("filled");
            input.value = "";
            document.getElementById("clearBtn_" + id).style.display = "none";
        }

        let selectedRating = 0;

        $(document).on("click", ".star", function () {
            selectedRating = $(this).data("value");
            $("#ratingValue").val(selectedRating);

            $(".star").each(function () {
                $(this).toggleClass(
                    "active",
                    $(this).data("value") <= selectedRating
                );
            });
        });

        $("#submitComment").on("click", function () {
            const text = $("#searchInputdescription").val().trim();
            const score = $("#ratingValue").val();

            if (!text) {
                Swal.fire({
                    title: "خطا",
                    text: "متن دیدگاه خود را وارد کنید.",
                    icon: "error",
                    timer: 3000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    width: 400
                });
                return;
            }

            if (score == 0) {
                Swal.fire({
                    title: "خطا",
                    text: "لطفا امتیاز خود را ثبت کنید",
                    icon: "error",
                    timer: 3000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    width: 400
                });
                return;
            }

            $.ajax({
                url: "/comments/store",
                method: "POST",
                data: {
                    _token: $('meta[name="csrf-token"]').attr("content"),
                    text: text,
                    score: score,
                    commentable_type: "App\\Models\\Organ",
                    commentable_id: {{ $salon->id }}
                        },
                success: function () {
                    Swal.fire({
                        title: "موفق",
                        text: "دیدگاه شما با موفقیت ثبت شد و پس از تایید نمایش داده میشود.",
                        icon: "success",
                        timer: 3000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        width: 400
                    });

                    $("#myModal").modal("hide");
                    $("#searchInputdescription").val("");
                    $("#ratingValue").val(0);
                    $(".star").removeClass("active");
                },
                error: function () {
                    Swal.fire({
                        title: "خطا",
                        text: "مشکلی در ارسال دیدگاه رخ داد.",
                        icon: "error",
                        timer: 3000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        width: 400
                    });
                }
            });
        });
    </script>
    <script>
        (function () {
            const modalEl = document.getElementById('profileImageModal');
            const fullImage = document.getElementById('profileImageFull');

            if (!modalEl || !fullImage) return;

            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

            document.addEventListener('click', function (e) {
                const image = e.target.closest('.profile-avatar, .comment-avatar');

                if (!image) return;

                fullImage.src = image.currentSrc || image.src;
                fullImage.alt = image.alt || 'تصویر پروفایل';

                modal.show();
            });

            modalEl.addEventListener('hidden.bs.modal', function () {
                fullImage.src = '';
            });
        })();
    </script>
@endsection