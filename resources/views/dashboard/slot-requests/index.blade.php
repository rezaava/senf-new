@extends('dashboard.layout.master')
@php
    use Morilog\Jalali\Jalalian;
@endphp
@section('onvan')
درخواست‌های رزرو
@endsection
@section('title')
    <title>درخواست‌های رزرو</title>
@endsection

@section('body')
    <div class="col px-3">
        <div class="row g-0 mt-4 p-3 rounded-4 shadow bg-white pb-3">
            <h5 class="mb-1">درخواست‌های رزرو</h5>
            <p class="text-muted small mb-3">
                درخواست مشتریان برای ساعت‌هایی که رزرو شده بودند.
            </p>

            {{-- فیلتر وضعیت --}}
            @php
                $tabs = [
                    ['key' => null, 'label' => 'همه', 'count' => $counts->sum()],
                    ['key' => 0,    'label' => 'در انتظار', 'count' => $counts[0] ?? 0],
                    ['key' => 1,    'label' => 'تایید شده', 'count' => $counts[1] ?? 0],
                    ['key' => 2,    'label' => 'رد شده', 'count' => $counts[2] ?? 0],
                ];
            @endphp
            <ul class="nav nav-pills mb-3 gap-2">
                @foreach ($tabs as $tab)
                    <li class="nav-item">
                        <a class="nav-link py-1 {{ $status === $tab['key'] ? 'active' : '' }}"
                            href="{{ route('slot-requests.index', $tab['key'] === null ? [] : ['status' => $tab['key']]) }}">
                            {{ $tab['label'] }}
                            <span class="badge bg-light text-dark">{{ $tab['count'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="table-responsive">
                <table class="table text-center align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>مشتری</th>
                            <th>خدمت</th>
                            <th>آرایشگر</th>
                            <th>ساعت درخواستی</th>
                            <th>توضیح مشتری</th>
                            <th>ثبت درخواست</th>
                            <th>وضعیت</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($slotRequests as $sr)
                            <tr>
                                <td>{{ $slotRequests->firstItem() + $loop->index }}</td>
                                <td>
                                    {{ $sr->user?->name ?: '-' }}
                                    <br>
                                    <small class="text-muted" dir="ltr">{{ $sr->user?->mobile }}</small>
                                </td>
                                <td>{{ $sr->organService?->service?->name ?? '-' }}</td>
                                <td>{{ $sr->operator?->name ?: ($sr->operator?->mobile ?? '-') }}</td>
                                <td>
                                    {{ Jalalian::fromCarbon($sr->start_at)->format('Y/m/d') }}
                                    <br>
                                    <small class="text-muted">
                                        {{ $sr->start_at->format('H:i') }} تا {{ $sr->end_at->format('H:i') }}
                                    </small>
                                    @if ($sr->start_at->isPast())
                                        <br><small class="text-danger">گذشته</small>
                                    @endif
                                </td>
                                <td style="max-width: 260px; white-space: normal; text-align: right;">
                                    {!! nl2br(e($sr->description)) !!}
                                </td>
                                <td>
                                    {{ Jalalian::fromCarbon($sr->created_at)->format('Y/m/d H:i') }}
                                </td>
                                <td>
                                    @switch($sr->status)
                                        @case(\App\Models\SlotRequest::STATUS_APPROVED)
                                            <span class="badge bg-success">تایید شده</span>
                                        @break
                                        @case(\App\Models\SlotRequest::STATUS_REJECTED)
                                            <span class="badge bg-secondary">رد شده</span>
                                        @break
                                        @default
                                            <span class="badge bg-warning text-dark">در انتظار</span>
                                    @endswitch
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-muted py-4">درخواستی ثبت نشده است</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-2">
                {{ $slotRequests->links() }}
            </div>
        </div>
    </div>
@endsection