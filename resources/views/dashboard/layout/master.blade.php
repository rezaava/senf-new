<!DOCTYPE html>
<html lang="fa" dir="rtl">

@include('dashboard.layout.head')

<body>

    @if (Auth::user()->roles->first()->name == 'admin' ||
            Auth::user()->roles->first()->name == 'manager' ||
            Auth::user()->roles->first()->name == 'operator')
        @include('dashboard.layout.sidebar')
    @endif

    <div class="main-content" id="mainContent">

        <div class="header d-flex justify-content-between align-items-center mb-5 mt-md-0"
            style="margin-top: 3.5rem">

            <div class="d-flex align-items-center gap-2">

                @if (Auth::user()->roles->first()->name == 'admin' ||
                        Auth::user()->roles->first()->name == 'manager' ||
                        Auth::user()->roles->first()->name == 'operator')
                    <button class="mobile-menu-btn" id="mobileMenuBtn" style="display:none;">
                        <i class="fas fa-bars"></i>
                    </button>
                @endif

                <div>
                    <h3 style="font-family: dana-lg">@yield('onvan')</h3>
                    @yield('title-small')
                </div>

            </div>

            <div class="user-info">

                @if (Auth::user()->hasRole('manager'))
                    @php
                        $headerOrgan = Auth::user()->organSelected;
                    @endphp

                    <div class="salon-header-info">

                        <img src="{{ $headerOrgan?->image ? asset($headerOrgan->image) : asset('img/hamayesh.jpg') }}"
                            class="salon-avatar" alt="تصویر سالن">

                        <div class="d-flex justify-content-center align-items-center flex-column">
                            <span class="salon-name">
                                {{ $headerOrgan?->name ?? 'سالن انتخاب نشده' }}
                            </span>

                            @if ($headerOrgan)
                                <span class="salon-code">
                                    SA{{ $headerOrgan->id }}
                                </span>
                            @endif
                        </div>

                    </div>
                @else
                    <img src="{{ asset('img/hamayesh.jpg') }}" class="user-avatar" alt="User">

                    <div class="d-flex justify-content-center align-items-center flex-column">
                        <span class="user-name">
                            {{ Auth::user()->name }}
                        </span>

                        <span
                            style="background-color: rgba(173, 216, 230, 0.248);color:#888888;border-radius: 1rem;padding:0 0.5rem;font-size:0.76rem;margin-top:0.5rem">
                            {{ Auth::user()->roles->first()?->display_name }}
                        </span>
                    </div>
                @endif

                @if (Auth::user()->hasRole('manager') || Auth::user()->hasRole('admin'))

                    <div class="d-flex justify-content-end mt-3">
                        <button type="button" class="bell-btn" data-bs-toggle="modal"
                            data-bs-target="#joinRequestsModal" aria-label="درخواست‌های همکاری">

                            <i class="fa-solid fa-bell"></i>

                            <span class="bell-badge {{ $pendingRequestsCount ? '' : 'd-none' }}"
                                id="joinRequestsBadge">
                                {{ $pendingRequestsCount }}
                            </span>

                        </button>
                    </div>

                    {{-- مدال لیست درخواست‌ها --}}
                    <div class="modal fade" id="joinRequestsModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content" style="border-radius: 1.25rem;">

                                <div class="modal-header">
                                    <h6 class="modal-title mb-0">
                                        <i class="fa-solid fa-bell ms-1"></i>
                                        درخواست‌های همکاری آرایشگران
                                    </h6>

                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>

                                <div class="modal-body" id="joinRequestsList"></div>

                            </div>
                        </div>
                    </div>

                    {{-- مدال جزئیات درخواست --}}
                    <div class="modal fade join-detail-modal" id="joinRequestDetailModal" tabindex="-1"
                        aria-hidden="true">

                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h6 class="modal-title mb-0">
                                        <i class="fa-solid fa-user-tie ms-1"></i>
                                        اطلاعات کامل درخواست همکاری
                                    </h6>

                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>

                                <div class="modal-body" id="joinRequestDetailBody">
                                    <div class="text-center text-muted py-4">
                                        در حال بارگذاری اطلاعات...
                                    </div>
                                </div>

                                <div class="join-detail-actions">

                                    <button type="button" class="btn btn-success" id="detailApproveBtn">
                                        <i class="fa-solid fa-check ms-1"></i>
                                        تأیید همکاری
                                    </button>

                                    <a href="#" class="btn btn-primary" id="detailViewRequestBtn">
                                        <i class="fa-solid fa-eye ms-1"></i>
                                        مشاهده جزئیات
                                    </a>

                                    <button type="button" class="btn btn-outline-danger" id="detailRejectBtn">
                                        <i class="fa-solid fa-xmark ms-1"></i>
                                        رد درخواست
                                    </button>

                                </div>

                            </div>
                        </div>

                    </div>

                @endif

            </div>
        </div>

        @yield('main')
        @yield('body')

    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="{{ asset('boot/bootstrap.bundle.min.js') }}"></script>

    <script src="https://lib.arvancloud.ir/sweetalert2/9.17.4/sweetalert2.all.min.js"></script>

    <!-- Custom JS -->
    <script src="{{ asset('script/script.js') }}"></script>

    @yield('script')
    @yield('javaScript')

    <style>
        .salon-header-info {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            text-align: center;
            min-width: 180px;
        }

        .salon-header-info .salon-avatar {
            width: 58px;
            height: 58px;
            border-radius: 14px;
            object-fit: cover;
            border: 2px solid #E6D2D1;
            flex-shrink: 0;
        }

        .salon-header-info .salon-name {
            font-family: dana-lg;
            font-size: 15px;
            font-weight: 700;
            color: #6B4544;
            margin-bottom: 5px;
        }

        .salon-header-info .salon-code {
            display: inline-block;
            background: rgba(173, 216, 230, 0.248);
            color: #888888;
            border-radius: 1rem;
            padding: 2px 12px;
            font-size: 12px;
            direction: ltr;
        }

        @media (max-width: 576px) {
            .salon-header-info {
                min-width: unset;
                gap: 8px;
            }

            .salon-header-info .salon-avatar {
                width: 45px;
                height: 45px;
                border-radius: 12px;
            }

            .salon-header-info .salon-name {
                font-size: 12px;
            }

            .salon-header-info .salon-code {
                font-size: 10px;
            }
        }
    </style>

    <script>
        (function() {
            const modalEl = document.getElementById('joinRequestsModal');
            const detailModalEl = document.getElementById('joinRequestDetailModal');

            if (!modalEl || !detailModalEl) return;

            const listEl = document.getElementById('joinRequestsList');
            const badgeEl = document.getElementById('joinRequestsBadge');
            const detailBody = document.getElementById('joinRequestDetailBody');
            const approveBtn = document.getElementById('detailApproveBtn');
            const viewRequestBtn = document.getElementById('detailViewRequestBtn');
            const rejectBtn = document.getElementById('detailRejectBtn');
            const CSRF = '{{ csrf_token() }}';

            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            const detailModal = bootstrap.Modal.getOrCreateInstance(detailModalEl);

            let requests = [];
            let selectedRequest = null;

            const fieldLabels = {
                phone: 'شماره تلفن',
                mobile: 'شماره موبایل',
                email: 'ایمیل',
                postal_code: 'کد پستی',
                date: 'تاریخ میلادی',
                date_jalali: 'تاریخ شمسی',
                description: 'توضیحات',
                address: 'آدرس',
                address_details: 'ادامه آدرس',
                name: 'نام و نام خانوادگی',
                gender: 'جنسیت',
                age: 'سن',
                experience: 'سابقه کاری',
                work_experience: 'سابقه کاری',
                skills: 'مهارت‌ها',
                education: 'تحصیلات',
                national_code: 'کد ملی'
            };

            const esc = value => {
                const div = document.createElement('div');
                div.textContent = value ?? '';
                return div.innerHTML;
            };

            function setBadge(count) {
                badgeEl.textContent = count;
                badgeEl.classList.toggle('d-none', count < 1);
            }

            function renderItems(items) {
                if (!items.length) {
                    listEl.innerHTML = `
                        <div class="text-center text-muted py-4">
                            <i class="fa-regular fa-bell-slash fs-3 d-block mb-2"></i>
                            درخواست جدیدی وجود ندارد
                        </div>
                    `;
                    return;
                }

                listEl.innerHTML = items.map(item => `
                    <div class="join-req-item" data-id="${esc(String(item.id))}">
                        <div style="display:flex;gap:10px;align-items:flex-start;flex:1;min-width:0;">
                            ${item.image
                                ? `<img src="${esc(item.image)}" style="width:48px;height:48px;border-radius:50%;object-fit:cover;flex-shrink:0;">`
                                : `<div style="width:48px;height:48px;border-radius:50%;background:#F0DEDD;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <i class="fa-solid fa-user" style="color:#C79493;"></i>
                                </div>`
                            }

                            <div style="min-width:0;flex:1;">
                                <div class="join-req-name">${esc(item.name || 'بدون نام')}</div>
                                <div class="join-req-meta">
                                    <span dir="ltr">${esc(item.mobile || '—')}</span>
                                    · ${esc(item.created_at || '')}
                                </div>
                                ${item.title ? `<div class="join-req-meta">${esc(item.title)}</div>` : ''}
                            </div>
                        </div>

                        <div class="join-req-actions">
                            <button type="button" class="btn btn-sm btn-primary" data-action="details">
                                <i class="fa-solid fa-eye ms-1"></i>
                                مشاهده اطلاعات
                            </button>
                        </div>
                    </div>
                `).join('');
            }

            async function loadRequests() {
                listEl.innerHTML = '<div class="text-center py-4 text-muted">در حال بارگذاری...</div>';

                try {
                    const response = await fetch('/dashboard/join-requests', {
                        headers: {
                            'Accept': 'application/json'
                        }
                    });

                    if (!response.ok) {
                        throw new Error('خطا در دریافت درخواست‌ها');
                    }

                    const data = await response.json();

                    requests = data.items || [];
                    renderItems(requests);
                    setBadge(data.count ?? requests.length);

                } catch (error) {
                    listEl.innerHTML = '<div class="text-center text-danger py-4">خطا در دریافت درخواست‌ها</div>';
                }
            }

            async function send(url, body) {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(body || {})
                });

                const data = await response.json().catch(() => ({}));

                if (!response.ok) {
                    throw new Error(data.message || 'خطایی رخ داد');
                }

                return data;
            }

            function normalizeValue(value) {
                if (value === null || value === undefined || value === '') {
                    return '';
                }

                if (Array.isArray(value)) {
                    return value.map(normalizeValue).filter(Boolean).join('، ');
                }

                if (typeof value === 'object') {
                    return Object.entries(value)
                        .map(([key, val]) => {
                            const label = fieldLabels[key] || key;
                            return `${label}: ${normalizeValue(val)}`;
                        })
                        .filter(Boolean)
                        .join('، ');
                }

                return String(value);
            }

            function renderDetails(item) {
                const details = item.details || {};

                const excludedKeys = ['image', 'name', 'title', 'skills'];

                let fields = Object.entries(details)
                    .filter(([key, value]) => {
                        return !excludedKeys.includes(key) &&
                            value !== null &&
                            value !== '';
                    })
                    .map(([key, value]) => {
                        const label = fieldLabels[key] || key;
                        const fullWidth = ['address', 'address_details', 'description'].includes(key);

                        return `
                            <div class="detail-field ${fullWidth ? 'full-width' : ''}">
                                <span>${esc(label)}</span>
                                <strong>${esc(normalizeValue(value))}</strong>
                            </div>
                        `;
                    }).join('');

                if (item.description && !details.description) {
                    fields += `
                        <div class="detail-field full-width">
                            <span>توضیحات</span>
                            <strong>${esc(item.description)}</strong>
                        </div>
                    `;
                }

                if (item.skills) {
                    fields += `
                        <div class="detail-field full-width">
                            <span>مهارت‌ها</span>
                            <strong>${esc(normalizeValue(item.skills))}</strong>
                        </div>
                    `;
                }

                const image = item.image ?
                    `<img src="${esc(item.image)}" alt="تصویر متقاضی">` :
                    `<div class="join-detail-avatar"><i class="fa-solid fa-user"></i></div>`;

                detailBody.innerHTML = `
                    <div class="join-detail-profile">
                        ${image}
                        <div>
                            <h6>${esc(item.name || 'بدون نام')}</h6>
                            <small>${esc(item.title || 'درخواست همکاری آرایشگر')}</small>
                            <div class="join-req-meta mt-1">
                                زمان ثبت: ${esc(item.created_at || '—')}
                            </div>
                        </div>
                    </div>

                    <div class="detail-section">
                        <div class="detail-section-title">
                            <i class="fa-solid fa-user ms-1"></i>
                            اطلاعات متقاضی
                        </div>

                        <div class="detail-grid">
                            <div class="detail-field">
                                <span>نام و نام خانوادگی</span>
                                <strong>${esc(item.name || '—')}</strong>
                            </div>

                            <div class="detail-field">
                                <span>عنوان درخواست</span>
                                <strong>${esc(item.title || 'درخواست همکاری آرایشگر')}</strong>
                            </div>

                            ${fields || `
                                <div class="detail-field full-width">
                                    <span>اطلاعات تکمیلی</span>
                                    <strong>اطلاعات دیگری ثبت نشده است.</strong>
                                </div>
                            `}
                        </div>
                    </div>
                `;
            }

            function showDetails(item) {
                selectedRequest = item;
                renderDetails(item);

                modalEl.addEventListener('hidden.bs.modal', function() {
                    detailModal.show();
                }, {
                    once: true
                });

                modal.hide();
            }

            listEl.addEventListener('click', function(event) {
                const button = event.target.closest('button[data-action="details"]');

                if (!button) return;

                const itemElement = button.closest('.join-req-item');
                const id = Number(itemElement.dataset.id);

                const item = requests.find(request => Number(request.id) === id);

                if (!item) return;

                showDetails(item);
            });

            async function handleAction(action) {
                if (!selectedRequest) return;

                const item = selectedRequest;
                const id = item.id;
                let body = {};

                if (action === 'approve') {
                    const confirm = await Swal.fire({
                        title: 'تأیید همکاری',
                        text: `«${item.name}» به‌عنوان آرایشگر به سالن شما اضافه شود؟`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'بله، تأیید همکاری',
                        cancelButtonText: 'انصراف',
                        confirmButtonColor: '#198754'
                    });

                    if (!confirm.isConfirmed) return;

                } else {
                    const confirm = await Swal.fire({
                        title: 'رد درخواست',
                        input: 'text',
                        inputLabel: 'دلیل رد درخواست (اختیاری)',
                        inputAttributes: {
                            maxlength: 255
                        },
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'رد درخواست',
                        cancelButtonText: 'انصراف',
                        confirmButtonColor: '#dc3545'
                    });

                    if (!confirm.isConfirmed) return;

                    body = {
                        reason: confirm.value || null
                    };
                }

                approveBtn.disabled = true;
                rejectBtn.disabled = true;

                try {
                    const data = await send(`/dashboard/join-requests/${id}/${action}`, body);

                    if (action === 'approve') {
                        window.location.href = data.redirect;
                        return;
                    }

                    requests = requests.filter(request => Number(request.id) !== Number(id));

                    renderItems(requests);
                    setBadge(requests.length);

                    selectedRequest = null;
                    detailModal.hide();

                    Swal.fire({
                        icon: 'success',
                        title: 'درخواست رد شد',
                        text: 'درخواست همکاری با موفقیت رد شد.',
                        confirmButtonText: 'باشه'
                    });

                } catch (error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطا',
                        text: error.message
                    });

                } finally {
                    approveBtn.disabled = false;
                    rejectBtn.disabled = false;
                }
            }

            approveBtn.addEventListener('click', function() {
                handleAction('approve');
            });

            rejectBtn.addEventListener('click', function() {
                handleAction('reject');
            });

            viewRequestBtn.addEventListener('click', function() {
                if (!selectedRequest) return;

                window.location.href = `/dashboard/request/${selectedRequest.id}`;
            });

            modalEl.addEventListener('show.bs.modal', loadRequests);

            detailModalEl.addEventListener('hidden.bs.modal', function() {
                selectedRequest = null;
            });

        })();
    </script>

</body>

</html>