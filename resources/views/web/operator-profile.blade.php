@extends('web.layouts.master')
@section('head')
    <style>
        .op-back {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
            text-decoration: none;
        }

        .op-avatar {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #fff;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .15);
        }

        .op-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #f7f4f4;
            color: #555;
            border-radius: 20px;
            padding: 4px 12px;
            font-size: 12px;
            text-decoration: none;
        }

        .op-stat {
            text-align: center;
        }

        .op-stat strong {
            display: block;
            font-size: 18px;
        }

        .op-stat small {
            color: #888;
        }

        .sec-head {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
        }

        .sec-head::before {
            content: '';
            width: 5px;
            height: 20px;
            border-radius: 4px;
            background: var(--color-primary);
        }

        .sec-head h6 {
            margin: 0;
            font-weight: 700;
        }

        .about-text {
            line-height: 2;
            color: #555;
            font-size: 14px;
            margin: 0;
        }

        .media-filters {
            display: flex;
            gap: 8px;
            margin-bottom: 12px;
            overflow-x: auto;
        }

        .media-filter-btn {
            border: 1px solid #e3e3e3;
            background: #fff;
            color: #666;
            border-radius: 20px;
            padding: 6px 14px;
            font-size: 13px;
            white-space: nowrap;
        }

        .media-filter-btn.active {
            background: var(--color-primary);
            border-color: var(--color-primary);
            color: #fff;
        }

        .media-filter-btn small {
            opacity: .8;
        }

        .media-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }

        .media-item {
            position: relative;
            aspect-ratio: 1 / 1;
            border-radius: 12px;
            overflow: hidden;
            cursor: pointer;
            background: #f2f2f2;
        }

        .media-item img,
        .media-item video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .media-play {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 30px;
            background: rgba(0, 0, 0, .25);
            pointer-events: none;
        }

        .media-more-btn {
            width: 100%;
            margin-top: 12px;
            padding: 9px;
            border-radius: 12px;
            border: 1px solid var(--color-primary);
            background: #fff;
            color: var(--color-primary);
            font-weight: 600;
        }

        .media-lightbox {
            background: #000;
            position: relative;
            border: 0;
        }

        .media-stage {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 260px;
            max-height: 85vh;
        }

        .media-stage img,
        .media-stage video {
            max-width: 100%;
            max-height: 85vh;
            object-fit: contain;
        }

        .media-close {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 5;
        }

        .media-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 5;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 0;
            background: rgba(255, 255, 255, .2);
            color: #fff;
            font-size: 18px;
        }

        .media-prev {
            right: 10px;
        }

        .media-next {
            left: 10px;
        }

        .media-counter {
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 5;
            color: #fff;
            font-size: 12px;
            background: rgba(0, 0, 0, .5);
            padding: 2px 10px;
            border-radius: 12px;
        }
    </style>
