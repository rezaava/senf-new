@extends('web.layouts.master')

@section('title', 'درخواست‌های همکاری')
@section('onvan', 'درخواست‌های همکاری')

@section('body')

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">درخواست‌های همکاری سالن‌ها</h5>
        </div>

        <div class="card-body">

            @forelse($requests as $item)

                <div class="border rounded-3 p-3 mb-3">

                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">

                        <div>
                            <h6 class="fw-bold mb-2">
                                {{ $item->organ->name ?? 'سالن نامشخص' }}
                            </h6>

                            <div class="text-muted small mb-2">
                                ارسال‌کننده:
                                {{ $item->manager->name ?? 'نامشخص' }}
                            </div>

                            <div class="text-muted small">
                                تاریخ ارسال:
                                {{ $item->created_at?->format('Y/m/d - H:i') }}
                            </div>
                        </div>

                        <div>
                            @if($item->status === 'pending_user')
                                <span class="badge bg-warning text-dark">
                                    منتظر پاسخ شما
                                </span>
                            @elseif($item->status === 'approved')
                                <span class="badge bg-success">
                                    همکاری تأیید شده
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    درخواست رد شده
                                </span>
                            @endif
                        </div>

                    </div>

                    @if($item->status === 'pending_user')

                        <hr>

                        <p class="small text-muted">
                            این سالن درخواست همکاری با شما را ارسال کرده است.
                            در صورت تأیید، درخواست همکاری شما نهایی می‌شود.
                        </p>

                        <div class="d-flex flex-wrap gap-2">

                            <form action="{{ route('operator.organ-requests.respond', $item->id) }}"
                                  method="POST">
                                @csrf

                                <input type="hidden" name="response" value="approved">

                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="fa-solid fa-check ms-1"></i>
                                    تأیید همکاری
                                </button>
                            </form>

                            <form action="{{ route('operator.organ-requests.respond', $item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('از رد این درخواست مطمئن هستید؟')">
                                @csrf

                                <input type="hidden" name="response" value="rejected">

                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="fa-solid fa-xmark ms-1"></i>
                                    رد درخواست
                                </button>
                            </form>

                        </div>

                    @elseif($item->status === 'approved')

                        <hr>

                        <div class="text-success small">
                            <i class="fa-solid fa-check-circle ms-1"></i>
                            شما و مدیر سالن هر دو درخواست همکاری را تأیید کرده‌اید.
                        </div>

                    @elseif($item->status === 'rejected')

                        <hr>

                        <div class="text-danger small">
                            این درخواست توسط شما رد شده است.
                        </div>

                    @endif

                </div>

            @empty

                <div class="text-center py-5">
                    <i class="fa-solid fa-inbox text-muted fs-1 mb-3"></i>

                    <p class="text-muted mb-0">
                        در حال حاضر درخواست همکاری ندارید.
                    </p>
                </div>

            @endforelse

            <div class="mt-3">
                {{ $requests->links() }}
            </div>

        </div>
    </div>

@endsection