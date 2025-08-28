<!DOCTYPE html>
<html lang="en">

<head>
    @include('home.css')
    <title>My Orders</title>
    <style>
        .order-card {
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            border: 1px solid #eee;
            transition: 0.3s ease;
        }

        .order-card:hover {
            transform: scale(1.01);
        }

        .order-status {
            text-transform: capitalize;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.9rem;
        }

        .order-status.pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .order-status.completed {
            background-color: #d4edda;
            color: #155724;
        }

        .order-status.cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }

        .order-status.processing {
            background-color: #cce5ff;
            color: #004085;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }
    </style>
</head>

<body>
    <div class="hero_area">
        @include('home.header')
    </div>

    <section class="py-5">
        <div class="container">
            <h2 class="mb-4 fw-bold text-center">My Orders</h2>

            @if ($orders->isEmpty())
                <div class="alert alert-warning text-center">
                    You haven't placed any orders yet.
                </div>
            @else
                @foreach ($orders as $order)
                    <div class="bg-white p-4 mb-4 order-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="fw-bold mb-1">Order #{{ $order->id }}</h5>
                                <small class="text-muted">Placed on {{ $order->created_at->format('d M, Y') }}</small>
                            </div>
                            <span class="order-status {{ strtolower($order->status) }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6"><strong>Customer Name:</strong> {{ $order->name ?? 'N/A' }}</div>
                            <div class="col-md-6"><strong>Phone:</strong> {{ $order->phone ?? 'N/A' }}</div>
                            <div class="col-md-6"><strong>Payment Method:</strong>
                                {{ $order->payment_method == 'cod' ? 'Cash on Delivery' : 'Online Payment' }}
                            </div>
                            <div class="col-md-6"><strong>Total:</strong> Rs {{ number_format($order->grand_total, 2) }}
                            </div>
                            <div class="col-12"><strong>Shipping Address:</strong> {{ $order->rec_address ?? 'N/A' }}
                            </div>
                        </div>

                        {{-- Show form if any info is missing --}}
                        @if (!$order->name || !$order->phone || !$order->rec_address)
                            <form action="{{ route('order.updateInfo', $order->id) }}" method="POST" class="mb-3">
                                @csrf
                                @method('PUT')
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Name</label>
                                        <input type="text" name="name" value="{{ old('name', $order->name) }}"
                                            class="form-control" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Phone</label>
                                        <input type="text" name="phone" value="{{ old('phone', $order->phone) }}"
                                            class="form-control" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Address</label>
                                        <input type="text" name="rec_address"
                                            value="{{ old('rec_address', $order->rec_address) }}" class="form-control"
                                            required>
                                    </div>
                                </div>
                                <div class="mt-3 text-end">
                                    <button type="submit" class="btn btn-sm btn-success">Update Info</button>
                                </div>
                            </form>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Price</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->orderItems as $item)
                                        <tr>
                                            <td>{{ $item->product->title ?? $item->product_name }}
                                            </td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>Rs {{ number_format($item->price, 2) }}</td>
                                            <td>Rs {{ number_format($item->total, 2) }}</td>
                                        </tr>
                                    @endforeach
                                    <tr class="fw-bold">
                                        <td colspan="3" class="text-end">Grand Total</td>
                                        <td>Rs {{ number_format($order->grand_total, 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </section>

    @include('home.info')

    <script src="{{ asset('js/jquery-3.4.1.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.js') }}"></script>
</body>

</html>
