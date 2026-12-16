@extends('dashboard.layout.master')
@section('onvan')
    ایجاد قرارداد جدید
@endsection

@section('head')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/persian-datepicker@1.2.0/dist/css/persian-datepicker.min.css">
@endsection
@section('main')
    <div class="col px-5">
        <div class="row mt-4 p-2 rounded-4 shadow bg-white">
            <h4 class="mb-4">ایجاد قرارداد جدید</h4>

            <form action="{{ route('contract-templates.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="title" class="form-label">عنوان قرارداد</label>
                    <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}">
                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="target_role" class="form-label">نوع طرف قرارداد</label>
                    <select name="target_role" id="target_role" class="form-control">
                        @if (Auth::user()->hasRole('manager'))
                            <option value="operator" selected>آرایشگر</option>
                        @else
                            <option value="manager" selected>مدیر سالن</option>
                        @endif
                    </select>
                    @error('target_role')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                @if(Auth::user()->hasRole('manager'))
                    <div class="mb-3">
                        <label for="user_id" class="form-label">انتخاب آرایشگر طرف قرارداد</label>

                        <select name="user_id" id="user_id" class="form-control">
                            <option value="">انتخاب آرایشگر</option>

                            @foreach($operators as $operator)
                                <option value="{{ $operator->id }}" {{ old('user_id') == $operator->id ? 'selected' : '' }}>
                                    {{ $operator->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('user_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        @if($operators->isEmpty())
                            <small class="text-danger">
                                تمام آرایشگرهای این سالن قرارداد دارند یا هنوز آرایشگری ثبت نشده است.
                            </small>
                        @endif
                    </div>
                @endif
                <div class="mb-3" id="type-wrapper" style="display: none;">
                    <label for="type" class="form-label">نوع قرارداد برای آرایشگر</label>
                    <select name="type" id="type" class="form-control">
                        <option value="fixed" {{ old('type') == 'fixed' ? 'selected' : '' }}>حقوق ثابت</option>
                        <option value="percentage" {{ old('type') == 'percentage' ? 'selected' : '' }}>درصدی</option>
                        <option value="chair_rent" {{ old('type') == 'chair_rent' ? 'selected' : '' }}>اجاره صندلی</option>
                    </select>
                    @error('type')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="text" class="form-label">متن قرارداد</label>
                    <textarea name="text" rows="10" class="form-control" required>{{ old('text') }}</textarea>
                    @error('text')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3" id="percentage-wrapper" style="display: none;">
                    <label for="percentage" class="form-label">درصد پیشفرض (٪)</label>
                    <br>
                    <small class="text-danger">درصورت اضافه شدن خدمت جدید بعد از نوشتن قرارداد این درصد به صورت پیشفرض برای
                        آن خدمت در نظر گرفته میشود.</small>
                    <input type="number" name="percentage" class="form-control" value="{{ old('percentage') }}" min="1"
                        max="100">
                    @error('percentage')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3" id="services-wrapper" style="display: none;">
                    <h4>درصد هر خدمت</h4>
                    @error('service')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                    @foreach ($organ->services as $service)
                        <div class="mb-3">
                            <label for="service[{{ $service->id }}]" class="form-label">{{ $service->name }}</label>
                            <input type="number" name="service[{{ $service->id }}]" id="service[{{ $service->id }}]"
                                class="form-control" value="{{ old('service.' . $service->id) }}" min="1" max="100">
                            @error('service.' . $service->id)
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    @endforeach
                </div>

                <div class="mb-3" id="amount-wrapper" style="display: none;">
                    <label for="amount" class="form-label">مبلغ (تومان)</label>
                    <input type="number" name="amount" class="form-control" value="{{ old('amount') }}" min="1000">
                    @error('amount')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="start_date" class="form-label">تاریخ شروع قرارداد</label>
                        <input type="text" name="start_date" id="start_date" class="form-control persian-datepicker"
                            value="{{ old('start_date') }}" autocomplete="off" placeholder="انتخاب تاریخ شروع">
                        @error('start_date')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="end_date" class="form-label">تاریخ پایان قرارداد</label>
                        <input type="text" name="end_date" id="end_date" class="form-control persian-datepicker"
                            value="{{ old('end_date') }}" autocomplete="off" placeholder="انتخاب تاریخ پایان">
                        @error('end_date')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">ثبت قرارداد</button>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/persian-date@1.1.0/dist/persian-date.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/persian-datepicker@1.2.0/dist/js/persian-datepicker.min.js"></script>

    <script>
        $(document).ready(function () {
            $('.persian-datepicker').persianDatepicker({
                format: 'YYYY/MM/DD',
                initialValue: false,
                autoClose: true,
                persianDigit: true,
                observer: true,
                calendar: {
                    persian: {
                        locale: 'fa',
                        leapYearMode: 'algorithmic'
                    }
                }
            });
        });
    </script>

    <script>
        const roleSelect = document.getElementById("target_role");
        const typeSelect = document.getElementById("type");
        const typeWrapper = document.getElementById("type-wrapper");
        const percentageWrapper = document.getElementById("percentage-wrapper");
        const servicesWrapper = document.getElementById("services-wrapper");
        const amountWrapper = document.getElementById("amount-wrapper");

        function toggleFields() {
            const role = roleSelect.value;
            const type = typeSelect.value;

            if (role === 'manager') {
                typeWrapper.style.display = "none";
                percentageWrapper.style.display = "block";
                amountWrapper.style.display = "none";
            } else if (role === 'operator') {
                typeWrapper.style.display = "block";

                if (type === 'percentage') {
                    percentageWrapper.style.display = "block";
                    servicesWrapper.style.display = "block";
                    amountWrapper.style.display = "none";
                } else {
                    percentageWrapper.style.display = "none";
                    servicesWrapper.style.display = "none";
                    amountWrapper.style.display = "block";
                }
            } else {
                typeWrapper.style.display = "none";
                percentageWrapper.style.display = "none";
                amountWrapper.style.display = "none";
            }
        }

        roleSelect.addEventListener("change", toggleFields);
        typeSelect.addEventListener("change", toggleFields);
        toggleFields(); // Initial call
    </script>
@endsection