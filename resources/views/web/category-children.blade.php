@extends('web.layouts.master')

@section('content')

<div class="container">

    <div class="mb-3">
        <h5 class="fw-bold text-muted ps-2 mb-0 main-title">
            {{ $category->name }}
        </h5>
    </div>

    <div class="row justify-content-center g-0">

        @foreach ($children as $child)

            <div class="col-4 px-2 mb-3 text-center">

                <a href="{{ route('category', $child) }}"
                   class="text-decoration-none text-dark">

                    <div class="service-card">

                        <div class="service-icon">
                            <img
                                src="{{ asset($child->image ?? 'files/no-image.png') }}"
                                alt="{{ $child->name }}"
                                width="65"
                            >
                        </div>

                        {{ $child->name }}

                    </div>

                </a>

            </div>

        @endforeach

    </div>

</div>

@endsection