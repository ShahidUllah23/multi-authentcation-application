<!DOCTYPE html>
<html lang="en">

<head>
    @include('home.css')
    <title>Checkout</title>
    <style>
        .checkout-form {
            max-width: 700px;
            margin: auto;
            background: #f8f9fa;
            border-radius: 12px;
            padding: 2rem;
        }

        .form-group label {
            font-weight: 600;
        }

        .order-summary {
            background: white;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
        }

        .order-summary table {
            width: 100%;
        }

        .order-summary th,
        .order-summary td {
            padding: 8px;
            text-align: left;
        }

        .order-summary th {
            font-weight: 600;
        }

        .total-row {
            border-top: 2px solid #dee2e6;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="hero_area">
        @include('home.header')
    </div>

    <section class="py-5">
        <div class="container">
            <h3 class="mb-4 fw-bold text-center">Checkout</h3>

            <div class="checkout-form shadow">
                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf

                    {{-- Order Summary --}}
                    <div class="order-summary mb-4">
                        <h5 class="mb-3">Your Order</h5>
                        <table>
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $grandTotal = 0; @endphp
                                @foreach ($cartItems as $index => $item)
                                    @php
                                        $product = $item->product;
                                        $subtotal = $product->price * $item->quantity;
                                        $grandTotal += $subtotal;
                                    @endphp
                                    <tr>
                                        <td>{{ $product->title }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>Rs {{ number_format($product->price) }}</td>
                                        <td>Rs {{ number_format($subtotal) }}</td>
                                    </tr>

                                    {{-- Fixed: Hidden inputs with numeric index --}}
                                    <input type="hidden" name="products[{{ $index }}][product_id]" value="{{ $product->id }}">
                                    <input type="hidden" name="products[{{ $index }}][quantity]" value="{{ $item->quantity }}">
                                @endforeach
                                <tr class="total-row">
                                    <td colspan="3">Total</td>
                                    <td>Rs {{ number_format($grandTotal) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Name --}}
                    <div class="form-group mb-3">
                        <label for="name">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" >
                    </div>

                    {{-- Phone --}}
                    <div class="form-group mb-3">
                        <label for="phone">Phone Number</label>
                        <input type="text" class="form-control" id="phone" name="phone" >
                    </div>

                    {{-- Address --}}
                    <div class="form-group mb-3">
                        <label for="rec_address">Delivery Address</label>
                        <textarea class="form-control" id="rec_address" name="rec_address" rows="3"></textarea>
                    </div>

                    {{-- Payment Method --}}
                    <div class="form-group mb-4">
                        <label for="payment_method">Payment Method</label>
                        <select name="payment_method" id="payment_method" class="form-control">
                            <option value="cod">Cash on Delivery</option>
                            <option value="online">Online Payment</option>
                        </select>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="btn btn-primary w-100">Place Order</button>
                </form>
            </div>
        </div>
    </section>

    @include('home.info')

    <script src="{{ asset('js/jquery-3.4.1.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.js') }}"></script>
</body>

</html>
