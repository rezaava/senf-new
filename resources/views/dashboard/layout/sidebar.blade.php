    <!-- Mobile Hamburger Button -->
    <style>
        .submenu .nav-link {
            font-size: 0.9rem;
            /* کوچیک‌تر از متن اصلی */
            padding-left: 1.5rem;
            /* کمی فاصله برای زیبایی */
        }

        #add-list:hover {
            width: 90%;
        }

        #show-list:hover {
            width: 90%;
        }
    </style>

    {{-- <button class="mobile-menu-btn" id="mobileMenuBtn" style="display:none;">
        <i class="fas fa-bars"></i>
    </button> --}}
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo" id="sidebarLogo">
                <i class="fas fa-store"></i>
                <span class="sidebar-title"> فروشگاه</span>
            </div>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="#">
                    <i class="fas fa-home"></i>
                    <span class="menu-label">سلام</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('setting') ? 'active' : '' }}" href="#">
                    <i class="fas fa-users"></i>
                    <span class="menu-label">تنظیمات</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="#">
                    <i class="fas fa-flask"></i>
                    <span class="menu-label">تنظیمات</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="#">
                    <i class="fas fa-file-alt"></i>
                    <span class="menu-label">گزارشات</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="#">
                    <i class="fas fa-percent"></i>
                    <span class="menu-label">درصدها</span>
                </a>
            </li>
        </ul>
    </div>
    <!-- Offcanvas Sidebar for Mobile -->
    <div class="sidebar offcanvas-mobile" id="offcanvasSidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-store"></i><span class="sidebar-title">SENF </span>
            </div>
            <button class="close-offcanvas d-md-none" id="closeOffcanvasBtn"><i class="fas fa-times"></i></button>
        </div>
        <ul class="nav flex-column">

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('index') ? 'active' : '' }}" href="/dashboard">
                    <i class="fas fa-home"></i>
                    <span class="menu-label {{ request()->routeIs('index') ? 'active' : '' }}">داشبورد</span>
                </a>
            </li>
            @if (Auth::user()->hasRole('manager'))
                <li class="nav-item">
                    <a href="{{ route('attendance.index') }}"
                        class="nav-link {{ request()->routeIs('attendance.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-calendar-check ms-2"></i>
                        <span class="menu-label">
                            حضور و غیاب
                        </span>

                    </a>
                </li>
            @endif
            @if (Auth::user()->hasRole('manager'))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('calende.organ') ? 'active' : '' }}"
                        href="{{ route('calende.organ', Auth::user()->organSelected) }}">
                        <i class="fas fa-calendar-days"></i>
                        <span class="menu-label {{ request()->routeIs('calende.organ') ? 'active' : '' }}">تقویم کاری /
                            نوبت دهی</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('orders.index') ? 'active' : '' }}"
                        href="{{ route('orders.index') }}">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="menu-label {{ request()->routeIs('orders.index') ? 'active' : '' }}">
                            سفارشات</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center {{ request()->is('admin/service*') ||
                    request()->routeIs('service.list') ||
                    request()->routeIs('contract-templates.index') ||
                    request()->routeIs('site-rules.edit') ||
                    request()->routeIs('educational-videos.index')
                        ? 'active'
                        : '' }}"
                        data-bs-toggle="collapse" href="#productMenu3" role="button"
                        aria-expanded="{{ request()->is('admin/service*') ? 'true' : 'false' }}"
                        aria-controls="productMenu3">
                        <i class="fa-solid fa-boxes-stacked me-2"></i>
                        <span
                            class="menu-label {{ request()->is('admin/service*') ||
                            request()->routeIs('service.list') ||
                            request()->routeIs('contract-templates.index') ||
                            request()->routeIs('site-rules.edit') ||
                            request()->routeIs('educational-videos.index')
                                ? 'active'
                                : '' }}">تعاریف
                            پایه</span>
                        <!-- آیکون فلش -->
                        <i style="font-size:0.9rem" class="fa-solid fa-chevron-down ms-auto toggle-icon"></i>
                    </a>

                    <div class="collapse {{ request()->is('admin/service*') ||
                    request()->routeIs('service.list') ||
                    request()->routeIs('contract-templates.index') ||
                    request()->routeIs('site-rules.edit') ||
                    request()->routeIs('educational-videos.index')
                        ? 'show'
                        : '' }}"
                        id="productMenu3" style="border-right: 3px solid var(--text-main);margin-right: 1.6rem">
                        <ul class="nav flex-column ms-3 submenu" style="list-style-type: disc ; padding-right: 1.4rem">

                            <li class="nav-item {{ request()->routeIs('service.list') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('service.list') ? 'active1' : '' }}"
                                    href="{{ route('service.list') }}" id="show-list"> خدمات</a>
                            </li>
                            <li
                                class="nav-item {{ request()->routeIs('contract-templates.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('contract-templates.index') ? 'active1' : '' }}"
                                    href="{{ route('contract-templates.index') }}" id="add-list">قرارداد ها </a>
                            </li>
                                                        <li
                                class="nav-item {{ request()->routeIs('discount-codes.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('discount-codes.index') ? 'active1' : '' }}"
                                    href="{{ route('discount-codes.index') }}" id="add-list">کد های تخفیف</a>
                            </li>

                            {{-- <li class="nav-item {{ request()->routeIs('site-rules.edit') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('site-rules.edit') ? 'active1' : '' }}"
                                    href="{{ route('site-rules.edit') }}" id="add-list"> قوانین </a>
                            </li> --}}

                            <li class="nav-item {{ request()->routeIs('course.list') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('course.list') ? 'active1' : '' }}"
                                    href="{{ route('course.list') }}" id="add-list"> دوره های آموزشی من </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center {{ request()->is('admin/sharing*') ||
                    request()->routeIs('galleries.index') ||
                    request()->routeIs('banners.index') ||
                    request()->routeIs('sliders.index') ||
                    request()->routeIs('special-offers.edit') ||
                    request()->routeIs('coupons.index')
                        ? 'active'
                        : '' }}"
                        data-bs-toggle="collapse" href="#productMenu2" role="button"
                        aria-expanded="{{ request()->is('admin/sharing*') ? 'true' : 'false' }}"
                        aria-controls="productMenu2">
                        <i class="fa-solid fa-ticket"></i>
                        <span
                            class="menu-label {{ request()->is('admin/sharing*') ||
                            request()->routeIs('galleries.index') ||
                            request()->routeIs('banners.index') ||
                            request()->routeIs('sliders.index') ||
                            request()->routeIs('special-offers.edit') ||
                            request()->routeIs('coupons.index')
                                ? 'active'
                                : '' }}"">گالری
                            عکس و فیلم</span>
                        <!-- آیکون فلش -->
                        <i style="font-size:0.9rem" class="fa-solid fa-chevron-down ms-auto toggle-icon"></i>
                    </a>

                    <div class="collapse {{ request()->is('admin/sharing*') ||
                    request()->routeIs('galleries.index') ||
                    request()->routeIs('banners.index') ||
                    request()->routeIs('sliders.index') ||
                    request()->routeIs('special-offers.edit') ||
                    request()->routeIs('coupons.index')
                        ? 'show'
                        : '' }}"
                        id="productMenu2" style="border-right: 3px solid var(--text-main);margin-right: 1.6rem">
                        <ul class="nav flex-column ms-3 submenu"
                            style="list-style-type: disc ; padding-right: 1.4rem">

                            <li class="nav-item {{ request()->routeIs('galleries.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('galleries.index') ? 'active1' : '' }}"
                                    href="{{ route('galleries.index') }}" id="show-list"> گالری عکس و فیلم</a>
                            </li>
                            <li class="nav-item {{ request()->routeIs('organ.gallery.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('organ.gallery.index') ? 'active1' : '' }}"
                                    href="{{ route('organ.gallery.index') }}" id="show-list">اسلایدر سالن</a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('sliders.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('sliders.index') ? 'active1' : '' }}"
                                    href="{{ route('sliders.index') }}" id="add-list"> اسلایدرها </a>
                            </li>

                            {{-- <li class="nav-item {{ request()->routeIs('special-offers.edit') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('special-offers.edit') ? 'active1' : '' }}"
                                    href="{{ route('special-offers.edit') }}" id="add-list"> شگفت انگیز </a>
                            </li> --}}

                            {{-- <li class="nav-item {{ request()->routeIs('coupons.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('coupons.index') ? 'active1' : '' }}"
                                    href="{{ route('coupons.index') }}" id="add-list"> کدتخفیف </a>
                            </li> --}}


                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center {{ request()->is('admin/sharing*') ||
                    request()->routeIs('wallet.index') ||
                    request()->routeIs('transaction.index') ||
                    request()->routeIs('reports.show')
                        ? 'active'
                        : '' }}"
                        data-bs-toggle="collapse" href="#productMenu5" role="button"
                        aria-expanded="{{ request()->is('admin/sharing*') ? 'true' : 'false' }}"
                        aria-controls="productMenu5">
                        <i class="fa-solid fa-building-columns"></i>
                        <span
                            class="menu-label {{ request()->is('admin/sharing*') ||
                            request()->routeIs('wallet.index') ||
                            request()->routeIs('transaction.index') ||
                            request()->routeIs('reports.show')
                                ? 'active'
                                : '' }}">
                            مالی </span>
                        <!-- آیکون فلش -->
                        <i style="font-size:0.9rem" class="fa-solid fa-chevron-down ms-auto toggle-icon"></i>
                    </a>

                    <div class="collapse {{ request()->is('admin/sharing*') ||
                    request()->routeIs('wallet.index') ||
                    request()->routeIs('transaction.index') ||
                    request()->routeIs('reports.show')
                        ? 'show'
                        : '' }}"
                        id="productMenu5" style="border-right: 3px solid var(--text-main);margin-right: 1.6rem">
                        <ul class="nav flex-column ms-3 submenu"
                            style="list-style-type: disc ; padding-right: 1.4rem">

                            {{-- <li class="nav-item {{ request()->routeIs('orders.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('orders.index') ? 'active1' : '' }}"
                                    href="{{ route('orders.index') }}" id="show-list">  سفارش ها</a>
                            </li> --}}

                            <li class="nav-item {{ request()->routeIs('transaction.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('transaction.index') ? 'active1' : '' }}"
                                    href="{{ route('transaction.index') }}" id="add-list"> تراکنش ها </a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('expenses.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('expenses.index') ? 'active1' : '' }}"
                                    href="{{ route('expenses.index') }}" id="add-list"> هزینه‌های جاری </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('equipments.index') }}" class="nav-link">
                                    <span class="menu-label">مدیریت تجهیزات</span>
                                </a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('reports.show') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('reports.show') ? 'active1' : '' }}"
                                    href="{{ route('reports.show', Auth::user()->organSelected) }}" id="add-list">
                                    گزارش مالی </a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('wallet.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('wallet.index') ? 'active1' : '' }}"
                                    href="{{ route('wallet.index') }}" id="add-list"> شارژ کیف پول </a>
                            </li>

                            {{-- <li class="nav-item {{ request()->routeIs('reports.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('reports.index') ? 'active1' : '' }}"
                                    href="{{ route('reports.index') }}" id="add-list"> گزارش های مالی </a>
                            </li> --}}

                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center {{ request()->is('admin/sharing*') ||
                    request()->routeIs('user.list') ||
                    request()->routeIs('editSharing') ||
                    request()->routeIs('organ.list')
                        ? 'active'
                        : '' }}"
                        data-bs-toggle="collapse" href="#productMenu6" role="button"
                        aria-expanded="{{ request()->is('admin/sharing*') ? 'true' : 'false' }}"
                        aria-controls="productMenu6">
                        <i class="fas fa-users"></i>
                        <span
                            class="menu-label {{ request()->is('admin/sharing*') ||
                            request()->routeIs('user.list') ||
                            request()->routeIs('editSharing') ||
                            request()->routeIs('organ.list')
                                ? 'active'
                                : '' }}">
                            کاربران</span>
                        <!-- آیکون فلش -->
                        <i style="font-size:0.9rem" class="fa-solid fa-chevron-down ms-auto toggle-icon"></i>
                    </a>

                    <div class="collapse {{ request()->is('admin/sharing*') ||
                    request()->routeIs('user.list') ||
                    request()->routeIs('editSharing') ||
                    request()->routeIs('organ.list')
                        ? 'show'
                        : '' }}"
                        id="productMenu6" style="border-right: 3px solid var(--text-main);margin-right: 1.6rem">
                        <ul class="nav flex-column ms-3 submenu"
                            style="list-style-type: disc ; padding-right: 1.4rem">

                            <li class="nav-item {{ request()->routeIs('') ? 'activeLi' : '' }}">
                                <a href="{{ route('customers.index') }}" class="nav-link">
                                    <i class="fa-solid fa-users"></i>
                                    مشتریان
                                </a>
                            </li>


                            <li class="nav-item {{ request()->routeIs('user.list') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('user.list') ? 'active1' : '' }}"
                                    href="{{ route('user.list') }}" id="show-list"> ارایشگر ها</a>
                            </li>

                            {{-- <li class="nav-item {{ request()->routeIs('editSharing') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('editSharing') ? 'active1' : '' }}"
                                    href="#" id="add-list">  سطح و نقش </a>
                            </li> --}}


                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center {{ request()->is('admin/sharing*') ||
                    request()->routeIs('request.list') ||
                    request()->routeIs('tickets.index') ||
                    request()->routeIs('comments.index')
                        ? 'active'
                        : '' }}"
                        data-bs-toggle="collapse" href="#productMenu8" role="button"
                        aria-expanded="{{ request()->is('admin/sharing*') ? 'true' : 'false' }}"
                        aria-controls="productMenu8">
                        <i class="fa-solid fa-sliders"></i>
                        <span
                            class="menu-label {{ request()->is('admin/sharing*') ||
                            request()->routeIs('request.list') ||
                            request()->routeIs('tickets.index') ||
                            request()->routeIs('comments.index')
                                ? 'active'
                                : '' }}">
                            مدیریت</span>
                        <!-- آیکون فلش -->
                        <i style="font-size:0.9rem" class="fa-solid fa-chevron-down ms-auto toggle-icon"></i>
                    </a>

                    <div class="collapse {{ request()->is('admin/sharing*') ||
                    request()->routeIs('request.list') ||
                    request()->routeIs('tickets.index') ||
                    request()->routeIs('comments.index')
                        ? 'show'
                        : '' }}"
                        id="productMenu8" style="border-right: 3px solid var(--text-main);margin-right: 1.6rem">
                        <ul class="nav flex-column ms-3 submenu"
                            style="list-style-type: disc ; padding-right: 1.4rem">

                            <li class="nav-item {{ request()->routeIs('request.list') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('request.list') ? 'active1' : '' }}"
                                    href="{{ route('request.list') }}" id="show-list"> درخواست ها</a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('slot-requests.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('slot-requests.index') ? 'active1' : '' }}"
                                    href="{{ route('slot-requests.index') }}" id="show-list"> درخواست های رزرو</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('manager.independent-operators') }}" class="nav-link">
                                    <span class="menu-label">آرایشگران مستقل</span>
                                </a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('tickets.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('tickets.index') ? 'active1' : '' }}"
                                    href="{{ route('tickets.index') }}" id="add-list"> تیکت ها </a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('comments.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('comments.index') ? 'active1' : '' }}"
                                    href="{{ route('comments.index') }}" id="add-list"> دیدگاه ها </a>
                            </li>
                            <li class="nav-item {{ request()->routeIs('consultations.index') ? 'activeLi' : '' }}">
                                <a href="{{ route('consultations.index') }}" class="nav-link">
                                    <i class="fa-solid fa-comments"></i>
                                    مشاوره‌ها
                                </a>
                            </li>


                        </ul>
                    </div>
                </li>
            @elseif(Auth::user()->hasRole('admin'))
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center {{ request()->is('admin/service*') ||
                    request()->routeIs('category.list') ||
                    request()->routeIs('contract-templates.index') ||
                    request()->routeIs('site-rules.edit') ||
                    request()->routeIs('educational-videos.index')
                        ? 'active'
                        : '' }}"
                        data-bs-toggle="collapse" href="#productMenu3" role="button"
                        aria-expanded="{{ request()->is('admin/service*') ? 'true' : 'false' }}"
                        aria-controls="productMenu3">
                        <i class="fa-solid fa-boxes-stacked me-2"></i>
                        <span
                            class="menu-label {{ request()->is('admin/service*') ||
                            request()->routeIs('category.list') ||
                            request()->routeIs('contract-templates.index') ||
                            request()->routeIs('site-rules.edit') ||
                            request()->routeIs('educational-videos.index')
                                ? 'active'
                                : '' }}">تعاریف
                            پایه</span>
                        <!-- آیکون فلش -->
                        <i style="font-size:0.9rem" class="fa-solid fa-chevron-down ms-auto toggle-icon"></i>
                    </a>

                    <div class="collapse {{ request()->is('admin/service*') ||
                    request()->routeIs('category.list') ||
                    request()->routeIs('contract-templates.index') ||
                    request()->routeIs('site-rules.edit') ||
                    request()->routeIs('educational-videos.index')
                        ? 'show'
                        : '' }}"
                        id="productMenu3" style="border-right: 3px solid var(--text-main);margin-right: 1.6rem">
                        <ul class="nav flex-column ms-3 submenu"
                            style="list-style-type: disc ; padding-right: 1.4rem">

                            <li class="nav-item {{ request()->routeIs('category.list') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('category.list') ? 'active1' : '' }}"
                                    href="{{ route('category.list') }}" id="show-list"> دسته بندی ها</a>
                            </li>
                            <li class="nav-item {{ request()->routeIs('service.list') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('service.list') ? 'active1' : '' }}"
                                    href="/dashboard/service-catalog" id="show-list">خدمات</a>
                            </li>
                            <li
                                class="nav-item {{ request()->routeIs('contract-templates.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('contract-templates.index') ? 'active1' : '' }}"
                                    href="{{ route('contract-templates.index') }}" id="add-list">قرارداد ها </a>
                            </li>

                            <li
                                class="nav-item {{ request()->routeIs('discount-codes.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('discount-codes.index') ? 'active1' : '' }}"
                                    href="{{ route('discount-codes.index') }}" id="add-list">کد های تخفیف</a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('site-rules.edit') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('site-rules.edit') ? 'active1' : '' }}"
                                    href="{{ route('site-rules.edit') }}" id="add-list"> قوانین </a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('faqs.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('faqs.index') ? 'active1' : '' }}"
                                    href="{{ route('faqs.index') }}" id="add-list"> سوالات پر تکرار </a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('course.list') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('course.list') ? 'active1' : '' }}"
                                    href="{{ route('course.list') }}" id="add-list"> دوره های آموزشی </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="{{ route('site-setting.index') }}" class="nav-link">
                        <i class="fa-solid fa-sliders ms-1"></i>
                        <span class="menu-label">تنظیمات صفحه اصلی</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center {{ request()->is('admin/sharing*') ||
                    request()->routeIs('galleries.index') ||
                    request()->routeIs('banners.index') ||
                    request()->routeIs('sliders.index') ||
                    request()->routeIs('special-offers.edit') ||
                    request()->routeIs('coupons.index')
                        ? 'active'
                        : '' }}"
                        data-bs-toggle="collapse" href="#productMenu2" role="button"
                        aria-expanded="{{ request()->is('admin/sharing*') ? 'true' : 'false' }}"
                        aria-controls="productMenu2">
                        <i class="fa-solid fa-ticket"></i>
                        <span
                            class="menu-label {{ request()->is('admin/sharing*') ||
                            request()->routeIs('galleries.index') ||
                            request()->routeIs('banners.index') ||
                            request()->routeIs('sliders.index') ||
                            request()->routeIs('special-offers.edit') ||
                            request()->routeIs('coupons.index')
                                ? 'active'
                                : '' }}"">گالری
                            عکس و فیلم</span>
                        <!-- آیکون فلش -->
                        <i style="font-size:0.9rem" class="fa-solid fa-chevron-down ms-auto toggle-icon"></i>
                    </a>

                    <div class="collapse {{ request()->is('admin/sharing*') ||
                    request()->routeIs('galleries.index') ||
                    request()->routeIs('banners.index') ||
                    request()->routeIs('sliders.index') ||
                    request()->routeIs('special-offers.edit') ||
                    request()->routeIs('coupons.index')
                        ? 'show'
                        : '' }}"
                        id="productMenu2" style="border-right: 3px solid var(--text-main);margin-right: 1.6rem">
                        <ul class="nav flex-column ms-3 submenu"
                            style="list-style-type: disc ; padding-right: 1.4rem">

                            <li class="nav-item {{ request()->routeIs('galleries.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('galleries.index') ? 'active1' : '' }}"
                                    href="{{ route('galleries.index') }}" id="show-list"> گالری عکس و فیلم</a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('banners.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('banners.index') ? 'active1' : '' }}"
                                    href="{{ route('banners.index') }}" id="add-list"> بنرها </a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('sliders.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('sliders.index') ? 'active1' : '' }}"
                                    href="{{ route('sliders.index') }}" id="add-list"> اسلایدرها </a>
                            </li>

                            {{-- <li class="nav-item {{ request()->routeIs('special-offers.edit') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('special-offers.edit') ? 'active1' : '' }}"
                                    href="{{ route('special-offers.edit') }}" id="add-list"> شگفت انگیز </a>
                            </li> --}}

                            {{-- <li class="nav-item {{ request()->routeIs('coupons.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('coupons.index') ? 'active1' : '' }}"
                                    href="{{ route('coupons.index') }}" id="add-list"> کدتخفیف </a>
                            </li> --}}


                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center {{ request()->is('admin/sharing*') ||
                    request()->routeIs('orders.index') ||
                    request()->routeIs('transaction.index') ||
                    request()->routeIs('reports.index')
                        ? 'active'
                        : '' }}"
                        data-bs-toggle="collapse" href="#productMenu5" role="button"
                        aria-expanded="{{ request()->is('admin/sharing*') ? 'true' : 'false' }}"
                        aria-controls="productMenu5">
                        <i class="fa-solid fa-building-columns"></i>
                        <span
                            class="menu-label {{ request()->is('admin/sharing*') ||
                            request()->routeIs('orders.index') ||
                            request()->routeIs('transaction.index') ||
                            request()->routeIs('reports.index')
                                ? 'active'
                                : '' }}">
                            فروش ها</span>
                        <!-- آیکون فلش -->
                        <i style="font-size:0.9rem" class="fa-solid fa-chevron-down ms-auto toggle-icon"></i>
                    </a>

                    <div class="collapse {{ request()->is('admin/sharing*') ||
                    request()->routeIs('orders.index') ||
                    request()->routeIs('transaction.index') ||
                    request()->routeIs('reports.index')
                        ? 'show'
                        : '' }}"
                        id="productMenu5" style="border-right: 3px solid var(--text-main);margin-right: 1.6rem">
                        <ul class="nav flex-column ms-3 submenu"
                            style="list-style-type: disc ; padding-right: 1.4rem">

                            <li class="nav-item {{ request()->routeIs('orders.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('orders.index') ? 'active1' : '' }}"
                                    href="{{ route('orders.index') }}" id="show-list"> سفارش ها</a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('transaction.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('transaction.index') ? 'active1' : '' }}"
                                    href="{{ route('transaction.index') }}" id="add-list"> تراکنش ها </a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('reports.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('reports.index') ? 'active1' : '' }}"
                                    href="{{ route('reports.index') }}" id="add-list"> گزارش های مالی </a>
                            </li>

                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center {{ request()->is('admin/sharing*') ||
                    request()->routeIs('user.list') ||
                    request()->routeIs('editSharing') ||
                    request()->routeIs('organ.list')
                        ? 'active'
                        : '' }}"
                        data-bs-toggle="collapse" href="#productMenu6" role="button"
                        aria-expanded="{{ request()->is('admin/sharing*') ? 'true' : 'false' }}"
                        aria-controls="productMenu6">
                        <i class="fas fa-users"></i>
                        <span
                            class="menu-label {{ request()->is('admin/sharing*') ||
                            request()->routeIs('user.list') ||
                            request()->routeIs('editSharing') ||
                            request()->routeIs('organ.list')
                                ? 'active'
                                : '' }}">
                            کاربران</span>
                        <!-- آیکون فلش -->
                        <i style="font-size:0.9rem" class="fa-solid fa-chevron-down ms-auto toggle-icon"></i>
                    </a>

                    <div class="collapse {{ request()->is('admin/sharing*') ||
                    request()->routeIs('user.list') ||
                    request()->routeIs('editSharing') ||
                    request()->routeIs('organ.list')
                        ? 'show'
                        : '' }}"
                        id="productMenu6" style="border-right: 3px solid var(--text-main);margin-right: 1.6rem">
                        <ul class="nav flex-column ms-3 submenu"
                            style="list-style-type: disc ; padding-right: 1.4rem">

                            <li class="nav-item {{ request()->routeIs('user.list') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('user.list') ? 'active1' : '' }}"
                                    href="{{ route('customers.index') }}" id="show-list"> کاربران</a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('editSharing') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('editSharing') ? 'active1' : '' }}"
                                    href="#" id="add-list"> سطح و نقش </a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('user.list') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('user.list') ? 'active1' : '' }}"
                                    href="{{ route('user.list') }}" id="show-list"> ارایشگر ها</a>
                            </li>


                            <li class="nav-item {{ request()->routeIs('organ.list') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('organ.list') ? 'active1' : '' }}"
                                    href="{{ route('organ.list') }}" id="add-list"> سالن ها </a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('oporatorNoOrgan.list') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('oporatorNoOrgan.list') ? 'active1' : '' }}"
                                    href="{{ route('oporatorNoOrgan.list') }}" id="add-list"> درخواست های ارایشگر
                                    بدون سالن </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center {{ request()->is('admin/sharing*') ||
                    request()->routeIs('request.list') ||
                    request()->routeIs('tickets.index') ||
                    request()->routeIs('comments.index')
                        ? 'active'
                        : '' }}"
                        data-bs-toggle="collapse" href="#productMenu8" role="button"
                        aria-expanded="{{ request()->is('admin/sharing*') ? 'true' : 'false' }}"
                        aria-controls="productMenu8">
                        <i class="fa-solid fa-sliders"></i>
                        <span
                            class="menu-label {{ request()->is('admin/sharing*') ||
                            request()->routeIs('request.list') ||
                            request()->routeIs('tickets.index') ||
                            request()->routeIs('comments.index')
                                ? 'active'
                                : '' }}">
                            مدیریت</span>
                        <!-- آیکون فلش -->
                        <i style="font-size:0.9rem" class="fa-solid fa-chevron-down ms-auto toggle-icon"></i>
                    </a>

                    <div class="collapse {{ request()->is('admin/sharing*') ||
                    request()->routeIs('request.list') ||
                    request()->routeIs('tickets.index') ||
                    request()->routeIs('comments.index')
                        ? 'show'
                        : '' }}"
                        id="productMenu8" style="border-right: 3px solid var(--text-main);margin-right: 1.6rem">
                        <ul class="nav flex-column ms-3 submenu"
                            style="list-style-type: disc ; padding-right: 1.4rem">

                            <li class="nav-item {{ request()->routeIs('request.list') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('request.list') ? 'active1' : '' }}"
                                    href="{{ route('request.list') }}" id="show-list"> درخواست ها</a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('request.independent-operators') }}" class="nav-link">
                                    <span class="menu-label">آرایشگران مستقل</span>
                                </a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('tickets.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('tickets.index') ? 'active1' : '' }}"
                                    href="{{ route('tickets.index') }}" id="add-list"> تیکت ها </a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('comments.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('comments.index') ? 'active1' : '' }}"
                                    href="{{ route('comments.index') }}" id="add-list"> دیدگاه ها </a>
                            </li>


                        </ul>
                    </div>
                </li>
            @else
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('work-hour.index') ? 'active' : '' }}"
                        href="{{ route('work-hour.index') }}">
                        <i class="fa-solid fa-clock"></i>
                        <span class="menu-label {{ request()->routeIs('work-hour.index') ? 'active' : '' }}"> ساعت
                            کاری من </span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('calende.operator') ? 'active' : '' }}"
                        href="{{ route('calende.operator', Auth::user()) }}">
                        <i class="fa-solid fa-calendar-days"></i>
                        <span class="menu-label {{ request()->routeIs('calende.operator') ? 'active' : '' }}">تقویم
                            کاری / نوبت دهی</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('orders.index') ? 'active' : '' }}"
                        href="{{ route('orders.index') }}">
                        <i class="fa-solid fa-shopping-bag"></i>
                        <span class="menu-label {{ request()->routeIs('orders.index') ? 'active' : '' }}">سفارشات من
                        </span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('Myservices.list') ? 'active' : '' }}"
                        href="{{ route('Myservices.list') }}">
                        <i class="fa-solid fa-hand-sparkles"></i>
                        <span class="menu-label {{ request()->routeIs('Myservices.list') ? 'active' : '' }}"> خدمات
                            من </span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('operator.profile.edit') ? 'active' : '' }}"
                        href="{{ route('operator.profile.edit') }}">
                        <i class="fa-solid fa-images"></i>
                        <span
                            class="menu-label {{ request()->routeIs('operator.profile.edit') ? 'active' : '' }}">درباره
                            من</span>
                    </a>
                </li>


                <li class="nav-item {{ request()->routeIs('') ? 'activeLi' : '' }}">
                    <a href="{{ route('customers.index') }}" class="nav-link">
                        <i class="fa-solid fa-users"></i>
                        مشتریان
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('galleries.index') ? 'active' : '' }}"
                        href="{{ route('galleries.index') }}">
                        <i class="fa-solid fa-images"></i>
                        <span class="menu-label {{ request()->routeIs('galleries.index') ? 'active' : '' }}"> گالری
                            عکس و فیلم </span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center {{ request()->is('admin/sharing*') ||
                    request()->routeIs('wallet.index') ||
                    request()->routeIs('transaction.index') ||
                    request()->routeIs('reports.show')
                        ? 'active'
                        : '' }}"
                        data-bs-toggle="collapse" href="#productMenu5" role="button"
                        aria-expanded="{{ request()->is('admin/sharing*') ? 'true' : 'false' }}"
                        aria-controls="productMenu5">
                        <i class="fa-solid fa-building-columns"></i>
                        <span
                            class="menu-label {{ request()->is('admin/sharing*') ||
                            request()->routeIs('wallet.index') ||
                            request()->routeIs('transaction.index') ||
                            request()->routeIs('reports.show')
                                ? 'active'
                                : '' }}">
                            مالی </span>
                        <!-- آیکون فلش -->
                        <i style="font-size:0.9rem" class="fa-solid fa-chevron-down ms-auto toggle-icon"></i>
                    </a>

                    <div class="collapse {{ request()->is('admin/sharing*') ||
                    request()->routeIs('wallet.index') ||
                    request()->routeIs('transaction.index') ||
                    request()->routeIs('reports.show')
                        ? 'show'
                        : '' }}"
                        id="productMenu5" style="border-right: 3px solid var(--text-main);margin-right: 1.6rem">
                        <ul class="nav flex-column ms-3 submenu"
                            style="list-style-type: disc ; padding-right: 1.4rem">

                            {{-- <li class="nav-item {{ request()->routeIs('orders.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('orders.index') ? 'active1' : '' }}"
                                    href="{{ route('orders.index') }}" id="show-list">  سفارش ها</a>
                            </li> --}}

                            {{-- <li class="nav-item {{ request()->routeIs('transaction.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('transaction.index') ? 'active1' : '' }}"
                                    href="{{ route('transaction.index') }}" id="add-list"> تراکنش ها </a>
                            </li> --}}

                            <li class="nav-item {{ request()->routeIs('transaction.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('transaction.index') ? 'active1' : '' }}"
                                    href="{{ route('transaction.index') }}" id="add-list"> گزارش مالی </a>
                            </li>

                            <li class="nav-item {{ request()->routeIs('wallet.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('wallet.index') ? 'active1' : '' }}"
                                    href="{{ route('wallet.index') }}" id="add-list"> شارژ کیف پول </a>
                            </li>

                            {{-- <li class="nav-item {{ request()->routeIs('reports.index') ? 'activeLi' : '' }}">
                                <a class="nav-link {{ request()->routeIs('reports.index') ? 'active1' : '' }}"
                                    href="{{ route('reports.index') }}" id="add-list"> گزارش های مالی </a>
                            </li> --}}

                        </ul>
                    </div>
                </li>
            @endif
            {{-- <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('user') ? 'active' : '' }}" href="#">
                    <i class="fas fa-users"></i>
                    <span class="menu-label {{ request()->routeIs('users') ? 'active' : '' }}">کاربران<span style="font-size: 0.6rem;">(بزودی)</span></span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('setting') ? 'active' : '' }}" href="/admin/setting">
                    <i class="fa-solid fa-sliders"></i>
                    <span class="menu-label {{ request()->routeIs('setting') ? 'active' : '' }}">تنظیمات</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('') ? 'active' : '' }}" href="/">
                    <i class="fa-solid fa-reply-all"></i>
                    <span class="menu-label">بازگشت به سایت</span>
                </a>
            </li> --}}


            @php
                $managerOrgan = Auth::user()->OrganManaging->first();
            @endphp

            @if ($managerOrgan)
                <li class="nav-item">
                    <span class="nav-link" data-bs-toggle="modal" data-bs-target="#editOrganModal">
                        <i class="fa-solid fa-pen ms-1"></i>
                        <span class="menu-label">ویرایش اطلاعات سالن</span>
                    </span>
                </li>
            @endif

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('') ? 'active' : '' }}" href="/">
                    <i class="fa-solid fa-reply-all"></i>
                    <span class="menu-label">بازگشت به سایت</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('') ? 'active' : '' }}" href="/logout">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span class="menu-label"> خروج از حساب کاربری</span>
                </a>
            </li>

        </ul>
    </div>

    @php
        $managerOrgan = Auth::user()->OrganManaging->first();
    @endphp

    @if ($managerOrgan)
        <div class="modal fade" id="editOrganModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content" style="border:0;border-radius:18px;overflow:hidden">
                    <div class="modal-header" style="background:#faf6f5">
                        <h5 class="modal-title">ویرایش اطلاعات سالن</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <form action="{{ route('dashboard.organ.update', $managerOrgan->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="modal-body text-start" style="max-height:65vh;overflow-y:auto">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">تصویر سالن</label>

                                    @if ($managerOrgan->image)
                                        <div class="mb-2">
                                            <img src="{{ asset($managerOrgan->image) }}" id="organImagePreview"
                                                style="width:140px;height:110px;object-fit:cover;border-radius:12px;border:1px solid #ddd">
                                        </div>
                                    @else
                                        <img id="organImagePreview"
                                            style="display:none;width:140px;height:110px;object-fit:cover;border-radius:12px;border:1px solid #ddd">
                                    @endif

                                    <input type="file" name="image" class="form-control" accept="image/*"
                                        onchange="previewOrganImage(this)">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">نام سالن *</label>
                                    <input type="text" name="name" class="form-control" dir="rtl"
                                        value="{{ $managerOrgan->name }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">شماره تلفن</label>
                                    <input type="text" name="phone" class="form-control" dir="ltr"
                                        value="{{ $managerOrgan->phone }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">شماره موبایل *</label>
                                    <input type="text" name="mobile" class="form-control" dir="ltr"
                                        value="{{ $managerOrgan->mobile }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">ایمیل</label>
                                    <input type="email" name="email" class="form-control" dir="ltr"
                                        value="{{ $managerOrgan->email }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">کد پستی</label>
                                    <input type="text" name="postalCode" class="form-control" dir="ltr"
                                        value="{{ $managerOrgan->postalCode }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">اینستاگرام</label>
                                    <input type="text" name="instagram" class="form-control" dir="ltr"
                                        value="{{ $managerOrgan->instagram }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">تلگرام</label>
                                    <input type="text" name="telegram" class="form-control" dir="ltr"
                                        value="{{ $managerOrgan->telegram }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">واتساپ</label>
                                    <input type="text" name="whatsapp" class="form-control" dir="ltr"
                                        value="{{ $managerOrgan->whatsapp }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">لینکدین</label>
                                    <input type="text" name="linkedin" class="form-control" dir="ltr"
                                        value="{{ $managerOrgan->linkedin }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">ایتا</label>
                                    <input type="text" name="eitaa" class="form-control" dir="ltr"
                                        value="{{ $managerOrgan->eitaa }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">روبیکا</label>
                                    <input type="text" name="rubika" class="form-control" dir="ltr"
                                        value="{{ $managerOrgan->rubika }}">
                                </div>

                                <div class="col-12">
                                    <label class="form-label">آدرس</label>
                                    <textarea name="address" class="form-control" rows="2" dir="rtl" required>{{ $managerOrgan->address }}</textarea>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">ادامه آدرس</label>
                                    <textarea name="address_details" class="form-control" rows="2" dir="rtl">{{ $managerOrgan->address_details }}</textarea>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">توضیحات سالن</label>
                                    <textarea name="description" class="form-control" rows="3" dir="rtl">{{ $managerOrgan->description }}</textarea>
                                </div>

                                <div class="col-12">
                                    <hr>
                                    <h6 class="mb-3">وضعیت جذب نیرو</h6>

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="form-check">
                                                <input type="hidden" name="needs_intern" value="0">
                                                <input class="form-check-input" type="checkbox" id="needs_intern"
                                                    name="needs_intern" value="1"
                                                    {{ $managerOrgan->needs_intern ? 'checked' : '' }}>
                                                <label class="form-check-label" for="needs_intern">
                                                    نیاز به کارآموز دارم
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-check">
                                                <input type="hidden" name="needs_hairdresser" value="0">
                                                <input class="form-check-input" type="checkbox"
                                                    id="needs_hairdresser" name="needs_hairdresser" value="1"
                                                    {{ $managerOrgan->needs_hairdresser ? 'checked' : '' }}>
                                                <label class="form-check-label" for="needs_hairdresser">
                                                    نیاز به آرایشگر دارم
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                انصراف
                            </button>
                            <button type="submit" class="btn" style="background:#C79493;color:white">
                                <i class="fa-solid fa-check ms-1"></i>
                                ذخیره تغییرات
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
