@extends('dashboard.layout.master')
@section('onvan')
درخواست‌های مشاوره
@endsection
@section('title')
    <title>درخواست‌های مشاوره</title>
@endsection

@section('body')
    <div class="col px-3">
        @if (session('fail'))
            <div class="alert alert-danger rounded-4">{{ session('fail') }}</div>
        @endif

        <div class="row g-0 mt-4 p-3 rounded-4 shadow bg-white pb-3">
            <h5 class="mb-3">درخواست‌های مشاوره</h5>

            <div class="table-responsive">
                <table class="table text-center align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>مشتری</th>
                            <th>خدمت</th>
                            <th>توضیحات</th>
                            <th>رسانه</th>
                            <th>تاریخ</th>
                            <th>وضعیت</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($consultations as $key => $consultation)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>
                                    {{ $consultation->user->name ?? '-' }}
                                    <br>
                                    <small class="text-muted">{{ $consultation->user->mobile ?? '' }}</small>
                                </td>
                                <td>{{ $consultation->organService->service->name ?? '-' }}</td>
                                <td style="max-width: 250px; white-space: normal;">
                                    {{ \Illuminate\Support\Str::limit($consultation->description, 80) }}
                                </td>
                                <td>
                                    @if ($consultation->image)
                                        <a href="{{ asset($consultation->image) }}" target="_blank" class="btn btn-sm btn-outline-secondary mb-1">
                                            <i class="bi bi-image"></i> عکس
                                        </a>
                                    @endif
                                    @if ($consultation->video)
                                        <a href="{{ asset($consultation->video) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-camera-video"></i> ویدیو
                                        </a>
                                    @endif
                                    @if (!$consultation->image && !$consultation->video)
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ \Morilog\Jalali\Jalalian::fromCarbon($consultation->created_at)->format('Y/m/d H:i') }}</td>
                                <td>
                                    @switch($consultation->status)
                                        @case('pending')
                                            <span class="badge bg-warning text-dark">در انتظار</span>
                                        @break
                                        @case('answered')
                                            <span class="badge bg-success">پاسخ داده شده</span>
                                        @break
                                        @case('closed')
                                            <span class="badge bg-secondary">بسته شده</span>
                                        @break
                                    @endswitch
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">هنوز درخواست مشاوره‌ای ثبت نشده است</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection