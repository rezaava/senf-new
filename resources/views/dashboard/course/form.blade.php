@extends('dashboard.layout.master')

@section('onvan')
    {{ isset($course) ? 'ویرایش دوره' : 'افزودن دوره جدید' }}
@endsection

@section('title-small')
    <span class="text-muted">مدیریت دوره‌های آموزشی</span>
@endsection

@section('main')
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form
                action="{{ isset($course) ? route('course.editPost', $course->id) : route('course.newPost') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="mb-4">
                    <label class="form-label">عنوان دوره</label>
                    <input
                        type="text"
                        name="title"
                        class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $course->title ?? '') }}"
                        placeholder="عنوان دوره را وارد کنید">

                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">فایل فیلم آموزشی</label>
                    <input
                        type="file"
                        name="film"
                        accept="video/mp4,video/webm,video/quicktime,video/x-msvideo,video/x-matroska"
                        class="form-control @error('film') is-invalid @enderror">

                    @error('film')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if(isset($course) && $course->film)
                        <div class="mt-3">
                            <label class="form-label">فیلم فعلی:</label>
                            <video controls class="w-100 rounded"
                                style="max-height: 350px; background: #000;">
                                <source src="{{ asset($course->film) }}">
                            </video>
                        </div>
                        <small class="text-muted d-block mt-2">
                            در صورت انتخاب فیلم جدید، فیلم قبلی جایگزین می‌شود.
                        </small>
                    @endif
                </div>

                <div class="mb-4">
                    <label class="form-label">توضیحات دوره</label>
                    <textarea
                        name="desc"
                        rows="7"
                        class="form-control @error('desc') is-invalid @enderror"
                        placeholder="توضیحات دوره را وارد کنید">{{ old('desc', $course->desc ?? '') }}</textarea>

                    @error('desc')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save ms-1"></i>
                        {{ isset($course) ? 'ذخیره تغییرات' : 'ثبت دوره' }}
                    </button>

                    <a href="{{ route('course.list') }}" class="btn btn-light px-4">
                        بازگشت
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection