@extends('web.layouts.master')
@section('head')
    <style>
        .contract-preview-card {
            background: #fff;
            border-radius: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 1.5rem 1.25rem;
        }

        .contract-preview-body {
            line-height: 2;
            font-size: 0.92rem;
            color: #444;
            white-space: pre-line;
        }
    </style>
@endsection

@section('content')
<div class="container py-3">
    <div class="contract-preview-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0">{{ $contract->title }}</h5>
            <button onclick="window.close()" class="btn btn-sm btn-outline-secondary">بستن</button>
        </div>

        <div class="contract-preview-body">
            {{-- فعلاً متن تستی؛ بعداً جایگزین با $contract->text --}}
            این یک متن تستی برای قرارداد است. در این بخش، شرایط کامل همکاری، درصد تقسیم درآمد، تعهدات طرفین،
            مدت‌زمان قرارداد و سایر جزئیات حقوقی قرارداد نمایش داده خواهد شد.

            در نسخه‌ی نهایی، این بخش به‌صورت داینامیک از فیلد {{ '$contract->text' }} پر می‌شود.

            <br><br>

            <strong>درصد قرارداد:</strong> {{ $contract->percentage }}٪
        </div>
    </div>
</div>
@endsection