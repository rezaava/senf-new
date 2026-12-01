@extends('dashboard.layout.master')

@php
    use Carbon\Carbon;
    use Morilog\Jalali\Jalalian;

    $isTrainee = $request->title === 'درخواست همکاری کارآموز';
    $user = $request->user;

    $details = is_array($request->details) ? $request->details : (json_decode($request->details ?? '{}', true) ?: []);

@endphp

@section('title')
    <title>{{ $request->title }}</title>
@endsection

@section('onvan')
    اطلاعات درخواست
@endsection

@section('body')
    <div class="col px-5">

        {{-- اطلاعات کاربر --}}
        <div class="row g-0 mt-4 p-2 px-4 rounded-4 shadow bg-white">
            <div class="d-flex justify-content-between align-items-center mt-2 mb-3">
                <h4 class="p-3">{{ $request->title }}</h4>
                <a href="/dashboard/request" class="btn btn-outline-danger">انصراف</a>
            </div>

            <div class="clearfix mt-2">
                <h5 class="float-end">اطلاعات کاربر</h5>
            </div>

            @if ($user)
                <div class="table-responsive w-100">
                    <table class="table mt-2 text-center">
                        <thead>
                            <tr>
                                <th>نام</th>
                                <th>شماره موبایل</th>
                                <th>کد ملی</th>
                                <th>تاریخ تولد</th>
                                <th>تاریخ ثبت نام</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="align-middle">{{ $user->name }}</td>
                                <td class="align-middle">{{ $user->mobile }}</td>
                                <td class="align-middle">{{ $user->meliCode }}</td>
                                <td class="align-middle">
                                    {{ $user->birthDate ? Jalalian::forge($user->birthDate)->format('Y/m/d') : '---' }}
                                </td>
                                <td class="align-middle">
                                    {{ $user->created_at ? Jalalian::forge($user->created_at)->format('Y/m/d') : '---' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">اطلاعات کاربر پیدا نشد.</p>
            @endif
        </div>


        {{-- رزومه ارسالی --}}
        @if ($request->file)
            <div class="row g-0 mt-4 p-3 px-4 rounded-4 shadow bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">رزومه ارسالی</h5>

                    <a href="{{ asset($request->file) }}" download class="btn btn-outline-primary">
                        <i class="fa fa-download ms-1"></i>
                        دانلود رزومه
                    </a>
                </div>
            </div>
        @endif
        {{-- اطلاعات کارآموز --}}
        @if ($isTrainee)
            <div class="row g-0 mt-4 p-2 px-4 rounded-4 shadow bg-white">
                <div class="mt-2">
                    <h5>اطلاعات درخواست کارآموزی</h5>

                    <div class="table-responsive w-100">
                        <table class="table mt-2 text-center">
                            <thead>
                                <tr>
                                    <th>کد پستی</th>
                                    <th>آدرس</th>
                                    <th>عرض جغرافیایی</th>
                                    <th>طول جغرافیایی</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="align-middle">
                                        {{ $details['postal_code'] ?? '---' }}
                                    </td>
                                    <td class="align-middle">
                                        {{ $details['address'] ?? '---' }}
                                    </td>
                                    <td class="align-middle">
                                        {{ $details['latitude'] ?? '---' }}
                                    </td>
                                    <td class="align-middle">
                                        {{ $details['longitude'] ?? '---' }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <h6 class="mt-3">مهارت‌های انتخاب‌شده</h6>

                    <div class="mb-3">
                        @forelse ($skills as $skill)
                            <span class="badge bg-primary p-2 m-1">
                                {{ $skill }}
                            </span>
                        @empty
                            <p class="text-muted">مهارتی ثبت نشده است.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- اطلاعات سالن یا آرایشگاه --}}
        @else
            @php
                $organ = $request->organ ?? $request->requestable;
            @endphp

            @if ($organ)
                <div class="row g-0 mt-4 p-2 px-4 rounded-4 shadow bg-white">
                    <div class="clearfix mt-2">
                        <h5 class="float-end">اطلاعات صنف</h5>
                    </div>

                    <div class="table-responsive w-100">
                        <table class="table mt-2 text-center">
                            <thead>
                                <tr>
                                    <th>عکس</th>
                                    <th>نام</th>
                                    <th>توضیحات</th>
                                    <th>تلفن</th>
                                    <th>موبایل</th>
                                    <th>کد پستی</th>
                                    <th>آدرس</th>
                                    <th>تاریخ ثبت</th>
                                    <th>وضعیت</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="align-middle">
                                        <img src="{{ asset($organ->image ?? '') }}" alt="لوگو" width="80">
                                    </td>
                                    <td class="align-middle">{{ $organ->name }}</td>
                                    <td class="align-middle">{{ $organ->description }}</td>
                                    <td class="align-middle">{{ $organ->phone }}</td>
                                    <td class="align-middle">{{ $organ->mobile }}</td>
                                    <td class="align-middle">{{ $organ->postalCode }}</td>
                                    <td class="align-middle">{{ $organ->address }}</td>
                                    <td class="align-middle">
                                        {{ $organ->RegistrationDate ? Jalalian::forge($organ->RegistrationDate)->format('Y/m/d') : '---' }}
                                    </td>
                                    <td class="align-middle">
                                        @if ($organ->status == 0)
                                            <span class="text-warning">در انتظار</span>
                                        @elseif($organ->status == 1)
                                            <span class="text-success">فعال</span>
                                        @elseif($organ->status == 2)
                                            <span class="text-danger">غیرفعال</span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            {{-- قرارداد انتخابی --}}
            @if (isset($contract_template) && $contract_template)
                <div class="row g-0 mt-4 p-2 px-4 rounded-4 shadow bg-white">
                    <div class="mt-2">
                        <h5>قرارداد انتخابی</h5>
                        <p>
                            <strong>{{ $contract_template->title }}</strong><br>
                            <span>{{ $contract_template->text }}</span>
                        </p>
                    </div>
                </div>
            @endif
        @endif

        {{-- مهارت‌های انتخاب‌شده (مشترک برای کارآموز و آرایشگر) --}}
        @if ($skills->isNotEmpty())
            <div class="row g-0 mt-4 p-2 px-4 rounded-4 shadow bg-white">
                <div class="mt-2">
                    <h5 class="mb-3">مهارت‌های انتخاب‌شده</h5>

                    @foreach ($skills as $skill)
                        <span class="badge bg-primary p-2 m-1">
                            {{ $skill }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- تایید یا رد درخواست --}}
        @if ($request->status != 1)
            <div class="row g-0 mt-4 p-2 px-4 rounded-4 shadow bg-white">
                <form action="{{ route('request.status', ['id' => $request->id]) }}" method="post">
                    @csrf

                    <label for="reject">دلیل رد درخواست</label>
                    <textarea name="reject" id="reject" class="form-control"></textarea>

                    <p class="text-danger">
                        <small>
                            در صورت رد درخواست، پر کردن فیلد دلیل رد درخواست الزامی می‌باشد.
                        </small>
                    </p>

                    <button type="submit" name="status" value="0" class="btn btn-outline-danger mt-2">
                        رد درخواست
                    </button>

                    <button type="submit" name="status" value="1" class="btn btn-outline-success mt-2">
                        تایید درخواست
                    </button>
                </form>
            </div>
        @endif

    </div>
@endsection

@section('javaScript')
@endsection
