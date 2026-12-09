
@extends('dashboard.layout.master')

@section('title')
    <title>اپراتورها</title>

    <style>
        :root {
            --primary-color: #C79493;
            --secondary-color: #B57F7E;
            --there-color: #D9AFAE;
            --accent-color: #F0DEDD;
            --main-bg: #FBF5F4;
            --card-bg: #FFFFFF;
            --card-border: #E6D2D1;
            --text-main: #6B4544;
            --text-secondary: #B57F7E;
            --hover-color: #F5E7E6;
        }

        .page-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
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

        .btn-add {
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 9px 18px;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-add:hover {
            background: var(--secondary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(199, 148, 147, 0.35);
        }

        .stat-badge {
            background: var(--accent-color);
            color: var(--primary-color);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .modern-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .modern-table thead th {
            background: var(--main-bg);
            color: var(--text-main);
            font-weight: 700;
            font-size: 13px;
            padding: 14px 12px;
            border-bottom: 2px solid var(--card-border);
            white-space: nowrap;
        }

        .modern-table thead th:first-child {
            border-radius: 0 12px 0 0;
        }

        .modern-table thead th:last-child {
            border-radius: 12px 0 0 0;
        }

        .modern-table tbody tr {
            transition: 0.3s;
        }

        .modern-table tbody tr:hover {
            background: var(--hover-color);
        }

        .modern-table tbody td {
            padding: 14px 12px;
            border-bottom: 1px solid var(--card-border);
            font-size: 13px;
            color: var(--text-main);
            vertical-align: middle;
        }

        .user-cell {
            display: flex;
            align-items: center;
            gap: 10px;
            justify-content: flex-start;
            min-width: 150px;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--accent-color);
            color: var(--primary-color);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }

        .user-name {
            font-weight: 600;
            color: var(--text-main);
            white-space: nowrap;
        }

        .table-text {
            min-width: 120px;
            white-space: nowrap;
        }

        .address-text {
            min-width: 280px;
            max-width: 450px;
            white-space: normal;
            line-height: 2;
        }

        .description-text {
            min-width: 180px;
            max-width: 300px;
            white-space: normal;
            line-height: 2;
        }

        .empty-value {
            color: #BDBDBD;
        }

        /* Filters */

        .operator-filter-wrap {
            position: relative;
            margin-bottom: 18px;
        }

        .operator-search {
            width: 100%;
            max-width: 420px;
            border: 1px solid var(--card-border);
            border-radius: 12px;
            padding: 11px 15px;
            outline: none;
            color: var(--text-main);
            font-size: 13px;
            transition: .2s;
        }

        .operator-search:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(199, 148, 147, .12);
        }

        .operator-filter-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
        }

        .operator-filter-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--accent-color);
            color: var(--text-main);
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 12px;
        }

        .operator-filter-tag button {
            border: none;
            background: transparent;
            color: var(--secondary-color);
            cursor: pointer;
            font-size: 15px;
            padding: 0;
            line-height: 1;
        }

        .operator-filter-popup {
            display: none;
            position: absolute;
            z-index: 1000;
            width: 260px;
            background: #fff;
            border: 1px solid var(--card-border);
            border-radius: 12px;
            padding: 14px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .12);
        }

        .operator-filter-popup.show {
            display: block;
        }

        .operator-filter-popup select,
        .operator-filter-popup input {
            width: 100%;
            border: 1px solid var(--card-border);
            border-radius: 8px;
            padding: 8px 10px;
            font-size: 12px;
            color: var(--text-main);
            outline: none;
            margin-bottom: 10px;
        }

        .operator-filter-popup button {
            border: none;
            border-radius: 8px;
            padding: 7px 12px;
            font-size: 12px;
            cursor: pointer;
        }

        .operator-filter-apply {
            background: var(--primary-color);
            color: white;
        }

        .operator-filter-clear {
            background: #f1eeee;
            color: var(--text-main);
        }

        .filterable {
            cursor: pointer;
            user-select: none;
        }

        .filterable:hover {
            background: var(--hover-color) !important;
        }

        .filter-icon {
            color: var(--secondary-color);
            margin-right: 5px;
            font-size: 10px;
        }

        .operator-sort-icon {
            color: var(--secondary-color);
            margin-right: 4px;
            font-size: 10px;
        }

        .operator-no-results {
            text-align: center;
            padding: 30px !important;
            color: var(--text-secondary) !important;
        }

        .operator-filter-info {
            color: var(--text-secondary);
            font-size: 12px;
            margin-top: 10px;
        }
    </style>
