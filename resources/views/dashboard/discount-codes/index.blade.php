
@extends('dashboard.layout.master')

@php
    use Morilog\Jalali\Jalalian;

    $isAdmin = auth()->user()->hasRole('admin');
@endphp

@section('onvan')
    مدیریت کدهای تخفیف
@endsection

@section('title')
    <title>مدیریت کدهای تخفیف</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="https://unpkg.com/@majidh1/jalalidatepicker/dist/jalalidatepicker.min.css">

    <style>
        .discount-page {
            --discount-primary: #6d3358;
            --discount-soft: #f8f0f5;
            --discount-border: #eee5eb;
        }

        .discount-page .main-card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(50, 20, 40, .06);
            overflow: hidden;
        }

        .discount-page .page-header {
            background: linear-gradient(120deg, #6d3358, #925778);
            color: #fff;
            padding: 22px;
            border-radius: 15px;
            margin-bottom: 20px;
        }

        .discount-page .page-header h5 {
            color: #fff;
            font-weight: 700;
        }

        .discount-page .page-header p {
            color: rgba(255,255,255,.75);
            margin: 6px 0 0;
            font-size: 13px;
        }

        .discount-page .btn-primary {
            background: var(--discount-primary);
            border-color: var(--discount-primary);
        }

        .discount-page .btn-primary:hover {
            background: #572744;
            border-color: #572744;
        }

        .discount-page .table {
            margin-bottom: 0;
            white-space: nowrap;
        }

        .discount-page .table thead th {
            background: #faf7f9;
            color: #6d3358;
            font-size: 12px;
            font-weight: 700;
            border-bottom: 1px solid var(--discount-border);
            padding: 14px 10px;
        }

        .discount-page .table tbody td {
            padding: 13px 10px;
            font-size: 13px;
            vertical-align: middle;
        }

        .discount-page .table tbody tr:hover {
            background: #fdfafd;
        }

        .discount-page .code-badge {
            display: inline-block;
            background: var(--discount-soft);
            color: var(--discount-primary);
            padding: 6px 11px;
            border-radius: 7px;
            font-weight: 700;
            direction: ltr;
        }

        .discount-page .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 600;
        }

        .discount-page .status-active {
            background: #e8f7ef;
            color: #198754;
        }

        .discount-page .status-inactive {
            background: #f1f1f1;
            color: #777;
        }

        .discount-page .modal-content {
            border: 0;
            border-radius: 16px;
            overflow: hidden;
        }

        .discount-page .modal-header {
            background: var(--discount-soft);
            border-bottom: 1px solid var(--discount-border);
            padding: 18px 22px;
        }

        .discount-page .modal-title {
            color: var(--discount-primary);
            font-weight: 700;
        }

        .discount-page .modal-body {
            padding: 22px;
        }

        .discount-page .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #555;
            margin-bottom: 7px;
        }

        .discount-page .form-control,
        .discount-page .form-select {
            min-height: 43px;
            border-radius: 9px;
            border-color: #e6dfe4;
            font-size: 13px;
        }

        .discount-page .form-control:focus,
        .discount-page .form-select:focus {
            border-color: #a87591;
            box-shadow: 0 0 0 3px rgba(109,51,88,.09);
        }

        .discount-page .form-check-input:checked {
            background-color: var(--discount-primary);
            border-color: var(--discount-primary);
        }

        .discount-page .empty-state {
            padding: 45px 15px !important;
            color: #999;
        }

        .discount-page .action-btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }

        .discount-page .modal-footer {
            border-top: 1px solid var(--discount-border);
            padding: 15px 22px;
        }

        .discount-page .code-input {
            direction: ltr;
            text-align: left;
            text-transform: uppercase;
        }
    </style>
@endsection

