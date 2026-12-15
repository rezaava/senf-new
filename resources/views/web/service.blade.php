@extends('web.layouts.master')
@section('head')
    <link rel="stylesheet" href="https://lib.arvancloud.ir/Swiper/9.0.5/swiper-bundle.css">
    <link rel="stylesheet" href="{{ asset('asset/css/service.css') }}">
    <style>
        .service-card {
            width: 80px;
            height: 110px;
        }

        .service-icon img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }

        .splide__arrows {
            display: none;
        }

        .star {
            font-size: 26px;
            color: #ccc;
            cursor: pointer;
        }

        .star.active {
            color: #f5c518;
        }

        .service-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 15px;
            cursor: pointer;
        }

        .day-item.full-day:not(.active) {
            background-color: #fdecee;
            border-color: #f1c0c6;
        }

        .day-item .day-flag {
            display: block;
            font-size: 10px;
            margin-top: 2px;
        }

        .day-item.full-day .day-flag {
            color: #dc3545;
            font-weight: 600;
        }

        .day-item.off-day .day-flag {
            color: #999;
        }

        .time-slot.full {
            background: #fff6f6;
            border: 1px dashed #e5a3a9;
            cursor: pointer;
        }

        .time-slot.full .fw-bold {
            color: #999;
        }

        .slot-full-label {
            color: #dc3545;
            font-size: 11px;
            font-weight: 600;
        }

        .time-slot.disabled:hover {
            transform: none;
        }

        .service-image-swiper {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
        }

        .service-image-swiper .swiper-slide {
            overflow: hidden;
        }

        .service-image-swiper .swiper-button-next,
        .service-image-swiper .swiper-button-prev {
            color: #fff;
            background: rgba(0, 0, 0, 0.3);
            width: 36px;
            height: 36px;
            border-radius: 50%;
        }

        .service-image-swiper .swiper-button-next::after,
        .service-image-swiper .swiper-button-prev::after {
            font-size: 16px;
        }

        .service-image-swiper .swiper-pagination-bullet-active {
            background: var(--color-primary);
        }

        .service-fullscreen-modal {
            padding: 0 !important;
            background: #000;
        }

        .service-fullscreen-modal .modal-dialog {
            width: 100%;
            max-width: 100%;
            height: 100%;
            margin: 0;
        }

        .service-fullscreen-modal .modal-content {
            width: 100%;
            height: 100%;
            border: 0;
            border-radius: 0;
            background: #000;
        }

        .service-fullscreen-modal .modal-header {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            z-index: 20;
            border: 0;
            padding: 20px;
            justify-content: flex-end;
        }

        .service-fullscreen-modal .btn-close {
            width: 18px;
            height: 18px;
            padding: 10px;
            border-radius: 50%;
            background-color: #fff;
            opacity: 1;
        }

        .service-fullscreen-modal .modal-body {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            height: 100%;
        }

        .service-fullscreen-swiper {
            width: 100%;
            height: 100%;
        }

        .service-fullscreen-swiper .swiper-slide {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
        }

        .service-fullscreen-swiper .swiper-slide img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            user-select: none;
        }

        .service-fullscreen-swiper .swiper-button-next,
        .service-fullscreen-swiper .swiper-button-prev {
            color: #fff;
            background: rgba(255, 255, 255, 0.15);
            width: 44px;
            height: 44px;
            border-radius: 50%;
        }

        .service-fullscreen-swiper .swiper-button-next::after,
        .service-fullscreen-swiper .swiper-button-prev::after {
            font-size: 20px;
        }

        .service-fullscreen-swiper .swiper-pagination {
            color: #fff;
        }

        .service-fullscreen-swiper .swiper-pagination-bullet {
            background: #fff;
        }

        @media (max-width: 576px) {
            .service-image {
                height: 220px;
            }

            .service-fullscreen-swiper .swiper-button-next,
            .service-fullscreen-swiper .swiper-button-prev {
                width: 34px;
                height: 34px;
            }

            .service-fullscreen-swiper .swiper-button-next::after,
            .service-fullscreen-swiper .swiper-button-prev::after {
                font-size: 16px;
            }
        }
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
@section('content')
    <!-- هدر خدمت -->
    <div class="service-header w-100 position-relative d-flex align-items-center justify-content-between px-3 py-2">
        <div class="back-btn bg-white">
            <a href="{{ route('salon', ['salon' => $organService->organ->id]) }}">
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="service-title text-center flex-grow-1 mx-2">
            <h6 class="fw-bold mb-0">{{ $organService->service->name }}</h6>
        </div>
        @php
            $isFavorited = Auth::user()->favorites()->where('organ_services.id', $organService->id)->exists();
        @endphp
        <div class="like-div bg-white {{ $isFavorited ? 'active' : '' }}" data-organ-service-id="{{ $organService->id }}">
            <button class="like-btn {{ $isFavorited ? 'active' : '' }}" data-organ-service-id="{{ $organService->id }}">
                <i class="bi {{ $isFavorited ? 'bi-heart-fill' : 'bi-heart' }}"></i>
            </button>
        </div>
    </div>
    <div class="row g-0">
        <div class="col-12 px-3">
            <div class="service-info-card shadow-sm border">
                @if ($organService->gallery->count() > 0)
                    <div class="swiper service-image-swiper mb-3">
                        <div class="swiper-wrapper">
                            @foreach ($organService->gallery as $item)
                                <div class="swiper-slide">
                                    <img src="{{ asset($item->path) }}" class="service-image"
                                        alt="{{ $organService->service->name }}" data-gallery-index="{{ $loop->index }}">
                                </div>
                            @endforeach
                        </div>
                        @if ($organService->gallery->count() > 1)
                            <div class="swiper-pagination service-image-pagination"></div>
                            <div class="swiper-button-next service-image-next"></div>
                            <div class="swiper-button-prev service-image-prev"></div>
                        @endif
                    </div>
                @else
                    <img src="{{ asset('images/test.webp') }}" class="service-image"
                        alt="{{ $organService->service->name }}">
                @endif
                {{-- ⭐ ستاره و امتیاز --}}
                <div class="d-flex align-items-center mb-3 gap-1">
                    <i class="bi bi-star-fill text-warning" style="font-size: 14px;"></i>
                    @php
                        $score = $comments->count() > 0 ? $comments->sum('score') / $comments->count() : 0;
                    @endphp
                    <span class="fw-bold" style="font-size: 14px;">{{ number_format($score, 1) }}</span>
                    <small class="text-muted" style="font-size: 11px;">
                        ({{ number_format($comments->count()) }} نظر)
                    </small>
                </div>
                <p>{{ $organService->description }}</p>
                <ul class="feature-list">
                    <li>
                        <i class="bi bi-clock"></i>
                        <a href="{{ route('salon', ['salon' => $organService->organ]) }}">
                            سالن: {{ $organService->organ->name }}
                        </a>
                    </li>
                    <li>
                        <i class="bi bi-clock"></i>
                        زمان تقریبی: {{ $organService->time ? Jdate($organService->time)->format('H:i') : '-' }}
                    </li>
                    <li>
                        <a href="{{ route('consultation.create', $organService) }}"
                            class="text-reset text-decoration-none">
                            <i class="bi bi-check-circle"></i> مشاوره رایگان
                            <i class="bi bi-chevron-left" style="font-size: 10px;"></i>
                        </a>
                    </li>
                </ul>
                <div class="price-section flex-column text-start">
                    <div class="w-100">
                        <span class="discount-price">
                            محدودیت قیمت از
                            {{ number_format($organService->price) }}
                            {{ $organService->price_max > 0 ? ' تا ' . number_format($organService->price_max) : '' }}
                            تومان
                        </span>
                    </div>
                </div>
                <button class="btn reserve-btn-service w-100 mt-4" data-bs-toggle="modal"
                    data-bs-target="#reservationModal">
                    <i class="bi bi-calendar-check ms-2"></i> رزرو نوبت
                </button>
            </div>
        </div>
    </div>
    <div class="row g-0 mb-5">
        <div class="col-12 px-3">
            <div class="service-info-card mt-4 shadow-sm border">
                <div class="section-title pb-3 d-flex justify-content-between">
                    <div class="d-flex align-items-center">
                        <span class="vertical-line rounded"
                            style="display: inline-block; width: 5px; height: 20px; background-color: var(--color-primary); margin-left: 10px;"></span>
                        <h6 class="title fw-bold d-inline m-0">دیدگاه کاربران</h6>
                    </div>
                    <div class="align-content-center">
                        <button class="btn btn-sm btn-main" data-bs-toggle="modal" data-bs-target="#myModal">
                            ارسال دیدگاه
                        </button>
                    </div>
                </div>
                @foreach ($comments as $comment)
                    <div class="comment-card">
                        <div class="comment-header">
                            <img src="{{ asset($comment->user->image ?? 'files/no-image.png') }}" class="comment-avatar"
                                alt="{{ $comment->name }}">
                            <div class="w-100 d-flex justify-content-between">
                                <h6 class="mb-0">{{ $comment->user->name }}</h6>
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
                @endforeach
            </div>
        </div>
    </div>
    <!-- مودال نظر -->
    <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <div style="direction: ltr;">
                        <div class="p-0 mb-4" dir="rtl">
                            <div class="mb-3 mt-3">
                                <div class="autocomplete" id="autocompleteBoxdescription">
                                    <textarea id="searchInputdescription" name="description" rows="4" oninput="nameinput('description')"></textarea>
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
                                id="submitComment">
                                ارسال دیدگاه
                            </button>
                            <button type="button" class="btn btn-outline-danger px-4 py-2" data-bs-dismiss="modal">
                                لغو
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- مودال تمام‌صفحه گالری -->
    @if ($organService->gallery->count() > 0)
        <div class="modal fade service-fullscreen-modal" id="serviceGalleryModal" tabindex="-1" aria-hidden="true"
            data-bs-backdrop="true">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="بستن"></button>
                    </div>
                    <div class="modal-body">
                        <div class="swiper service-fullscreen-swiper">
                            <div class="swiper-wrapper">
                                @foreach ($organService->gallery as $item)
                                    <div class="swiper-slide">
                                        <img src="{{ asset($item->path) }}"
                                            alt="{{ $item->title ?? $organService->service->name }}">
                                    </div>
                                @endforeach
                            </div>
                            @if ($organService->gallery->count() > 1)
                                <div class="swiper-button-next service-fullscreen-next"></div>
                                <div class="swiper-button-prev service-fullscreen-prev"></div>
                                <div class="swiper-pagination service-fullscreen-pagination"></div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    <!-- مودال رزرو خدمت -->
    <div class="modal fade" id="reservationModal" tabindex="-1" aria-labelledby="reservationModalLabel"
        aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reservationModalLabel">رزرو نوبت</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="step-content" id="step1">
                        <h6 class="text-center mb-4">آرایشگر، تاریخ و زمان مورد نظر خود را انتخاب کنید</h6>
                        <div class="scrollable-services mb-4 mt-2">
                            <div class="splide" id="categories" role="group" aria-label="Splide Basic HTML Example">
                                <div class="splide__track py-3">
                                    <ul class="splide__list py-3" id="stylistsList"></ul>
                                </div>
                            </div>
                        </div>
                        <div id="stylistsLoader" class="text-center my-3 d-none">
                            <div class="spinner-border spinner-border-sm text-primary"></div>
                            <p class="mt-2 text-muted">در حال بارگذاری آرایشگرها...</p>
                        </div>
                        <div class="mb-3 week-container d-none" id="weekContainer">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <button class="btn btn-outline-secondary btn-sm" id="prevMonth">‹‹ ماه قبل</button>
                                <span class="fw-bold" id="monthTitle">مهر</span>
                                <button class="btn btn-outline-secondary btn-sm" id="nextMonth">ماه بعد ››</button>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <button class="btn btn-outline-secondary btn-sm" id="prevWeek">‹ هفته قبل</button>
                                <span></span>
                                <button class="btn btn-outline-secondary btn-sm" id="nextWeek">هفته بعد ›</button>
                            </div>
                            <div class="day-slider" id="daySlider"></div>
                        </div>
                        <div id="daysLoader" class="text-center my-3 d-none">
                            <div class="spinner-border spinner-border-sm text-secondary"></div>
                            <p class="mt-2 text-muted">در حال بررسی روزهای قابل رزرو...</p>
                        </div>
                        <div class="mt-4">
                            <h6 class="mb-3">زمان مورد نظر خود را انتخاب کنید</h6>
                            <div id="timeSlots" class="time-slots-container">
                                <p class="text-muted text-center w-100"></p>
                            </div>
                        </div>
                        <div id="slotsLoader" class="text-center my-3 d-none">
                            <div class="spinner-border spinner-border-sm text-secondary"></div>
                            <p class="mt-2 text-muted">در حال بارگذاری ساعت‌ها...</p>
                        </div>
                    </div>
                    <div class="step-content d-none" id="step2">
                        <h6 class="text-center mb-4">خلاصه رزرو شما</h6>
                        <div class="summary-box border rounded p-3 bg-light">
                            <p class="mb-2">
                                کاربر گرامی، شما در تاریخ
                                <strong id="summaryDate">-</strong>
                                ساعت
                                <strong id="summaryTime">-</strong>
                                سرویس
                                <strong id="summaryService">-</strong>
                                را انتخاب کرده‌اید.
                            </p>
                            <hr>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold">مبلغ کل خدمت:</span>
                                <span class="fw-bold text-success">
                                    <strong id="summaryPrice">-</strong> تومان
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span>درصد پیش‌پرداخت:</span>
                                <span class="fw-bold text-primary">
                                    {{ $organService->service->prepayment_percentage ?? 0 }}٪
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span>مبلغ پیش‌پرداخت:</span>
                                <span class="fw-bold text-success">
                                    <strong id="summaryPrepayment">-</strong> تومان
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-white sticky-bottom">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                    <button type="button" class="btn btn-outline-primary d-none" id="prevStep">مرحله قبل</button>
                    <button type="button" class="btn btn-primary" id="nextStep">مرحله بعد</button>
                    <button type="button" class="btn btn-success d-none" id="confirmReserve">رزرو نوبت</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script src="{{ asset('asset/js/reservation.js') }}"></script>
    <script src="https://lib.arvancloud.ir/Swiper/9.0.5/swiper-bundle.js"></script>
    <script>
        const serviceHasPriceRange = @json(!is_null($organService->price_max));
        service_name = @json($organService->service->name);
        const servicePrice = {{ $organService->price }};
        const servicePriceMax = {{ $organService->price_max ?? 0 }};
        const prepaymentPercentage = {{ $organService->service->prepayment_percentage ?? 0 }};
        const basePrice = {{ $organService->service->base_price ?? 0 }};
        $(document).ready(function() {
            reservationState.organ_service_id = {{ $organService->id }};
        });
        var splide2 = new Splide('#categories', {
            direction: 'rtl',
            perPage: 4,
            arrows: false,
            pagination: false,
            padding: '1rem',
            breakpoints: {
                768: {
                    perPage: 4,
                    gap: '.7rem',
                    arrows: false
                },
                390: {
                    perPage: 3,
                    arrows: false,
                    gap: '.7rem'
                }
            },
        });
        splide2.mount();
    </script>
    {{-- اسلایدر تصاویر و نمایش تمام‌صفحه --}}
    <script>
        $(document).ready(function() {
            let serviceImageSwiper = null;
            let serviceFullscreenSwiper = null;
            const galleryModalElement = document.getElementById('serviceGalleryModal');

            if ($('.service-image-swiper').length) {
                serviceImageSwiper = new Swiper('.service-image-swiper', {
                    loop: {{ $organService->gallery->count() > 1 ? 'true' : 'false' }},
                    pagination: {
                        el: '.service-image-pagination',
                        clickable: true,
                    },
                    navigation: {
                        nextEl: '.service-image-next',
                        prevEl: '.service-image-prev',
                    },
                });
            }

            if (galleryModalElement) {
                serviceFullscreenSwiper = new Swiper('.service-fullscreen-swiper', {
                    initialSlide: 0,
                    loop: {{ $organService->gallery->count() > 1 ? 'true' : 'false' }},
                    observer: true,
                    observeParents: true,
                    navigation: {
                        nextEl: '.service-fullscreen-next',
                        prevEl: '.service-fullscreen-prev',
                    },
                    pagination: {
                        el: '.service-fullscreen-pagination',
                        clickable: true,
                        type: 'bullets',
                    },
                    keyboard: {
                        enabled: true,
                    },
                });

                $(document).on('click', '.service-image-swiper .service-image', function() {
                    const index = Number($(this).attr('data-gallery-index')) || 0;
                    const modal = bootstrap.Modal.getOrCreateInstance(galleryModalElement);

                    modal.show();

                    setTimeout(function() {
                        serviceFullscreenSwiper.update();
                        serviceFullscreenSwiper.slideToLoop(index, 0);
                    }, 150);
                });

                $(galleryModalElement).on('shown.bs.modal', function() {
                    serviceFullscreenSwiper.update();
                });
            }
        });
    </script>
    {{-- favorites --}}
    <script>
        $(document).on("click", ".like-btn", function() {
            const btn = $(this);
            const organServiceId = btn.data("organ-service-id");
            $.ajax({
                url: "/favorites/toggle",
                method: "POST",
                data: {
                    organ_service_id: organServiceId,
                    _token: $('meta[name="csrf-token"]').attr("content"),
                },
                success: function(res) {
                    if (res.status === "added") {
                        btn.addClass("active");
                        btn.find("i").removeClass("bi-heart").addClass("bi-heart-fill");
                        btn.closest('.like-div').addClass('active');
                    } else {
                        btn.removeClass("active");
                        btn.find("i").removeClass("bi-heart-fill").addClass("bi-heart");
                        btn.closest('.like-div').removeClass('active');
                    }
                },
                error: function() {
                    Swal.fire({
                        icon: "error",
                        title: "خطا",
                        text: "لطفاً وارد حساب کاربری شوید",
                    });
                },
            });
        });
    </script>
    {{-- comments --}}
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
            box.classList.remove("filled");
            const input = document.getElementById("searchInput" + id);
            input.value = "";
            const clearBtn = document.getElementById("clearBtn_" + id);
            clearBtn.style.display = "none";
        }

        let selectedRating = 0;
        $(document).on("click", ".star", function() {
            selectedRating = $(this).data("value");
            $("#ratingValue").val(selectedRating);
            $(".star").each(function() {
                $(this).toggleClass("active", $(this).data("value") <= selectedRating);
            });
        });

        $("#submitComment").on("click", function() {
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
                    commentable_type: "App\\Models\\OrganService",
                    commentable_id: {{ $organService->id }}
                },
                success: function() {
                    Swal.fire({
                        title: "موفق",
                        text: "دیدگاه شما با موفقیت ثبت شد و پس از تایید نمایش داده میشود.",
                        icon: "success",
                        timer: 3000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        width: 400
                    });
                    $("#searchInputdescription").val("");
                    $("#ratingValue").val(0);
                    $(".star").removeClass("active");
                },
                error: function() {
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
@endsection