@endsection
@section('content')
    @php
        $imagesCount = $media->where('type', '!=', 'video')->count();
        $videosCount = $media->where('type', 'video')->count();
        $about = trim((string) $operator->bio);
    @endphp

    <div class="container py-3">
        <div class="mb-3">
            <a href="javascript:history.back()" class="op-back" aria-label="بازگشت"><i class="bi bi-arrow-right"></i></a>
        </div>

        {{-- معرفی --}}
        <div class="card shadow-sm rounded-4 p-3 mb-4">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset($operator->image ?? 'files/no-image.png') }}" class="op-avatar"
                    alt="{{ $operator->name }}">
                <div class="flex-grow-1">
                    <h5 class="fw-bold m-0 mb-1">{{ $operator->name ?: 'آرایشگر' }}</h5>
                    <small class="text-muted">آرایشگر</small>
                </div>
            </div>

            @if ($salons->isNotEmpty())
                <h6 class="mt-3 mb-3">سالن‌های همکار</h6>
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($salons as $salon)
                        <a href="{{ route('salon', ['salon' => $salon]) }}" class="op-chip">
                            <i class="bi bi-shop"></i> {{ $salon->name }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- درباره --}}
        <div class="card shadow-sm p-3 rounded-4 mb-4">
            <div class="sec-head">
                <h6>درباره من</h6>
            </div>
            @if ($about !== '')
                <p class="about-text">{!! nl2br(e($about)) !!}</p>
            @else
                <p class="text-muted text-center py-2 mb-0">هنوز توضیحاتی ثبت نشده است</p>
            @endif
        </div>

        {{-- نمونه کارها --}}
        <div class="card shadow-sm p-3 rounded-4 mb-4">
            <div class="sec-head">
                <h6>نمونه کارها</h6>
            </div>

            @if ($media->isEmpty())
                <p class="text-muted text-center py-3 mb-0">هنوز عکس یا ویدیویی اضافه نشده است</p>
            @else
                <div class="media-filters">
                    <button type="button" class="media-filter-btn active" data-filter="all">همه
                        <small>({{ $media->count() }})</small></button>
                    <button type="button" class="media-filter-btn" data-filter="image">عکس
                        <small>({{ $imagesCount }})</small></button>
                    <button type="button" class="media-filter-btn" data-filter="video">ویدیو
                        <small>({{ $videosCount }})</small></button>
                </div>

                <div class="media-grid" id="mediaGrid">
                    @foreach ($media as $item)
                        @php $isVideo = $item->type === 'video'; @endphp
                        <div class="media-item d-none" data-type="{{ $isVideo ? 'video' : 'image' }}"
                            data-src="{{ asset($item->path) }}" data-title="{{ $item->title }}">
                            @if ($isVideo)
                                <video src="{{ asset($item->path) }}#t=0.1" preload="metadata" muted playsinline></video>
                                <span class="media-play"><i class="bi bi-play-circle-fill"></i></span>
                            @else
                                <img src="{{ asset($item->path) }}" alt="{{ $item->title }}" loading="lazy">
                            @endif
                        </div>
                    @endforeach
                </div>

                <div id="mediaEmpty" class="text-muted text-center py-3 d-none">موردی در این دسته وجود ندارد</div>
                <button type="button" id="mediaMore" class="media-more-btn d-none">نمایش بیشتر</button>
            @endif
        </div>
    </div>

    {{-- نمایش بزرگ --}}
    <div class="modal fade" id="mediaModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content media-lightbox">
                <button type="button" class="btn-close btn-close-white media-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
                <div class="media-stage" id="mediaStage"></div>
                <button type="button" class="media-nav media-prev" id="mediaPrev" aria-label="قبلی"><i
                        class="bi bi-chevron-right"></i></button>
                <button type="button" class="media-nav media-next" id="mediaNext" aria-label="بعدی"><i
                        class="bi bi-chevron-left"></i></button>
                <div class="media-counter" id="mediaCounter"></div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        (function() {
            const items = Array.from(document.querySelectorAll('#mediaGrid .media-item'));
            if (!items.length) return;

            const PAGE_SIZE = 6; // دو ردیف سه‌تایی
            let filter = 'all';
            let limit = PAGE_SIZE;
            let matched = [];

            const moreBtn = document.getElementById('mediaMore');
            const emptyBox = document.getElementById('mediaEmpty');

            function render() {
                matched = items.filter(el => filter === 'all' || el.dataset.type === filter);
                items.forEach(el => el.classList.add('d-none'));
                matched.slice(0, limit).forEach(el => el.classList.remove('d-none'));
                moreBtn.classList.toggle('d-none', matched.length <= limit);
                emptyBox.classList.toggle('d-none', matched.length > 0);
            }
            render();

            document.querySelectorAll('.media-filter-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('.media-filter-btn').forEach(b => b.classList.remove(
                        'active'));
                    this.classList.add('active');
                    filter = this.dataset.filter;
                    limit = PAGE_SIZE;
                    render();
                });
            });

            moreBtn.addEventListener('click', function() {
                limit += PAGE_SIZE;
                render();
            });

            const modalEl = document.getElementById('mediaModal');
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            const stage = document.getElementById('mediaStage');
            const counter = document.getElementById('mediaCounter');
            let index = 0;

            function show(i) {
                index = (i + matched.length) % matched.length;
                const el = matched[index];
                stage.innerHTML = '';

                let node;
                if (el.dataset.type === 'video') {
                    node = document.createElement('video');
                    node.src = el.dataset.src;
                    node.controls = true;
                    node.autoplay = true;
                    node.playsInline = true;
                } else {
                    node = document.createElement('img');
                    node.src = el.dataset.src;
                    node.alt = el.dataset.title || '';
                }
                stage.appendChild(node);

                counter.textContent = (index + 1) + ' / ' + matched.length;
                document.querySelectorAll('.media-nav').forEach(b => b.classList.toggle('d-none', matched.length < 2));
            }

            items.forEach(el => {
                el.addEventListener('click', function() {
                    show(matched.indexOf(el));
                    modal.show();
                });
            });

            document.getElementById('mediaPrev').addEventListener('click', () => show(index - 1));
            document.getElementById('mediaNext').addEventListener('click', () => show(index + 1));

            // با بسته شدن مودال، ویدیو متوقف می‌شود
            modalEl.addEventListener('hidden.bs.modal', () => {
                stage.innerHTML = '';
            });

            // راست‌به‌چپ: فلش چپ = بعدی
            document.addEventListener('keydown', function(e) {
                if (!modalEl.classList.contains('show')) return;
                if (e.key === 'ArrowLeft') show(index + 1);
                if (e.key === 'ArrowRight') show(index - 1);
            });

            let startX = null;
            stage.addEventListener('touchstart', e => {
                startX = e.changedTouches[0].clientX;
            }, {
                passive: true
            });
            stage.addEventListener('touchend', function(e) {
                if (startX === null || e.target.tagName === 'VIDEO') {
                    startX = null;
                    return;
                }
                const dx = e.changedTouches[0].clientX - startX;
                startX = null;
                if (Math.abs(dx) < 50) return;
                show(dx < 0 ? index + 1 : index - 1);
            }, {
                passive: true
            });
        })();
    </script>
@endsection
