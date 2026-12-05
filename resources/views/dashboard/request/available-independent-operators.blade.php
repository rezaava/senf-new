@extends('dashboard.layout.master')

@section('title', 'درخواست‌های آرایشگران مستقل')
@section('onvan', 'درخواست‌های آرایشگران مستقل')

@section('body')

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">درخواست‌های قابل بررسی</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead>
                        <tr>
                            <th>شناسه</th>
                            <th>نام آرایشگر</th>
                            <th>عنوان درخواست</th>
                            <th>تاریخ ثبت</th>
                            <th>وضعیت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($requests as $item)
                            <tr>
                                <td>{{ $item->id }}</td>

                                <td>
                                    {{ $item->user?->name ?? 'نامشخص' }}
                                </td>

                                <td>{{ $item->title }}</td>

                                <td>
                                    {{ $item->created_at?->format('Y/m/d') }}
                                </td>

                                <td>
                                    <span class="badge bg-success">
                                        مجاز به ادامه
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('manager.independent-operators.show', $item->id) }}"
                                        class="btn btn-sm btn-primary">
                                        <i class="fa-solid fa-eye ms-1"></i>
                                        مشاهده جزئیات
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    در حال حاضر درخواست قابل بررسی وجود ندارد.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $requests->links() }}
            </div>

        </div>
    </div>

@endsection