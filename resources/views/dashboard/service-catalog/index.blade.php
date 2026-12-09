
@extends('dashboard.layout.master')

@section('onvan')
    مشتریان
@endsection

@section('title')
    <title>مدیریت مشتریان</title>
@endsection

@section('body')
    <div class="col px-3">
        <div class="row g-0 mt-4 p-3 rounded-4 shadow bg-white pb-3">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h5 class="mb-0">لیست مشتریان</h5>
                <span class="badge bg-primary">
                    تعداد مشتریان: {{ $customers->count() }}
                </span>
            </div>

            <div class="position-relative mb-3" style="min-width:250px;max-width:350px;width:100%">
                <input
                    type="text"
                    id="globalSearch"
                    class="form-control rounded-3 pe-5"
                    placeholder="جستجو در تمام ستون‌ها..."
                >
                <i class="fas fa-search position-absolute top-50 end-0 translate-middle-y me-3 text-muted"></i>
            </div>

            <div id="activeFilters" class="d-flex flex-wrap gap-2 mb-2"></div>

            <div class="table-responsive">
                <table class="table table-hover align-middle text-center" id="customersTable">
                    <thead>
                        <tr>
                            <th class="filterable" data-column="index">#</th>
                            <th>تصویر</th>
                            <th class="filterable" data-column="name">نام</th>
                            <th class="filterable" data-column="last_name">نام خانوادگی</th>
                            <th class="filterable" data-column="mobile">موبایل</th>
                            <th class="filterable" data-column="email">ایمیل</th>
                            <th class="filterable" data-column="meliCode">کد ملی</th>
                            <th class="filterable" data-column="birthDate">تاریخ تولد</th>
                            <th class="filterable" data-column="gender">جنسیت</th>
                            <th class="filterable" data-column="city">شهر</th>
                            <th class="filterable" data-column="city2">منطقه / شهر دوم</th>
                            <th class="filterable" data-column="address">آدرس</th>
                            <th class="filterable" data-column="address_details">جزئیات آدرس</th>
                            <th class="filterable" data-column="bio">درباره مشتری</th>
                            <th class="filterable" data-column="wallet">کیف پول</th>
                            <th class="filterable" data-column="status">وضعیت</th>
                            <th class="filterable" data-column="reservations_count">تعداد نوبت‌ها</th>
                            <th class="filterable" data-column="last_reservation_at">آخرین نوبت</th>
                            <th class="filterable" data-column="created_at">تاریخ ثبت‌نام</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($customers as $key => $customer)
@php
    $gender = match ($customer->gender) {
        'male' => 'مرد',
        'female' => 'زن',
        default => '-',
    };

    $status = match ((string) $customer->status) {
        '0' => 'در انتظار',
        '1' => 'تأیید شده',
        '2' => 'رد شده',
        default => '-',
    };

    $birthDate = '-';

    if ($customer->birthDate) {
        try {
            $birthDate = \Morilog\Jalali\Jalalian::fromDateTime(
                $customer->birthDate
            )->format('Y/m/d');
        } catch (\Throwable $e) {
            $birthDate = $customer->birthDate;
        }
    }

    $lastReservation = '-';

    if ($customer->last_reservation_at) {
        try {
            $lastReservation = \Morilog\Jalali\Jalalian::fromDateTime(
                $customer->last_reservation_at
            )->format('Y/m/d');
        } catch (\Throwable $e) {
            $lastReservation = $customer->last_reservation_at;
        }
    }

    $createdAt = $customer->created_at
        ? \Morilog\Jalali\Jalalian::fromDateTime($customer->created_at)->format('Y/m/d')
        : '-';
@endphp

                            <tr>
                                <td data-column="index">{{ $key + 1 }}</td>

                                <td>
                                    @if ($customer->image)
                                        <img
                                            src="{{ asset($customer->image) }}"
                                            alt="تصویر مشتری"
                                            width="45"
                                            height="45"
                                            class="rounded-circle"
                                            style="object-fit:cover"
                                        >
                                    @else
                                        <i class="fas fa-user-circle fs-3 text-muted"></i>
                                    @endif
                                </td>

                                <td data-column="name">{{ $customer->name ?? '-' }}</td>
                                <td data-column="last_name">{{ $customer->last_name ?? '-' }}</td>
                                <td data-column="mobile">{{ $customer->mobile ?? '-' }}</td>
                                <td data-column="email">{{ $customer->email ?? '-' }}</td>
                                <td data-column="meliCode">{{ $customer->meliCode ?? '-' }}</td>
                                <td data-column="birthDate">{{ $birthDate }}</td>
                                <td data-column="gender">{{ $gender }}</td>
                                <td data-column="city">{{ $customer->city ?? '-' }}</td>
                                <td data-column="city2">{{ $customer->city2 ?? '-' }}</td>
                                <td data-column="address" style="min-width:200px">
                                    {{ $customer->address ?? '-' }}
                                </td>
                                <td data-column="address_details" style="min-width:150px">
                                    {{ $customer->address_details ?? '-' }}
                                </td>
                                <td data-column="bio" style="min-width:150px">
                                    {{ $customer->bio ?? '-' }}
                                </td>
                                <td data-column="wallet">
                                    {{ number_format($customer->wallet ?? 0) }}
                                </td>
                                <td data-column="status">
                                    @if ($customer->status == 1)
                                        <span class="badge bg-success">{{ $status }}</span>
                                    @elseif ($customer->status == 2)
                                        <span class="badge bg-danger">{{ $status }}</span>
                                    @elseif ($customer->status == 0)
                                        <span class="badge bg-warning text-dark">{{ $status }}</span>
                                    @else
                                        -
                                    @endif
                                </td>

                                <td data-column="reservations_count">
                                    <span class="badge bg-primary">
                                        {{ $customer->reservations_count }}
                                    </span>
                                </td>

                                <td data-column="last_reservation_at">
                                    {{ $lastReservation }}
                                </td>

                                <td data-column="created_at">
                                    {{ $createdAt }}
                                </td>

                                <td>
                                    <a
                                        href="{{ route('customers.show', $customer->id) }}"
                                        class="btn btn-sm btn-primary rounded-3"
                                    >
                                        <i class="fa fa-eye ms-1"></i>
                                        مشاهده نوبت‌ها
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr class="emptyRow">
                                <td colspan="20" class="text-center text-muted py-4">
                                    هیچ مشتری‌ای ثبت نشده است.
                                </td>
                            </tr>
                        @endforelse

                        <tr id="noFilterResults" style="display:none">
                            <td colspan="20" class="text-center text-muted py-4">
                                هیچ نتیجه‌ای یافت نشد.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="columnFilterPopup" class="column-filter-popup" style="display:none">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <strong id="filterPopupTitle"></strong>
            <button type="button" id="closeFilterPopup" class="btn btn-sm btn-light rounded-2">×</button>
        </div>

        <label class="form-label small">نوع فیلتر</label>

        <select id="filterOperator" class="form-select form-select-sm rounded-3 mb-2">
            <option value="contains">شامل</option>
            <option value="equals">مساوی</option>
            <option value="notEquals">نامساوی</option>
            <option value="starts">شروع با</option>
            <option value="ends">پایان با</option>
        </select>

        <input
            type="text"
            id="filterTextValue"
            class="form-control form-control-sm rounded-3 mb-3"
            placeholder="مقدار موردنظر..."
        >

        <div class="d-flex gap-2">
            <button type="button" id="applyColumnFilter" class="btn btn-primary btn-sm rounded-3 flex-fill">
                اعمال فیلتر
            </button>
            <button type="button" id="clearColumnFilter" class="btn btn-outline-danger btn-sm rounded-3">
                پاک کردن
            </button>
        </div>
    </div>
@endsection

