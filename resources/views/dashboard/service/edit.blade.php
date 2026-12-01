@extends('dashboard.layout.master')
@section('onvan')
ویرایش خدمت
@endsection

@section('body')
    <div class="col px-3">
        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <div class="row g-0 mt-4 p-3 rounded-4 shadow bg-white pb-3">
            <div class="d-flex justify-content-between align-items-center mt-2 mb-3">
                <h5 class="mb-0">ویرایش خدمت: {{ $organService->service->name }}</h5>
                <a href="/dashboard/services" class="btn btn-outline-danger">انصراف</a>
            </div>

            <form action="{{ route('service.update', $organService->id) }}" class="px-4 mt-4" method="POST"
                enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="price" class="form-label">قیمت <span class="text-danger">*</span> :</label>
                            <input type="number" class="form-control" id="price" name="price"
                                value="{{ old('price', $organService->price) }}">
                            @error('price')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="price_max" class="form-label">سقف قیمت :</label>
                            <input type="number" class="form-control" id="price_max" name="price_max"
                                value="{{ old('price_max', $organService->price_max) }}">
                            @error('price_max')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">توضیحات :</label>
                    <textarea name="description" id="description" class="form-control">{{ old('description', $organService->description) }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                @if ($organService->gallery->count() > 0)
                    <div class="mb-3">
                        <label class="form-label">تصاویر فعلی :</label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach ($organService->gallery as $item)
                                <div class="position-relative" style="width: 100px;">
                                    <img src="{{ asset($item->path) }}" alt="عکس خدمت"
                                        class="w-100 rounded-3" style="height: 100px; object-fit: cover;">
                                    <button type="button"
                                        class="btn btn-danger btn-sm position-absolute top-0 end-0 rounded-circle delete-image-btn"
                                        style="padding: 2px 7px;"
                                        data-url="{{ route('service.image.delete', $item->id) }}">
                                        &times;
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="mb-3">
                    <label for="images" class="form-label">افزودن تصاویر جدید :</label>
                    <input type="file" class="form-control" id="images" name="images[]" multiple accept="image/*">
                    @error('images')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                    @error('images.*')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex justify-content-center mt-4">
                    <button type="submit" class="btn submit-btn w-25 border border-3 border-dark align-middle rounded-pill shadow">ویرایش</button>
                </div>
            </form>
        </div>
    </div>

    <form id="deleteImageForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('.delete-image-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!confirm('آیا از حذف این عکس مطمئن هستید؟')) return;

            const form = document.getElementById('deleteImageForm');
            form.action = this.dataset.url;
            form.submit();
        });
    });
</script>
@endsection