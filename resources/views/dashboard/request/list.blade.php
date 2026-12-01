@extends('dashboard.layout.master')
@php
    use Carbon\Carbon;
    use Morilog\Jalali\Jalalian;
@endphp
@section('title')
    <title>درخواست ها</title>
@endsection
@section('onvan')
    لیست درخواست ها
@endsection
@section('body')
    <div class="col px-5">
        <div class="row g-0 mt-4 p-2 rounded-4 shadow bg-white">
            <div class="clearfix mt-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="float-start m-2">لیست درخواست ها</h5>
                <div class="position-relative" style="min-width:250px;max-width:350px;width:100%">
                    <input type="text" id="globalSearch" class="form-control rounded-3 pe-5" placeholder="جستجو در تمام ستون‌ها...">
                    <i class="fas fa-search position-absolute top-50 end-0 translate-middle-y me-3 text-muted"></i>
                </div>
            </div>
            <div id="activeFilters" class="d-flex flex-wrap gap-2 mb-2"></div>
            <div class="table-responsive w-100">
                <table class="table mt-2 text-center align-middle" id="requestsTable">
                    <thead>
                        <tr>
                            <th class="filterable" data-column="index" data-filter-type="text">#</th>
                            <th class="filterable" data-column="title" data-filter-type="text">عنوان</th>
                            <th class="filterable" data-column="description" data-filter-type="text">توضیحات</th>
                            <th class="filterable" data-column="user" data-filter-type="text">کاربر</th>
                            <th class="filterable" data-column="date" data-filter-type="text">تاریخ ثبت</th>
                            <th class="filterable" data-column="status" data-filter-type="select">وضعیت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($requests as $key => $request)
                            @php
                                $statusText = match ((string) $request->status) {
                                    '0' => 'در انتظار',
                                    '1' => 'تایید شده',
                                    '2' => 'رد شده',
                                    default => 'نامشخص',
                                };
                                $statusClass = match ((string) $request->status) {
                                    '0' => 'text-warning',
                                    '1' => 'text-success',
                                    '2' => 'text-danger',
                                    default => 'text-secondary',
                                };
                                $requestDate = Jalalian::forge($request->created_at)->format('Y/m/d');
                            @endphp
                            <tr>
                                <td class="align-middle" data-column="index">{{ $key + 1 }}</td>
                                <td class="align-middle" data-column="title">{{ $request->title }}</td>
                                <td class="align-middle" data-column="description">{{ $request->description }}</td>
                                <td class="align-middle" data-column="user">{{ $request->user->name ?? '__' }}</td>
                                <td class="align-middle" data-column="date">{{ $requestDate }}</td>
                                <td class="align-middle" data-column="status">
                                    <span class="{{ $statusClass }}">{{ $statusText }}</span>
                                </td>
                                <td class="align-middle">
                                    @if (!Auth::user()->hasRole('user'))
                                        <a href="{{ route('request.show', ['id' => $request->id]) }}" class="btn btn-primary mx-1 rounded-3">
                                            مشاهده درخواست
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr class="emptyRow">
                                <td colspan="7" class="text-center text-muted py-4">هیچ درخواستی ثبت نشده است.</td>
                            </tr>
                        @endforelse
                        <tr id="noFilterResults" style="display:none">
                            <td colspan="7" class="text-center text-muted py-4">هیچ نتیجه‌ای یافت نشد.</td>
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
        <div id="filterSelectContainer" style="display:none">
            <label class="form-label small">انتخاب مقادیر</label>
            <div id="filterOptions" class="filter-options mb-3"></div>
        </div>
        <div id="filterTextContainer" style="display:none">
            <label class="form-label small">نوع فیلتر</label>
            <select id="filterOperator" class="form-select form-select-sm rounded-3 mb-2">
                <option value="contains">شامل</option>
                <option value="equals">مساوی</option>
                <option value="notEquals">نامساوی</option>
                <option value="starts">شروع با</option>
                <option value="ends">پایان با</option>
            </select>
            <input type="text" id="filterTextValue" class="form-control form-control-sm rounded-3 mb-3" placeholder="مقدار موردنظر...">
        </div>
        <div class="d-flex gap-2">
            <button type="button" id="applyColumnFilter" class="btn btn-primary btn-sm rounded-3 flex-fill">اعمال فیلتر</button>
            <button type="button" id="clearColumnFilter" class="btn btn-outline-danger btn-sm rounded-3">پاک کردن</button>
        </div>
    </div>
@endsection

