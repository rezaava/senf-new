@extends('dashboard.layout.master')

@section('body')

    <div class="container-fluid py-2">

        <div class="mb-3">
            <h5 class="mb-1">تنظیمات صفحه اصلی</h5>
            <small class="text-muted">مدیریت نحوه نمایش سالن‌ها و آرایشگرها</small>
        </div>

        @if (session('success'))
            <div class="alert alert-success py-2">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- تنظیم سالن ها --}}
        <div class="card border-0 shadow-sm mb-3">

            <div class="card-header bg-white py-3">
                <h6 class="mb-0">تنظیم نمایش سالن‌ها</h6>
            </div>

            <div class="card-body">

                <form action="{{ route('site-setting.update', 'organs') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <div class="col-md-5">
                            <label class="form-label">نحوه نمایش سالن‌ها</label>

                            <select name="selection_type"
                                class="form-select selection-type"
                                data-target="organ-selection"
                                required>

                                <option value="manual"
                                    @selected($organSetting->selection_type == 'manual')>
                                    انتخاب دستی
                                </option>

                                <option value="latest"
                                    @selected($organSetting->selection_type == 'latest')>
                                    جدیدترین سالن‌ها
                                </option>

                                <option value="most_booked"
                                    @selected($organSetting->selection_type == 'most_booked')>
                                    بیشترین نوبت رزرو شده
                                </option>

                                <option value="random"
                                    @selected($organSetting->selection_type == 'random')>
                                    تصادفی
                                </option>

                            </select>
                        </div>

                        <div class="col-md-7 selection-container"
                            id="organ-selection"
                            style="{{ $organSetting->selection_type == 'manual' ? '' : 'display:none' }}">

                            <label class="form-label">انتخاب سالن‌ها</label>

                            <select name="selected_ids[]"
                                class="form-select"
                                multiple
                                size="5">

                                @foreach ($organs as $organ)
                                    <option value="{{ $organ->id }}"
                                        @selected(in_array($organ->id, old('selected_ids', $organSetting->selected_ids ?? [])))>
                                        {{ $organ->name }}
                                    </option>
                                @endforeach

                            </select>

                            <small class="text-muted">
                                برای انتخاب چند سالن از Ctrl استفاده کنید.
                            </small>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-sm px-4">
                                <i class="fa-solid fa-save ms-1"></i>
                                ذخیره تنظیمات سالن‌ها
                            </button>
                        </div>

                    </div>
                </form>

            </div>
        </div>


        {{-- تنظیم آرایشگرها --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">
                <h6 class="mb-0">تنظیم نمایش آرایشگرها</h6>
            </div>

            <div class="card-body">

                <form action="{{ route('site-setting.update', 'operators') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <div class="col-md-5">
                            <label class="form-label">نحوه نمایش آرایشگرها</label>

                            <select name="selection_type"
                                class="form-select selection-type"
                                data-target="operator-selection"
                                required>

                                <option value="manual"
                                    @selected($operatorSetting->selection_type == 'manual')>
                                    انتخاب دستی
                                </option>

                                <option value="latest"
                                    @selected($operatorSetting->selection_type == 'latest')>
                                    جدیدترین آرایشگرها
                                </option>

                                <option value="most_booked"
                                    @selected($operatorSetting->selection_type == 'most_booked')>
                                    بیشترین نوبت رزرو شده
                                </option>

                                <option value="random"
                                    @selected($operatorSetting->selection_type == 'random')>
                                    تصادفی
                                </option>

                            </select>
                        </div>

                        <div class="col-md-7 selection-container"
                            id="operator-selection"
                            style="{{ $operatorSetting->selection_type == 'manual' ? '' : 'display:none' }}">

                            <label class="form-label">انتخاب آرایشگرها</label>

                            <select name="selected_ids[]"
                                class="form-select"
                                multiple
                                size="5">

                                @foreach ($operators as $operator)
                                    <option value="{{ $operator->id }}"
                                        @selected(in_array($operator->id, old('selected_ids', $operatorSetting->selected_ids ?? [])))>
                                        {{ $operator->name }}
                                    </option>
                                @endforeach

                            </select>

                            <small class="text-muted">
                                برای انتخاب چند آرایشگر از Ctrl استفاده کنید.
                            </small>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-sm px-4">
                                <i class="fa-solid fa-save ms-1"></i>
                                ذخیره تنظیمات آرایشگرها
                            </button>
                        </div>

                    </div>
                </form>

            </div>
        </div>

    </div>

@endsection

@section('script')
    <script>
        document.querySelectorAll('.selection-type').forEach(function (select) {

            function toggleSelection() {
                const target = document.getElementById(select.dataset.target);

                target.style.display = select.value === 'manual' ? '' : 'none';
            }

            select.addEventListener('change', toggleSelection);

            toggleSelection();
        });
    </script>
@endsection