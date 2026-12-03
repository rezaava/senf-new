@extends('dashboard.layout.master')

@section('body')
    <div class="container-fluid py-2">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="mb-0">هزینه‌های جاری سالن</h5>
                <small class="text-muted">{{ $organ->name }}</small>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success py-2 mb-3">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2 mb-3">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body py-3 d-flex align-items-center justify-content-between">
                <span class="text-muted small">مجموع هزینه‌های ثبت‌شده</span>
                <h5 class="mb-0">
                    {{ number_format($totalExpenses) }}
                    <small class="text-muted fs-6">تومان</small>
                </h5>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white py-2">
                <h6 class="mb-0 small">ثبت هزینه جدید</h6>
            </div>

            <div class="card-body py-3">
                <form action="{{ route('expenses.store') }}" method="POST">
                    @csrf

                    <div class="row g-2 align-items-end">

                        <div class="col-md-5">
                            <label class="form-label small mb-1">نام هزینه</label>
                            <input type="text"
                                name="title"
                                class="form-control form-control-sm"
                                value="{{ old('title') }}"
                                placeholder="مثلاً قبض برق، خرید مواد و..."
                                required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small mb-1">مبلغ (تومان)</label>
                            <input type="number"
                                name="amount"
                                class="form-control form-control-sm"
                                value="{{ old('amount') }}"
                                min="1"
                                placeholder="مبلغ هزینه"
                                required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label small mb-1">تاریخ هزینه</label>
                            <input type="date"
                                name="expense_date"
                                class="form-control form-control-sm"
                                value="{{ old('expense_date', now()->format('Y-m-d')) }}"
                                required>
                        </div>

                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary btn-sm w-100">
                                <i class="fa-solid fa-plus ms-1"></i>
                                ثبت هزینه
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 small">سوابق هزینه‌ها</h6>
                <span class="badge bg-light text-dark">{{ $expenses->total() }} مورد</span>
            </div>

            <div class="card-body p-0">

                @if ($expenses->count())
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th class="px-3">ردیف</th>
                                    <th>نام هزینه</th>
                                    <th>مبلغ</th>
                                    <th>تاریخ</th>
                                    <th>ثبت‌کننده</th>
                                    <th class="text-center">عملیات</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($expenses as $expense)
                                    <tr>
                                        <td class="px-3">
                                            {{ $loop->iteration + ($expenses->currentPage() - 1) * $expenses->perPage() }}
                                        </td>

                                        <td>{{ $expense->title }}</td>

                                        <td class="fw-semibold">
                                            {{ number_format($expense->amount) }}
                                            <small class="text-muted">تومان</small>
                                        </td>

                                        <td>
                                            {{ \Morilog\Jalali\Jalalian::fromCarbon($expense->expense_date)->format('Y/m/d') }}
                                        </td>

                                        <td>{{ $expense->user->name ?? '-' }}</td>

                                        <td class="text-center">
                                            <form action="{{ route('expenses.destroy', $expense->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('از حذف این هزینه مطمئن هستید؟')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-outline-danger py-0">
                                                    <i class="fa-solid fa-trash"></i>
                                                    حذف
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                    <div class="p-2">
                        {{ $expenses->links() }}
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fa-solid fa-receipt fs-3 mb-2"></i>
                        <p class="small mb-0">هنوز هزینه‌ای ثبت نشده است.</p>
                    </div>
                @endif

            </div>
        </div>

    </div>
@endsection