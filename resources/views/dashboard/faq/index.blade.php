
@extends('dashboard.layout.master')

@section('head')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        .faq-page .faq-filter-tools {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .faq-page .faq-search {
            max-width: 350px;
            position: relative;
        }

        .faq-page .faq-search input {
            padding-right: 38px;
            min-height: 42px;
            border-radius: 9px;
            font-size: 13px;
        }

        .faq-page .faq-search i {
            position: absolute;
            right: 13px;
            top: 14px;
            color: #999;
        }

        .faq-page .filterable {
            position: relative;
            cursor: pointer;
            user-select: none;
        }

        .faq-page .filterable:hover {
            background: #f5f0f7;
        }

        .faq-page .filter-icon {
            font-size: 10px;
            color: #999;
            margin-right: 4px;
        }

        .faq-page .column-filter-popup {
            display: none;
            position: absolute;
            top: calc(100% + 5px);
            right: 0;
            z-index: 1000;
            width: 230px;
            padding: 12px;
            background: #fff;
            border: 1px solid #eee;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,.12);
            text-align: right;
            white-space: normal;
        }

        .faq-page .column-filter-popup.show {
            display: block;
        }

        .faq-page .column-filter-popup select,
        .faq-page .column-filter-popup input {
            width: 100%;
            min-height: 36px;
            font-size: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            padding: 6px 8px;
            margin-bottom: 8px;
        }

        .faq-page .filter-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 12px;
        }

        .faq-page .filter-tag {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #f2eaf5;
            color: #6d3358;
            border-radius: 20px;
            padding: 5px 10px;
            font-size: 11px;
        }

        .faq-page .filter-tag button {
            border: 0;
            background: transparent;
            color: inherit;
            padding: 0;
            cursor: pointer;
        }

        .faq-page .sort-indicator {
            font-size: 10px;
            margin-right: 4px;
        }

        .faq-page .no-filter-results {
            display: none;
        }

        .faq-page .table th {
            white-space: nowrap;
        }
    </style>
@endsection