@section('javaScript')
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
        .filter-options {
            max-height: 180px;
            overflow-y: auto;
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 8px;
        }
        .filter-option {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 5px;
            font-size: 13px;
            cursor: pointer;
        }
        .filter-option:hover {
            background: #f8f9fa;
            border-radius: 6px;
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
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const table = document.getElementById('requestsTable');
            const globalSearch = document.getElementById('globalSearch');
            const popup = document.getElementById('columnFilterPopup');
            const popupTitle = document.getElementById('filterPopupTitle');
            const filterTextContainer = document.getElementById('filterTextContainer');
            const filterSelectContainer = document.getElementById('filterSelectContainer');
            const filterTextValue = document.getElementById('filterTextValue');
            const filterOperator = document.getElementById('filterOperator');
            const filterOptions = document.getElementById('filterOptions');
            const activeFiltersContainer = document.getElementById('activeFilters');
            const noResults = document.getElementById('noFilterResults');

            const columnNames = {
                index: '#',
                title: 'عنوان',
                description: 'توضیحات',
                user: 'کاربر',
                date: 'تاریخ ثبت',
                status: 'وضعیت'
            };

            const filters = {};
            let currentColumn = null;
            let sortColumn = null;
            let sortDirection = 1;

            const rows = Array.from(table.querySelectorAll('tbody tr:not(.emptyRow):not(#noFilterResults)'));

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
                    let visible = true;

                    if (search && !normalizeText(row.innerText).includes(search)) {
                        visible = false;
                    }

                    Object.keys(filters).forEach(column => {
                        if (!visible || !filters[column]) return;

                        const filter = filters[column];
                        const cellText = getCellText(row, column);

                        if (filter.type === 'select') {
                            if (!filter.values.includes(cellText)) visible = false;
                        } else {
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
                        }
                    });

                    row.style.display = visible ? '' : 'none';
                    if (visible) visibleCount++;
                });

                if (noResults) noResults.style.display = visibleCount === 0 && rows.length > 0 ? '' : 'none';
                renderFilterTags();
                updateHeaderIndicators();
            }

            function renderFilterTags() {
                activeFiltersContainer.innerHTML = '';

                Object.keys(filters).forEach(column => {
                    const filter = filters[column];
                    let description = '';

                    if (filter.type === 'select') {
                        description = filter.values.map(v => v || '-').join('، ');
                    } else {
                        const operators = {
                            contains: 'شامل',
                            equals: 'مساوی',
                            notEquals: 'نامساوی',
                            starts: 'شروع با',
                            ends: 'پایان با'
                        };
                        description = `${operators[filter.operator]}: ${filter.value}`;
                    }

                    const tag = document.createElement('span');
                    tag.className = 'filter-tag';
                    tag.innerHTML = `<span>${columnNames[column]}: ${escapeHtml(description)}</span><button type="button" data-remove-filter="${column}">&times;</button>`;
                    activeFiltersContainer.appendChild(tag);
                });

                if (globalSearch.value.trim()) {
                    const tag = document.createElement('span');
                    tag.className = 'filter-tag';
                    tag.innerHTML = `<span>جستجو: ${escapeHtml(globalSearch.value)}</span><button type="button" id="clearGlobalSearch">&times;</button>`;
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

            function escapeHtml(text) {
                return text.replace(/[&<>"']/g, function(m) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    }[m];
                });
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
                const type = th.dataset.filterType;
                popupTitle.textContent = `فیلتر ${columnNames[currentColumn]}`;
                filterTextContainer.style.display = type === 'text' ? '' : 'none';
                filterSelectContainer.style.display = type === 'select' ? '' : 'none';
                filterTextValue.value = '';
                filterOperator.value = 'contains';
                filterOptions.innerHTML = '';

                if (type === 'select') {
                    const values = [...new Set(rows.map(row => getCellText(row, currentColumn)))].sort();
                    values.forEach(value => {
                        const checked = filters[currentColumn]?.values?.includes(value) ?? true;
                        const label = document.createElement('label');
                        label.className = 'filter-option';
                        label.innerHTML = `<input type="checkbox" class="form-check-input m-0" value="${escapeHtml(value)}" ${checked ? 'checked' : ''}><span>${escapeHtml(value || '-')}</span>`;
                        filterOptions.appendChild(label);
                    });
                } else if (filters[currentColumn]) {
                    filterTextValue.value = filters[currentColumn].value;
                    filterOperator.value = filters[currentColumn].operator;
                }

                const rect = th.getBoundingClientRect();
                popup.style.display = 'block';
                const popupHeight = popup.offsetHeight;
                const popupWidth = popup.offsetWidth;
                let top = rect.bottom + 5;
                let left = rect.left;

                if (top + popupHeight > window.innerHeight) top = rect.top - popupHeight - 5;
                if (left + popupWidth > window.innerWidth) left = window.innerWidth - popupWidth - 10;
                if (left < 10) left = 10;
                if (top < 10) top = 10;

                popup.style.top = top + 'px';
                popup.style.left = left + 'px';
            }

            table.querySelectorAll('th.filterable').forEach(th => {
                th.addEventListener('click', function(e) {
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
                        rows.forEach(row => tbody.insertBefore(row, noResults));
                        updateHeaderIndicators();
                        return;
                    }

                    openPopup(this);
                });
            });

            document.getElementById('applyColumnFilter').addEventListener('click', function() {
                if (!currentColumn) return;

                const th = table.querySelector(`th[data-column="${currentColumn}"]`);

                if (th.dataset.filterType === 'select') {
                    const checked = [...filterOptions.querySelectorAll('input:checked')].map(input => normalizeText(input.value));
                    const allValues = [...filterOptions.querySelectorAll('input')].map(input => normalizeText(input.value));

                    if (checked.length === allValues.length) {
                        delete filters[currentColumn];
                    } else {
                        filters[currentColumn] = {
                            type: 'select',
                            values: checked
                        };
                    }
                } else {
                    const value = filterTextValue.value.trim();

                    if (value) {
                        filters[currentColumn] = {
                            type: 'text',
                            operator: filterOperator.value,
                            value: value
                        };
                    } else {
                        delete filters[currentColumn];
                    }
                }

                popup.style.display = 'none';
                applyFilters();
            });

            document.getElementById('clearColumnFilter').addEventListener('click', function() {
                if (currentColumn) delete filters[currentColumn];
                popup.style.display = 'none';
                applyFilters();
            });

            document.getElementById('closeFilterPopup').addEventListener('click', () => popup.style.display = 'none');

            globalSearch.addEventListener('input', applyFilters);

            document.addEventListener('click', function(e) {
                if (!popup.contains(e.target) && !e.target.closest('th.filterable')) {
                    popup.style.display = 'none';
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') popup.style.display = 'none';
            });

            applyFilters();
        });
    </script>
@endsection