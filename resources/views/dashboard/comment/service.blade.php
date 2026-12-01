@extends('dashboard.layout.master')
@php
    use Carbon\Carbon;
    use Morilog\Jalali\Jalalian;
@endphp

@section('head')
    <title>نظرات خدمات</title>
    <style>
        .comments-page-wrapper {
            direction: rtl;
            color: var(--text-main);
        }
        .comments-page-wrapper .comments-page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }
        .comments-page-wrapper .comments-page-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .comments-page-wrapper .comments-page-title-icon {
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--accent-color);
            color: var(--primary-color);
            font-size: 20px;
        }
        .comments-page-wrapper .comments-page-title h5 {
            font-weight: 700;
            margin: 0 0 5px;
            color: var(--text-main);
        }
        .comments-page-wrapper .comments-page-title p {
            color: var(--text-secondary);
            font-size: 12px;
            margin: 0;
        }
        .comments-page-wrapper .comments-page-count {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            border-radius: 12px;
            background: var(--main-bg);
            color: var(--text-main);
            font-size: 13px;
            font-weight: 700;
        }
        .comments-page-wrapper .comments-page-card {
            background: var(--card-bg, #fff);
            border: 1px solid var(--card-border);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 5px 24px rgba(0, 0, 0, .035);
        }
        .comments-page-wrapper .comments-page-card-header {
            padding: 18px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border-bottom: 1px solid var(--card-border);
        }
        .comments-page-wrapper .comments-page-card-header h6 {
            margin: 0;
            font-weight: 800;
            color: var(--text-main);
        }
        .comments-page-wrapper .comments-page-card-header p {
            margin: 5px 0 0;
            font-size: 12px;
            color: var(--text-secondary);
        }
        .comments-page-wrapper .comments-page-table-wrap {
            width: 100%;
            overflow-x: auto;
        }
        .comments-page-wrapper .comments-page-table {
            width: 100%;
            min-width: 900px;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }
        .comments-page-wrapper .comments-page-table thead th {
            background: var(--main-bg);
            color: var(--text-secondary);
            font-size: 12px;
            font-weight: 800;
            padding: 16px 13px;
            white-space: nowrap;
            border-bottom: 1px solid var(--card-border);
        }
        .comments-page-wrapper .comments-page-table tbody td {
            padding: 16px 13px;
            border-bottom: 1px solid var(--card-border);
            color: var(--text-main);
            font-size: 13px;
            vertical-align: middle;
        }
        .comments-page-wrapper .comments-page-table tbody tr {
            transition: background .2s ease;
        }
        .comments-page-wrapper .comments-page-table tbody tr:hover {
            background: var(--hover-color);
        }
        .comments-page-wrapper .comments-page-table tbody tr:last-child td {
            border-bottom: 0;
        }
        .comments-page-wrapper .comments-page-row-number {
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: var(--main-bg);
            color: var(--text-secondary);
            font-weight: 700;
            font-size: 12px;
        }
        .comments-page-wrapper .comments-page-user-cell {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 140px;
        }
        .comments-page-wrapper .comments-page-user-avatar {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 12px;
            background: var(--accent-color);
            color: var(--primary-color);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
        }
        .comments-page-wrapper .comments-page-user-details {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .comments-page-wrapper .comments-page-user-name {
            font-weight: 700;
            color: var(--text-main);
        }
        .comments-page-wrapper .comments-page-user-mobile {
            font-size: 11px;
            color: var(--text-secondary);
            direction: ltr;
            text-align: right;
        }
        .comments-page-wrapper .comments-page-service-name {
            font-weight: 700;
            min-width: 110px;
        }
        .comments-page-wrapper .comments-page-salon-name {
            color: var(--text-secondary);
            min-width: 100px;
        }
        .comments-page-wrapper .comments-page-comment-preview {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 130px;
        }
        .comments-page-wrapper .comments-page-comment-preview-text {
            display: block;
            max-width: 150px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
            color: var(--text-secondary);
            font-size: 12px;
        }
        .comments-page-wrapper .comments-page-view-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 9px;
            border: 1px solid var(--card-border);
            background: var(--main-bg);
            color: var(--primary-color);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            transition: .2s;
        }
        .comments-page-wrapper .comments-page-view-btn:hover {
            background: var(--primary-color);
            border-color: var(--primary-color);
            color: #fff;
        }
        .comments-page-wrapper .comments-page-score {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            background: #FFF8E1;
            color: #B8860B;
            padding: 7px 11px;
            border-radius: 10px;
            font-weight: 800;
            font-size: 12px;
            direction: ltr;
        }
        .comments-page-wrapper .comments-page-status {
            padding: 7px 11px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            white-space: nowrap;
        }
        .comments-page-wrapper .comments-page-status-approved {
            background: #E8F5E9;
            color: #2E7D32;
        }
        .comments-page-wrapper .comments-page-status-pending {
            background: #FFF8E1;
            color: #B8860B;
        }
        .comments-page-wrapper .comments-page-status-rejected {
            background: #FFEBEE;
            color: #C62828;
        }
        .comments-page-wrapper .comments-page-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .comments-page-wrapper .comments-page-action-btn {
            width: 35px;
            height: 35px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid transparent;
            transition: .2s;
            text-decoration: none;
            font-size: 13px;
        }
        .comments-page-wrapper .comments-page-btn-approve {
            background: #E8F5E9;
            color: #2E7D32;
        }
        .comments-page-wrapper .comments-page-btn-approve:hover {
            background: #2E7D32;
            color: #fff;
        }
        .comments-page-wrapper .comments-page-btn-delete {
            background: #FFEBEE;
            color: #C62828;
        }
        .comments-page-wrapper .comments-page-btn-delete:hover {
            background: #C62828;
            color: #fff;
        }
        .comments-page-wrapper .comments-page-empty {
            text-align: center;
            padding: 65px 20px !important;
        }
        .comments-page-wrapper .comments-page-empty-icon {
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            border-radius: 20px;
            background: var(--main-bg);
            color: var(--text-secondary);
            font-size: 26px;
        }
        .comments-page-wrapper .comments-page-empty h6 {
            font-weight: 800;
            margin-bottom: 8px;
        }
        .comments-page-wrapper .comments-page-empty p {
            color: var(--text-secondary);
            font-size: 12px;
            margin: 0;
        }
        .comments-page-modal .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 15px 60px rgba(0, 0, 0, .15);
        }
        .comments-page-modal .modal-header {
            padding: 20px 22px;
            border-bottom: 1px solid #eee;
            background: #fafafa;
        }
        .comments-page-modal .modal-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
            font-weight: 800;
            color: #25233a;
        }
        .comments-page-modal .comments-page-modal-icon {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #eeeaff;
            color: #5144a5;
            border-radius: 11px;
        }
        .comments-page-modal .modal-body {
            padding: 24px;
        }
        .comments-page-modal .comments-page-modal-user {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px;
            background: #f8f8fc;
            border: 1px solid #eeeef5;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .comments-page-modal .comments-page-modal-avatar {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #eeeaff;
            color: #5144a5;
            font-size: 14px;
            font-weight: 800;
        }
        .comments-page-modal .comments-page-modal-user-name {
            font-size: 13px;
            font-weight: 800;
            color: #29273d;
        }
        .comments-page-modal .comments-page-modal-service {
            font-size: 11px;
            color: #77758b;
            margin-top: 5px;
        }
        .comments-page-modal .comments-page-full-text {
            padding: 18px;
            background: #fff;
            border: 1px solid #ececf2;
            border-radius: 12px;
            color: #38364b;
            font-size: 14px;
            line-height: 2.1;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
            min-height: 100px;
        }
        .comments-page-modal .modal-footer {
            padding: 14px 22px;
            border-top: 1px solid #eee;
        }
        @media (max-width: 768px) {
            .comments-page-wrapper {
                padding-right: 12px !important;
                padding-left: 12px !important;
            }
            .comments-page-wrapper .comments-page-header {
                align-items: flex-start;
            }
            .comments-page-wrapper .comments-page-card-header {
                padding: 15px;
            }
        }
    </style>