@section('main')

    <div class="faq-page container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">سؤالات پرتکرار</h4>
                <p class="text-muted mb-0">مدیریت سؤالات و پاسخ‌های پرتکرار</p>
            </div>

            <button class="btn btn-primary" onclick="openCreateModal()">
                <i class="fa-solid fa-plus ms-1"></i>
                افزودن سؤال
            </button>
        </div>

        <div class="card border-0 shadow-sm">

            <div class="faq-filter-tools">

                <div class="faq-search">
                    <i class="fa fa-search"></i>
                    <input type="text"
                        id="faqGlobalSearch"
                        class="form-control"
                        placeholder="جستجو در تمام ستون‌ها...">
                </div>

                <div id="faqFilterTags" class="filter-tags"></div>

                <div class="d-flex justify-content-between align-items-center mt-2">
                    <small class="text-muted" id="faqResultCount"></small>

                    <button type="button"
                        id="clearFaqFilters"
                        class="btn btn-sm btn-outline-secondary">
                        <i class="fa fa-times me-1"></i>
                        حذف همه فیلترها
                    </button>
                </div>

            </div>

            <div class="card-body">
                <div class="table-responsive">

                    <table class="table align-middle text-center" id="faqTableElement">

                        <thead>
                            <tr>
                                <th>#</th>

                                <th class="filterable" data-column="1">
                                    عنوان سؤال
                                    <i class="fa fa-filter filter-icon"></i>
                                </th>

                                <th class="filterable" data-column="2">
                                    پاسخ
                                    <i class="fa fa-filter filter-icon"></i>
                                </th>

                                <th>عملیات</th>
                            </tr>
                        </thead>

                        <tbody id="faqTable">

                            @forelse($faqs as $faq)
                                <tr id="faq-{{ $faq->id }}">

                                    <td>{{ $loop->iteration }}</td>

                                    <td class="faq-title">
                                        {{ $faq->title }}
                                    </td>

                                    <td class="faq-answer text-truncate" style="max-width: 300px;">
                                        {{ $faq->answer }}
                                    </td>

                                    <td>
                                        <button class="btn btn-sm btn-warning"
                                            onclick="openEditModal(
                                                {{ $faq->id }},
                                                @js($faq->title),
                                                @js($faq->answer)
                                            )">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>

                                        <button class="btn btn-sm btn-danger"
                                            onclick="deleteFAQ({{ $faq->id }})">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>

                                </tr>
                            @empty
                                <tr id="emptyRow">
                                    <td colspan="4" class="text-muted py-4">
                                        هنوز سؤالی ثبت نشده است.
                                    </td>
                                </tr>
                            @endforelse

                            <tr id="faqNoResults" class="no-filter-results">
                                <td colspan="4" class="text-muted py-4">
                                    <i class="fa fa-search fa-2x mb-3 d-block"></i>
                                    نتیجه‌ای مطابق فیلترها پیدا نشد.
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>
            </div>
        </div>

    </div>

    {{-- FAQ Modal --}}
    <div class="modal fade" id="faqModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">

                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">
                        افزودن سؤال جدید
                    </h5>

                    <button type="button"
                        class="btn-close ms-0"
                        data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">

                    <form id="faqForm">
                        @csrf

                        <input type="hidden" id="faqId">

                        <div class="mb-3">
                            <label class="form-label">عنوان سؤال</label>

                            <input type="text"
                                class="form-control"
                                id="title"
                                placeholder="عنوان سؤال را وارد کنید..."
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">پاسخ سؤال</label>

                            <textarea class="form-control"
                                id="answer"
                                rows="5"
                                placeholder="پاسخ سؤال را وارد کنید..."
                                required></textarea>
                        </div>

                        <button type="submit"
                            class="btn btn-primary w-100"
                            id="submitBtn">
                            ثبت سؤال
                        </button>

                    </form>

                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const faqModal = new bootstrap.Modal(document.getElementById('faqModal'));

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    const tbody = document.getElementById('faqTable');
    const globalSearch = document.getElementById('faqGlobalSearch');
    const filterTags = document.getElementById('faqFilterTags');
    const resultCount = document.getElementById('faqResultCount');
    const noResults = document.getElementById('faqNoResults');

    const filters = {};

    let sortColumn = null;
    let sortDirection = 'asc';

    const columnNames = {
        1: 'عنوان سؤال',
        2: 'پاسخ'
    };

    function getRows() {
        return Array.from(tbody.querySelectorAll('tr:not(#faqNoResults):not(#emptyRow)'));
    }

    function normalize(value) {
        return String(value || '')
            .toLowerCase()
            .replace(/[۰-۹]/g, digit => '۰۱۲۳۴۵۶۷۸۹'.indexOf(digit))
            .replace(/[٠-٩]/g, digit => '٠١٢٣٤٥٦٧٨٩'.indexOf(digit))
            .trim();
    }

    function getCellValue(row, column) {
        return normalize(row.cells[column]?.innerText || '');
    }

    function matchesFilter(value, filter) {
        const target = normalize(filter.value);

        switch (filter.operator) {
            case 'equals':
                return value === target;

            case 'notEquals':
                return value !== target;

            case 'starts':
                return value.startsWith(target);

            case 'ends':
                return value.endsWith(target);

            case 'contains':
            default:
                return value.includes(target);
        }
    }

    function renderTags() {
        filterTags.innerHTML = '';

        Object.entries(filters).forEach(([column, filter]) => {

            const tag = document.createElement('span');
            tag.className = 'filter-tag';

            const operatorLabels = {
                contains: 'شامل',
                equals: 'مساوی',
                notEquals: 'مخالف',
                starts: 'شروع با',
                ends: 'پایان با'
            };

            tag.appendChild(document.createTextNode(
                `${columnNames[column]}: ${operatorLabels[filter.operator]} "${filter.value}"`
            ));

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.innerHTML = '&times;';
            remove.title = 'حذف فیلتر';

            remove.addEventListener('click', function () {
                delete filters[column];
                applyFilters();
            });

            tag.appendChild(remove);
            filterTags.appendChild(tag);
        });
    }

    function applyFilters() {

        const searchValue = normalize(globalSearch.value);
        const rows = getRows();

        let visibleCount = 0;

        rows.forEach(row => {

            const allText = normalize(row.innerText);

            let visible = !searchValue || allText.includes(searchValue);

            if (visible) {
                Object.entries(filters).forEach(([column, filter]) => {

                    if (!matchesFilter(getCellValue(row, Number(column)), filter)) {
                        visible = false;
                    }

                });
            }

            row.style.display = visible ? '' : 'none';

            if (visible) visibleCount++;
        });

        const emptyRow = document.getElementById('emptyRow');

        if (emptyRow) {
            emptyRow.style.display = rows.length === 0 ? '' : 'none';
        }

        noResults.style.display =
            visibleCount === 0 && rows.length > 0 ? '' : 'none';

        resultCount.textContent =
            `نمایش ${visibleCount} از ${rows.length} سؤال`;

        renderTags();
    }

    function closePopups() {
        document.querySelectorAll('.column-filter-popup').forEach(popup => {
            popup.classList.remove('show');
        });
    }

    function openFilterPopup(th) {

        closePopups();

        const column = th.dataset.column;

        let popup = th.querySelector('.column-filter-popup');

        if (!popup) {

            popup = document.createElement('div');
            popup.className = 'column-filter-popup';

            popup.innerHTML = `
                <select class="filter-operator">
                    <option value="contains">شامل باشد</option>
                    <option value="equals">مساوی باشد</option>
                    <option value="notEquals">مخالف باشد</option>
                    <option value="starts">شروع شود با</option>
                    <option value="ends">پایان یابد با</option>
                </select>

                <input type="text"
                    class="filter-value"
                    placeholder="مقدار موردنظر...">

                <div class="d-flex gap-1">
                    <button type="button"
                        class="btn btn-sm btn-primary apply-column-filter">
                        اعمال
                    </button>

                    <button type="button"
                        class="btn btn-sm btn-light clear-column-filter">
                        پاک کردن
                    </button>
                </div>
            `;

            th.appendChild(popup);

            const operatorInput = popup.querySelector('.filter-operator');
            const valueInput = popup.querySelector('.filter-value');

            popup.querySelector('.apply-column-filter').addEventListener('click', function (event) {

                event.stopPropagation();

                const value = valueInput.value.trim();

                if (!value) {
                    delete filters[column];
                } else {
                    filters[column] = {
                        operator: operatorInput.value,
                        value: value
                    };
                }

                closePopups();
                applyFilters();
            });

            popup.querySelector('.clear-column-filter').addEventListener('click', function (event) {

                event.stopPropagation();

                delete filters[column];
                valueInput.value = '';

                closePopups();
                applyFilters();
            });

            popup.addEventListener('click', function (event) {
                event.stopPropagation();
            });
        }

        const currentFilter = filters[column];

        popup.querySelector('.filter-operator').value =
            currentFilter?.operator || 'contains';

        popup.querySelector('.filter-value').value =
            currentFilter?.value || '';

        popup.classList.add('show');
        popup.querySelector('.filter-value').focus();
    }

    document.querySelectorAll('#faqTableElement th.filterable').forEach(th => {

        th.addEventListener('click', function (event) {

            if (event.ctrlKey) {

                const column = Number(this.dataset.column);

                if (sortColumn === column) {
                    sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';
                } else {
                    sortColumn = column;
                    sortDirection = 'asc';
                }

                sortRows();
                updateSortIndicators();

                return;
            }

            openFilterPopup(this);
        });

    });

    function sortRows() {

        if (sortColumn === null) return;

        const rows = getRows();

        rows.sort((a, b) => {

            const valueA = getCellValue(a, sortColumn);
            const valueB = getCellValue(b, sortColumn);

            const comparison = valueA.localeCompare(valueB, 'fa');

            return sortDirection === 'asc' ? comparison : -comparison;
        });

        rows.forEach(row => tbody.insertBefore(row, noResults));
    }

    function updateSortIndicators() {

        document.querySelectorAll('#faqTableElement th.filterable').forEach(th => {

            th.querySelector('.sort-indicator')?.remove();

            if (Number(th.dataset.column) === sortColumn) {

                const indicator = document.createElement('span');

                indicator.className = 'sort-indicator';
                indicator.textContent = sortDirection === 'asc' ? '▲' : '▼';

                th.appendChild(indicator);
            }
        });
    }

    globalSearch.addEventListener('input', applyFilters);

    document.getElementById('clearFaqFilters').addEventListener('click', function () {

        Object.keys(filters).forEach(key => delete filters[key]);

        globalSearch.value = '';

        applyFilters();
    });

    document.addEventListener('click', function (event) {

        if (!event.target.closest('.filterable')) {
            closePopups();
        }
    });

    // مرتب‌سازی و فیلتر بعد از اضافه شدن یا ویرایش سؤال
    function refreshTable() {
        if (sortColumn !== null) {
            sortRows();
            updateSortIndicators();
        }

        applyFilters();
    }

    window.openCreateModal = function () {

        document.getElementById('faqForm').reset();

        document.getElementById('faqId').value = '';

        document.getElementById('modalTitle').innerText = 'افزودن سؤال جدید';

        document.getElementById('submitBtn').innerText = 'ثبت سؤال';

        faqModal.show();
    };

    window.openEditModal = function (id, title, answer) {

        document.getElementById('faqId').value = id;

        document.getElementById('title').value = title;

        document.getElementById('answer').value = answer;

        document.getElementById('modalTitle').innerText = 'ویرایش سؤال';

        document.getElementById('submitBtn').innerText = 'ذخیره تغییرات';

        faqModal.show();
    };

    document.getElementById('faqForm').addEventListener('submit', function (e) {

        e.preventDefault();

        const id = document.getElementById('faqId').value;

        const isEdit = id !== '';

        const data = {
            title: document.getElementById('title').value,
            answer: document.getElementById('answer').value,
            _token: csrfToken
        };

        if (isEdit) {
            data._method = 'post';
        }

        const button = document.getElementById('submitBtn');

        button.disabled = true;

        fetch(isEdit ? `/dashboard/faqs/${id}` : '/dashboard/faqs', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(data)
        })
        .then(async response => {

            const result = await response.json();

            if (!response.ok) {

                if (response.status === 422) {
                    throw new Error(
                        Object.values(result.errors).flat().join('\n')
                    );
                }

                throw new Error(result.message || 'خطایی رخ داد.');
            }

            return result;
        })
        .then(result => {

            if (isEdit) {
                updateRow(result.faq);
            } else {
                addRow(result.faq);
            }

            faqModal.hide();

            Swal.fire({
                icon: 'success',
                title: 'موفق',
                text: result.message,
                timer: 1500,
                showConfirmButton: false
            });
        })
        .catch(error => {

            Swal.fire('خطا', error.message, 'error');

        })
        .finally(() => {

            button.disabled = false;

        });
    });

    function addRow(faq) {

        document.getElementById('emptyRow')?.remove();

        const row = document.createElement('tr');

        row.id = `faq-${faq.id}`;

        row.innerHTML = `
            <td></td>
            <td class="faq-title"></td>
            <td class="faq-answer text-truncate" style="max-width:300px"></td>
            <td>
                <button class="btn btn-sm btn-warning edit-btn">
                    <i class="fa-solid fa-pen"></i>
                </button>

                <button class="btn btn-sm btn-danger delete-btn">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </td>
        `;

        row.querySelector('.faq-title').textContent = faq.title;

        row.querySelector('.faq-answer').textContent = faq.answer;

        row.querySelector('.edit-btn').onclick = () => {
            openEditModal(faq.id, faq.title, faq.answer);
        };

        row.querySelector('.delete-btn').onclick = () => {
            deleteFAQ(faq.id);
        };

        tbody.prepend(row);

        refreshTable();
    }

    function updateRow(faq) {

        const row = document.getElementById(`faq-${faq.id}`);

        if (!row) return;

        row.querySelector('.faq-title').textContent = faq.title;

        row.querySelector('.faq-answer').textContent = faq.answer;

        const editButton = row.querySelector('.edit-btn');
        const deleteButton = row.querySelector('.delete-btn');

        if (editButton) {
            editButton.onclick = () => {
                openEditModal(faq.id, faq.title, faq.answer);
            };
        }

        if (deleteButton) {
            deleteButton.onclick = () => {
                deleteFAQ(faq.id);
            };
        }

        refreshTable();
    }

    window.deleteFAQ = function (id) {

        Swal.fire({
            title: 'حذف سؤال',
            text: 'آیا از حذف این سؤال اطمینان دارید؟',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'بله، حذف شود',
            cancelButtonText: 'انصراف',
            confirmButtonColor: '#dc3545'
        }).then(result => {

            if (!result.isConfirmed) return;

            fetch(`/dashboard/faqs/${id}`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(response => response.json())
            .then(result => {

                document.getElementById(`faq-${id}`)?.remove();

                if (getRows().length === 0) {

                    tbody.insertAdjacentHTML('afterbegin', `
                        <tr id="emptyRow">
                            <td colspan="4" class="text-muted py-4">
                                هنوز سؤالی ثبت نشده است.
                            </td>
                        </tr>
                    `);
                }

                refreshTable();

                Swal.fire({
                    icon: 'success',
                    title: 'موفق',
                    text: result.message,
                    timer: 1500,
                    showConfirmButton: false
                });

            })
            .catch(() => {

                Swal.fire('خطا', 'حذف سؤال انجام نشد.', 'error');

            });
        });
    };

    applyFilters();

});
</script>

@endsection