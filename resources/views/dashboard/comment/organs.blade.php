@extends('dashboard.layout.master')

@section('head')
    <title>نظرات سالن‌ها</title>
    <style>
        .salon-comments-page .salon-comments-title {
            color: var(--text-main);
            font-weight: 700;
            margin: 0;
        }

        .salon-comments-page .salon-comments-title i {
            color: var(--primary-color);
        }

        .salon-comments-page .salon-comments-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .salon-comments-page .salon-comments-table thead th {
            background: var(--main-bg);
            color: var(--text-main);
            font-weight: 700;
            font-size: 0.82rem;
            padding: 14px 12px;
            border-bottom: 2px solid var(--card-border);
            white-space: nowrap;
        }

        .salon-comments-page .salon-comments-table thead th:first-child {
            border-radius: 0 12px 0 0;
        }

        .salon-comments-page .salon-comments-table thead th:last-child {
            border-radius: 12px 0 0 0;
        }

        .salon-comments-page .salon-comments-table tbody tr {
            transition: var(--transition);
        }

        .salon-comments-page .salon-comments-table tbody tr:hover {
            background: var(--hover-color);
        }

        .salon-comments-page .salon-comments-table tbody td {
            padding: 14px 12px;
            border-bottom: 1px solid var(--card-border);
            font-size: 0.86rem;
            color: var(--text-main);
            vertical-align: middle;
        }

        .salon-comments-page .salon-comments-user {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 130px;
        }

        .salon-comments-page .salon-comments-avatar {
            width: 34px;
            height: 34px;
            min-width: 34px;
            border-radius: 50%;
            background: var(--accent-color);
            color: var(--primary-color);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.8rem;
        }

        .salon-comments-page .salon-comments-user-name {
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .salon-comments-page .salon-comments-preview {
            max-width: 260px;
            min-width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .salon-comments-page .salon-comments-score {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #FFF8E1;
            color: #B8860B;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.8rem;
            white-space: nowrap;
        }

        .salon-comments-page .salon-comments-status {
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
            white-space: nowrap;
        }

        .salon-comments-page .salon-comments-status-approved {
            background: #E8F5E9;
            color: #2E7D32;
        }

        .salon-comments-page .salon-comments-status-pending {
            background: #FFF8E1;
            color: #B8860B;
        }

        .salon-comments-page .salon-comments-status-rejected {
            background: #FFEBEE;
            color: #C62828;
        }

        .salon-comments-page .salon-comments-action {
            width: 34px;
            height: 34px;
            min-width: 34px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            transition: var(--transition);
            text-decoration: none;
            font-size: 0.85rem;
            cursor: pointer;
        }

        .salon-comments-page .salon-comments-approve {
            background: #E8F5E9;
            color: #2E7D32;
        }

        .salon-comments-page .salon-comments-approve:hover {
            background: #2E7D32;
            color: #fff;
        }

        .salon-comments-page .salon-comments-delete {
            background: #FFEBEE;
            color: #C62828;
        }

        .salon-comments-page .salon-comments-delete:hover {
            background: #C62828;
            color: #fff;
        }

        .salon-comments-page .salon-comments-view {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border: 1px solid var(--card-border);
            border-radius: 9px;
            background: var(--main-bg);
            color: var(--text-main);
            font-size: 0.78rem;
            white-space: nowrap;
            transition: var(--transition);
        }

        .salon-comments-page .salon-comments-view:hover {
            background: var(--accent-color);
            color: var(--primary-color);
        }

        .salon-comments-modal .modal-content {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
        }

        .salon-comments-modal .modal-header {
            background: var(--main-bg);
            border-bottom: 1px solid var(--card-border);
            padding: 18px 22px;
        }

        .salon-comments-modal .modal-title {
            color: var(--text-main);
            font-weight: 700;
            font-size: 1rem;
        }

        .salon-comments-modal .modal-body {
            padding: 24px;
        }

        .salon-comments-modal .salon-comments-modal-user {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .salon-comments-modal .salon-comments-modal-avatar {
            width: 44px;
            height: 44px;
            min-width: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--accent-color);
            color: var(--primary-color);
            font-weight: 700;
            font-size: 1rem;
        }

        .salon-comments-modal .salon-comments-modal-name {
            font-weight: 700;
            color: var(--text-main);
        }

        .salon-comments-modal .salon-comments-modal-service {
            color: var(--text-secondary);
            font-size: 0.83rem;
            margin-top: 4px;
        }

        .salon-comments-modal .salon-comments-modal-text {
            background: var(--main-bg);
            border: 1px solid var(--card-border);
            border-radius: 12px;
            padding: 18px;
            color: var(--text-main);
            line-height: 2;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            word-break: break-word;
            min-height: 100px;
        }

        .salon-comments-modal .salon-comments-modal-score {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #FFF8E1;
            color: #B8860B;
            padding: 6px 11px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.82rem;
            margin-bottom: 14px;
        }

        @media (max-width: 768px) {
            .salon-comments-page .salon-comments-container {
                padding-left: 12px !important;
                padding-right: 12px !important;
            }

            .salon-comments-page .salon-comments-card {
                padding: 16px !important;
            }

            .salon-comments-modal .modal-body {
                padding: 18px;
            }
        }
    </style>
@endsection

@section('main')
    <div class="col px-5 salon-comments-page">
        <div class="row mt-4 p-4 rounded-4 shadow bg-white salon-comments-card">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h5 class="salon-comments-title">
                    <i class="fa-solid fa-store me-2"></i>
                    نظرات سالن‌ها
                </h5>

                <span class="badge"
                    style="background: var(--accent-color); color: var(--primary-color); padding: 8px 14px; border-radius: 20px; font-weight: 600;">
                    {{ number_format($comments->count()) }} دیدگاه
                </span>
            </div>

            <div class="table-responsive">
                <table class="salon-comments-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>کاربر</th>
                            <th>سالن</th>
                            <th>متن دیدگاه</th>
                            <th>امتیاز</th>
                            <th>وضعیت</th>
                            <th class="text-center">عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($comments as $key => $comment)
                            @php
                                $commentUserName = $comment->user->name ?? $comment->user->mobile ?? 'کاربر حذف‌شده';
                                $commentSalonName = $comment->commentable->name ?? '-';
                            @endphp

                            <tr>
                                <td>{{ $key + 1 }}</td>

                                <td>
                                    <div class="salon-comments-user">
                                        <span class="salon-comments-avatar">
                                            {{ mb_substr($commentUserName, 0, 1) }}
                                        </span>
                                        <span class="salon-comments-user-name">
                                            {{ $commentUserName }}
                                        </span>
                                    </div>
                                </td>

                                <td>{{ $commentSalonName }}</td>

                                <td>
                                    <button type="button"
                                        class="salon-comments-view mt-2"
                                        data-bs-toggle="modal"
                                        data-bs-target="#salonCommentsTextModal"
                                        data-comment="{{ $comment->text }}"
                                        data-user="{{ $commentUserName }}"
                                        data-salon="{{ $commentSalonName }}"
                                        data-score="{{ $comment->score }}">
                                        <i class="fa-regular fa-eye"></i>
                                        مشاهده متن کامل
                                    </button>
                                </td>

                                <td>
                                    <span class="salon-comments-score">
                                        <i class="fa-solid fa-star"></i>
                                        {{ $comment->score }}
                                    </span>
                                </td>

                                <td>
                                    @if ($comment->is_approved == 1)
                                        <span class="salon-comments-status salon-comments-status-approved">
                                            <i class="fa-solid fa-check me-1"></i>
                                            تایید شده
                                        </span>
                                    @elseif ($comment->is_approved == 0)
                                        <span class="salon-comments-status salon-comments-status-pending">
                                            <i class="fa-solid fa-clock me-1"></i>
                                            در انتظار
                                        </span>
                                    @else
                                        <span class="salon-comments-status salon-comments-status-rejected">
                                            <i class="fa-solid fa-xmark me-1"></i>
                                            رد شده
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-2 justify-content-center">
                                        @if ($comment->is_approved != 1)
                                            <a href="{{ route('comments.approve', $comment) }}"
                                                class="salon-comments-action salon-comments-approve"
                                                title="تایید دیدگاه"
                                                aria-label="تایید دیدگاه">
                                                <i class="fa-solid fa-check"></i>
                                            </a>
                                        @endif

                                        <a href="{{ route('comments.delete', $comment) }}"
                                            class="salon-comments-action salon-comments-delete"
                                            title="حذف دیدگاه"
                                            aria-label="حذف دیدگاه"
                                            onclick="return confirm('از حذف این دیدگاه مطمئن هستید؟')">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5" style="color: var(--text-secondary);">
                                    <i class="fa-regular fa-comment-dots fa-2x mb-2 d-block"
                                        style="color: var(--there-color);"></i>
                                    هنوز دیدگاهی ثبت نشده است
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade salon-comments-modal" id="salonCommentsTextModal" tabindex="-1"
        aria-labelledby="salonCommentsTextModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content" dir="rtl">
                <div class="modal-header">
                    <h5 class="modal-title" id="salonCommentsTextModalLabel">
                        <i class="fa-regular fa-comment-dots me-2"></i>
                        متن کامل دیدگاه
                    </h5>
                    <button type="button" class="btn-close ms-0 me-auto" data-bs-dismiss="modal"
                        aria-label="بستن"></button>
                </div>

                <div class="modal-body">
                    <div class="salon-comments-modal-user">
                        <div class="salon-comments-modal-avatar" id="salonCommentsModalAvatar">؟</div>
                        <div>
                            <div class="salon-comments-modal-name" id="salonCommentsModalUser"></div>
                            <div class="salon-comments-modal-service" id="salonCommentsModalSalon"></div>
                        </div>
                    </div>

                    <div class="salon-comments-modal-score" id="salonCommentsModalScore"></div>

                    <div class="salon-comments-modal-text" id="salonCommentsModalText"></div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">بستن</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('salonCommentsTextModal');

            if (!modal) return;

            modal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;

                if (!button) return;

                const commentText = button.getAttribute('data-comment') || 'متنی ثبت نشده است.';
                const userName = button.getAttribute('data-user') || 'کاربر حذف‌شده';
                const salonName = button.getAttribute('data-salon') || '-';
                const score = button.getAttribute('data-score') || '0';

                document.getElementById('salonCommentsModalText').textContent = commentText;
                document.getElementById('salonCommentsModalUser').textContent = userName;
                document.getElementById('salonCommentsModalSalon').textContent = 'سالن: ' + salonName;
                document.getElementById('salonCommentsModalAvatar').textContent =
                    Array.from(userName)[0] || '؟';

                const scoreElement = document.getElementById('salonCommentsModalScore');
                scoreElement.replaceChildren();

                const star = document.createElement('i');
                star.className = 'fa-solid fa-star';

                scoreElement.append(star, document.createTextNode(' ' + score + ' از 5'));
            });
        });
    </script>
@endsection