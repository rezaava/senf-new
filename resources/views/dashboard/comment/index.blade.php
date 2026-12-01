@extends('dashboard.layout.master')
@section('head')
    <title>دیدگاه‌ها</title>

    <style>
        .comment-nav-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: var(--card-radius);
            padding: 28px 24px;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
            text-decoration: none;
            display: block;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .comment-nav-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--there-color));
            transform: scaleX(0);
            transform-origin: right;
            transition: var(--transition);
        }

        .comment-nav-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(199, 148, 147, 0.18);
            border-color: var(--primary-color);
        }

        .comment-nav-card:hover::before {
            transform: scaleX(1);
        }

        .comment-nav-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: var(--accent-color);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: var(--primary-color);
            margin-bottom: 16px;
            transition: var(--transition);
        }

        .comment-nav-card:hover .comment-nav-icon {
            background: var(--primary-color);
            color: white;
            transform: scale(1.08);
        }

        .comment-nav-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 6px;
        }

        .comment-nav-count {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary-color);
            line-height: 1;
            margin-bottom: 4px;
        }

        .comment-nav-sub {
            font-size: 0.8rem;
            color: var(--text-secondary);
            margin: 0;
        }
    </style>
@endsection

@section('main')
    <div class="col px-5">
        <div class="row mt-4 p-4 rounded-4 shadow bg-white" style="border-radius: 40px;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="m-0 fw-bold" style="color: var(--text-main);">
                    <i class="fa-solid fa-comments me-2" style="color: var(--primary-color);"></i>
                    مدیریت دیدگاه‌ها
                </h4>
            </div>

            <div class="row g-4">
                {{-- کارت نظرات سالن‌ها --}}
                <div class="col-md-6">
                    <a href="{{ route('comments.organs') }}" class="comment-nav-card">
                        <div class="comment-nav-icon">
                            <i class="fa-solid fa-store"></i>
                        </div>
                        <div class="comment-nav-title">نظرات سالن‌ها</div>
                        <div class="comment-nav-count">{{ number_format($organ_comments) }}</div>
                        <p class="comment-nav-sub">دیدگاه ثبت‌شده برای سالن‌ها</p>
                    </a>
                </div>

                {{-- کارت نظرات خدمات --}}
                <div class="col-md-6">
                    <a href="{{ route('comments.services') }}" class="comment-nav-card">
                        <div class="comment-nav-icon">
                            <i class="fa-solid fa-scissors"></i>
                        </div>
                        <div class="comment-nav-title">نظرات خدمات</div>
                        <div class="comment-nav-count">{{ number_format($service_comments) }}</div>
                        <p class="comment-nav-sub">دیدگاه ثبت‌شده برای خدمات</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection