<!DOCTYPE html>
<html lang="en">

<head>
    @include('admin.css')
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
        }

        .text-white {
            color: #fff;
        }

        .table th,
        .table td {
            color: #fff;
        }
    </style>
</head>

<body>
    @include('admin.header')

    <div class="d-flex align-items-stretch">
        @include('admin.sidebar')

        <div class="page-content w-100 p-4">
            <div class="container-fluid">

                <div class="card glass-card shadow-sm mb-4">
                    <div class="card-header border-0">
                        <h4 class="text-white m-0">Order Details - #{{ $order->id }}</h4>
                    </div>
                    <div class="card-body">

                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <div class="mb-4">
                            <h5 class="text-white">Customer Info</h5>
                            <p class="text-white mb-1"><strong>Name:</strong> {{ $order->name ?? 'N/A' }}</p>
                            <p class="text-white mb-1"><strong>Phone:</strong> {{ $order->phone ?? 'N/A' }}</p>
                            <p class="text-white"><strong>Address:</strong> {{ $order->rec_address ?? 'N/A' }}</p>
                        </div>

                        <div class="mb-4">
                            <h5 class="text-white">Order Info</h5>
                            <p class="text-white mb-1"><strong>Payment Method:</strong> {{ ucfirst($order->payment_method) }}</p>
                            <p class="text-white mb-1"><strong>Status:</strong> 
                                <span class="badge bg-info text-dark">{{ ucfirst($order->status) }}</span>
                            </p>
                            <p class="text-white"><strong>Grand Total:</strong> Rs {{ number_format($order->grand_total) }}</p>
                        </div>

                        {{-- Update Status Form --}}
                        <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="mb-4">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label class="text-white"><strong>Update Order Status</strong></label>
                                <select name="status" class="form-control w-50">
                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                    <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success mt-2">Update Status</button>
                        </form>

                        <div class="table-responsive">
                            <h5 class="text-white mb-3">Ordered Products</h5>
                            <table class="table table-bordered table-hover table-striped">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($order->items as $item)
                                        <tr>
                                            <td>{{ $item->product->title ?? 'N/A' }}</td>
                                            <td>Rs {{ number_format($item->price) }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>Rs {{ number_format($item->price * $item->quantity) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-white">No products in this order.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-light">Back to Orders</a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('admincss/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('admincss/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('admincss/js/front.js') }}"></script>
</body>

</html>