@endsection

@section('main')
    <div class="col px-5 comments-page-wrapper">
        <div class="mt-4">
            <div class="comments-page-header">
                <div class="comments-page-title">
                    <div class="comments-page-title-icon">
                        <i class="fa-regular fa-comments"></i>
                    </div>
                    <div>
                        <h5>نظرات خدمات</h5>
                        <p>مدیریت، بررسی و تایید دیدگاه کاربران</p>
                    </div>
                </div>
                <div class="comments-page-count">
                    <i class="fa-solid fa-comment-dots"></i>
                    <span>{{ $comments->count() }} دیدگاه</span>
                </div>
            </div>

            <div class="comments-page-card">
                <div class="comments-page-card-header">
                    <div>
                        <h6>فهرست دیدگاه‌ها</h6>
                        <p>متن دیدگاه‌ها را مشاهده و وضعیت آن‌ها را مدیریت کنید.</p>
                    </div>
                    <i class="fa-solid fa-list-check" style="font-size: 20px; color: var(--primary-color);"></i>
                </div>

                <div class="comments-page-table-wrap">
                    <table class="comments-page-table text-center">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>کاربر</th>
                                <th>خدمت</th>
                                <th>سالن</th>
                                <th>متن دیدگاه</th>
                                <th>امتیاز</th>
                                <th>وضعیت</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($comments as $key => $comment)
                                <tr>
                                    <td>
                                        <span class="comments-page-row-number">{{ $key + 1 }}</span>
                                    </td>
                                    <td>
                                        <div class="comments-page-user-cell">
                                            <span class="comments-page-user-avatar">
                                                {{ mb_substr($comment->user->name ?? '؟', 0, 1) }}
                                            </span>
                                            <div class="comments-page-user-details">
                                                <span class="comments-page-user-name">
                                                    {{ $comment->user->name ?? 'کاربر حذف‌شده' }}
                                                </span>
                                                @if (!empty($comment->user->mobile))
                                                    <span class="comments-page-user-mobile">{{ $comment->user->mobile }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="comments-page-service-name">
                                            {{ $comment->commentable->service->name ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="comments-page-salon-name">
                                            {{ $comment->commentable->organ->name ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="comments-page-comment-preview">
                                            <button type="button" class="comments-page-view-btn m-auto"
                                                data-bs-toggle="modal"
                                                data-bs-target="#commentsPageCommentModal"
                                                data-comment="{{ $comment->text }}"
                                                data-user="{{ $comment->user->name ?? 'کاربر حذف‌شده' }}"
                                                data-service="{{ $comment->commentable->service->name ?? '-' }}"
                                                data-score="{{ $comment->score }}">
                                                <i class="fa-regular fa-eye"></i>
                                                مشاهده متن
                                            </button>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="comments-page-score">
                                            <i class="fa-solid fa-star"></i>
                                            {{ $comment->score }}
                                            <span style="opacity: .6;">/ 5</span>
                                        </span>
                                    </td>
                                    <td>
                                        @if ($comment->is_approved == 1)
                                            <span class="comments-page-status comments-page-status-approved">
                                                <i class="fa-solid fa-check-circle"></i>
                                                تایید شده
                                            </span>
                                        @elseif ($comment->is_approved == 0)
                                            <span class="comments-page-status comments-page-status-pending">
                                                <i class="fa-solid fa-clock"></i>
                                                در انتظار
                                            </span>
                                        @else
                                            <span class="comments-page-status comments-page-status-rejected">
                                                <i class="fa-solid fa-xmark-circle"></i>
                                                رد شده
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="comments-page-actions">
                                            @if ($comment->is_approved != 1)
                                                <a href="{{ route('comments.approve', $comment) }}"
                                                    class="comments-page-action-btn comments-page-btn-approve"
                                                    title="تایید دیدگاه"
                                                    onclick="return confirm('این دیدگاه تایید شود؟')">
                                                    <i class="fa-solid fa-check"></i>
                                                </a>
                                            @endif
                                            <a href="{{ route('comments.delete', $comment) }}"
                                                class="comments-page-action-btn comments-page-btn-delete"
                                                title="حذف دیدگاه"
                                                onclick="return confirm('از حذف این دیدگاه مطمئن هستید؟')">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="comments-page-empty">
                                        <div class="comments-page-empty-icon">
                                            <i class="fa-regular fa-comment-dots"></i>
                                        </div>
                                        <h6>هنوز دیدگاهی ثبت نشده است</h6>
                                        <p>پس از ثبت دیدگاه توسط کاربران، موارد در این بخش نمایش داده می‌شوند.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- مودال مشاهده متن دیدگاه -->
    <div class="modal fade comments-page-modal" id="commentsPageCommentModal" tabindex="-1"
        aria-labelledby="commentsPageCommentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" dir="rtl">
                <div class="modal-header">
                    <h5 class="modal-title" id="commentsPageCommentModalLabel">
                        <span class="comments-page-modal-icon">
                            <i class="fa-regular fa-comment-dots"></i>
                        </span>
                        متن کامل دیدگاه
                    </h5>
                    <button type="button" class="btn-close ms-0 me-auto"
                        data-bs-dismiss="modal" aria-label="بستن"></button>
                </div>
                <div class="modal-body">
                    <div class="comments-page-modal-user">
                        <span class="comments-page-modal-avatar" id="commentsPageModalAvatar">؟</span>
                        <div>
                            <div class="comments-page-modal-user-name" id="commentsPageModalUser">-</div>
                            <div class="comments-page-modal-service" id="commentsPageModalService">-</div>
                        </div>
                        <span class="comments-page-score me-auto" id="commentsPageModalScore">
                            <i class="fa-solid fa-star"></i> -
                        </span>
                    </div>
                    <div class="comments-page-full-text" id="commentsPageModalText"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                        بستن
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const commentModal = document.getElementById('commentsPageCommentModal');

            if (!commentModal) {
                return;
            }

            commentModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;

                if (!button) {
                    return;
                }

                const commentText = button.getAttribute('data-comment') || '';
                const userName = button.getAttribute('data-user') || 'کاربر حذف‌شده';
                const serviceName = button.getAttribute('data-service') || '-';
                const score = button.getAttribute('data-score') || '-';

                document.getElementById('commentsPageModalText').textContent = commentText;
                document.getElementById('commentsPageModalUser').textContent = userName;
                document.getElementById('commentsPageModalService').textContent = 'خدمت: ' + serviceName;
                document.getElementById('commentsPageModalAvatar').textContent = Array.from(userName)[0] || '؟';
                document.getElementById('commentsPageModalScore').innerHTML =
                    '<i class="fa-solid fa-star"></i> ' + score + ' / 5';
            });
        });
    </script>
@endsection