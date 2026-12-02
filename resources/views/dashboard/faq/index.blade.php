@extends('dashboard.layout.master')

@section('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('main')
<div class="container-fluid py-4">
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
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>عنوان سؤال</th>
                            <th>پاسخ</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody id="faqTable">
                        @forelse($faqs as $faq)
                            <tr id="faq-{{ $faq->id }}">
                                <td>{{ $loop->iteration }}</td>
                                <td class="faq-title">{{ $faq->title }}</td>
                                <td class="faq-answer text-truncate" style="max-width: 300px;">
                                    {{ $faq->answer }}
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-warning"
                                        onclick="openEditModal({{ $faq->id }}, @js($faq->title), @js($faq->answer))">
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
                <h5 class="modal-title" id="modalTitle">افزودن سؤال جدید</h5>
                <button type="button" class="btn-close ms-0" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="faqForm">
                    @csrf
                    <input type="hidden" id="faqId">

                    <div class="mb-3">
                        <label class="form-label">عنوان سؤال</label>
                        <input type="text" class="form-control" id="title"
                            placeholder="عنوان سؤال را وارد کنید..." required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">پاسخ سؤال</label>
                        <textarea class="form-control" id="answer" rows="5"
                            placeholder="پاسخ سؤال را وارد کنید..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100" id="submitBtn">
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
    const faqModal = new bootstrap.Modal(document.getElementById('faqModal'));

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    function openCreateModal() {
        document.getElementById('faqForm').reset();
        document.getElementById('faqId').value = '';
        document.getElementById('modalTitle').innerText = 'افزودن سؤال جدید';
        document.getElementById('submitBtn').innerText = 'ثبت سؤال';
        faqModal.show();
    }

    function openEditModal(id, title, answer) {
        document.getElementById('faqId').value = id;
        document.getElementById('title').value = title;
        document.getElementById('answer').value = answer;
        document.getElementById('modalTitle').innerText = 'ویرایش سؤال';
        document.getElementById('submitBtn').innerText = 'ذخیره تغییرات';
        faqModal.show();
    }

    document.getElementById('faqForm').addEventListener('submit', function(e) {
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
                    throw new Error(Object.values(result.errors).flat().join('\n'));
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

        const tbody = document.getElementById('faqTable');
        const row = document.createElement('tr');

        row.id = `faq-${faq.id}`;
        row.innerHTML = `
            <td>${tbody.querySelectorAll('tr').length + 1}</td>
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

        row.querySelector('.edit-btn').onclick = () => openEditModal(faq.id, faq.title, faq.answer);
        row.querySelector('.delete-btn').onclick = () => deleteFAQ(faq.id);

        tbody.prepend(row);
    }

    function updateRow(faq) {
        const row = document.getElementById(`faq-${faq.id}`);

        row.querySelector('.faq-title').textContent = faq.title;
        row.querySelector('.faq-answer').textContent = faq.answer;

        const editButton = row.querySelector('.edit-btn');
        const deleteButton = row.querySelector('.delete-btn');

        editButton.onclick = () => openEditModal(faq.id, faq.title, faq.answer);
        deleteButton.onclick = () => deleteFAQ(faq.id);
    }

    function deleteFAQ(id) {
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
                method: 'get',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(response => response.json())
            .then(result => {
                document.getElementById(`faq-${id}`).remove();

                if (document.getElementById('faqTable').children.length === 0) {
                    document.getElementById('faqTable').innerHTML = `
                        <tr id="emptyRow">
                            <td colspan="4" class="text-muted py-4">
                                هنوز سؤالی ثبت نشده است.
                            </td>
                        </tr>
                    `;
                }

                Swal.fire({
                    icon: 'success',
                    title: 'موفق',
                    text: result.message,
                    timer: 1500,
                    showConfirmButton: false
                });
            })
            .catch(() => Swal.fire('خطا', 'حذف سؤال انجام نشد.', 'error'));
        });
    }
</script>
@endsection