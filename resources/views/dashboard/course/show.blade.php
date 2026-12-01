@extends('dashboard.layout.master')

@section('onvan')
    {{ $course->title }}
@endsection

@section('title-small')
    <span class="text-muted">مشاهده دوره آموزشی</span>
@endsection

@section('main')
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 style="font-family: dana-lg">{{ $course->title }}</h4>

                @if(Auth::user()->hasRole('admin'))
                    <a href="{{ route('course.edit', $course->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit ms-1"></i>
                        ویرایش دوره
                    </a>
                @endif
            </div>

            @if($course->film)
                <div class="mb-5">
                    <h5 class="mb-3">فیلم آموزشی</h5>

                    <video controls class="w-100 rounded"
                        style="max-height: 550px; background: #000;">
                        <source src="{{ asset($course->film) }}">
                        مرورگر شما از پخش ویدیو پشتیبانی نمی‌کند.
                    </video>
                </div>
            @endif

            <div>
                <h5 class="mb-3">توضیحات دوره</h5>

                <div class="text-muted" style="line-height: 2.5; white-space: pre-line;">
                    {{ $course->desc }}
                </div>
            </div>

            <hr class="my-4">

            <a href="{{ route('course.list') }}" class="btn btn-light">
                <i class="fas fa-arrow-right ms-1"></i>
                بازگشت به دوره‌ها
            </a>

        </div>
    </div>
</div>
@endsection