@endsection

@section('onvan')
    کاربران
@endsection

@section('body')
    <div class="col px-5">
        <div class="row mt-4 p-4 rounded-4 shadow bg-white">

            <div class="page-head">
                <h5 class="page-title">اپراتورها</h5>

                <div class="d-flex align-items-center gap-3">
                    <span class="stat-badge" id="operatorCount">
                        {{ number_format($users->count()) }} اپراتور
                    </span>

                    @if (Auth::user()->hasRole('admin'))
                        <a href="{{ route('user.create') }}" class="btn-add">
                            <i class="fa-solid fa-plus"></i>
                            اپراتور جدید
                        </a>
                    @endif
                </div>
            </div>

            @if ($users->isEmpty())
                <div class="text-center py-5" id="operatorEmpty">
                    <i class="fa-solid fa-users-slash fa-3x mb-3"
                        style="color: var(--there-color);"></i>
                    <p style="color: var(--text-secondary); margin: 0;">
                        هنوز اپراتوری ثبت نشده است
                    </p>
                </div>
            @else

                <div class="operator-filter-wrap">
                    <input
                        type="text"
                        id="operatorGlobalSearch"
                        class="operator-search"
                        placeholder="جستجو در تمام اطلاعات اپراتورها..."
                        autocomplete="off"
                    >

                    <div class="operator-filter-tags" id="operatorFilterTags"></div>

                    <div class="operator-filter-info">
                        برای فیلتر اختصاصی روی عنوان ستون کلیک کنید.
                        برای مرتب‌سازی، Ctrl را نگه دارید و روی عنوان ستون کلیک کنید.
                    </div>

                    <div class="operator-filter-popup" id="operatorFilterPopup">
                        <div class="mb-2 fw-bold" id="operatorFilterTitle"
                            style="color: var(--text-main); font-size: 13px;">
                            فیلتر ستون
                        </div>

                        <select id="operatorFilterOperator">
                            <option value="contains">شامل عبارت باشد</option>
                            <option value="equals">برابر باشد</option>
                            <option value="notEquals">برابر نباشد</option>
                            <option value="starts">شروع شود با</option>
                            <option value="ends">پایان یابد با</option>
                        </select>

                        <input
                            type="text"
                            id="operatorFilterValue"
                            placeholder="مقدار موردنظر..."
                            autocomplete="off"
                        >

                        <div class="d-flex gap-2">
                            <button type="button" class="operator-filter-apply"
                                id="operatorFilterApply">
                                اعمال فیلتر
                            </button>

                            <button type="button" class="operator-filter-clear"
                                id="operatorFilterClear">
                                پاک کردن
                            </button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="modern-table" id="operatorTable">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="filterable" data-column="1">نام <i class="fa-solid fa-filter filter-icon"></i></th>
                                <th class="filterable" data-column="2">شماره تلفن <i class="fa-solid fa-filter filter-icon"></i></th>
                                <th class="filterable" data-column="3">موبایل <i class="fa-solid fa-filter filter-icon"></i></th>
                                <th class="filterable" data-column="4">ایمیل <i class="fa-solid fa-filter filter-icon"></i></th>
                                <th class="filterable" data-column="5">کد پستی <i class="fa-solid fa-filter filter-icon"></i></th>
                                <th class="filterable" data-column="6">تاریخ میلادی <i class="fa-solid fa-filter filter-icon"></i></th>
                                <th class="filterable" data-column="7">تاریخ شمسی <i class="fa-solid fa-filter filter-icon"></i></th>
                                <th class="filterable" data-column="8">توضیحات <i class="fa-solid fa-filter filter-icon"></i></th>
                                <th class="filterable" data-column="9">آدرس <i class="fa-solid fa-filter filter-icon"></i></th>
                                <th class="filterable" data-column="10">جزئیات آدرس <i class="fa-solid fa-filter filter-icon"></i></th>
                            </tr>
                        </thead>

                        <tbody id="operatorTableBody">
                            @foreach ($users as $user)
                                @php
                                    $details = is_array($user->details)
                                        ? $user->details
                                        : json_decode($user->details ?? '{}', true);

                                    $details = is_array($details) ? $details : [];
                                @endphp

                                <tr>
                                    <td class="text-center operator-row-number"></td>

                                    <td>
                                        <div class="user-cell">
                                            <span class="user-avatar">
                                                {{ mb_substr($user->name ?? '؟', 0, 1) }}
                                            </span>

                                            <span class="user-name">
                                                {{ $user->user->name ?? '-' }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="table-text">
                                            {{ $details['phone'] ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="table-text">
                                            {{ $details['mobile'] ?? $user->mobile ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="table-text">
                                            {{ $details['email'] ?? $user->email ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="table-text">
                                            {{ $details['postal_code'] ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="table-text">
                                            {{ $details['date'] ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="table-text">
                                            {{ $details['date_jalali'] ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="description-text">
                                            {{ $details['description'] ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="address-text">
                                            {{ $details['address'] ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="address-text">
                                            {{ $details['address_details'] ?? '-' }}
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div id="operatorNoResults" class="operator-no-results" style="display:none;">
                        هیچ اپراتوری با فیلترهای انتخاب‌شده پیدا نشد.
                    </div>
                </div>
            @endif

        </div>
    </div>
@endsection

@section('javaScript')
    @if (!$users->isEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const table = document.getElementById('operatorTable');
                const tbody = document.getElementById('operatorTableBody');
                const globalSearch = document.getElementById('operatorGlobalSearch');
                const popup = document.getElementById('operatorFilterPopup');
                const filterTitle = document.getElementById('operatorFilterTitle');
                const filterOperator = document.getElementById('operatorFilterOperator');
                const filterValue = document.getElementById('operatorFilterValue');
                const filterTags = document.getElementById('operatorFilterTags');
                const noResults = document.getElementById('operatorNoResults');
                const operatorCount = document.getElementById('operatorCount');

                const columnNames = {
                    1: 'نام',
                    2: 'شماره تلفن',
                    3: 'موبایل',
                    4: 'ایمیل',
                    5: 'کد پستی',
                    6: 'تاریخ میلادی',
                    7: 'تاریخ شمسی',
                    8: 'توضیحات',
                    9: 'آدرس',
                    10: 'جزئیات آدرس'
                };

                let filters = {};
                let activeColumn = null;
                let sortColumn = null;
                let sortDirection = 'asc';

                function normalizeText(value) {
                    return String(value ?? '')
                        .trim()
                        .toLocaleLowerCase('fa')
                        .replace(/ي/g, 'ی')
                        .replace(/ك/g, 'ک')
                        .replace(/\s+/g, ' ');
                }

                function getCellValue(row, column) {
                    return normalizeText(row.cells[column]?.innerText || '');
                }

                function matchesFilter(value, operator, search) {
                    switch (operator) {
                        case 'equals':
                            return value === search;

                        case 'notEquals':
                            return value !== search;

                        case 'starts':
                            return value.startsWith(search);

                        case 'ends':
                            return value.endsWith(search);

                        case 'contains':
                        default:
                            return value.includes(search);
                    }
                }

                function applyFilters() {
                    const searchText = normalizeText(globalSearch.value);
                    const rows = Array.from(tbody.querySelectorAll('tr'));

                    let visibleCount = 0;

                    rows.forEach(row => {
                        let visible = true;

                        if (searchText) {
                            const rowText = normalizeText(row.innerText);

                            if (!rowText.includes(searchText)) {
                                visible = false;
                            }
                        }

                        if (visible) {
                            for (const [column, filter] of Object.entries(filters)) {
                                const cellValue = getCellValue(row, Number(column));

                                if (!matchesFilter(
                                    cellValue,
                                    filter.operator,
                                    normalizeText(filter.value)
                                )) {
                                    visible = false;
                                    break;
                                }
                            }
                        }

                        row.style.display = visible ? '' : 'none';

                        if (visible) {
                            visibleCount++;
                        }
                    });

                    noResults.style.display = visibleCount === 0 ? 'block' : 'none';

                    operatorCount.innerText =
                        visibleCount.toLocaleString('fa-IR') + ' اپراتور';

                    renumberRows();
                    renderFilterTags();
                }

                function renumberRows() {
                    let number = 1;

                    Array.from(tbody.querySelectorAll('tr')).forEach(row => {
                        if (row.style.display === 'none') return;

                        const numberCell = row.querySelector('.operator-row-number');

                        if (numberCell) {
                            numberCell.innerText = number++;
                        }
                    });
                }

                function renderFilterTags() {
                    filterTags.innerHTML = '';

                    Object.entries(filters).forEach(([column, filter]) => {
                        const tag = document.createElement('span');
                        tag.className = 'operator-filter-tag';

                        const text = document.createElement('span');
                        text.textContent =
                            columnNames[column] + ': ' +
                            filter.value + ' (' +
                            getOperatorLabel(filter.operator) + ')';

                        const removeButton = document.createElement('button');
                        removeButton.type = 'button';
                        removeButton.innerHTML = '&times;';
                        removeButton.title = 'حذف فیلتر';

                        removeButton.addEventListener('click', function () {
                            delete filters[column];
                            applyFilters();
                        });

                        tag.appendChild(text);
                        tag.appendChild(removeButton);
                        filterTags.appendChild(tag);
                    });
                }

                function getOperatorLabel(operator) {
                    const labels = {
                        contains: 'شامل',
                        equals: 'برابر',
                        notEquals: 'نابرابر',
                        starts: 'شروع با',
                        ends: 'پایان با'
                    };

                    return labels[operator] || operator;
                }

                function closePopup() {
                    popup.classList.remove('show');
                    activeColumn = null;
                }

                document.querySelectorAll('.filterable').forEach(header => {
                    header.addEventListener('click', function (event) {
                        const column = this.dataset.column;

                        if (event.ctrlKey) {
                            if (sortColumn === column) {
                                sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';
                            } else {
                                sortColumn = column;
                                sortDirection = 'asc';
                            }

                            sortRows();
                            return;
                        }

                        activeColumn = column;

                        filterTitle.textContent = 'فیلتر ستون: ' + columnNames[column];

                        const existingFilter = filters[column];

                        filterOperator.value = existingFilter?.operator || 'contains';
                        filterValue.value = existingFilter?.value || '';

                        const rect = this.getBoundingClientRect();

                        popup.style.top = (window.scrollY + rect.bottom + 5) + 'px';
                        popup.style.left = Math.max(
                            10,
                            Math.min(
                                window.scrollX + rect.left,
                                window.scrollX + window.innerWidth - 280
                            )
                        ) + 'px';

                        popup.classList.add('show');
                        filterValue.focus();
                    });
                });

                function sortRows() {
                    const rows = Array.from(tbody.querySelectorAll('tr'));

                    rows.sort((a, b) => {
                        const valueA = getCellValue(a, Number(sortColumn));
                        const valueB = getCellValue(b, Number(sortColumn));

                        const result = valueA.localeCompare(valueB, 'fa', {
                            numeric: true,
                            sensitivity: 'base'
                        });

                        return sortDirection === 'asc' ? result : -result;
                    });

                    rows.forEach(row => tbody.appendChild(row));

                    document.querySelectorAll('.operator-sort-icon').forEach(icon => {
                        icon.remove();
                    });

                    const header = document.querySelector(
                        `.filterable[data-column="${sortColumn}"]`
                    );

                    if (header) {
                        const icon = document.createElement('i');
                        icon.className =
                            'fa-solid operator-sort-icon ' +
                            (sortDirection === 'asc'
                                ? 'fa-arrow-up-short-wide'
                                : 'fa-arrow-down-wide-short');

                        header.appendChild(icon);
                    }

                    applyFilters();
                }

                document.getElementById('operatorFilterApply')
                    .addEventListener('click', function () {
                        if (!activeColumn) return;

                        const value = filterValue.value.trim();

                        if (!value) {
                            delete filters[activeColumn];
                        } else {
                            filters[activeColumn] = {
                                operator: filterOperator.value,
                                value: value
                            };
                        }

                        closePopup();
                        applyFilters();
                    });

                document.getElementById('operatorFilterClear')
                    .addEventListener('click', function () {
                        if (activeColumn) {
                            delete filters[activeColumn];
                        }

                        closePopup();
                        applyFilters();
                    });

                globalSearch.addEventListener('input', applyFilters);

                filterValue.addEventListener('keydown', function (event) {
                    if (event.key === 'Enter') {
                        document.getElementById('operatorFilterApply').click();
                    }
                });

                document.addEventListener('click', function (event) {
                    if (
                        !popup.contains(event.target) &&
                        !event.target.closest('.filterable')
                    ) {
                        closePopup();
                    }
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') {
                        closePopup();
                    }
                });

                applyFilters();
            });
        </script>
    @endif
@endsection
