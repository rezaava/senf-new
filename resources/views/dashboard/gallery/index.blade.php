@extends('dashboard.layout.master')
@section('onvan')
گالری تصاویر سالن
@endsection
@section('title')
    <title>گالری تصاویر سالن</title>
@endsection

@section('body')
    <div class="col px-3">
        @if (session('success'))
            <div class="alert alert-success rounded-4">{{ session('success') }}</div>
        @endif
        @if (session('fail'))
            <div class="alert alert-danger rounded-4">{{ session('fail') }}</div>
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

        <!-- بخش عکس سالن -->
        <div class="row g-0 mt-4 p-3 rounded-4 shadow bg-white pb-3">
            <h5 class="mb-3">عکس‌های سالن</h5>

            @if ($salonPhotos->count() > 0)
                <div class="d-flex flex-wrap gap-3 mb-3">
                    @foreach ($salonPhotos as $item)
                        <div class="position-relative" style="width: 120px;">
                            <img src="{{ asset($item->path) }}" class="w-100 rounded-3"
                                style="height: 120px; object-fit: cover;">
                            <form action="{{ route('organ.gallery.destroy', $item->id) }}" method="POST"
                                onsubmit="return confirm('آیا از حذف این عکس مطمئن هستید؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="btn btn-danger btn-sm position-absolute top-0 end-0 rounded-circle"
                                    style="padding: 2px 7px;">&times;</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted">هنوز عکسی برای سالن اضافه نشده است</p>
            @endif

            <form action="{{ route('organ.gallery.store') }}" method="POST" enctype="multipart/form-data" class="salon-photo-form">
                @csrf
                <input type="hidden" name="gallery_type" value="salon_photo">
                <div class="mb-3">
                    <label class="form-label">افزودن عکس سالن (می‌توانید چند عکس انتخاب کنید)</label>
                    <input type="file" class="form-control" name="images[]" multiple accept="image/*" required>
                </div>
                <button type="submit" class="btn submit-btn rounded-pill px-4">آپلود</button>
            </form>
        </div>

        <!-- بخش نمونه‌کار -->
        <div class="row g-0 mt-4 p-3 rounded-4 shadow bg-white pb-3">
            <h5 class="mb-3">نمونه کارها</h5>

            @if ($portfolioPhotos->count() > 0)
                <div class="d-flex flex-wrap gap-3 mb-3">
                    @foreach ($portfolioPhotos as $item)
                        <div class="position-relative" style="width: 120px;">
                            <img src="{{ asset($item->path) }}" class="w-100 rounded-3"
                                style="height: 120px; object-fit: cover;">
                            <form action="{{ route('organ.gallery.destroy', $item->id) }}" method="POST"
                                onsubmit="return confirm('آیا از حذف این عکس مطمئن هستید؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="btn btn-danger btn-sm position-absolute top-0 end-0 rounded-circle"
                                    style="padding: 2px 7px;">&times;</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted">هنوز نمونه‌کاری اضافه نشده است</p>
            @endif

            <form action="{{ route('organ.gallery.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="gallery_type" value="portfolio">
                <div class="mb-3">
                    <label class="form-label">افزودن نمونه‌کار (می‌توانید چند عکس انتخاب کنید)</label>
                    <input type="file" class="form-control" name="images[]" multiple accept="image/*" required>
                </div>
                <button type="submit" class="btn submit-btn rounded-pill px-4">آپلود</button>
            </form>
        </div>
    </div>
@endsection