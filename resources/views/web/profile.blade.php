@extends('web.layouts.master')
@section('head')
    <link rel="stylesheet" href="{{ asset('asset/css/profile.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/salon-select.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/date.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://lib.arvancloud.ir/leaflet/1.9.4/leaflet.css" />
@endsection
@section('content')
    <div class="container p-0" style="max-width: 28rem;">
        <!-- هدر پروفایل -->
        <div class="profile-header">
            <button class="edit-profile-btn" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                <i class="bi bi-pencil"></i>
            </button>

            <img src="{{ Auth::user()->image ? asset(Auth::user()->image) : asset('files/no-image.png') }}"
                class="profile-avatar" alt="پروفایل کاربر">

            <div class="profile-name">{{ Auth::user()->name }}</div>
            <div class="profile-phone">{{ Auth::user()->mobile }}</div>
            <div class="profile-phone">
                شناسه کاربری:
                {{ mb_substr(Auth::user()->roles->first()->display_name ?? 'بدون نقش', 0, 2) }}<strong>{{ Auth::user()->id }}</strong>
            </div>
            {{-- سالن فعال کاربر + امکان تغییر آن در صورت عضویت در چند سالن --}}
            @if ($currentSalon)
                <div class="profile-salon">
                    <span class="profile-salon-badge">
                        <i class="bi bi-shop"></i>
                        <span id="currentSalonName">{{ $currentSalon['name'] }}</span>
                    </span>

                    @if ($canSwitchSalon)
                        <button type="button" class="salon-switch-btn" data-bs-toggle="modal"
                            data-bs-target="#switchSalonModal">
                            <i class="bi bi-arrow-left-right"></i>
                            تغییر سالن
                        </button>
                    @endif
                </div>
            @endif
        </div>

        <!-- محتوای پروفایل -->
        <div class="profile-content">
            <!-- منوی پروفایل -->
            <div class="profile-menu fade-in">
                <div class="menu-item" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                    <div class="menu-icon">
                        <i class="bi bi-person"></i>
                    </div>
                    <div class="menu-text">ویرایش پروفایل</div>
                    <div class="menu-arrow">
                        <i class="bi bi-chevron-left"></i>
                    </div>
                </div>

                <div class="menu-item" data-bs-toggle="modal" data-bs-target="#cooperateModal">
                    <div class="menu-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <a href="/my-requests" class="menu-text">درخواست همکاری </a>
                    <div class="menu-arrow">
                        <i class="bi bi-chevron-left"></i>
                    </div>
                </div>

                <div class="menu-item" data-bs-toggle="modal" data-bs-target="#appointmentsModal">
                    <div class="menu-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div class="menu-text">نوبت‌های من</div>
                    <div class="menu-badge">{{ Auth::user()->reservations()->count() }}</div>
                    <div class="menu-arrow">
                        <i class="bi bi-chevron-left"></i>
                    </div>
                </div>

                <div class="menu-item" data-bs-toggle="modal" data-bs-target="#walletModal">
                    <div class="menu-icon">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div class="menu-text">کیف پول</div>
                    <div class="menu-badge">{{ number_format(Auth::user()->wallet) }} تومان</div>
                    <div class="menu-arrow">
                        <i class="bi bi-chevron-left"></i>
                    </div>
                </div>

                <div class="menu-item" data-bs-toggle="modal" data-bs-target="#favoritesModal">
                    <div class="menu-icon">
                        <i class="bi bi-heart"></i>
                    </div>
                    <div class="menu-text">علاقه‌مندی‌ها</div>
                    <div class="menu-arrow">
                        <i class="bi bi-chevron-left"></i>
                    </div>
                </div>
                <a href="{{ route('beauty-history') }}" class="menu-item text-decoration-none">
                    <div class="menu-icon">
                        <i class="bi bi-stars"></i>
                    </div>
                    <div class="menu-text">سوابق زیبایی</div>
                    <div class="menu-badge">
                        {{ Auth::user()->reservations()->count() }}
                    </div>
                    <div class="menu-arrow">
                        <i class="bi bi-chevron-left"></i>
                    </div>
                </a>
            </div>

            <!-- بخش آخرین نوبت‌های من -->
            <div class="last-appointments fade-in">
                <div class="section-title">
                    <i class="bi bi-clock-history"></i>
                    آخرین نوبت‌های من
                </div>
                <div class="section-content">
                    @foreach (Auth::user()->reservations()->where('status', 'paid')->take(3)->get() as $reservation)
                        <div class="appointment-card">
                            <div class="appointment-info">
                                <h5>{{ $reservation->operator->name }}</h5>
                                <p>{{ $reservation->services()->first()?->organService?->service?->name ?? '-' }}</p>
                                <small class="text-muted">کد پیگیری: {{ $reservation->tracking_code }}</small>
                            </div>
                            <div class="appointment-date">
                                <div>{{ Jdate($reservation->start_at)->format('%B %d، %Y H:i') }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <!-- سوالات متداول -->
            <div class="faq-section fade-in">
                <div class="section-title">
                    <i class="bi bi-question-circle"></i>
                    سوالات متداول
                </div>

                @forelse($faqs as $faq)
                    <div class="faq-item">
                        <div class="faq-question">
                            {{ $faq->title }}
                            <i class="bi bi-chevron-down faq-arrow"></i>
                        </div>
                        <div class="faq-answer">
                            {{ $faq->answer }}
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-3">
                        سوالی برای نمایش وجود ندارد.
                    </div>
                @endforelse
            </div>

            @if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('manager') || Auth::user()->hasRole('operator'))
                <div class="logout-section fade-in">
                    <a href="{{ route('index') }}" class="panel-btn">
                        <i class="fa-solid fa-layer-group"></i>
                        ورود به پنل کاربری
                    </a>
                </div>
            @endif

            <!-- دکمه خروج -->
            <div class="logout-section fade-in">
                <a href="{{ route('logout') }}" class="logout-btn">
                    <i class="bi bi-box-arrow-left"></i>
                    خروج از حساب کاربری
                </a>
            </div>

            <!-- فاصله برای ناوبری پایین -->
            <div style="height: 80px;"></div>
        </div>
    </div>


    <!-- مودال ویرایش پروفایل -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editProfileModalLabel">تکمیل پروفایل</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editProfileForm" action="{{ route('profile.update') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">نام</label>
                            <input type="text" class="form-control" name="name" id="name"
                                value="{{ old('name', Auth::user()->name) }}"
                                dir="rtl"
                                pattern="[\u0600-\u06FF\s]+"
                                oninput="this.value = this.value.replace(/[^\u0600-\u06FF\s]/g, '')">
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="last_name" class="form-label">نام خانوادگی</label>
                            <input type="text" class="form-control" name="last_name" id="last_name"
                                value="{{ old('last_name', Auth::user()->last_name) }}"
                                dir="rtl"
                                pattern="[\u0600-\u06FF\s]+"
                                oninput="this.value = this.value.replace(/[^\u0600-\u06FF\s]/g, '')">
                            @error('last_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">تصویر پروفایل</label>

                            <div class="mb-2">
                                <img id="profileImagePreview"
                                    src="{{ Auth::user()->image ? asset(Auth::user()->image) : asset('files/no-image.png') }}"
                                    alt="تصویر پروفایل"
                                    style="width:100px;height:100px;object-fit:cover;border-radius:50%;border:2px solid #ddd">
                            </div>

                            <input type="file" name="image" id="profileImageInput" class="form-control">

                            @error('image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">شماره موبایل</label>
                            <input type="tel" class="form-control" name="mobile" id="phone"
                                value="{{ old('mobile', Auth::user()->mobile) }}" maxlength="11"
                                inputmode="numeric" dir="ltr" placeholder="09xxxxxxxxx">
                            @error('mobile')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        @if (!Auth::user()->hasRole('user'))
                            <div class="mb-3">
                                <label for="meliCode" class="form-label">کد ملی</label>
                                <input type="tel" class="form-control" name="meliCode" id="meliCode"
                                    value="{{ old('meliCode', Auth::user()->meliCode) }}" maxlength="10"
                                    inputmode="numeric" dir="ltr" placeholder="10 رقم">
                                @error('meliCode')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="birthDate" class="form-label">تاریخ تولد</label>

                            <div class="position-relative">
                                <input type="text" class="form-control" name="birthDate" id="birthDate"
                                    placeholder="1404/01/11" autocomplete="off"
                                    value="{{ old('birthDate', Auth::user()->birthDate ? Jdate(Auth::user()->birthDate)->format('Y/m/d') : '') }}">
                                <i class="fas fa-calendar-alt position-absolute"
                                    style="left: 15px; top: 50%; transform: translateY(-50%); pointer-events: none;">
                                </i>
                            </div>

                            @error('birthDate')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label for="address" class="form-label mb-0">آدرس محل سکونت</label>
                                <button type="button" class="btn btn-sm btn-outline-secondary px-3"
                                    id="openProfileMapBtn">
                                    <i class="bi bi-geo-alt me-1"></i> انتخاب از نقشه
                                </button>
                            </div>
                            <textarea name="address" id="address" class="form-control mt-2"
                                readonly>{{ old('address', Auth::user()->address) }}</textarea>
                            @error('address')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="address_details" class="form-label">ادامه‌ی آدرس (پلاک، طبقه، واحد و ...)</label>
                            <input type="text" class="form-control" id="address_details" name="address_details"
                                placeholder="مثلاً پلاک ۱۲، طبقه ۳، واحد ۷" maxlength="200"
                                value="{{ old('address_details', Auth::user()->address_details) }}">
                            @error('address_details')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">ذخیره تغییرات</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if ($canSwitchSalon)
        <!-- مودال تغییر سالن -->
        <div class="modal fade" id="switchSalonModal" tabindex="-1" aria-labelledby="switchSalonModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="switchSalonModalLabel">تغییر سالن</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body salon-step">
                        <p class="salon-switch-hint">
                            سالنی که می‌خواهید در آن کار کنید را انتخاب کنید.
                        </p>

                        <div class="salon-search is-hidden" id="switchSalonSearchBox">
                            <i class="bi bi-search salon-search-icon"></i>
                            <input type="text" id="switchSalonSearchInput" placeholder="جست‌وجوی نام یا آدرس سالن..."
                                autocomplete="off">
                        </div>

                        <div class="salon-cards" id="switchSalonCards" role="radiogroup" aria-label="لیست سالن‌ها">
                        </div>

                        <div class="salon-empty is-hidden" id="switchSalonEmptyState">
                            <i class="bi bi-shop-window"></i>
                            <span id="switchSalonEmptyText">سالنی یافت نشد</span>
                        </div>

                        <button type="button" class="salon-submit-btn" id="confirmSwitchSalonBtn" disabled>
                            ثبت و تغییر سالن
                        </button>
                    </div>
                </div>
            </div>
        </div>

        @include('partials.salon-card-template')
    @endif

    <!-- مودال نوبت‌های من -->
    <div class="modal fade" id="appointmentsModal" tabindex="-1" aria-labelledby="appointmentsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="appointmentsModalLabel">نوبت‌های من</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="appointments-table">
                            <thead>
                                <tr>
                                    <th>تاریخ و زمان نوبت</th>
                                    <th>آرایشگر</th>
                                    <th>خدمت</th>
                                    <th>وضعیت</th>
                                    <th>کد پیگیری</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (Auth::user()->reservations()->get() as $reservation)
                                    <tr>
                                        <td>{{ Jdate($reservation->start_at)->format('%B %d، %Y H:i') }}</td>
                                        <td>{{ $reservation->operator->name ?? 'نامشخص' }}</td>
                                        <td>{{ $reservation->services()->first()?->organService?->service?->name ?? '-' }}
                                        </td>
                                        <td>
                                            @switch($reservation->status)
                                                @case('pending')
                                                    <span class="status-badge status-pending">در انتظار پرداخت</span>
                                                @break

                                                @case('paid')
                                                    <span class="status-badge status-confirmed">تأیید شده</span>
                                                @break

                                                @case('canceled')
                                                    <span class="status-badge status-canceled">کنسل شده</span>
                                                @break

                                                @case('done')
                                                    <span class="status-badge status-confirmed">تکمیل شده</span>
                                                @break

                                                @default
                                                    <span class="status-badge status-pending">لغو سیستمی</span>
                                            @endswitch
                                        </td>
                                        <td dir="ltr">{{ $reservation->tracking_code }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- مودال کیف پول -->
    <div class="modal fade" id="walletModal" tabindex="-1" aria-labelledby="walletModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="walletModalLabel">کیف پول</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <h4>موجودی فعلی</h4>
                        <h3 class="text-primary">۱۵۰,۰۰۰ تومان</h3>
                    </div>

                    <h6 class="mb-3">انتخاب مبلغ برای شارژ:</h6>
                    <div class="wallet-amounts">
                        <div class="wallet-amount" data-amount="50000">
                            <div class="wallet-amount-price">۵۰,۰۰۰ تومان</div>
                            <div class="wallet-amount-bonus">+۵,۰۰۰ هدیه</div>
                        </div>
                        <div class="wallet-amount active" data-amount="100000">
                            <div class="wallet-amount-price">۱۰۰,۰۰۰ تومان</div>
                            <div class="wallet-amount-bonus">+۱۵,۰۰۰ هدیه</div>
                        </div>
                        <div class="wallet-amount" data-amount="200000">
                            <div class="wallet-amount-price">۲۰۰,۰۰۰ تومان</div>
                            <div class="wallet-amount-bonus">+۳۰,۰۰۰ هدیه</div>
                        </div>
                        <div class="wallet-amount" data-amount="500000">
                            <div class="wallet-amount-price">۵۰۰,۰۰۰ تومان</div>
                            <div class="wallet-amount-bonus">+۷۵,۰۰۰ هدیه</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="customAmount" class="form-label">مبلغ دلخواه</label>
                        <input type="text" class="form-control" id="customAmount" placeholder="مبلغ به تومان">
                    </div>

                    <button class="btn btn-primary w-100">شارژ کیف پول</button>
                </div>
            </div>
        </div>
    </div>

    <!-- مودال علاقه‌مندی‌ها -->
    <div class="modal fade" id="favoritesModal" tabindex="-1" aria-labelledby="favoritesModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="favoritesModalLabel">علاقه‌مندی‌ها</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        @foreach (Auth::user()->favorites as $service)
                            <div class="organ-service-card d-flex">
                                <a href="{{ route('service', ['organService' => $service]) }}"
                                    class="text-reset text-decoration-none" style="width: 40%;">
                                    <img src="{{ asset($service->image ?? 'files/no-image.png') }}" class="service-image"
                                        alt="{{ $service->name }}">
                                </a>
                                <div class="service-content">
                                    {{-- like --}}
                                    <button
                                        class="like-btn {{ Auth::user()->favorites()->where('service_id', $service->id)->first() ? 'active' : '' }}"
                                        data-service-id="{{ $service->id }}">
                                        <i
                                            class="bi {{ Auth::user()->favorites()->where('service_id', $service->id)->first() ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                                    </button>

                                    <a href="{{ route('service', ['organService' => $service]) }}"
                                        class="text-reset text-decoration-none">
                                        <h6 class="service-title mb-3">{{ $service->name }}</h6>
                                    </a>
                                    <span class="discount-price">
                                        {{ $service->price }}
                                        {{ $service->price_max > 0 ? ' تا ' . $service->price_max : '' }}
                                        تومان</span>
                                    <div class="service-features">
                                        <span class="feature-badge available"><i class="bi bi-clock me-1"></i>
                                            نوبت امروز</span>
                                        <span class="feature-badge"><i class="bi bi-person me-1"></i> الهام
                                            احمدی</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- مودال گالری تصاویر -->
    <div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="galleryModalLabel">گالری تصاویر</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="gallery-grid mb-4">
                        <div class="gallery-item">
                            <img src="{{ asset('files/no-image.png') }}" alt="عکس ۱">
                        </div>
                        <div class="gallery-item">
                            <img src="{{ asset('files/no-image.png') }}" alt="عکس ۲">
                        </div>
                        <div class="gallery-item">
                            <img src="{{ asset('files/no-image.png') }}" alt="عکس ۳">
                        </div>
                        <div class="gallery-item">
                            <img src="{{ asset('files/no-image.png') }}" alt="عکس ۴">
                        </div>
                        <div class="gallery-item">
                            <img src="{{ asset('files/no-image.png') }}" alt="عکس ۵">
                        </div>
                        <div class="gallery-item add-photo-btn" id="addPhotoBtn">
                            <i class="bi bi-plus-lg" style="font-size: 24px;"></i>
                            <span style="font-size: 12px; margin-top: 5px;">افزودن عکس</span>
                        </div>
                    </div>
                    <input type="file" id="photoUpload" accept="image/*" style="display: none;">
                </div>
            </div>
        </div>
    </div>


    <!-- مودال انتخاب آدرس از نقشه -->
    <div class="modal fade" id="profileMapModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1.25rem; overflow: hidden;">
                <div class="modal-header">
                    <h6 class="modal-title mb-0">انتخاب موقعیت روی نقشه</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <div style="position: relative;">
                        <div id="profileMapContainer" style="width: 100%; height: 400px;"></div>

                        <div
                            style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -100%); pointer-events: none; z-index: 1000;">
                            <i class="bi bi-geo-alt-fill" style="font-size: 2.2rem; color: #C79493;"></i>
                        </div>
                    </div>

                    <div class="p-3">
                        <div class="mb-2" style="font-size: 0.85rem; color: #888;">آدرس انتخاب‌شده:</div>
                        <div id="profileSelectedAddressText" class="fw-bold">در حال دریافت آدرس...</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                    <button type="button" class="btn" id="confirmProfileMapLocationBtn"
                        style="background:#C79493;color:#fff;border:none;">
                        تایید موقعیت
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

{{-- ⬇️ همه‌ی اسکریپت‌ها یکجا، توی یک @section('scripts') --}}
@section('scripts')
    @if ($canSwitchSalon)
        <script src="{{ asset('asset/js/salon-picker.js') }}"></script>
        <script>
            // ---------------------------------------------------------------
            // مودال «تغییر سالن»
            // از همان ویجت مشترک صفحه‌ی ورود استفاده می‌کند
            // (asset/js/salon-picker.js + partials/salon-card-template)
            // ---------------------------------------------------------------
            $(function() {
                const salons = @json($salons);
                const currentSalonId = (salons.find(s => s.is_current) || {}).id;

                const picker = SalonPicker({
                    cards: '#switchSalonCards',
                    search: '#switchSalonSearchBox',
                    input: '#switchSalonSearchInput',
                    empty: '#switchSalonEmptyState',
                    emptyText: '#switchSalonEmptyText',
                    onChange: function(salonId) {
                        // تا وقتی سالنِ دیگری انتخاب نشده، دکمه غیرفعال بماند
                        $('#confirmSwitchSalonBtn').prop('disabled', !salonId || salonId == currentSalonId);
                    }
                });

                // هر بار که مودال باز می‌شود، لیست از نو رندر شود
                $('#switchSalonModal').on('show.bs.modal', function() {
                    picker.render(salons);
                    $('#confirmSwitchSalonBtn').prop('disabled', true).html('ثبت و تغییر سالن');
                });

                $('#confirmSwitchSalonBtn').click(function() {
                    const salonId = picker.getSelected();
                    if (!salonId) return;

                    const $btn = $(this);
                    $btn.prop('disabled', true).html('<i class="bi bi-arrow-repeat"></i> در حال ثبت...');

                    $.ajax({
                        url: '{{ route('profile.switch-salon') }}',
                        method: 'POST',
                        data: {
                            salon_id: salonId,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            $('#currentSalonName').text(response.salon.name);
                            $('#switchSalonModal').modal('hide');

                            Swal.fire({
                                title: 'انجام شد',
                                text: response.message,
                                icon: 'success',
                                timer: 2000,
                                timerProgressBar: true,
                                showConfirmButton: false
                            }).then(function() {
                                // صفحه رفرش می‌شود تا بقیه‌ی اطلاعات وابسته به سالن هم به‌روز شوند
                                window.location.reload();
                            });
                        },
                        error: function(xhr) {
                            let message = 'خطا در تغییر سالن';
                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                message = Object.values(xhr.responseJSON.errors).flat().join(
                                    '<br>');
                            }
                            Swal.fire({
                                title: 'خطا',
                                html: message,
                                icon: 'error'
                            });
                            $btn.prop('disabled', false).html('ثبت و تغییر سالن');
                        }
                    });
                });
            });
        </script>
    @endif

    <script>
        // فرمت کردن مبلغ کیف پول
        const amountInput = document.getElementById('customAmount');
        if (amountInput) {
            amountInput.addEventListener('input', function(e) {
                // تبدیل اعداد فارسی به انگلیسی
                let value = e.target.value.replace(/[۰-۹]/g, function(d) {
                    return String.fromCharCode(d.charCodeAt(0) - 1728);
                });

                // حذف هر چیزی غیر از عدد
                value = value.replace(/\D/g, '');

                // جدا کردن سه رقم سه رقم
                if (value) {
                    value = Number(value).toLocaleString('en-US');
                }

                e.target.value = value;
            });
        }

        $(document).ready(function() {
            // مدیریت باز و بسته شدن سوالات متداول
            $('.faq-question').click(function() {
                $(this).closest('.faq-item').toggleClass('active');
                $(this).closest('.faq-item').siblings().removeClass('active');
            });

            // مدیریت انتخاب مبلغ در کیف پول
            $('.wallet-amount').click(function() {
                $('.wallet-amount').removeClass('active');
                $(this).addClass('active');
            });

            // مدیریت آپلود عکس
            $('#addPhotoBtn').click(function() {
                $('#photoUpload').click();
            });

            $('#photoUpload').change(function(e) {
                if (e.target.files && e.target.files[0]) {
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        // ایجاد المان جدید برای عکس آپلود شده
                        const newPhoto = $('<div class="gallery-item"><img src="' + e.target.result +
                            '" alt="عکس جدید"></div>');

                        // جایگزینی دکمه افزودن با عکس جدید
                        $('#addPhotoBtn').before(newPhoto);
                    }

                    reader.readAsDataURL(e.target.files[0]);
                }
            });
        });
    </script>


    <script src="https://cdn.jsdelivr.net/npm/persian-date@1.1.0/dist/persian-date.min.js"></script>
    <script src="{{ asset('asset/js/persian-datepicker.min.js') }}"></script>

    <script>
        $('#birthDate').persianDatepicker({
            format: 'YYYY/MM/DD',
            autoClose: true,
            initialValue: false,
            persianDigit: false,
            observer: true,
            altField: '#birthDate',
            altFormat: 'YYYY/MM/DD'
        });
    </script>

    <script>
        $(document).ready(function() {
            // موبایل: فقط عدد، حداکثر ۱۱ رقم، شروع با 09
            $('#phone').on('input', function() {
                let v = this.value.replace(/\D/g, '').slice(0, 11);
                if (v.length > 0 && !v.startsWith('09')) {
                    v = '09';
                }
                this.value = v;
            });
        });

        $(document).ready(function() {
            // کد ملی: فقط عدد، دقیقاً ۱۰ رقم
            $('#meliCode').on('input', function() {
                this.value = this.value.replace(/\D/g, '').slice(0, 10);
            });
        });
    </script>

    <script>
        @if ($errors->any() || empty(Auth::user()->name) || empty(Auth::user()->birthDate))
            $(document).ready(function() {
                var editModal = new bootstrap.Modal(document.getElementById('editProfileModal'));
                editModal.show();
            });
        @endif
    </script>



    <script src="https://lib.arvancloud.ir/leaflet/1.9.4/leaflet.js"></script>
    <script>
        const MAPIR_API_KEY =
            "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiIsImp0aSI6IjNjNGJmN2JhZDRjODE2OGM5ODQ4MDEzODczZTRmYjRjYjNkZDkyYWRhNjRkNTE2YjMwYjc4NDY2OTFiN2Q1Yzg4YjBkYzY5YTc4MWJkODQzIn0.eyJhdWQiOiI0NDM5MiIsImp0aSI6IjNjNGJmN2JhZDRjODE2OGM5ODQ4MDEzODczZTRmYjRjYjNkZDkyYWRhNjRkNTE2YjMwYjc4NDY2OTFiN2Q1Yzg4YjBkYzY5YTc4MWJkODQzIiwiaWF0IjoxNzkxMDUxNzk3LCJuYmYiOjE3OTEwNTE3OTcsImV4cCI6MTc5MzU1NzM5Nywic3ViIjoiIiwic2NvcGVzIjpbImJhc2ljIl19.qbZcds42FNtAkDxRq0Mwnip4YpHgEYjWaWuiPJCPx5clW2cp1QnFM4warLhG6nxjQIzzCrct-5HPJ1vpUAbmA5w4hw4dqlsvV_HCXD7fDhu0r3M5bXouW6gqUvUIcO_Up2iGVHHLibuTUh290uHnVcUJaL7dMicdjBSaTcuRr0DHbIqzB8IjoxkC_vFH4lUOR7FDEsarHl8h2t_SiZ_rRX_d2BXemhIHJ81GMQarO1hh56EmDbcb9HDaSFpHSj7TwlidMkIH_ioJgKCGmH9rrTZmveEELh4vE1cWuK3-YA35uUtvXjREEbj3AzKE5HxfuFLi04a0rTBPR5w5O3nypA";

        let profileMap = null;
        let profileCurrentLat = 35.6997;
        let profileCurrentLng = 51.3380;

        function initProfileMap() {
            if (profileMap) {
                profileMap.invalidateSize();
                return;
            }

            profileMap = L.map('profileMapContainer', {
                zoomControl: true,
            }).setView([profileCurrentLat, profileCurrentLng], 15);

            L.tileLayer.wms('https://map.ir/shiveh', {
                layers: 'Shiveh:ShivehGSLD256',
                format: 'image/png',
                transparent: false,
                attribution: 'نقشه از Map.ir',
                maxZoom: 18,
                'x-api-key': MAPIR_API_KEY,
            }).addTo(profileMap); // ⬅️ اصلاح شد: mapirMap → profileMap

            profileMap.on('moveend', function() {
                const center = profileMap.getCenter();
                profileCurrentLat = center.lat;
                profileCurrentLng = center.lng;
                fetchProfileAddress(profileCurrentLat, profileCurrentLng);
            });

            fetchProfileAddress(profileCurrentLat, profileCurrentLng);
        }

        function fetchProfileAddress(lat, lng) {
            $('#profileSelectedAddressText').text('در حال دریافت آدرس...');

            fetch(`https://map.ir/reverse?lat=${lat}&lon=${lng}`, {
                    headers: {
                        'x-api-key': MAPIR_API_KEY,
                    }
                })
                .then(res => res.json())
                .then(data => {
                    const address = data.address || 'آدرسی یافت نشد';
                    $('#profileSelectedAddressText').text(address);
                    $('#profileSelectedAddressText').data('address', address);
                })
                .catch(() => {
                    $('#profileSelectedAddressText').text('خطا در دریافت آدرس، لطفاً دوباره تلاش کنید');
                });
        }

        function tryProfileGeolocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    profileCurrentLat = position.coords.latitude;
                    profileCurrentLng = position.coords.longitude;
                    if (profileMap) {
                        profileMap.setView([profileCurrentLat, profileCurrentLng], 15);
                    }
                }, function() {
                    // اگه اجازه نداد، همون پیش‌فرض می‌مونه
                });
            }
        }

        $('#openProfileMapBtn').on('click', function() {
            $('#profileMapModal').modal('show');
        });

        $('#profileMapModal').on('shown.bs.modal', function() {
            initProfileMap();
            if (!$('#address').val()) {
                tryProfileGeolocation();
            }
        });

        $('#confirmProfileMapLocationBtn').on('click', function() {
            const address = $('#profileSelectedAddressText').data('address') || $('#profileSelectedAddressText')
                .text();
            $('#address').val(address);
            $('#profileMapModal').modal('hide');
        });
        $('#profileImageInput').on('change', function() {
            const file = this.files[0];

            if (file) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    $('#profileImagePreview').attr('src', e.target.result);
                };

                reader.readAsDataURL(file);
            }
        });
    </script>
@endsection
