@extends('dashboard.layout.master')
@section('onvan')
رزومه من
@endsection
@section('title')
    <title>رزومه من</title>
@endsection

@section('body')
    <div class="col px-3">
        @if (session('success'))
            <div class="alert alert-success rounded-4 mt-3">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger rounded-4 mt-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-0 mt-4 p-3 rounded-4 shadow bg-white pb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">رزومه من</h5>
                <a href="{{ route('operator.show', $user) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                    مشاهده صفحه‌ی عمومی
                </a>
            </div>

            <form action="{{ route('operator.profile.update') }}" method="POST" enctype="multipart/form-data"
                id="resumeForm">
                @csrf

                <div class="mb-3">
                    <label for="bio" class="form-label">درباره من</label>
                    <textarea name="bio" id="bio" rows="6" maxlength="2000" class="form-control"
                        placeholder="سابقه‌ی کاری، تخصص‌ها، دوره‌هایی که گذرانده‌اید و ...">{{ old('bio', $user->bio) }}</textarea>
                    <div class="text-muted small mt-1 text-start" dir="ltr"><span id="bioCount">0</span> / 2000</div>
                </div>

                <div class="mb-3">
                    <label for="media" class="form-label">افزودن عکس و ویدیو</label>
                    <input type="file" class="form-control" id="media" name="media[]" multiple
                        accept="image/jpeg,image/png,image/webp,video/mp4,video/webm,video/quicktime">
                    <div class="form-text">
                        عکس تا ۵ مگابایت و ویدیو تا ۵۰ مگابایت. هر بار حداکثر ۱۰ فایل، و در کل حداکثر {{ $max }} فایل.
                    </div>
                    <ul id="fileList" class="list-unstyled small mt-2 mb-0"></ul>
                </div>

                <button type="submit" class="btn btn-primary rounded-pill px-4" id="saveBtn">ذخیره</button>
            </form>
        </div>

        <div class="row g-0 mt-4 p-3 rounded-4 shadow bg-white pb-3 mb-4">
            <h6 class="mb-3">فایل‌های من <small class="text-muted">({{ $media->count() }} از {{ $max }})</small></h6>

            @if ($media->isEmpty())
                <p class="text-muted mb-0">هنوز عکس یا ویدیویی اضافه نکرده‌اید.</p>
            @else
                <div class="d-flex flex-wrap gap-3">
                    @foreach ($media as $item)
                        <div class="position-relative" style="width: 120px;">
                            <a href="{{ asset($item->path) }}" target="_blank" class="d-block">
                                @if ($item->type === 'video')
                                    <video src="{{ asset($item->path) }}#t=0.1" preload="metadata" muted playsinline
                                        class="w-100 rounded-3" style="height: 120px; object-fit: cover; background: #000;"></video>
                                    <span class="position-absolute top-50 start-50 translate-middle text-white fs-3"
                                        style="pointer-events: none;">▶</span>
                                @else
                                    <img src="{{ asset($item->path) }}" class="w-100 rounded-3" loading="lazy"
                                        style="height: 120px; object-fit: cover;" alt="">
                                @endif
                            </a>
                            <form action="{{ route('operator.profile.media.destroy', $item->id) }}" method="POST"
                                onsubmit="return confirm('این فایل حذف شود؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="btn btn-danger btn-sm position-absolute top-0 end-0 rounded-circle"
                                    style="padding: 2px 7px;">&times;</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <script>
        (function () {
            const bio = document.getElementById('bio');
            const bioCount = document.getElementById('bioCount');
            const input = document.getElementById('media');
            const list = document.getElementById('fileList');
            const form = document.getElementById('resumeForm');
            const saveBtn = document.getElementById('saveBtn');

            const IMG_MAX = 5 * 1024 * 1024;
            const VID_MAX = 50 * 1024 * 1024;
            const COUNT_MAX = 10;
            let valid = true;

            const updateCount = () => { bioCount.textContent = bio.value.length; };
            bio.addEventListener('input', updateCount);
            updateCount();

            input.addEventListener('change', function () {
                list.innerHTML = '';
                valid = true;
                const files = Array.from(input.files);

                if (files.length > COUNT_MAX) {
                    valid = false;
                    const li = document.createElement('li');
                    li.className = 'text-danger';
                    li.textContent = 'حداکثر ' + COUNT_MAX + ' فایل در هر بار آپلود مجاز است.';
                    list.appendChild(li);
                }

                files.forEach(function (f) {
                    const isVideo = f.type.startsWith('video/');
                    const tooBig = f.size > (isVideo ? VID_MAX : IMG_MAX);
                    if (tooBig) valid = false;

                    const li = document.createElement('li');
                    li.className = tooBig ? 'text-danger' : 'text-muted';
                    li.textContent = (isVideo ? '🎬 ' : '🖼 ') + f.name + ' (' + (f.size / 1048576).toFixed(1) + ' MB)'
                        + (tooBig ? ' — بیش از حد مجاز' : '');
                    list.appendChild(li);
                });

                saveBtn.disabled = !valid;
            });

            form.addEventListener('submit', function () {
                if (!valid) return;
                saveBtn.disabled = true;
                saveBtn.textContent = 'در حال ارسال...';
            });
        })();
    </script>
@endsection