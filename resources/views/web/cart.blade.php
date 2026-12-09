@extends('web.layouts.master')

@section('head')
    <link rel="stylesheet" href="{{ asset('asset/css/cart.css') }}">

    <style>
        .payment-card {
            border: 2px solid transparent;
            border-radius: 16px;
            cursor: pointer;
            transition: all .25s ease-in-out;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .08);
        }

        .active-card {
            border-color: var(--color-primary);
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
        }

        .modal-content {
            border-radius: 20px;
        }

        .checkout-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: #0d6efd;
            color: white;
            font-weight: 600;
        }

        .checkout-btn:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .payment-message {
            display: none;
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .payment-message.error {
            display: block;
            background: #fce8e8;
            color: #b42318;
        }

        .payment-message.success {
            display: block;
            background: #e5f7ec;
            color: #198754;
        }
    </style>
@endsection

@section('content')

    <div class="header">
        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('home') }}" class="back-btn">
                <i class="bi bi-arrow-right"></i>
            </a>
            <h1>سبد خرید نوبت‌ها</h1>
            <div style="width: 24px;"></div>
        </div>
    </div>

    <div class="container mt-3 px-3" style="padding-bottom: 140px;">

        @if ($cart != null && $cart->reservations->isNotEmpty())
            <div id="cartItems">

                @foreach ($cart->reservations as $reservation)
                    <div class="cart-item position-relative" id="cart-item-{{ $reservation->id }}">

                        <div class="row">
                            <div class="col-12">

                                <div class="service-name">
                                    {{ $reservation->services->first()?->organService?->service?->name ?? '-' }}
                                </div>

                                <div class="salon-name">
                                    {{ $reservation->organ->name ?? '-' }}
                                </div>

                                <small class="text-muted">
                                    کد پیگیری: {{ $reservation->tracking_code }}
                                </small>

                                <div class="stylist-info">
                                    <div class="stylist-icon">
                                        <i class="bi bi-person"></i>
                                    </div>

                                    <div class="stylist-name">
                                        {{ $reservation->operator->name ?? 'نامشخص' }}
                                    </div>
                                </div>

                                <div class="time-details mb-3">
                                    <div class="row">
                                        <div class="col">
                                            <div class="time-label">
                                                روز و زمان شروع:
                                            </div>

                                            <div class="time-value">
                                                {{ Jdate($reservation->start_at)->format('%A, %d %B %y ساعت H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <button class="remove-btn" data-id="{{ $reservation->id }}">
                                    <i class="bi bi-x-circle"></i>
                                </button>

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">پیش‌پرداخت :</span>

                                    <div class="price">
                                        {{ number_format($reservation->payment_amount) }} تومان
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                @endforeach

            </div>

            <div id="emptyCartMessage" class="d-none">
                <div class="empty-cart">
                    <div class="empty-cart-icon">
                        <i class="bi bi-calendar-x"></i>
                    </div>

                    <h4>سبد خرید شما خالی است</h4>
                    <p class="mt-2">هنوز هیچ نوبتی رزرو نکرده‌اید.</p>
                </div>
            </div>

            <div class="checkout-footer">

                <div class="row align-items-center mb-2">

                    <div class="col-6">
                        <span class="text-muted">مجموع پیش‌پرداخت:</span>
                    </div>

                    <div class="col-6 text-end">
                        <span class="total-price">
                            {{ number_format($cart->reservations->sum('payment_amount')) }} تومان
                        </span>
                    </div>

                </div>

                <button class="checkout-btn" data-bs-toggle="modal" data-bs-target="#paymentModal">

                    <i class="bi bi-wallet2 me-2"></i>
                    پرداخت و نهایی‌سازی

                </button>

            </div>

            <!-- Modal Pay -->
            <div class="modal fade" id="paymentModal" tabindex="-1">

                <div class="modal-dialog modal-dialog-centered">

                    <div class="modal-content border-0 shadow-lg">

                        <div class="modal-header">
                            <h5 class="modal-title">
                                انتخاب روش پرداخت
                            </h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal">
                            </button>
                        </div>

                        <div class="modal-body">

                            <div id="paymentMessage" class="payment-message"></div>

                            <div class="row g-3">

                                <!-- کیف پول -->
                                <div class="col-6">

                                    <div class="card payment-card h-100" data-method="wallet">

                                        <div class="card-body text-center">

                                            <i class="bi bi-wallet2 display-5 text-primary"></i>

                                            <h6 class="mt-3 fw-bold">
                                                کیف پول
                                            </h6>

                                            <small class="text-muted">
                                                پرداخت از موجودی
                                            </small>

                                            <div class="mt-2 fw-bold">
                                                {{ number_format(auth()->user()->wallet) }}
                                                تومان
                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <!-- کارت بانکی -->
                                <div class="col-6">

                                    <div class="card payment-card h-100" data-method="bank">

                                        <div class="card-body text-center">

                                            <i class="bi bi-credit-card-2-front display-5 text-success"></i>

                                            <h6 class="mt-3 fw-bold">
                                                کارت بانکی
                                            </h6>

                                            <small class="text-muted">
                                                پرداخت آنلاین
                                            </small>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="modal-footer">

                            <button class="btn btn-primary w-100 payFinally" disabled>
                                ادامه پرداخت
                            </button>

                        </div>

                    </div>

                </div>

            </div>
        @else
            <div id="emptyCartMessage">

                <div class="empty-cart">

                    <div class="empty-cart-icon">
                        <i class="bi bi-calendar-x"></i>
                    </div>

                    <h4>سبد خرید شما خالی است</h4>

                    <p class="mt-2">
                        هنوز هیچ نوبتی رزرو نکرده‌اید.
                    </p>

                </div>

            </div>
        @endif

    </div>

@endsection

@section('scripts')
    <script>
        // ==================================
        // حذف نوبت از سبد خرید
        // ==================================

        document.querySelectorAll('.remove-btn').forEach(button => {

            button.addEventListener('click', function() {

                const reservationId = this.dataset.id;
                const cartItem = document.getElementById('cart-item-' + reservationId);

                fetch(`/cart/remove/${reservationId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {

                        if (data.success) {

                            cartItem.style.opacity = '0.5';

                            setTimeout(() => {

                                cartItem.remove();

                                updateTotalPrice();

                                const count = document.querySelectorAll('.cart-item').length;

                                $("#cart-badge").text(count);

                                if (count === 0) {

                                    document.getElementById('cartItems')?.classList.add(
                                        'd-none');

                                    document.getElementById('emptyCartMessage').classList
                                        .remove('d-none');

                                    document.querySelector('.checkout-footer')?.remove();

                                }

                            }, 300);

                        } else {

                            alert('خطا در حذف رزرو');

                        }

                    })
                    .catch(() => {
                        alert('مشکلی پیش آمد');
                    });

            });

        });


        // ==================================
        // بروزرسانی قیمت کل پیش‌پرداخت
        // ==================================

        function updateTotalPrice() {

            let total = 0;

            document.querySelectorAll('.price').forEach(priceElement => {

                const priceText = priceElement.textContent.replace(/[^\d]/g, '');

                total += parseInt(priceText) || 0;

            });

            const formattedTotal = total.toLocaleString('fa-IR') + ' تومان';

            const totalPriceElement = document.querySelector('.total-price');

            if (totalPriceElement) {
                totalPriceElement.textContent = formattedTotal;
            }

        }


        // ==================================
        // انتخاب روش پرداخت
        // ==================================

        const modalElement = document.getElementById('paymentModal');

        if (modalElement) {

            const paymentModal = bootstrap.Modal.getOrCreateInstance(modalElement);

            const cards = document.querySelectorAll('.payment-card');

            const payButton = document.querySelector('.payFinally');

            const paymentMessage = document.getElementById('paymentMessage');

            let selectedMethod = null;

            cards.forEach(card => {

                card.addEventListener('click', function() {

                    cards.forEach(item => {
                        item.classList.remove('active-card');
                    });

                    this.classList.add('active-card');

                    selectedMethod = this.dataset.method;

                    payButton.disabled = false;

                    paymentMessage.className = 'payment-message';
                    paymentMessage.textContent = '';

                });

            });


            // ==================================
            // پرداخت
            // ==================================

            payButton.addEventListener('click', function() {

                const itemCount = document.querySelectorAll('.cart-item').length;

                if (itemCount === 0) {
                    showPaymentMessage('سبد خرید شما خالی است.', 'error');
                    return;
                }

                if (!selectedMethod) {
                    showPaymentMessage('لطفاً روش پرداخت را انتخاب کنید.', 'error');
                    return;
                }

                if (selectedMethod === 'bank') {

                    showPaymentMessage('پرداخت بانکی هنوز فعال نشده است.', 'error');

                    return;

                }

                if (selectedMethod === 'wallet') {

                    payWithWallet();

                }

            });


            // ==================================
            // درخواست پرداخت با کیف پول
            // ==================================

            function payWithWallet() {

                payButton.disabled = true;

                payButton.innerHTML = `
                    <span class="spinner-border spinner-border-sm me-2"></span>
                    در حال پرداخت...
                `;

                paymentMessage.className = 'payment-message';
                paymentMessage.textContent = '';

                fetch('{{ route('cart.pay.wallet') }}', {

                        method: 'POST',

                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },

                        body: JSON.stringify({})

                    })

                    .then(async response => {

                        const data = await response.json();

                        if (!response.ok) {
                            throw new Error(data.message || 'خطا در پرداخت');
                        }

                        return data;

                    })

                    .then(data => {

                        if (data.success) {

                            showPaymentMessage(data.message, 'success');

                            payButton.innerHTML = 'پرداخت موفق';

                            setTimeout(() => {

                                window.location.reload();

                            }, 1500);

                        } else {

                            throw new Error(data.message);

                        }

                    })

                    .catch(error => {

                        showPaymentMessage(error.message || 'خطایی در پرداخت رخ داد.', 'error');

                        payButton.disabled = false;

                        payButton.innerHTML = 'ادامه پرداخت';

                    });

            }


            // ==================================
            // نمایش پیام
            // ==================================

            function showPaymentMessage(message, type) {

                paymentMessage.textContent = message;

                paymentMessage.className = 'payment-message ' + type;

            }

        }
    </script>
@endsection