@section('script')
    <style>
        .filterable {
            cursor: pointer;
            position: relative;
            white-space: nowrap;
            user-select: none;
        }

        .filterable:hover {
            background: #f1f3f9;
        }

        .filterable::after {
            content: "\f0b0";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            font-size: 10px;
            color: #adb5bd;
            margin-right: 6px;
        }

        .filterable.filtered::after {
            color: #0d6efd;
        }

        .filterable.sorted::after {
            content: "\f0dc";
            color: #0d6efd;
        }

        .column-filter-popup {
            position: fixed;
            z-index: 99999;
            width: 260px;
            background: #fff;
            padding: 15px;
            border: 1px solid #dee2e6;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, .15);
        }

        .filter-tag {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #e9f2ff;
            color: #0d6efd;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .filter-tag button {
            border: none;
            background: transparent;
            color: inherit;
            cursor: pointer;
            padding: 0;
            font-size: 15px;
        }
        td,th {
            min-width: 150px !important;
            max-width: fit-content;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const table = document.getElementById('customersTable');
            const globalSearch = document.getElementById('globalSearch');
            const popup = document.getElementById('columnFilterPopup');
            const popupTitle = document.getElementById('filterPopupTitle');
            const filterTextValue = document.getElementById('filterTextValue');
            const filterOperator = document.getElementById('filterOperator');
            const activeFiltersContainer = document.getElementById('activeFilters');
            const noResults = document.getElementById('noFilterResults');

            const columnNames = {
                index: '#',
                name: 'نام',
                last_name: 'نام خانوادگی',
                mobile: 'موبایل',
                email: 'ایمیل',
                meliCode: 'کد ملی',
                birthDate: 'تاریخ تولد',
                gender: 'جنسیت',
                city: 'شهر',
                city2: 'منطقه / شهر دوم',
                address: 'آدرس',
                address_details: 'جزئیات آدرس',
                bio: 'درباره مشتری',
                wallet: 'کیف پول',
                status: 'وضعیت',
                reservations_count: 'تعداد نوبت‌ها',
                last_reservation_at: 'آخرین نوبت',
                created_at: 'تاریخ ثبت‌نام'
            };

            const filters = {};
            let currentColumn = null;
            let sortColumn = null;
            let sortDirection = 1;

            const rows = Array.from(
                table.querySelectorAll('tbody tr:not(.emptyRow):not(#noFilterResults)')
            );

            function normalizeText(text) {
                return (text || '').toString().trim().toLowerCase()
                    .replace(/[۰-۹]/g, d => '۰۱۲۳۴۵۶۷۸۹'.indexOf(d))
                    .replace(/[٠-٩]/g, d => '٠١٢٣٤٥٦٧٨٩'.indexOf(d));
            }

            function getCellText(row, column) {
                const cell = row.querySelector(`[data-column="${column}"]`);
                return normalizeText(cell ? cell.innerText : '');
            }

            function applyFilters() {
                const search = normalizeText(globalSearch.value);
                let visibleCount = 0;

                rows.forEach(row => {
                    let visible = !search || normalizeText(row.innerText).includes(search);

                    Object.keys(filters).forEach(column => {
                        if (!visible || !filters[column]) return;

                        const filter = filters[column];
                        const cellText = getCellText(row, column);
                        const value = normalizeText(filter.value);

                        switch (filter.operator) {
                            case 'contains':
                                if (!cellText.includes(value)) visible = false;
                                break;

                            case 'equals':
                                if (cellText !== value) visible = false;
                                break;

                            case 'notEquals':
                                if (cellText === value) visible = false;
                                break;

                            case 'starts':
                                if (!cellText.startsWith(value)) visible = false;
                                break;

                            case 'ends':
                                if (!cellText.endsWith(value)) visible = false;
                                break;
                        }
                    });

                    row.style.display = visible ? '' : 'none';

                    if (visible) visibleCount++;
                });

                if (noResults) {
                    noResults.style.display =
                        visibleCount === 0 && rows.length > 0 ? '' : 'none';
                }

                renderFilterTags();
                updateHeaderIndicators();
            }

            function escapeHtml(text) {
                return text.replace(/[&<>"']/g, function (m) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    }[m];
                });
            }

            function renderFilterTags() {
                activeFiltersContainer.innerHTML = '';

                const operators = {
                    contains: 'شامل',
                    equals: 'مساوی',
                    notEquals: 'نامساوی',
                    starts: 'شروع با',
                    ends: 'پایان با'
                };

                Object.keys(filters).forEach(column => {
                    const filter = filters[column];
                    const tag = document.createElement('span');

                    tag.className = 'filter-tag';

                    const description =
                        `${columnNames[column]}: ${operators[filter.operator]} ${filter.value}`;

                    tag.innerHTML = `
                        <span>${escapeHtml(description)}</span>
                        <button type="button" data-remove-filter="${column}">&times;</button>
                    `;

                    activeFiltersContainer.appendChild(tag);
                });

                if (globalSearch.value.trim()) {
                    const tag = document.createElement('span');
                    tag.className = 'filter-tag';

                    tag.innerHTML = `
                        <span>جستجو: ${escapeHtml(globalSearch.value)}</span>
                        <button type="button" id="clearGlobalSearch">&times;</button>
                    `;

                    activeFiltersContainer.appendChild(tag);
                }

                activeFiltersContainer.querySelectorAll('[data-remove-filter]').forEach(button => {
                    button.addEventListener('click', () => {
                        delete filters[button.dataset.removeFilter];
                        applyFilters();
                    });
                });

                const clearGlobal = document.getElementById('clearGlobalSearch');

                if (clearGlobal) {
                    clearGlobal.addEventListener('click', () => {
                        globalSearch.value = '';
                        applyFilters();
                    });
                }
            }

            function updateHeaderIndicators() {
                table.querySelectorAll('th.filterable').forEach(th => {
                    const column = th.dataset.column;

                    th.classList.toggle('filtered', !!filters[column]);
                    th.classList.toggle('sorted', sortColumn === column);
                });
            }

            function openPopup(th) {
                currentColumn = th.dataset.column;

                popupTitle.textContent = `فیلتر ${columnNames[currentColumn]}`;
                filterTextValue.value = '';
                filterOperator.value = 'contains';

                if (filters[currentColumn]) {
                    filterTextValue.value = filters[currentColumn].value;
                    filterOperator.value = filters[currentColumn].operator;
                }

                const rect = th.getBoundingClientRect();

                popup.style.display = 'block';

                const popupHeight = popup.offsetHeight;
                const popupWidth = popup.offsetWidth;

                let top = rect.bottom + 5;
                let left = rect.left;

                if (top + popupHeight > window.innerHeight) {
                    top = rect.top - popupHeight - 5;
                }

                if (left + popupWidth > window.innerWidth) {
                    left = window.innerWidth - popupWidth - 10;
                }

                if (left < 10) left = 10;
                if (top < 10) top = 10;

                popup.style.top = top + 'px';
                popup.style.left = left + 'px';
            }

            table.querySelectorAll('th.filterable').forEach(th => {
                th.addEventListener('click', function (e) {
                    if (e.ctrlKey) {
                        const column = this.dataset.column;

                        if (sortColumn === column) {
                            sortDirection *= -1;
                        } else {
                            sortColumn = column;
                            sortDirection = 1;
                        }

                        rows.sort((a, b) => {
                            const textA = getCellText(a, column);
                            const textB = getCellText(b, column);

                            return textA.localeCompare(textB, 'fa') * sortDirection;
                        });

                        const tbody = table.querySelector('tbody');

                        rows.forEach(row => {
                            tbody.insertBefore(row, noResults);
                        });

                        updateHeaderIndicators();
                        return;
                    }

                    openPopup(this);
                });
            });

            document.getElementById('applyColumnFilter').addEventListener('click', function () {
                if (!currentColumn) return;

                const value = filterTextValue.value.trim();

                if (value) {
                    filters[currentColumn] = {
                        operator: filterOperator.value,
                        value: value
                    };
                } else {
                    delete filters[currentColumn];
                }

                popup.style.display = 'none';
                applyFilters();
            });

            document.getElementById('clearColumnFilter').addEventListener('click', function () {
                if (currentColumn) {
                    delete filters[currentColumn];
                }

                popup.style.display = 'none';
                applyFilters();
            });

            document.getElementById('closeFilterPopup').addEventListener('click', () => {
                popup.style.display = 'none';
            });

            globalSearch.addEventListener('input', applyFilters);

            document.addEventListener('click', function (e) {
                if (!popup.contains(e.target) && !e.target.closest('th.filterable')) {
                    popup.style.display = 'none';
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    popup.style.display = 'none';
                }
            });

            applyFilters();
        });
    </script>
@endsection
