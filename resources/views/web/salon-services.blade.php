@extends('web.layouts.master')
@section('head')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .svc-back {
            width: 38px; height: 38px; border-radius: 50%; background: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .1); display: flex; align-items: center;
            justify-content: center; color: #333; text-decoration: none;
        }
        .cat-chips { display: flex; gap: 8px; overflow-x: auto; padding-bottom: 6px; margin-bottom: 14px; scrollbar-width: none; }
        .cat-chips::-webkit-scrollbar { display: none; }
        .cat-chip {
            border: 1px solid #e3e3e3; background: #fff; color: #666; border-radius: 20px;
            padding: 6px 16px; font-size: 13px; white-space: nowrap;
        }
        .cat-chip.active { background: var(--color-primary); border-color: var(--color-primary); color: #fff; }

        .svc-section { margin-bottom: 18px; }
        .svc-section-title { font-weight: 700; margin-bottom: 10px; display: flex; align-items: center; gap: 8px; }
        .svc-section-title::before { content: ''; width: 5px; height: 18px; border-radius: 4px; background: var(--color-primary); }

        .svc-card {
            position: relative; display: flex; align-items: center; gap: 12px; background: #fff;
            border-radius: 16px; padding: 10px; margin-bottom: 10px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .06); transition: transform .2s, box-shadow .2s;
        }
        .svc-card:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(0, 0, 0, .1); }
        .svc-img { width: 88px; height: 88px; border-radius: 12px; object-fit: cover; flex-shrink: 0; }
        .svc-body { flex: 1; min-width: 0; }
        .svc-title { display: block; font-weight: 700; font-size: 15px; color: #333; text-decoration: none; margin-bottom: 4px; }
        .svc-price { color: var(--color-primary); font-weight: 700; font-size: 14px; margin-bottom: 6px; }
        .svc-meta { display: flex; flex-wrap: wrap; gap: 6px; font-size: 12px; color: #777; }
        .svc-meta span { background: #f7f4f4; border-radius: 8px; padding: 2px 8px; }
        .svc-cta { display: inline-block; margin-top: 8px; color: var(--color-primary); font-size: 12px; font-weight: 600; }

        .svc-like {
            position: relative; z-index: 2; background: none; border: 0; color: #ccc;
            font-size: 20px; align-self: flex-start; padding: 0 4px;
        }
        .svc-like.active { color: #f12d2d; }
    </style>
@endsection
@section('content')
    <div class="container py-3">
        <div class="d-flex align-items-center gap-3 mb-3">
            <a href="{{ route('salon', ['salon' => $salon]) }}" class="svc-back"><i class="bi bi-arrow-right"></i></a>
            <div>
                <h5 class="fw-bold m-0">خدمات سالن</h5>
                <small class="text-muted">{{ $salon->name }}</small>
            </div>
        </div>

        @if ($grouped->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-scissors display-4 text-muted"></i>
                <p class="mt-3 text-muted">هنوز خدمتی برای این سالن ثبت نشده است</p>
            </div>
        @else
            @if ($grouped->count() > 1)
                <div class="cat-chips" id="catChips">
                    <button type="button" class="cat-chip active" data-cat="all">همه</button>
                    @foreach ($grouped as $catName => $items)
                        <button type="button" class="cat-chip" data-cat="{{ $loop->index }}">{{ $catName }}</button>
                    @endforeach
                </div>
            @endif

            @foreach ($grouped as $catName => $items)
                <section class="svc-section" data-cat="{{ $loop->index }}">
                    <h6 class="svc-section-title">{{ $catName }}</h6>

                    @foreach ($items as $os)
                        @php
                            $img = $os->gallery->first()?->path;
                            $names = $operatorsByService[$os->service_id] ?? [];
                            $fav = in_array($os->id, $favoriteIds);
                        @endphp
                        <div class="svc-card">
                            <img src="{{ asset($img ?? 'files/no-image.png') }}" class="svc-img" alt="{{ $os->service->name }}">

                            <div class="svc-body">
                                <a href="{{ route('service', ['organService' => $os]) }}" class="svc-title stretched-link">
                                    {{ $os->service->name }}
                                </a>
                                <div class="svc-price">
                                    {{ number_format($os->price) }}
                                    {{ $os->price_max > 0 ? ' تا ' . number_format($os->price_max) : '' }}
                                    تومان
                                </div>
                                <div class="svc-meta">
                                    @if ($os->duration_minutes)
                                        <span><i class="bi bi-clock"></i> {{ $os->duration_minutes }} دقیقه</span>
                                    @endif
                                    @if (count($names) > 0)
                                        <span><i class="bi bi-person"></i> {{ implode('، ', $names) }}</span>
                                    @endif
                                </div>
                                <span class="svc-cta">مشاهده و رزرو نوبت <i class="bi bi-arrow-left"></i></span>
                            </div>

                            <button type="button" class="svc-like {{ $fav ? 'active' : '' }}" data-organ-service-id="{{ $os->id }}">
                                <i class="bi {{ $fav ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                            </button>
                        </div>
                    @endforeach
                </section>
            @endforeach
        @endif
    </div>
@endsection
@section('scripts')
    <script>
        // فیلتر دسته‌بندی
        $('#catChips').on('click', '.cat-chip', function () {
            $('.cat-chip').removeClass('active');
            $(this).addClass('active');
            const cat = String($(this).data('cat'));
            $('.svc-section').each(function () {
                $(this).toggle(cat === 'all' || String($(this).data('cat')) === cat);
            });
        });

        // علاقه‌مندی
        $(document).on('click', '.svc-like', function () {
            const btn = $(this);
            $.ajax({
                url: '/favorites/toggle',
                method: 'POST',
                data: {
                    organ_service_id: btn.data('organ-service-id'),
                    _token: $('meta[name="csrf-token"]').attr('content'),
                },
                success: function (res) {
                    const added = res.status === 'added';
                    btn.toggleClass('active', added);
                    btn.find('i').toggleClass('bi-heart-fill', added).toggleClass('bi-heart', !added);
                },
                error: function () {
                    Swal.fire({ icon: 'error', title: 'خطا', text: 'لطفاً وارد حساب کاربری شوید' });
                },
            });
        });
    </script>
@endsection