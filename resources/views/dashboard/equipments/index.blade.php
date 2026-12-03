@extends('dashboard.layout.master')

@section('body')
    <div class="container-fluid py-2">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="mb-0">مدیریت تجهیزات سالن</h5>
                <small class="text-muted">{{ $organ->name }}</small>
            </div>

        </div>

        @if (session('success'))
            <div class="alert alert-success py-2">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- ثبت تجهیز --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white py-2">
                <h6 class="mb-0">ثبت تجهیز جدید</h6>
            </div>

            <div class="card-body py-3">
                <form action="{{ route('equipments.store') }}" method="POST">
                    @csrf

                    <div class="row g-2">

                        <div class="col-md-4">
                            <label class="form-label small mb-1">نام تجهیز</label>
                            <input type="text" name="name" class="form-control form-control-sm"
                                value="{{ old('name') }}" placeholder="مثلاً سشوار، اتو مو و..." required>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label small mb-1">توضیحات</label>
                            <input type="text" name="description" class="form-control form-control-sm"
                                value="{{ old('description') }}" placeholder="توضیحات اختیاری">
                        </div>

                        <div class="col-12">
                            <label class="form-label small mb-1">
                                آرایشگرهای استفاده‌کننده
                            </label>

                            <select name="users[]" class="form-select form-select-sm" multiple>
                                @foreach ($operators as $operator)
                                    <option value="{{ $operator->id }}" @selected(in_array($operator->id, old('users', [])))>
                                        {{ $operator->name }}
                                    </option>
                                @endforeach
                            </select>

                            <small class="text-muted">
                                برای انتخاب چند آرایشگر، از Ctrl استفاده کنید.
                            </small>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-sm px-3">
                                <i class="fa-solid fa-plus ms-1"></i>
                                ثبت تجهیز
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        {{-- لیست تجهیزات --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-2">
                <h6 class="mb-0">لیست تجهیزات</h6>
            </div>

            <div class="card-body p-0">

                @if ($equipments->count())
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th>نام تجهیز</th>
                                    <th>توضیحات</th>
                                    <th>آرایشگرهای مسئول</th>
                                    <th class="text-center">عملیات</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($equipments as $equipment)
                                    <tr>
                                        <td class="fw-semibold">
                                            {{ $equipment->name }}
                                        </td>

                                        <td>
                                            {{ $equipment->description ?: '-' }}
                                        </td>

                                        <td>
                                            @forelse ($equipment->users as $user)
                                                <span class="badge bg-light text-dark border mb-1">
                                                    {{ $user->name }}
                                                </span>
                                            @empty
                                                <span class="text-muted small">
                                                    تخصیص داده نشده
                                                </span>
                                            @endforelse
                                        </td>

                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1">

                                                <button type="button" class="btn btn-sm btn-outline-primary"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editEquipment{{ $equipment->id }}">
                                                    <i class="fa-solid fa-pen"></i>
                                                    ویرایش
                                                </button>

                                                <form action="{{ route('equipments.destroy', $equipment->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('از حذف این تجهیز مطمئن هستید؟')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>

                                    {{-- Modal ویرایش --}}
                                    <div class="modal fade" id="editEquipment{{ $equipment->id }}" tabindex="-1"
                                        aria-hidden="true">

                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">

                                                <form action="{{ route('equipments.update', $equipment->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')

                                                    <div class="modal-header py-2">
                                                        <h6 class="modal-title">ویرایش تجهیز</h6>

                                                        <button type="button" class="btn-close ms-0"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <div class="modal-body">

                                                        <div class="mb-3">
                                                            <label class="form-label small">نام تجهیز</label>

                                                            <input type="text" name="name"
                                                                class="form-control form-control-sm"
                                                                value="{{ $equipment->name }}" required>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label small">توضیحات</label>

                                                            <textarea name="description" class="form-control form-control-sm" rows="2">{{ $equipment->description }}</textarea>
                                                        </div>

                                                        <div class="mb-2">
                                                            <label class="form-label small">
                                                                آرایشگرهای استفاده‌کننده
                                                            </label>

                                                            <select name="users[]" class="form-select form-select-sm"
                                                                multiple>

                                                                @foreach ($operators as $operator)
                                                                    <option value="{{ $operator->id }}"
                                                                        @selected($equipment->users->contains('id', $operator->id))>
                                                                        {{ $operator->name }}
                                                                    </option>
                                                                @endforeach

                                                            </select>

                                                            <small class="text-muted">
                                                                برای انتخاب چند آرایشگر از Ctrl استفاده کنید.
                                                            </small>
                                                        </div>

                                                    </div>

                                                    <div class="modal-footer py-2">
                                                        <button type="button" class="btn btn-light btn-sm"
                                                            data-bs-dismiss="modal">
                                                            انصراف
                                                        </button>

                                                        <button type="submit" class="btn btn-primary btn-sm">
                                                            ذخیره تغییرات
                                                        </button>
                                                    </div>

                                                </form>

                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fa-solid fa-toolbox fs-3 mb-2"></i>
                        <p class="small mb-0">هنوز تجهیزی ثبت نشده است.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection