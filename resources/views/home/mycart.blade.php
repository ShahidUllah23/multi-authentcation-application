<!DOCTYPE html>
<html lang="en">

<head>
    @include('home.css')
    <title>My Cart</title>
    <style>
        .cart-card {
            border-radius: 16px;
            overflow: hidden;
        }

        .cart-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quantity-control input {
            width: 60px;
            text-align: center;
        }

        .cart-summary {
            background: #f8f9fa;
            border-radius: 12px;
        }
    </style>
</head>

<body>
    <div class="hero_area">
        @include('home.header')
    </div>

    <section class="py-5">
        <div class="container">
            <h3 class="mb-4 fw-bold">My Cart</h3>

            @if (count($cartItems) > 0)
                <div class="row g-4">
                    <!-- Left: Cart Items -->
                    <div class="col-lg-8">
                        @foreach ($cartItems as $item)
                            <div class="card mb-4 shadow-sm cart-card">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ asset('storage/' . $item->product->image) }}"
                                            alt="{{ $item->product->title }}" class="cart-img">

                                        <div>
                                            <h5 class="fw-semibold mb-1">{{ $item->product->title }}</h5>
                                            <p class="text-muted small mb-0">Rs {{ number_format($item->product->price) }}</p>
                                            <p class="text-muted small mb-0">Stock: {{ $item->product->quantity }}</p>
                                        </div>
                                    </div>

                                    <!-- Quantity Controls -->
                                    <div class="quantity-control">
                                        <button class="btn btn-outline-dark btn-sm minus-btn"
                                            data-product-id="{{ $item->product->id }}">−</button>

                                        <input type="text" readonly class="form-control form-control-sm quantity-input"
                                            value="{{ $item->quantity }}"
                                            data-product-id="{{ $item->product->id }}"
                                            data-stock="{{ $item->product->quantity }}"
                                            data-price="{{ $item->product->price }}">

                                        <button class="btn btn-outline-dark btn-sm plus-btn"
                                            data-product-id="{{ $item->product->id }}"
                                            data-stock="{{ $item->product->quantity }}">+</button>
                                    </div>

                                    <!-- Subtotal -->
                                    <div>
                                        <p class="mb-0 fw-semibold">
                                            Rs <span class="item-subtotal" data-product-id="{{ $item->product->id }}">
                                                {{ number_format($item->product->price * $item->quantity) }}
                                            </span>
                                        </p>
                                    </div>

                                    <!-- Remove Button -->
                                    <form method="POST" action="{{ route('cart.remove', $item->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm d-flex align-items-center gap-1" type="submit"
                                            style="border-radius: 50px; padding: 5px 10px;">
                                            <i class="bi bi-trash"></i>
                                            <span>Remove</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Right: Summary -->
                    <div class="col-lg-4">
                        <div class="card cart-summary p-4 shadow-sm">
                            <h5 class="mb-3 fw-semibold">Order Summary</h5>
                            <p class="d-flex justify-content-between">
                                <span>Items ({{ count($cartItems) }})</span>
                                <span>Rs <span id="cart-total">{{ number_format($total) }}</span></span>
                            </p>
                            <hr>
                            <h5 class="d-flex justify-content-between fw-bold">
                                <span>Total</span>
                                <span>Rs <span id="cart-total-footer">{{ number_format($total) }}</span></span>
                            </h5>

                            <!-- ✅ Proceed to Checkout Route -->
                            <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100 mt-3">
                                Proceed to Checkout
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <h4>Your cart is empty.</h4>
                    <a href="{{ route('home') }}" class="btn btn-outline-primary mt-3">Go Shopping</a>
                </div>
            @endif
        </div>
    </section>

    @include('home.info')

    <script src="{{ asset('js/jquery-3.4.1.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.js') }}"></script>

    <script>
        function updateSubtotal(productId) {
            const input = document.querySelector(`.quantity-input[data-product-id="${productId}"]`);
            const price = parseFloat(input.dataset.price);
            const quantity = parseInt(input.value);
            const subtotal = price * quantity;
            document.querySelector(`.item-subtotal[data-product-id="${productId}"]`).textContent = subtotal.toLocaleString();
            updateCartTotal();
        }

        function updateCartTotal() {
            let total = 0;
            document.querySelectorAll('.quantity-input').forEach(input => {
                const price = parseFloat(input.dataset.price);
                const quantity = parseInt(input.value);
                total += price * quantity;
            });
            document.getElementById('cart-total').textContent = total.toLocaleString();
            document.getElementById('cart-total-footer').textContent = total.toLocaleString();
        }

        function saveQuantityToServer(productId, quantity) {
            $.ajax({
                url: "{{ route('cart.updateQuantity') }}",
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    product_id: productId,
                    quantity: quantity
                },
                success: function(response) {
                    console.log('Quantity updated');
                },
                error: function(xhr) {
                    alert('Failed to update cart.');
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.plus-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const productId = btn.dataset.productId;
                    const input = document.querySelector(`.quantity-input[data-product-id="${productId}"]`);
                    const minusBtn = document.querySelector(`.minus-btn[data-product-id="${productId}"]`);
                    const maxStock = parseInt(input.dataset.stock);
                    let qty = parseInt(input.value);

                    if (qty < maxStock) {
                        qty++;
                        input.value = qty;
                        updateSubtotal(productId);
                        saveQuantityToServer(productId, qty);
                    }

                    btn.disabled = qty >= maxStock;
                    minusBtn.disabled = qty <= 1;
                });
            });

            document.querySelectorAll('.minus-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const productId = btn.dataset.productId;
                    const input = document.querySelector(`.quantity-input[data-product-id="${productId}"]`);
                    const plusBtn = document.querySelector(`.plus-btn[data-product-id="${productId}"]`);
                    let qty = parseInt(input.value);

                    if (qty > 1) {
                        qty--;
                        input.value = qty;
                        updateSubtotal(productId);
                        saveQuantityToServer(productId, qty);
                    }

                    btn.disabled = qty <= 1;
                    plusBtn.disabled = false;
                });
            });

            document.querySelectorAll('.quantity-input').forEach(input => {
                const productId = input.dataset.productId;
                const plusBtn = document.querySelector(`.plus-btn[data-product-id="${productId}"]`);
                const minusBtn = document.querySelector(`.minus-btn[data-product-id="${productId}"]`);
                const stock = parseInt(input.dataset.stock);
                const qty = parseInt(input.value);

                plusBtn.disabled = qty >= stock;
                minusBtn.disabled = qty <= 1;

                updateSubtotal(productId);
            });
        });
    </script>
</body>

</html>
