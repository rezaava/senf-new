@extends('dashboard.layout.master')

@section('onvan')
    مشتریان
@endsection

@section('title')
    <title>مدیریت مشتریان</title>
@endsection

@section('body')
    <div class="col px-3">
        <div class="row g-0 mt-4 p-3 rounded-4 shadow bg-white">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h5 class="mb-0">لیست مشتریان</h5>

                <input
                    type="text"
                    id="customerSearch"
                    class="form-control rounded-3"
                    style="max-width:300px"
                    placeholder="جستجوی مشتری..."
                >
            </div>

            <div class="table-responsive">
                <table class="table text-center align-middle" id="customersTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>نام مشتری</th>
                            <th>شماره موبایل</th>
                            <th>ایمیل</th>
                            <th>تعداد نوبت‌ها</th>
                            <th>آخرین نوبت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($customers as $key => $customer)
                            <tr>
                                <td>{{ $key+1 }}</td>
                                <td>{{ $customer->name ?? '-' }}</td>
                                <td>{{ $customer->mobile ?? '-' }}</td>
                                <td>{{ $customer->email ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ $customer->reservations_count }}
                                    </span>
                                </td>
                                <td>
                                    {{ $customer->last_reservation_at
                                        ? \Morilog\Jalali\Jalalian::fromCarbon(
                                            \Carbon\Carbon::parse($customer->last_reservation_at)
                                        )->format('Y/m/d')
                                        : '-' }}
                                </td>
                                <td>
                                    <a href="{{ route('customers.show', $customer->id) }}"
                                        class="btn btn-sm btn-primary rounded-3">
                                        <i class="fa fa-eye ms-1"></i>
                                        مشاهده نوبت‌ها
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-muted py-4">
                                    هیچ مشتری‌ای ثبت نشده است.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('javaScript')
    <script>
        document.getElementById('customerSearch').addEventListener('input', function () {
            const value = this.value.trim().toLowerCase();

            document.querySelectorAll('#customersTable tbody tr').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
            });
        });
    </script>
@endsection