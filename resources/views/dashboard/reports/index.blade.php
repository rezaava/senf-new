@extends('dashboard.layout.master')

@section('onvan')
گزارش درآمد سالن ها
@endsection

@section('body')
<div class="col px-5">
    <div class="row mt-4 p-3 rounded-4 shadow bg-white">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>گزارش درآمد سالن‌ها</h4>
        </div>

        <div class="mb-3">
            <input
                type="text"
                id="organSearch"
                class="form-control"
                placeholder="جستجو بر اساس نام سالن..."
                autocomplete="off"
            >
        </div>

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>نام سالن</th>
                    <th>کل درآمد سالن</th>
                    <th>سود اپلیکیشن</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody id="organsTable">
                @foreach ($organs as $organ)
                    <tr>
                        <td>{{ $organ->name }}</td>
                        <td>{{ number_format($organ->total_income) }} تومان</td>
                        <td>{{ number_format($organ->app_profit) }} تومان</td>
                        <td>
                            <a href="{{ route('reports.show', $organ) }}" class="btn btn-info btn-sm">
                                مشاهده جزئیات
                            </a>
                        </td>
                    </tr>
                @endforeach

                <tr id="noResults" style="display: none;">
                    <td colspan="4" class="text-center text-muted py-3">
                        هیچ سالنی با این نام پیدا نشد.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('organSearch');
        const tableBody = document.getElementById('organsTable');
        const rows = tableBody.querySelectorAll('tr:not(#noResults)');
        const noResults = document.getElementById('noResults');

        searchInput.addEventListener('input', function () {
            const searchValue = this.value.trim().toLowerCase();
            let visibleCount = 0;

            rows.forEach(function (row) {
                const organName = row.cells[0].textContent.trim().toLowerCase();
                const isMatch = organName.includes(searchValue);

                row.style.display = isMatch ? '' : 'none';

                if (isMatch) {
                    visibleCount++;
                }
            });

            noResults.style.display = visibleCount === 0 ? '' : 'none';
        });
    });
</script>
@endsection