@extends('dashboard.layout.master')

@section('onvan', 'دوره‌های آموزشی')

@section('title-small')
    <span class="text-muted">مشاهده و مدیریت دوره‌های آموزشی</span>
@endsection

@section('main')
<div class="container-fluid">
    @php
        $isAdmin = Auth::user()->hasRole('admin');
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 style="font-family: dana-lg">لیست دوره‌ها</h5>

        @if($isAdmin)
            <a href="{{ route('course.new') }}" class="btn btn-primary">
                <i class="fas fa-plus ms-1"></i>
                افزودن دوره جدید
            </a>
        @endif
    </div>

    @if($isAdmin)
        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <input type="text" id="globalSearch" class="form-control" style="max-width: 300px"
                        placeholder="جستجو در همه ستون‌ها...">

                    <div id="activeFilters" class="d-flex flex-wrap gap-2"></div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center" id="coursesTable">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th class="filterable" data-column="title">عنوان دوره</th>
                                <th>فیلم</th>
                                <th class="filterable" data-column="desc">توضیحات</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($courses as $course)
                                <tr>
                                    <td class="filter-cell" data-column="index">
                                        {{ $courses->firstItem() + $loop->index }}
                                    </td>

                                    <td class="filter-cell" data-column="title">
                                        {{ $course->title }}
                                    </td>

                                    <td>
                                        @if($course->film)
                                            <a href="{{ asset($course->film) }}" target="_blank"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-play"></i>
                                                مشاهده فیلم
                                            </a>
                                        @else
                                            <span class="text-muted">ندارد</span>
                                        @endif
                                    </td>

                                    <td class="filter-cell" data-column="desc">
                                        {{ \Illuminate\Support\Str::limit($course->desc, 50) }}
                                    </td>

                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('course.list', $course->id) }}"
                                                class="btn btn-sm btn-info text-white">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <a href="{{ route('course.edit', $course->id) }}"
                                                class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form action="{{ route('course.delete', $course->id) }}"
                                                method="GET"
                                                onsubmit="return confirm('آیا از حذف این دوره اطمینان دارید؟')">
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr class="emptyRow">
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        هنوز دوره‌ای ثبت نشده است.
                                    </td>
                                </tr>
                            @endforelse

                            <tr id="noFilterResults" style="display:none">
                                <td colspan="5" class="text-center py-4 text-muted">
                                    نتیجه‌ای یافت نشد.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{ $courses->links() }}
            </div>
        </div>
    @else
        <div class="row g-4">
            @forelse($courses as $course)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden">
                        <div class="card-body">
                            <h5 class="mb-3" style="font-family: dana-lg">
                                {{ $course->title }}
                            </h5>

                            <p class="text-muted mb-3">
                                {{ \Illuminate\Support\Str::limit($course->desc, 110) }}
                            </p>

                            <a href="{{ route('course.list', $course->id) }}"
                                class="btn btn-outline-primary w-100">
                                مشاهده دوره
                                <i class="fas fa-arrow-left me-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light text-center py-5">
                        در حال حاضر دوره‌ای برای نمایش وجود ندارد.
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $courses->links() }}
        </div>
    @endif
</div>

@if($isAdmin)
<style>
    th.filterable {
        cursor: pointer;
        user-select: none;
        position: relative;
    }

    th.filterable:hover {
        background-color: #e9ecef;
    }

    .column-filter-popup {
        position: absolute;
        z-index: 9999;
        width: 260px;
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 10px;
        padding: 12px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        text-align: right;
    }

    .column-filter-popup select,
    .column-filter-popup input {
        width: 100%;
        margin-bottom: 8px;
    }

    .filter-tag {
        background: #e9f2ff;
        color: #0d6efd;
        border: 1px solid #cfe2ff;
        border-radius: 20px;
        padding: 5px 10px;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .filter-tag button {
        border: none;
        background: transparent;
        color: inherit;
        cursor: pointer;
        padding: 0;
        font-size: 15px;
    }

    th.sorted-asc::after {
        content: " ▲";
        font-size: 11px;
    }

    th.sorted-desc::after {
        content: " ▼";
        font-size: 11px;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const table = document.getElementById('coursesTable');
    if (!table) return;

    const tbody = table.querySelector('tbody');
    const headers = table.querySelectorAll('th.filterable');
    const globalSearch = document.getElementById('globalSearch');
    const activeFiltersContainer = document.getElementById('activeFilters');
    const noResultsRow = document.getElementById('noFilterResults');

    let filters = {};
    let sortColumn = null;
    let sortDirection = 1;
    let popup = null;

    const rows = Array.from(tbody.querySelectorAll('tr:not(.emptyRow):not(#noFilterResults)'));

    function normalizeText(text) {
        return (text || '')
            .toString()
            .trim()
            .toLowerCase()
            .replace(/[۰-۹]/g, d => '۰۱۲۳۴۵۶۷۸۹'.indexOf(d))
            .replace(/[٠-٩]/g, d => '٠١٢٣٤٥٦٧٨٩'.indexOf(d));
    }

    function getCellText(row, column) {
        const cell = row.querySelector(`[data-column="${column}"]`);
        return cell ? normalizeText(cell.innerText) : '';
    }

    function applyFilters() {
        const searchValue = normalizeText(globalSearch.value);
        let visibleCount = 0;

        rows.forEach(row => {
            let show = true;

            if (searchValue && !normalizeText(row.innerText).includes(searchValue)) {
                show = false;
            }

            if (show) {
                for (const column in filters) {
                    const filter = filters[column];
                    const cellText = getCellText(row, column);
                    const value = normalizeText(filter.value);

                    switch (filter.operator) {
                        case 'contains':
                            if (!cellText.includes(value)) show = false;
                            break;
                        case 'equals':
                            if (cellText !== value) show = false;
                            break;
                        case 'notEquals':
                            if (cellText === value) show = false;
                            break;
                        case 'startsWith':
                            if (!cellText.startsWith(value)) show = false;
                            break;
                        case 'endsWith':
                            if (!cellText.endsWith(value)) show = false;
                            break;
                    }

                    if (!show) break;
                }
            }

            row.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });

        if (noResultsRow) {
            noResultsRow.style.display = visibleCount === 0 && rows.length > 0 ? '' : 'none';
        }

        renderFilterTags();
    }

    function renderFilterTags() {
        activeFiltersContainer.innerHTML = '';

        for (const column in filters) {
            const filter = filters[column];

            const tag = document.createElement('div');
            tag.className = 'filter-tag';

            const label = getColumnTitle(column);
            tag.innerHTML = `
                <span>${label}: ${filter.operatorLabel} "${escapeHtml(filter.value)}"</span>
                <button type="button" data-remove="${column}">&times;</button>
            `;

            activeFiltersContainer.appendChild(tag);
        }

        activeFiltersContainer.querySelectorAll('[data-remove]').forEach(button => {
            button.addEventListener('click', function () {
                delete filters[this.dataset.remove];
                applyFilters();
            });
        });
    }

    function getColumnTitle(column) {
        const header = table.querySelector(`th[data-column="${column}"]`);
        return header ? header.innerText.trim() : column;
    }

    function escapeHtml(text) {
        return (text || '').toString()
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function closePopup() {
        if (popup) {
            popup.remove();
            popup = null;
        }
    }

    function openFilterPopup(header) {
        closePopup();

        const column = header.dataset.column;

        popup = document.createElement('div');
        popup.className = 'column-filter-popup';

        const currentFilter = filters[column] || {
            operator: 'contains',
            operatorLabel: 'شامل',
            value: ''
        };

        popup.innerHTML = `
            <label class="form-label fw-bold mb-2">فیلتر ${header.innerText}</label>

            <select class="form-select form-select-sm" id="filterOperator">
                <option value="contains">شامل</option>
                <option value="equals">برابر با</option>
                <option value="notEquals">مخالف با</option>
                <option value="startsWith">شروع با</option>
                <option value="endsWith">پایان با</option>
            </select>

            <input type="text" class="form-control form-control-sm" id="filterValue"
                placeholder="مقدار فیلتر..." value="${escapeHtml(currentFilter.value)}">

            <div class="d-flex gap-2 mt-2">
                <button type="button" class="btn btn-sm btn-primary flex-grow-1" id="applyColumnFilter">
                    اعمال
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger" id="clearColumnFilter">
                    پاک کردن
                </button>
            </div>
        `;

        document.body.appendChild(popup);

        const rect = header.getBoundingClientRect();

        popup.style.top = (rect.bottom + window.scrollY + 5) + 'px';
        popup.style.left = (rect.left + window.scrollX) + 'px';

        const operatorSelect = popup.querySelector('#filterOperator');
        const valueInput = popup.querySelector('#filterValue');

        operatorSelect.value = currentFilter.operator;

        operatorSelect.addEventListener('change', function () {
            valueInput.focus();
        });

        popup.querySelector('#applyColumnFilter').addEventListener('click', function () {
            const value = valueInput.value.trim();

            if (!value) {
                delete filters[column];
            } else {
                const operator = operatorSelect.value;
                const operatorLabels = {
                    contains: 'شامل',
                    equals: 'برابر با',
                    notEquals: 'مخالف با',
                    startsWith: 'شروع با',
                    endsWith: 'پایان با'
                };

                filters[column] = {
                    operator: operator,
                    operatorLabel: operatorLabels[operator],
                    value: value
                };
            }

            closePopup();
            applyFilters();
        });

        popup.querySelector('#clearColumnFilter').addEventListener('click', function () {
            delete filters[column];
            closePopup();
            applyFilters();
        });

        valueInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                popup.querySelector('#applyColumnFilter').click();
            }
        });

        valueInput.focus();
    }

    headers.forEach(header => {
        header.addEventListener('click', function (e) {
            if (e.ctrlKey) {
                const column = this.dataset.column;

                if (sortColumn === column) {
                    sortDirection *= -1;
                } else {
                    sortColumn = column;
                    sortDirection = 1;
                }

                headers.forEach(h => h.classList.remove('sorted-asc', 'sorted-desc'));

                this.classList.add(sortDirection === 1 ? 'sorted-asc' : 'sorted-desc');

                rows.sort((a, b) => {
                    const textA = getCellText(a, column);
                    const textB = getCellText(b, column);

                    return textA.localeCompare(textB, 'fa') * sortDirection;
                });

                rows.forEach(row => tbody.insertBefore(row, noResultsRow));
                applyFilters();
                return;
            }

            openFilterPopup(this);
        });
    });

    globalSearch.addEventListener('input', applyFilters);

    document.addEventListener('click', function (e) {
        if (popup && !popup.contains(e.target) && !e.target.closest('th.filterable')) {
            closePopup();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closePopup();
    });

    applyFilters();
});
</script>
@endif

@endsection