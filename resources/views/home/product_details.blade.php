<!DOCTYPE html>
<html lang="en">

<head>
    @include('home.css')
    <title>{{ $product->title }} - Product Details</title>
    <style>
        .product-image-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            background: #fff;
        }

        .product-image-wrapper img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            transition: transform 0.4s ease;
            border-radius: 12px;
        }

        .product-image-wrapper:hover img {
            transform: scale(1.05);
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quantity-control input {
            text-align: center;
            width: 60px;
        }
    </style>
</head>

<body>
    <div class="hero_area">
        @include('home.header')
    </div>

    <!-- Product Detail Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-4">
                <!-- Product Image -->
                <div class="col-lg-6">
                    <div class="product-image-wrapper shadow-sm p-3">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}">
                    </div>
                </div>

                <!-- Product Info -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm p-4">
                        <h2 class="fw-bold mb-3">{{ $product->title }}</h2>

                        <!-- Category Badge -->
                        @if ($product->category)
                            <span class="badge bg-primary mb-3">{{ $product->category }}</span>
                        @endif

                        <!-- Stock Badge -->
                        <div class="mb-3">
                            @if ($product->quantity > 0)
                                <span class="badge bg-success">In Stock ({{ $product->quantity }})</span>
                            @else
                                <span class="badge bg-danger">Out of Stock</span>
                            @endif
                        </div>

                        <!-- Price -->
                        <h4 class="text-primary mb-4">Rs {{ number_format($product->price) }}</h4>

                        <!-- Description -->
                        <p class="text-muted mb-4">
                            {{ $product->description }}
                        </p>

                        <!-- Quantity & Button -->
                        @if ($product->quantity > 0)
                            <form method="POST" action="">
                                @csrf
                                <label class="form-label">Quantity</label>
                                <div class="quantity-control mb-3">
                                    <button type="button" class="btn btn-outline-dark" id="decreaseBtn">−</button>
                                    <input type="number" name="quantity" id="quantity" class="form-control"
                                        min="1" max="{{ $product->quantity }}" value="1" readonly>
                                    <button type="button" class="btn btn-outline-dark" id="increaseBtn">+</button>
                                </div>

                                <a href="{{ url('add_cart', $product->id)}}" type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-cart-plus me-1"></i> Add to Cart
                                </a>
                            </form>
                        @else
                            <button class="btn btn-secondary w-100" disabled>Out of Stock</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('home.info')

    <!-- JS -->
    <script src="{{ asset('js/jquery-3.4.1.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const decreaseBtn = document.getElementById('decreaseBtn');
            const increaseBtn = document.getElementById('increaseBtn');
            const quantityInput = document.getElementById('quantity');
            const maxQty = parseInt(quantityInput.getAttribute('max'));

            decreaseBtn.addEventListener('click', function () {
                let qty = parseInt(quantityInput.value);
                if (qty > 1) {
                    quantityInput.value = qty - 1;
                }
            });

            increaseBtn.addEventListener('click', function () {
                let qty = parseInt(quantityInput.value);
                if (qty < maxQty) {
                    quantityInput.value = qty + 1;
                }
            });
        });
    </script>
</body>

</html>
