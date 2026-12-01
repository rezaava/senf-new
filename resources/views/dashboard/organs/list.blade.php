@extends('dashboard.layout.master')

@php
    use Carbon\Carbon;
    use Morilog\Jalali\Jalalian;
@endphp

@section('title')
    <title>لیست سالن ها</title>
@endsection

@section('onvan')
    لیست سالن ها
@endsection

@section('body')
    <div class="col px-5">
        <div class="row mt-4 p-3 rounded-4 shadow bg-white">

            <div class="clearfix mt-2">
                <h5 class="float-end">لیست سالن ها</h5>
                <a href="{{ route('organ.create') }}" class="btn btn-danger float-start">
                    سالن جدید
                </a>
            </div>

            {{-- Search and filter bar --}}
            <div class="d-flex flex-wrap align-items-center gap-2 mt-3 mb-3">
                <div class="flex-grow-1">
                    <input
                        type="text"
                        id="globalSearch"
                        class="form-control"
                        placeholder="جستجو در تمام ستون ها..."
                        autocomplete="off"
                    >
                </div>

                <button type="button" id="clearAllFilters" class="btn btn-outline-danger">
                    <i class="fa-solid fa-filter-circle-xmark"></i>
                    حذف همه فیلترها
                </button>

                <span class="badge bg-secondary p-2" id="resultCount"></span>
            </div>

            {{-- Active Filters --}}
            <div id="activeFilters" class="d-flex flex-wrap gap-2 mb-2"></div>

            <div class="table-responsive">
                <table class="table table-hover mt-2 text-center align-middle" id="organsTable">
                    <thead class="table-light">
                        <tr>
                            <th data-column="code" data-type="text">
                                کد سالن
                            </th>

                            <th data-column="name" data-type="text">
                                نام
                            </th>

                            <th data-column="city" data-type="text">
                                شهر
                            </th>

                            <th data-column="manager" data-type="text">
                                مدیر سالن
                            </th>

                            <th data-column="status" data-type="select">
                                وضعیت
                            </th>

                            <th data-column="wallet" data-type="number">
                                وضعیت مالی
                            </th>

                            <th data-column="contract" data-type="number">
                                تاریخ پایان قرارداد
                            </th>

                            <th data-column="operators" data-type="number">
                                اپراتورها
                            </th>

                            <th data-column="actions" data-type="none">
                                عملیات
                            </th>
                        </tr>
                    </thead>

                    <tbody id="organsTableBody">
                        @foreach ($organs as $organ)
                            @php
                                $manager = $organ->Manager;

                                $contract = $organ
                                    ->contracts()
                                    ->where('to_user_id', $manager->id)
                                    ->orderByDesc('start_date')
                                    ->first();

                                $daysLeft = $contract && $contract->end_date
                                    ? Carbon::now()->startOfDay()->diffInDays(
                                        Carbon::parse($contract->end_date)->startOfDay(),
                                        false
                                    )
                                    : null;

                                $operatorCount = $organ->operator()->whereHasRole('operator')->count();

                                $statusText = match ($organ->status) {
                                    1 => 'فعال',
                                    2 => 'غیر فعال',
                                    0 => 'در انتظار تایید',
                                    default => 'نامشخص',
                                };
                            @endphp

                            <tr
                                data-code="SA{{ $organ->id }}"
                                data-name="{{ $organ->name }}"
                                data-city="{{ $organ->city?->title ?? '---' }}"
                                data-manager="{{ $manager->name ?? '' }}"
                                data-status="{{ $statusText }}"
                                data-wallet="{{ $manager->wallet ?? 0 }}"
                                data-contract="{{ $daysLeft ?? -999999 }}"
                                data-operators="{{ $operatorCount }}"
                            >
                                <td>
                                    SA{{ $organ->id }}
                                </td>

                                <td>
                                    {{ $organ->name }}
                                </td>

                                <td>
                                    {{ $organ->city?->title ?? '---' }}
                                </td>

                                <td>
                                    {{ $manager->name ?? '' }}
                                </td>

                                <td>
                                    @if ($organ->status == 1)
                                        <span class="text-success fw-bold">فعال</span>
                                    @elseif ($organ->status == 2)
                                        <span class="text-danger fw-bold">غیر فعال</span>
                                    @elseif ($organ->status == 0)
                                        <span class="text-warning fw-bold">در انتظار تایید</span>
                                    @else
                                        <span class="text-secondary">نامشخص</span>
                                    @endif
                                </td>

                                <td>
                                    {{ number_format($manager->wallet ?? 0) }} تومان
                                </td>

                                <td>
                                    @if ($daysLeft !== null)
                                        <span class="{{ $daysLeft < 0 ? 'text-danger' : ($daysLeft < 30 ? 'text-warning' : 'text-success') }}">
                                            {{ $daysLeft }}
                                            روز {{ $daysLeft < 0 ? 'گذشته' : 'باقی مانده' }}
                                        </span>
                                    @else
                                        <span class="text-muted">بدون قرارداد</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('user.list', ['id' => $organ->id]) }}"
                                       class="btn btn-outline-info">
                                        {{ $operatorCount }}
                                        اپراتور
                                    </a>
                                </td>

                                <td>
                                    <a href="{{ route('organ.profile', ['organ' => $organ]) }}"
                                       class="btn btn-primary mx-1">
                                        <i class="fa-solid fa-eye"></i>
                                        پروفایل
                                    </a>

                                    <form action="{{ route('organ.status', ['organ' => $organ]) }}" method="post" class="d-inline">
                                        @csrf

                                        @if ($organ->status == 1)
                                            <button class="btn btn-outline-danger" name="status" value="2">
                                                غیرفعال کردن
                                            </button>
                                        @elseif ($organ->status == 0 || $organ->status == 2)
                                            <button class="btn btn-outline-success" name="status" value="1">
                                                فعال کردن
                                            </button>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                        <tr id="noResults" style="display: none;">
                            <td colspan="9" class="text-center text-muted py-4">
                                هیچ نتیجه‌ای مطابق فیلترها پیدا نشد.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Filter Popup --}}
    <div id="filterPopup" class="filter-popup shadow-lg" style="display:none;">
        <div class="filter-popup-header d-flex justify-content-between align-items-center">
            <strong id="filterTitle"></strong>
            <button type="button" class="btn-close" id="closeFilter"></button>
        </div>

        <div class="p-3" id="filterContent"></div>

        <div class="d-flex gap-2 px-3 pb-3">
            <button type="button" class="btn btn-primary flex-grow-1" id="applyFilter">
                اعمال
            </button>

            <button type="button" class="btn btn-outline-secondary" id="removeColumnFilter">
                پاک کردن
            </button>
        </div>
    </div>

    <style>
        #organsTable thead th {
            position: relative;
            cursor: pointer;
            white-space: nowrap;
            user-select: none;
            transition: background .2s;
        }

        #organsTable thead th:hover {
            background: #e9ecef;
        }

        #organsTable thead th::after {
            content: "\f0b0";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            font-size: 11px;
            margin-right: 8px;
            color: #adb5bd;
        }

        #organsTable thead th[data-type="none"]::after {
            content: "";
        }

        #organsTable thead th.sort-asc::after {
            content: "\f0de";
            color: #0d6efd;
        }

        #organsTable thead th.sort-desc::after {
            content: "\f0dd";
            color: #0d6efd;
        }

        #organsTable thead th.filtered {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .filter-popup {
            position: fixed;
            z-index: 99999;
            width: 300px;
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 12px;
            direction: rtl;
        }

        .filter-popup-header {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }

        .filter-popup select,
        .filter-popup input {
            width: 100%;
        }

        .filter-popup .form-control,
        .filter-popup .form-select {
            margin-bottom: 10px;
        }

        .filter-popup select {
            cursor: pointer;
        }

        #activeFilters .filter-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 20px;
            background: #e7f1ff;
            color: #0d6efd;
            font-size: 12px;
        }

        #activeFilters .filter-tag button {
            border: 0;
            background: transparent;
            color: inherit;
            padding: 0;
            cursor: pointer;
        }

        @media(max-width: 768px) {
            .filter-popup {
                width: calc(100% - 30px);
                right: 15px !important;
                left: 15px !important;
                top: 50% !important;
                transform: translateY(-50%);
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const table = document.getElementById('organsTable');
            const tbody = document.getElementById('organsTableBody');
            const headers = table.querySelectorAll('thead th[data-column]');
            const rows = Array.from(tbody.querySelectorAll('tr:not(#noResults)'));
            const noResults = document.getElementById('noResults');

            const globalSearch = document.getElementById('globalSearch');
            const resultCount = document.getElementById('resultCount');
            const activeFilters = document.getElementById('activeFilters');

            const popup = document.getElementById('filterPopup');
            const filterTitle = document.getElementById('filterTitle');
            const filterContent = document.getElementById('filterContent');

            let currentColumn = null;
            let filters = {};
            let sortColumn = null;
            let sortDirection = 'asc';

            const columnNames = {
                code: 'کد سالن',
                name: 'نام',
                city: 'شهر',
                manager: 'مدیر سالن',
                status: 'وضعیت',
                wallet: 'وضعیت مالی',
                contract: 'تاریخ پایان قرارداد',
                operators: 'اپراتورها'
            };

            const normalize = value => String(value ?? '')
                .replace(/[۰-۹]/g, d => '۰۱۲۳۴۵۶۷۸۹'.indexOf(d))
                .replace(/[٠-٩]/g, d => '٠١٢٣٤٥٦٧٨٩'.indexOf(d))
                .toLowerCase()
                .trim();

            function getValue(row, column) {
                return row.dataset[column] ?? '';
            }

            function applyFilters() {
                const search = normalize(globalSearch.value);
                let visibleCount = 0;

                rows.forEach(row => {
                    let visible = true;

                    // Global search
                    if (search) {
                        const allValues = Object.values(row.dataset)
                            .map(normalize)
                            .join(' ');

                        if (!allValues.includes(search)) {
                            visible = false;
                        }
                    }

                    // Column filters
                    for (const column in filters) {
                        if (!visible) break;

                        const filter = filters[column];
                        const value = normalize(getValue(row, column));

                        if (filter.type === 'text') {
                            const query = normalize(filter.value);

                            switch (filter.operator) {
                                case 'contains':
                                    visible = value.includes(query);
                                    break;
                                case 'equals':
                                    visible = value === query;
                                    break;
                                case 'starts':
                                    visible = value.startsWith(query);
                                    break;
                                case 'ends':
                                    visible = value.endsWith(query);
                                    break;
                                case 'notEquals':
                                    visible = value !== query;
                                    break;
                            }
                        }

                        if (filter.type === 'select') {
                            visible = filter.values.includes(getValue(row, column));
                        }

                        if (filter.type === 'number') {
                            const number = parseFloat(getValue(row, column));
                            const min = filter.min !== '' ? parseFloat(filter.min) : null;
                            const max = filter.max !== '' ? parseFloat(filter.max) : null;

                            if (filter.operator === 'equals') {
                                visible = number === parseFloat(filter.value);
                            } else if (filter.operator === 'greater') {
                                visible = number > parseFloat(filter.value);
                            } else if (filter.operator === 'less') {
                                visible = number < parseFloat(filter.value);
                            } else if (filter.operator === 'between') {
                                visible = (min === null || number >= min) &&
                                          (max === null || number <= max);
                            }
                        }
                    }

                    row.style.display = visible ? '' : 'none';

                    if (visible) visibleCount++;
                });

                noResults.style.display = visibleCount === 0 ? '' : 'none';

                resultCount.textContent = `${visibleCount} از ${rows.length} سالن`;

                renderActiveFilters();
            }

            function renderActiveFilters() {
                activeFilters.innerHTML = '';

                for (const column in filters) {
                    const filter = filters[column];

                    let description = '';

                    if (filter.type === 'text') {
                        const operators = {
                            contains: 'شامل',
                            equals: 'برابر',
                            starts: 'شروع با',
                            ends: 'پایان با',
                            notEquals: 'مخالف'
                        };

                        description = `${operators[filter.operator]} "${filter.value}"`;
                    }

                    if (filter.type === 'select') {
                        description = filter.values.join('، ');
                    }

                    if (filter.type === 'number') {
                        if (filter.operator === 'between') {
                            description = `${filter.min || 'از ابتدا'} تا ${filter.max || 'انتها'}`;
                        } else {
                            const operators = {
                                equals: '=',
                                greater: '>',
                                less: '<'
                            };

                            description = `${operators[filter.operator]} ${filter.value}`;
                        }
                    }

                    const tag = document.createElement('div');
                    tag.className = 'filter-tag';

                    tag.innerHTML = `
                        <span>${columnNames[column]}: ${description}</span>
                        <button type="button" data-remove="${column}" title="حذف فیلتر">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    `;

                    activeFilters.appendChild(tag);
                }

                activeFilters.querySelectorAll('[data-remove]').forEach(button => {
                    button.addEventListener('click', function () {
                        delete filters[this.dataset.remove];
                        updateHeaders();
                        applyFilters();
                    });
                });
            }

            function updateHeaders() {
                headers.forEach(header => {
                    const column = header.dataset.column;

                    header.classList.toggle('filtered', !!filters[column]);

                    header.classList.remove('sort-asc', 'sort-desc');

                    if (sortColumn === column) {
                        header.classList.add(sortDirection === 'asc' ? 'sort-asc' : 'sort-desc');
                    }
                });
            }

            function closePopup() {
                popup.style.display = 'none';
                currentColumn = null;
            }

            function openPopup(header) {
                currentColumn = header.dataset.column;

                if (currentColumn === 'actions') return;

                const type = header.dataset.type;
                filterTitle.textContent = `فیلتر ${columnNames[currentColumn]}`;
                filterContent.innerHTML = '';

                if (type === 'text') {
                    filterContent.innerHTML = `
                        <select id="textOperator" class="form-select mb-2">
                            <option value="contains">شامل</option>
                            <option value="equals">برابر است با</option>
                            <option value="starts">شروع می‌شود با</option>
                            <option value="ends">پایان می‌یابد با</option>
                            <option value="notEquals">مخالف است با</option>
                        </select>

                        <input type="text" id="textValue" class="form-control"
                            placeholder="مقدار مورد نظر...">
                    `;

                    if (filters[currentColumn]) {
                        document.getElementById('textOperator').value = filters[currentColumn].operator;
                        document.getElementById('textValue').value = filters[currentColumn].value;
                    }
                }

                if (type === 'select') {
                    const uniqueValues = [...new Set(rows.map(row => getValue(row, currentColumn)))];

                    filterContent.innerHTML = `
                        <div class="mb-2 fw-bold">انتخاب مقادیر:</div>
                        <div id="selectOptions" style="max-height:220px;overflow:auto;"></div>
                    `;

                    const optionsContainer = document.getElementById('selectOptions');

                    const selectedValues = filters[currentColumn]?.values ?? uniqueValues;

                    uniqueValues.forEach(value => {
                        const label = document.createElement('label');
                        label.className = 'd-flex align-items-center gap-2 mb-2';

                        const checkbox = document.createElement('input');
                        checkbox.type = 'checkbox';
                        checkbox.value = value;
                        checkbox.checked = selectedValues.includes(value);

                        const text = document.createElement('span');
                        text.textContent = value;

                        label.appendChild(checkbox);
                        label.appendChild(text);
                        optionsContainer.appendChild(label);
                    });
                }

                if (type === 'number') {
                    filterContent.innerHTML = `
                        <select id="numberOperator" class="form-select">
                            <option value="equals">برابر است با</option>
                            <option value="greater">بزرگ‌تر از</option>
                            <option value="less">کوچک‌تر از</option>
                            <option value="between">بین دو مقدار</option>
                        </select>

                        <div id="singleNumber">
                            <input type="number" id="numberValue" class="form-control"
                                placeholder="مقدار...">
                        </div>

                        <div id="rangeNumbers" style="display:none;">
                            <input type="number" id="minValue" class="form-control"
                                placeholder="از">
                            <input type="number" id="maxValue" class="form-control"
                                placeholder="تا">
                        </div>
                    `;

                    const operator = filters[currentColumn]?.operator ?? 'equals';

                    document.getElementById('numberOperator').value = operator;

                    if (filters[currentColumn]) {
                        document.getElementById('numberValue').value = filters[currentColumn].value ?? '';
                        document.getElementById('minValue').value = filters[currentColumn].min ?? '';
                        document.getElementById('maxValue').value = filters[currentColumn].max ?? '';
                    }

                    document.getElementById('numberOperator').addEventListener('change', function () {
                        const between = this.value === 'between';

                        document.getElementById('singleNumber').style.display = between ? 'none' : '';
                        document.getElementById('rangeNumbers').style.display = between ? '' : 'none';
                    });

                    document.getElementById('numberOperator').dispatchEvent(new Event('change'));
                }

                popup.style.display = 'block';

                const rect = header.getBoundingClientRect();

                let top = rect.bottom + 5;
                let right = window.innerWidth - rect.right;

                if (top + popup.offsetHeight > window.innerHeight) {
                    top = rect.top - popup.offsetHeight - 5;
                }

                if (right + popup.offsetWidth > window.innerWidth) {
                    right = 10;
                }

                popup.style.top = `${Math.max(10, top)}px`;
                popup.style.right = `${Math.max(10, right)}px`;
                popup.style.left = 'auto';
            }

            function sortRows(column, type) {
                if (sortColumn === column) {
                    sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';
                } else {
                    sortColumn = column;
                    sortDirection = 'asc';
                }

                rows.sort((a, b) => {
                    let valueA = getValue(a, column);
                    let valueB = getValue(b, column);

                    if (type === 'number') {
                        valueA = parseFloat(valueA);
                        valueB = parseFloat(valueB);

                        if (isNaN(valueA)) valueA = -Infinity;
                        if (isNaN(valueB)) valueB = -Infinity;

                        return sortDirection === 'asc' ? valueA - valueB : valueB - valueA;
                    }

                    valueA = normalize(valueA);
                    valueB = normalize(valueB);

                    return sortDirection === 'asc'
                        ? valueA.localeCompare(valueB, 'fa')
                        : valueB.localeCompare(valueA, 'fa');
                });

                rows.forEach(row => tbody.insertBefore(row, noResults));

                updateHeaders();
            }

            headers.forEach(header => {
                header.addEventListener('click', function (event) {
                    const column = this.dataset.column;
                    const type = this.dataset.type;

                    if (type === 'none') return;

                    if (event.ctrlKey || event.metaKey) {
                        sortRows(column, type);
                        applyFilters();
                        return;
                    }

                    openPopup(this);
                });
            });

            document.getElementById('applyFilter').addEventListener('click', function () {
                if (!currentColumn) return;

                const header = table.querySelector(`th[data-column="${currentColumn}"]`);
                const type = header.dataset.type;

                if (type === 'text') {
                    const value = document.getElementById('textValue').value.trim();

                    if (!value) {
                        delete filters[currentColumn];
                    } else {
                        filters[currentColumn] = {
                            type: 'text',
                            operator: document.getElementById('textOperator').value,
                            value: value
                        };
                    }
                }

                if (type === 'select') {
                    const checked = Array.from(
                        filterContent.querySelectorAll('input[type="checkbox"]:checked')
                    ).map(input => input.value);

                    const all = Array.from(
                        filterContent.querySelectorAll('input[type="checkbox"]')
                    ).map(input => input.value);

                    if (checked.length === all.length) {
                        delete filters[currentColumn];
                    } else {
                        filters[currentColumn] = {
                            type: 'select',
                            values: checked
                        };
                    }
                }

                if (type === 'number') {
                    const operator = document.getElementById('numberOperator').value;

                    if (operator === 'between') {
                        const min = document.getElementById('minValue').value;
                        const max = document.getElementById('maxValue').value;

                        if (min === '' && max === '') {
                            delete filters[currentColumn];
                        } else {
                            filters[currentColumn] = {
                                type: 'number',
                                operator: 'between',
                                min: min,
                                max: max
                            };
                        }
                    } else {
                        const value = document.getElementById('numberValue').value;

                        if (value === '') {
                            delete filters[currentColumn];
                        } else {
                            filters[currentColumn] = {
                                type: 'number',
                                operator: operator,
                                value: value
                            };
                        }
                    }
                }

                updateHeaders();
                applyFilters();
                closePopup();
            });

            document.getElementById('removeColumnFilter').addEventListener('click', function () {
                if (currentColumn) {
                    delete filters[currentColumn];
                    updateHeaders();
                    applyFilters();
                }

                closePopup();
            });

            document.getElementById('closeFilter').addEventListener('click', closePopup);

            globalSearch.addEventListener('input', applyFilters);

            document.getElementById('clearAllFilters').addEventListener('click', function () {
                filters = {};
                globalSearch.value = '';
                sortColumn = null;
                sortDirection = 'asc';

                rows.forEach(row => tbody.insertBefore(row, noResults));

                updateHeaders();
                applyFilters();
                closePopup();
            });

            document.addEventListener('click', function (event) {
                if (!popup.contains(event.target) &&
                    !event.target.closest('#organsTable thead th')) {
                    closePopup();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closePopup();
                }
            });

            applyFilters();
            updateHeaders();
        });
    </script>
@endsection