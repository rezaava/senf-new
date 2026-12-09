
@extends('dashboard.layout.master')

@section('onvan')
    سفارشات
@endsection

@section('title')
    <title>سفارشات</title>

    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css" rel="stylesheet">

    <style>
        .order-filter-wrap {
            position: relative;
            margin: 15px 20px;
        }

        .order-search {
            width: 100%;
            max-width: 420px;
            border: 1px solid #e6d2d1;
            border-radius: 12px;
            padding: 11px 15px;
            outline: none;
            font-size: 13px;
            transition: .2s;
        }

        .order-search:focus {
            border-color: #C79493;
            box-shadow: 0 0 0 3px rgba(199, 148, 147, .12);
        }

        .order-filter-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
        }

        .order-filter-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #F0DEDD;
            color: #6B4544;
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 12px;
        }

        .order-filter-tag button {
            border: none;
            background: transparent;
            color: #B57F7E;
            cursor: pointer;
            font-size: 15px;
            padding: 0;
            line-height: 1;
        }

        .order-filter-popup {
            display: none;
            position: absolute;
            z-index: 1000;
            width: 260px;
            background: #fff;
            border: 1px solid #e6d2d1;
            border-radius: 12px;
            padding: 14px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .12);
        }

        .order-filter-popup.show {
            display: block;
        }

        .order-filter-popup select,
        .order-filter-popup input {
            width: 100%;
            border: 1px solid #e6d2d1;
            border-radius: 8px;
            padding: 8px 10px;
            font-size: 12px;
            margin-bottom: 10px;
            outline: none;
        }

        .order-filter-popup button {
            border: none;
            border-radius: 8px;
            padding: 7px 12px;
            font-size: 12px;
            cursor: pointer;
        }

        .order-filter-apply {
            background: #C79493;
            color: white;
        }

        .order-filter-clear {
            background: #f1eeee;
            color: #6B4544;
        }

        .order-filterable {
            cursor: pointer;
            user-select: none;
            white-space: nowrap;
        }

        .order-filterable:hover {
            background: #FBF5F4;
        }

        .order-filter-icon,
        .order-sort-icon {
            color: #B57F7E;
            margin-right: 5px;
            font-size: 10px;
        }

        .order-filter-info {
            color: #B57F7E;
            font-size: 12px;
            margin-top: 10px;
        }

        .order-no-results {
            text-align: center;
            padding: 30px !important;
            color: #B57F7E;
        }
    </style>
@endsection

@section('body')
    <div class="col pb-5">

        {{-- سفارش ها --}}
        <div class="row g-0 mt-4 p-2 rounded-4 shadow bg-white">

            <h4 class="pt-3 px-4">سفارش ها</h4>

            <div class="order-filter-wrap">
                <input
                    type="text"
                    id="orderGlobalSearch"
                    class="order-search"
                    placeholder="جستجو در سفارشات..."
                    autocomplete="off"
                >

                <div class="order-filter-tags" id="orderFilterTags"></div>

                <div class="order-filter-info">
                    برای فیلتر اختصاصی روی عنوان ستون کلیک کنید.
                    برای مرتب‌سازی، Ctrl را نگه دارید و روی عنوان ستون کلیک کنید.
                </div>

                <div class="order-filter-popup" id="orderFilterPopup">

                    <div class="mb-2 fw-bold" id="orderFilterTitle"
                        style="color:#6B4544;font-size:13px;">
                        فیلتر ستون
                    </div>

                    <select id="orderFilterOperator">
                        <option value="contains">شامل عبارت باشد</option>
                        <option value="equals">برابر باشد</option>
                        <option value="notEquals">برابر نباشد</option>
                        <option value="starts">شروع شود با</option>
                        <option value="ends">پایان یابد با</option>
                    </select>

                    <input
                        type="text"
                        id="orderFilterValue"
                        placeholder="مقدار موردنظر..."
                        autocomplete="off"
                    >

                    <div class="d-flex gap-2">
                        <button type="button" class="order-filter-apply"
                            id="orderFilterApply">
                            اعمال فیلتر
                        </button>

                        <button type="button" class="order-filter-clear"
                            id="orderFilterClear">
                            پاک کردن
                        </button>
                    </div>
                </div>
            </div>

            {{-- جدول --}}
            <div class="col-md-12 my-auto p-3">
                <div class="table-responsive-sm">

                    <table class="table mt-2 text-center" id="orderTable">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th class="order-filterable" data-column="1">
                                    خدمت <i class="fa-solid fa-filter order-filter-icon"></i>
                                </th>
                                <th class="order-filterable" data-column="2">
                                    اپراتور <i class="fa-solid fa-filter order-filter-icon"></i>
                                </th>
                                <th class="order-filterable" data-column="3">
                                    مشتری <i class="fa-solid fa-filter order-filter-icon"></i>
                                </th>
                                <th class="order-filterable" data-column="4">
                                    تاریخ و زمان شروع <i class="fa-solid fa-filter order-filter-icon"></i>
                                </th>
                                <th class="order-filterable" data-column="5">
                                    تاریخ و زمان پایان <i class="fa-solid fa-filter order-filter-icon"></i>
                                </th>
                                <th class="order-filterable" data-column="6">
                                    وضعیت <i class="fa-solid fa-filter order-filter-icon"></i>
                                </th>
                                <th>عملیات</th>
                            </tr>
                        </thead>

                        <tbody id="orderTableBody">

                            @forelse ($orders as $key => $appointment)

                                <tr>
                                    <td class="order-row-number">
                                        {{ $key + 1 }}
                                    </td>

                                    <td class="align-middle">
                                        {{ $appointment->services()->first()->organService->service->name ?? '-' }}
                                    </td>

                                    <td class="align-middle">
                                        {{ $appointment->operator->name ?? '-' }}
                                    </td>

                                    <td class="align-middle">
                                        {{ $appointment->costumer->name ?? '-' }}
                                    </td>

                                    <td class="align-middle">
                                        {{ Jdate($appointment->start_at)->format('%A, %d %B , ساعت H:i') }}
                                    </td>

                                    <td class="align-middle">
                                        {{ Jdate($appointment->end_at)->format('%A, %d %B , ساعت H:i') }}
                                    </td>

                                    @if ($appointment->status == 'paid')
                                        <td class="align-middle text-success">
                                            پرداخت شده
                                        </td>
                                    @else
                                        <td class="align-middle text-success">
                                            انجام شده
                                        </td>
                                    @endif

                                    <td class="align-middle">
                                        <a href="{{ route('orders.show', ['reservation' => $appointment]) }}"
                                            class="text-primary mx-1">
                                            مشاهده
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>

                            @empty
                                <tr id="orderEmptyRow">
                                    <td colspan="8" class="text-muted py-4">
                                        سفارشی ثبت نشده است.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>

                    <div id="orderNoResults" class="order-no-results" style="display:none;">
                        هیچ سفارشی با فیلترهای انتخاب‌شده پیدا نشد.
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection

@section('javaScript')
    @if ($orders->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', function () {

                const tbody = document.getElementById('orderTableBody');
                const globalSearch = document.getElementById('orderGlobalSearch');
                const popup = document.getElementById('orderFilterPopup');
                const filterTitle = document.getElementById('orderFilterTitle');
                const filterOperator = document.getElementById('orderFilterOperator');
                const filterValue = document.getElementById('orderFilterValue');
                const filterTags = document.getElementById('orderFilterTags');
                const noResults = document.getElementById('orderNoResults');

                const columnNames = {
                    1: 'خدمت',
                    2: 'اپراتور',
                    3: 'مشتری',
                    4: 'تاریخ و زمان شروع',
                    5: 'تاریخ و زمان پایان',
                    6: 'وضعیت'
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
                    const rows = Array.from(tbody.querySelectorAll('tr:not(#orderEmptyRow)'));

                    let visibleCount = 0;

                    rows.forEach(row => {
                        let visible = true;

                        if (searchText && !normalizeText(row.innerText).includes(searchText)) {
                            visible = false;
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

                    renumberRows();
                    renderFilterTags();
                }

                function renumberRows() {
                    let number = 1;

                    Array.from(tbody.querySelectorAll('tr:not(#orderEmptyRow)')).forEach(row => {
                        if (row.style.display === 'none') return;

                        const numberCell = row.querySelector('.order-row-number');

                        if (numberCell) {
                            numberCell.innerText = number++;
                        }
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

                function renderFilterTags() {
                    filterTags.innerHTML = '';

                    Object.entries(filters).forEach(([column, filter]) => {
                        const tag = document.createElement('span');
                        tag.className = 'order-filter-tag';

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

                function closePopup() {
                    popup.classList.remove('show');
                    activeColumn = null;
                }

                document.querySelectorAll('.order-filterable').forEach(header => {

                    header.addEventListener('click', function (event) {

                        const column = this.dataset.column;

                        // مرتب‌سازی با Ctrl + Click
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

                    const rows = Array.from(
                        tbody.querySelectorAll('tr:not(#orderEmptyRow)')
                    );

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

                    document.querySelectorAll('.order-sort-icon').forEach(icon => {
                        icon.remove();
                    });

                    const header = document.querySelector(
                        `.order-filterable[data-column="${sortColumn}"]`
                    );

                    if (header) {
                        const icon = document.createElement('i');

                        icon.className =
                            'fa-solid order-sort-icon ' +
                            (sortDirection === 'asc'
                                ? 'fa-arrow-up-short-wide'
                                : 'fa-arrow-down-wide-short');

                        header.appendChild(icon);
                    }

                    applyFilters();
                }

                document.getElementById('orderFilterApply')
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

                document.getElementById('orderFilterClear')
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
                        document.getElementById('orderFilterApply').click();
                    }
                });

                document.addEventListener('click', function (event) {

                    if (
                        !popup.contains(event.target) &&
                        !event.target.closest('.order-filterable')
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