@section('body')

    <div class="discount-page">

        <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h5 class="mb-0">مدیریت کدهای تخفیف</h5>
                <p>ایجاد، ویرایش و مدیریت کدهای تخفیف سامانه</p>
            </div>

            <button type="button" class="btn btn-light" id="createDiscountBtn">
                <i class="fa fa-plus me-1"></i>
                کد تخفیف جدید
            </button>
        </div>

        <div class="card main-card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 fw-bold">فهرست کدهای تخفیف</h6>
                    <small class="text-muted">
                        تعداد کل: {{ $discountCodes->count() }} کد
                    </small>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover text-center">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>کد تخفیف</th>
                                <th>نوع</th>
                                <th>مقدار</th>

                                @if(!$isAdmin)
                                    <th>سالن</th>
                                    <th>آرایشگر</th>
                                @endif

                                <th>شروع اعتبار</th>
                                <th>پایان اعتبار</th>
                                <th>استفاده</th>
                                <th>وضعیت</th>
                                <th>سازنده</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($discountCodes as $discount)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <span class="code-badge">{{ $discount->code }}</span>
                                    </td>

                                    <td>
                                        {{ $discount->type === 'percent' ? 'درصدی' : 'مبلغ ثابت' }}
                                    </td>

                                    <td>
                                        <strong>{{ number_format($discount->value) }}</strong>
                                        {{ $discount->type === 'percent' ? '٪' : 'تومان' }}
                                    </td>

                                    @if(!$isAdmin)
                                        <td>{{ $discount->organ->name ?? 'همه سالن‌ها' }}</td>
                                        <td>{{ $discount->operator->name ?? 'همه آرایشگرها' }}</td>
                                    @endif

                                    <td>
                                        {{ $discount->starts_at ? Jalalian::fromCarbon($discount->starts_at)->format('Y/m/d') : '-' }}
                                    </td>

                                    <td>
                                        {{ $discount->expires_at ? Jalalian::fromCarbon($discount->expires_at)->format('Y/m/d') : '-' }}
                                    </td>

                                    <td>
                                        {{ $discount->usage_count }} / {{ $discount->usage_limit ?? '∞' }}
                                    </td>

                                    <td>
                                        @if($discount->is_active)
                                            <span class="status-badge status-active">فعال</span>
                                        @else
                                            <span class="status-badge status-inactive">غیرفعال</span>
                                        @endif
                                    </td>

                                    <td>{{ $discount->user->name ?? '-' }}</td>

                                    <td>
                                        <div class="d-flex justify-content-center gap-1">
                                            <button type="button"
                                                class="btn btn-sm btn-outline-warning action-btn editDiscountBtn"
                                                title="ویرایش"
                                                data-discount="{{ json_encode([
                                                    'id' => $discount->id,
                                                    'code' => $discount->code,
                                                    'type' => $discount->type,
                                                    'value' => $discount->value,
                                                    'organ_id' => $discount->organ_id,
                                                    'operator_id' => $discount->operator_id,
                                                    'starts_at' => $discount->starts_at ? Jalalian::fromCarbon($discount->starts_at)->format('Y/m/d') : '',
                                                    'expires_at' => $discount->expires_at ? Jalalian::fromCarbon($discount->expires_at)->format('Y/m/d') : '',
                                                    'usage_limit' => $discount->usage_limit,
                                                    'is_active' => $discount->is_active,
                                                ], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}">
                                                <i class="fa fa-edit"></i>
                                            </button>

                                            <button type="button"
                                                class="btn btn-sm btn-outline-danger action-btn deleteDiscountBtn"
                                                title="حذف"
                                                data-id="{{ $discount->id }}">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isAdmin ? 10 : 12 }}" class="empty-state">
                                        <i class="fa fa-ticket fa-2x mb-3 d-block"></i>
                                        هنوز کد تخفیفی ثبت نشده است.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <div class="modal fade discount-page" id="discountModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="discountModalTitle">ایجاد کد تخفیف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form id="discountForm">
                    @csrf

                    <input type="hidden" id="discountId">
                    <input type="hidden" name="is_active" id="activeValue" value="1">

                    <div class="modal-body">
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">کد تخفیف</label>

                                <div class="input-group">
                                    <input type="text"
                                        name="code"
                                        id="code"
                                        class="form-control code-input"
                                        placeholder="مثلاً OFF20"
                                        required
                                        maxlength="255"
                                        autocomplete="off"
                                        dir="ltr">

                                    <button type="button" class="btn btn-outline-primary" id="generateCodeBtn">
                                        <i class="fa fa-magic me-1"></i>
                                        ساخت خودکار
                                    </button>
                                </div>

                                <small class="text-muted">فقط حروف انگلیسی و اعداد مجاز هستند.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">نوع تخفیف</label>
                                <select name="type" id="type" class="form-select" required>
                                    <option value="fixed">مبلغ ثابت</option>
                                    <option value="percent">درصدی</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" id="valueLabel">مبلغ تخفیف (تومان)</label>
                                <input type="number" name="value" id="value"
                                    class="form-control" min="1" step="0.01" required>
                            </div>

                            @if(!$isAdmin)
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">سالن</label>
                                    <select name="organ_id" id="organ_id" class="form-select">
                                        <option value="">همه سالن‌ها</option>
                                        @foreach($organs as $organ)
                                            <option value="{{ $organ->id }}">{{ $organ->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">آرایشگر</label>
                                    <select name="operator_id" id="operator_id" class="form-select">
                                        <option value="">همه آرایشگرها</option>
                                        @foreach($operators as $operator)
                                            <option value="{{ $operator->id }}" data-organ-id="{{ $operator->organ_id }}">
                                                {{ $operator->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <div class="col-md-6 mb-3">
                                <label class="form-label">محدودیت استفاده</label>
                                <input type="number" name="usage_limit" id="usage_limit"
                                    class="form-control" min="1" placeholder="خالی = بدون محدودیت">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">تاریخ شروع اعتبار</label>
                                <input type="text" name="starts_at" id="starts_at"
                                    class="form-control" data-jdp autocomplete="off"
                                    placeholder="انتخاب تاریخ" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">تاریخ پایان اعتبار</label>
                                <input type="text" name="expires_at" id="expires_at"
                                    class="form-control" data-jdp autocomplete="off"
                                    placeholder="انتخاب تاریخ" required>
                            </div>

                            <div class="col-12 mt-1">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" checked>
                                    <label class="form-check-label fw-semibold" for="is_active">
                                        کد تخفیف فعال باشد
                                    </label>
                                </div>
                            </div>

                        </div>

                        <div id="discountErrors" class="alert alert-danger d-none mt-3 mb-0"></div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            انصراف
                        </button>

                        <button type="submit" class="btn btn-primary px-4" id="saveDiscountBtn">
                            ذخیره کد تخفیف
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

@endsection

@section('script')

    <script src="https://unpkg.com/@majidh1/jalalidatepicker/dist/jalalidatepicker.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const isAdmin = @json($isAdmin);

            const modalElement = document.getElementById('discountModal');
            const discountModal = new bootstrap.Modal(modalElement);
            const form = document.getElementById('discountForm');

            const fields = {
                id: document.getElementById('discountId'),
                code: document.getElementById('code'),
                type: document.getElementById('type'),
                value: document.getElementById('value'),
                organ: document.getElementById('organ_id'),
                operator: document.getElementById('operator_id'),
                starts: document.getElementById('starts_at'),
                expires: document.getElementById('expires_at'),
                limit: document.getElementById('usage_limit'),
                active: document.getElementById('is_active'),
                activeValue: document.getElementById('activeValue')
            };

            const errorsBox = document.getElementById('discountErrors');
            const saveButton = document.getElementById('saveDiscountBtn');
            const title = document.getElementById('discountModalTitle');
            const valueLabel = document.getElementById('valueLabel');

            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            const storeUrl = @json(route('discount-codes.store'));
            const updateUrl = @json(route('discount-codes.update', ['discountCode' => '__ID__']));
            const deleteUrl = @json(route('discount-codes.destroy', ['discountCode' => '__ID__']));

            jalaliDatepicker.startWatch({
                date: true,
                time: false,
                autoShow: true,
                autoHide: true,
                hideAfterChange: true,
                showTodayBtn: true,
                showEmptyBtn: true,
                persianDigits: false,
                zIndex: 99999
            });

            function showErrors(messages) {
                errorsBox.textContent = '';
                errorsBox.classList.remove('d-none');

                const ul = document.createElement('ul');
                ul.className = 'mb-0';

                messages.forEach(message => {
                    const li = document.createElement('li');
                    li.textContent = message;
                    ul.appendChild(li);
                });

                errorsBox.appendChild(ul);
            }

            function filterOperators(selectedOperator = '') {
                if (isAdmin || !fields.organ || !fields.operator) return;

                const selectedOrgan = fields.organ.value;

                Array.from(fields.operator.options).forEach(option => {
                    if (!option.value) {
                        option.hidden = false;
                        return;
                    }

                    option.hidden = !selectedOrgan ||
                        option.dataset.organId !== selectedOrgan;
                });

                if (selectedOperator) {
                    const option = Array.from(fields.operator.options).find(
                        item => item.value === String(selectedOperator) && !item.hidden
                    );

                    fields.operator.value = option ? selectedOperator : '';
                } else {
                    fields.operator.value = '';
                }
            }

            function resetForm() {
                form.reset();

                fields.id.value = '';
                fields.active.checked = true;
                fields.activeValue.value = '1';

                if (!isAdmin) {
                    fields.organ.value = '';
                    fields.operator.value = '';
                    filterOperators();
                }

                errorsBox.classList.add('d-none');
                errorsBox.textContent = '';

                title.textContent = 'ایجاد کد تخفیف';
                saveButton.textContent = 'ذخیره کد تخفیف';

                valueLabel.textContent = 'مبلغ تخفیف (تومان)';
                fields.value.removeAttribute('max');
            }

            if (!isAdmin) {
                fields.organ.addEventListener('change', () => filterOperators());
            }

            fields.type.addEventListener('change', function () {
                if (this.value === 'percent') {
                    valueLabel.textContent = 'درصد تخفیف';
                    fields.value.max = 100;
                } else {
                    valueLabel.textContent = 'مبلغ تخفیف (تومان)';
                    fields.value.removeAttribute('max');
                }
            });

            fields.active.addEventListener('change', function () {
                fields.activeValue.value = this.checked ? '1' : '0';
            });

            // فقط حروف انگلیسی و اعداد
            fields.code.addEventListener('input', function () {
                this.value = this.value.replace(/[^a-zA-Z0-9]/g, '').toUpperCase();
            });

            // ساخت کد تصادفی ۸ کاراکتری
            document.getElementById('generateCodeBtn').addEventListener('click', function () {
                const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
                const randomValues = new Uint8Array(8);

                crypto.getRandomValues(randomValues);

                let code = '';

                randomValues.forEach(value => {
                    code += characters[value % characters.length];
                });

                fields.code.value = code;
                fields.code.dispatchEvent(new Event('input'));
                fields.code.focus();
            });

            document.getElementById('createDiscountBtn').addEventListener('click', function () {
                resetForm();
                discountModal.show();
            });

            document.querySelectorAll('.editDiscountBtn').forEach(button => {
                button.addEventListener('click', function () {
                    resetForm();

                    const discount = JSON.parse(this.dataset.discount);

                    title.textContent = 'ویرایش کد تخفیف';
                    saveButton.textContent = 'ذخیره تغییرات';

                    fields.id.value = discount.id;
                    fields.code.value = discount.code;
                    fields.type.value = discount.type;
                    fields.type.dispatchEvent(new Event('change'));
                    fields.value.value = discount.value;

                    if (!isAdmin) {
                        fields.organ.value = discount.organ_id || '';
                        filterOperators(discount.operator_id || '');
                    }

                    fields.starts.value = discount.starts_at;
                    fields.expires.value = discount.expires_at;
                    fields.limit.value = discount.usage_limit || '';

                    fields.active.checked = Number(discount.is_active) === 1;
                    fields.activeValue.value = fields.active.checked ? '1' : '0';

                    discountModal.show();
                });
            });

            async function sendRequest(url, data = {}) {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams(data)
                });

                const result = await response.json();

                if (!response.ok) {
                    if (result.errors) {
                        throw new Error(
                            Object.values(result.errors).flat().join('\n')
                        );
                    }

                    throw new Error(result.message || 'خطایی رخ داده است.');
                }

                return result;
            }

            form.addEventListener('submit', async function (event) {
                event.preventDefault();

                errorsBox.classList.add('d-none');

                fields.activeValue.value = fields.active.checked ? '1' : '0';

                const id = fields.id.value;
                const isEdit = Boolean(id);

                const url = isEdit
                    ? updateUrl.replace('__ID__', encodeURIComponent(id))
                    : storeUrl;

                const data = Object.fromEntries(new FormData(form).entries());

                saveButton.disabled = true;
                saveButton.textContent = 'در حال ذخیره...';

                try {
                    const result = await sendRequest(url, data);

                    discountModal.hide();

                    Swal.fire({
                        icon: 'success',
                        text: result.message,
                        confirmButtonText: 'باشه'
                    }).then(() => location.reload());

                } catch (error) {
                    showErrors(error.message.split('\n'));

                } finally {
                    saveButton.disabled = false;
                    saveButton.textContent = isEdit ? 'ذخیره تغییرات' : 'ذخیره کد تخفیف';
                }
            });

            document.querySelectorAll('.deleteDiscountBtn').forEach(button => {
                button.addEventListener('click', async function () {
                    const id = this.dataset.id;

                    const confirmation = await Swal.fire({
                        icon: 'warning',
                        title: 'حذف کد تخفیف',
                        text: 'آیا از حذف این کد تخفیف مطمئن هستید؟',
                        showCancelButton: true,
                        confirmButtonText: 'بله، حذف شود',
                        cancelButtonText: 'انصراف',
                        confirmButtonColor: '#dc3545'
                    });

                    if (!confirmation.isConfirmed) return;

                    this.disabled = true;

                    try {
                        const result = await sendRequest(
                            deleteUrl.replace('__ID__', encodeURIComponent(id))
                        );

                        Swal.fire({
                            icon: 'success',
                            text: result.message,
                            confirmButtonText: 'باشه'
                        }).then(() => location.reload());

                    } catch (error) {
                        this.disabled = false;

                        Swal.fire({
                            icon: 'error',
                            text: error.message
                        });
                    }
                });
            });

        });
    </script>

@endsection
