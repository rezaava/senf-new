@extends('dashboard.layout.master')
@section('onvan')
انتخاب خدمت جدید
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
                <h5 class="mb-0">انتخاب خدمت جدید</h5>
                <a href="/dashboard/services" class="btn btn-outline-danger">انصراف</a>
            </div>

            <form action="{{ route('service.store') }}" class="px-4 mt-4" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="service_id" class="form-label">انتخاب خدمت از کاتالوگ <span class="text-danger">*</span> :</label>
                    <select name="service_id" id="service_id" class="form-select">
                        <option value="">انتخاب کنید</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                {{ $service->name }} ({{ $service->category->name ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                    @error('service_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="price" class="form-label">قیمت <span class="text-danger">*</span> :</label>
                            <input type="number" class="form-control" id="price" placeholder="قیمت خدمت" name="price"
                                value="{{ old('price') }}">
                            @error('price')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="price_max" class="form-label">سقف قیمت :</label>
                            <input type="number" class="form-control" id="price_max" placeholder="سقف قیمت خدمت" name="price_max"
                                value="{{ old('price_max') }}">
                            @error('price_max')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">توضیحات :</label>
                    <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="images" class="form-label">تصاویر خدمت (می‌توانید چند عکس انتخاب کنید) :</label>
                    <input type="file" class="form-control" id="images" accept="image/*" multiple>
                    @error('images')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                    @error('images.*')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                    <div id="imagePreviewContainer" class="d-flex flex-wrap gap-3 mt-3"></div>
                </div>

                <div class="d-flex justify-content-center mt-4">
                    <button type="submit" class="btn submit-btn w-25 border border-3 border-dark align-middle rounded-pill shadow">ذخیره</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const imageInput = document.getElementById('images');
        const previewContainer = document.getElementById('imagePreviewContainer');
        const form = imageInput.closest('form');

        let selectedFiles = [];

        imageInput.addEventListener('change', function () {
            selectedFiles = selectedFiles.concat(Array.from(this.files));
            renderPreview();
            imageInput.value = '';
        });

        function renderPreview() {
            previewContainer.innerHTML = '';

            selectedFiles.forEach(function (file, index) {
                const reader = new FileReader();

                reader.onload = function (e) {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'position-relative';
                    wrapper.style.width = '100px';

                    wrapper.innerHTML = `
                        <img src="${e.target.result}" class="w-100 rounded-3" style="height: 100px; object-fit: cover;">
                        <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 rounded-circle remove-preview-btn"
                            style="padding: 2px 7px;" data-index="${index}">&times;</button>
                    `;

                    previewContainer.appendChild(wrapper);
                };

                reader.readAsDataURL(file);
            });
        }

        previewContainer.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-preview-btn')) {
                const index = parseInt(e.target.dataset.index);
                selectedFiles.splice(index, 1);
                renderPreview();
            }
        });

        form.addEventListener('submit', function () {
            const dataTransfer = new DataTransfer();
            selectedFiles.forEach(file => dataTransfer.items.add(file));
            imageInput.files = dataTransfer.files;
            imageInput.name = 'images[]';
        });
    });
</script>
@endsection