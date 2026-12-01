@extends('dashboard.layout.master')
@php
    use Carbon\Carbon;
    use Morilog\Jalali\Jalalian;
@endphp
@section('title')
    <title>لیست خدمات</title>
@endsection
@section('onvan')
   لیست خدمات
@endsection
@section('body')
    <!-- main  -->
    <div class="col px-5">
        <!-- tarakonesh ha -->
        <div class="row mt-4 p-2 rounded-4 shadow bg-white">
            <div class="clearfix mt-2">
                <h5 class="float-end">لیست خدمات</h5>
                <a href="{{route('service.create')}}" class="btn btn-danger float-start">خدمت جدید</a>
            </div>
            <div class="table-responsive-sm">
                <table class="table mt-2 text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>نام</th>
                            <th>دسته‌بندی</th>
                            <th>قیمت پایه</th>
                            <th>سقف قیمت</th>
                            <th>توضیحات</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($organServices as $key => $organService)
                            <tr>
                                <td class="align-middle">{{ $key + 1 }}</td>
                                <td class="align-middle">{{ $organService->service->name }}</td>
                                <td class="align-middle">{{ $organService->service->category->name ?? '-' }}</td>
                                <td class="align-middle">{{ number_format($organService->price) }}</td>
                                <td class="align-middle">{{ $organService->price_max ? number_format($organService->price_max) : 'بدون سقف قیمت' }}</td>
                                <td class="align-middle">{{ \Illuminate\Support\Str::limit($organService->description, 40) }}</td>
                                <td class="align-middle">
                                    <a href="{{ route('service.edit', $organService->id) }}" class="text-success mx-1"><i
                                            class="fa-solid fa-pen-to-square"></i></a>

                                    <form action="{{ route('service.destroy', $organService->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('آیا از حذف این خدمت مطمئن هستید؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link text-danger p-0 mx-1" style="text-decoration: none;">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>

                                    <a href="#" class="text-primary mx-1"><i class="fa-solid fa-eye"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">هنوز خدمتی انتخاب نشده است</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@section('javaScript')
@endsection