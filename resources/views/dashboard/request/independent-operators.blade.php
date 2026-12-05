w@extends('dashboard.layout.master')

@section('title', 'درخواست‌های مستقل آرایشگران')
@section('onvan', 'درخواست‌های مستقل آرایشگران')

@section('body')

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">درخواست‌های آرایشگران بدون انتخاب سالن</h5>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead>
                        <tr>
                            <th>شناسه</th>
                            <th>نام کاربر</th>
                            <th>عنوان درخواست</th>
                            <th>تاریخ ثبت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($users as $item)
                            <tr>
                                <td>{{ $item->id }}</td>

                                <td>
                                    {{ $item->user?->name ?? 'نامشخص' }}
                                </td>

                                <td>
                                    {{ $item->title }}
                                </td>

                                <td>
                                    {{ $item->created_at?->format('Y/m/d') }}
                                </td>

                                <td>
                                    @if($item->status != 3)
                                        <form action="{{ route('request.independent-operators.continue', $item->id) }}"
                                            method="POST" onsubmit="return confirm('وضعیت این درخواست به ادامه بده تغییر کند؟')">

                                            @csrf

                                            <button type="submit" class="btn btn-sm btn-success">
                                                ادامه بده
                                            </button>
                                        </form>
                                    @else
                                        <span class="badge bg-success">
                                            ادامه داده شده
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    درخواستی ثبت نشده است.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection