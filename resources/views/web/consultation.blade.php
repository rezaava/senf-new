@extends('web.layouts.master')
@section('head')
    <style>
        .consultation-card {
            background: #fff;
            border-radius: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 1.5rem 1.25rem;
        }

        .consultation-card .form-control {
            border-radius: 0.9rem;
            border: 1px solid #e6d6d5;
            padding: 0.6rem 1rem;
        }

        .consultation-card .form-control:focus {
            border-color: #C79493;
            box-shadow: 0 0 0 0.2rem rgba(199, 148, 147, 0.25);
        }

        .consultation-submit-btn {
            background-color: #C79493;
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: 0.7rem 0;
            font-weight: 600;
        }

        .consultation-submit-btn:hover {
            background-color: #b57f7e;
            color: #fff;
        }

        .contact-alt-box {
            background: #FBF5F4;
            border-radius: 1rem;
            padding: 1rem 1.25rem;
            margin-top: 1.5rem;
            text-align: center;
        }

        .contact-alt-box p {
            color: #888;
            font-size: 0.85rem;
            margin-bottom: 0.75rem;
        }

        .contact-alt-buttons {
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .contact-alt-buttons a {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 0.5rem 1.2rem;
            border-radius: 50px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .contact-phone-btn {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .contact-telegram-btn {
            background: #e3f2fd;
            color: #0288d1;
        }
        .organ-note-box {
    background: #FBF5F4;
    border-right: 3px solid #C79493;
    border-radius: 0.9rem;
    padding: 1rem 1.1rem;
    font-size: 0.88rem;
    color: #6b5756;
    line-height: 1.8;
}
    </style>
@endsection

@section('content')
<div class="container py-3">

    @if (session('success'))
        <div class="alert alert-success rounded-4">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger rounded-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="consultation-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">درخواست مشاوره رایگان</h5>
        <a href="{{ route('service', ['organService' => $organService]) }}" class="btn btn-sm btn-outline-secondary">بازگشت</a>
    </div>

    <!-- متن توضیحی از سمت سالن -->
    <div class="organ-note-box mb-4">
        <div class="d-flex align-items-start gap-2">
            <i class="bi bi-info-circle-fill" style="color: #C79493; font-size: 1.2rem;"></i>
            <p class="mb-0">
                برای دریافت مشاوره‌ی دقیق‌تر، لطفاً توضیحات کامل و در صورت امکان یک عکس از وضعیت فعلی خود ارسال کنید
                تا کارشناسان سالن «{{ $organService->organ->name }}» بتوانند بهترین راهنمایی را به شما ارائه دهند.
            </p>
        </div>
    </div>

    <p class="text-muted mb-4">
        مشاوره برای خدمت «{{ $organService->service->name }}» در سالن «{{ $organService->organ->name }}»
    </p>

    <form action="{{ route('consultation.store', $organService) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="description" class="form-label">توضیحات شما</label>
            <textarea name="description" id="description" rows="5" class="form-control"
                placeholder="سوال یا توضیح خود را بنویسید">{{ old('description') }}</textarea>
        </div>

    <!-- عکس -->
<div class="mb-4">

<label class="form-label">عکس (اختیاری)</label>

<div class="d-flex gap-2 mb-2">

    <button type="button"
            class="btn btn-outline-secondary flex-grow-1"
            id="cameraImageBtn">
        <i class="bi bi-camera-fill"></i>
        گرفتن عکس
    </button>

    <button type="button"
            class="btn btn-outline-secondary flex-grow-1"
            id="galleryImageBtn">
        <i class="bi bi-images"></i>
        انتخاب عکس
    </button>

</div>

<!-- دوربین عکس -->
<input type="file"
       id="cameraImageInput"
       name="image"
       accept="image/*"
       capture="environment"
       class="d-none">

<!-- گالری عکس -->
<input type="file"
       id="galleryImageInput"
       accept="image/*"
       class="d-none">

<!-- پیش نمایش عکس -->
<div id="imagePreviewBox" class="mt-2 d-none">

    <div class="position-relative d-inline-block">

        <img id="imagePreview"
             src=""
             class="rounded-3"
             style="width:120px;height:120px;object-fit:cover;">

        <button type="button"
                id="removeImageBtn"
                class="btn btn-danger btn-sm position-absolute top-0 end-0 rounded-circle"
                style="padding:2px 7px;">
            &times;
        </button>

    </div>

</div>

</div>


<!-- ویدیو -->
<div class="mb-3">

<label class="form-label">ویدیو (اختیاری)</label>

<div class="d-flex gap-2 mb-2">

    <button type="button"
            class="btn btn-outline-secondary flex-grow-1"
            id="cameraVideoBtn">
        <i class="bi bi-camera-video-fill"></i>
        ضبط ویدیو
    </button>

    <button type="button"
            class="btn btn-outline-secondary flex-grow-1"
            id="galleryVideoBtn">
        <i class="bi bi-film"></i>
        انتخاب ویدیو
    </button>

</div>

<!-- دوربین ویدیو -->
<input type="file"
       id="cameraVideoInput"
       name="video"
       accept="video/*"
       capture="environment"
       class="d-none">

<!-- گالری ویدیو -->
<input type="file"
       id="galleryVideoInput"
       accept="video/*"
       class="d-none">

<!-- پیش نمایش ویدیو -->
<div id="videoPreviewBox" class="mt-2 d-none">

    <div class="position-relative d-inline-block">

        <video id="videoPreview"
               controls
               class="rounded-3"
               style="width:250px;max-width:100%;height:160px;object-fit:cover;">
        </video>

        <button type="button"
                id="removeVideoBtn"
                class="btn btn-danger btn-sm position-absolute top-0 end-0 rounded-circle"
                style="padding:2px 7px;">
            &times;
        </button>

    </div>

</div>

</div>

            <div class="d-flex justify-content-center mt-4">
                <button type="submit" class="btn consultation-submit-btn w-50">ارسال درخواست</button>
            </div>
        </form>

        @if ($organService->organ->mobile || $organService->organ->telegram)
            <div class="contact-alt-box">
                <p>یا مستقیم از این راه‌ها در تماس باشید</p>
                <div class="contact-alt-buttons">
                    @if ($organService->organ->mobile)
                        <a href="tel:{{ $organService->organ->mobile }}" class="contact-phone-btn">
                            <i class="bi bi-telephone-fill"></i> تماس تلفنی
                        </a>
                    @endif
                    @if ($organService->organ->telegram)
                        <a href="https://t.me/{{ ltrim($organService->organ->telegram, '@') }}" target="_blank" class="contact-telegram-btn">
                            <i class="bi bi-telegram"></i> تلگرام
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // =========================
    // عکس
    // =========================

    const cameraImageBtn = document.getElementById('cameraImageBtn');
    const galleryImageBtn = document.getElementById('galleryImageBtn');

    const cameraImageInput = document.getElementById('cameraImageInput');
    const galleryImageInput = document.getElementById('galleryImageInput');

    const imagePreviewBox = document.getElementById('imagePreviewBox');
    const imagePreview = document.getElementById('imagePreview');
    const removeImageBtn = document.getElementById('removeImageBtn');


    cameraImageBtn.addEventListener('click', function () {
        cameraImageInput.click();
    });

    galleryImageBtn.addEventListener('click', function () {
        galleryImageInput.click();
    });


    function handleImage(file) {

        if (!file) {
            return;
        }

        // فایل انتخاب‌شده را داخل input اصلی قرار می‌دهیم
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        cameraImageInput.files = dataTransfer.files;

        const reader = new FileReader();

        reader.onload = function (e) {

            imagePreview.src = e.target.result;

            imagePreviewBox.classList.remove('d-none');

        };

        reader.readAsDataURL(file);
    }


    cameraImageInput.addEventListener('change', function () {

        handleImage(this.files[0]);

    });


    galleryImageInput.addEventListener('change', function () {

        handleImage(this.files[0]);

    });


    removeImageBtn.addEventListener('click', function () {

        cameraImageInput.value = '';
        galleryImageInput.value = '';

        imagePreview.src = '';

        imagePreviewBox.classList.add('d-none');

    });


    // =========================
    // ویدیو
    // =========================

    const cameraVideoBtn = document.getElementById('cameraVideoBtn');
    const galleryVideoBtn = document.getElementById('galleryVideoBtn');

    const cameraVideoInput = document.getElementById('cameraVideoInput');
    const galleryVideoInput = document.getElementById('galleryVideoInput');

    const videoPreviewBox = document.getElementById('videoPreviewBox');
    const videoPreview = document.getElementById('videoPreview');
    const removeVideoBtn = document.getElementById('removeVideoBtn');


    cameraVideoBtn.addEventListener('click', function () {

        cameraVideoInput.click();

    });


    galleryVideoBtn.addEventListener('click', function () {

        galleryVideoInput.click();

    });


    function handleVideo(file) {

        if (!file) {
            return;
        }

        // فایل انتخاب‌شده را داخل input اصلی قرار می‌دهیم
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        cameraVideoInput.files = dataTransfer.files;

        // ساخت آدرس موقت برای نمایش ویدیو
        const videoUrl = URL.createObjectURL(file);

        videoPreview.src = videoUrl;

        videoPreviewBox.classList.remove('d-none');

    }


    cameraVideoInput.addEventListener('change', function () {

        handleVideo(this.files[0]);

    });


    galleryVideoInput.addEventListener('change', function () {

        handleVideo(this.files[0]);

    });


    removeVideoBtn.addEventListener('click', function () {

        cameraVideoInput.value = '';
        galleryVideoInput.value = '';

        videoPreview.pause();
        videoPreview.src = '';

        videoPreviewBox.classList.add('d-none');

    });

});
</script>
@endsection