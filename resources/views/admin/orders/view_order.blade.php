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
        .text-white { color: #fff; }
        .table th, .table td { color: #fff; }
    </style>
</head>
<body>
@include('admin.header')

<div class="d-flex align-items-stretch">
    @include('admin.sidebar')

    <div class="page-content w-100 p-4">
        <div class="container-fluid">
            <div class="card glass-card shadow-sm mb-5">
                <div class="card-header border-0">
                    <h4 class="text-white m-0">Order #{{ $order->id }} Details</h4>
                </div>
                <div class="card-body">

                    <h5 class="text-white">Customer Info</h5>
                    <ul class="text-white">
                        <li><strong>Name:</strong> {{ $order->name }}</li>
                        <li><strong>Phone:</strong> {{ $order->phone }}</li>
                        <li><strong>Address:</strong> {{ $order->rec_address }}</li>
                        <li><strong>Payment:</strong> {{ ucfirst($order->payment_method) }}</li>
                        <li><strong>Total:</strong> Rs {{ number_format($order->grand_total) }}</li>
                        <li><strong>Status:</strong> {{ ucfirst($order->status) }}</li>
                    </ul>

                    <hr class="text-white">

                    <h5 class="text-white">Products Ordered</h5>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>{{ $item->product->title ?? 'Deleted Product' }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>Rs {{ number_format($item->price) }}</td>
                                    <td>Rs {{ number_format($item->price * $item->quantity) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <hr class="text-white">

                    <form action="{{ url('admin/order/update-status/' . $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="text-white" for="status">Update Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-light">Update Status</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('admincss/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('admincss/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('admincss/js/front.js') }}"></script>
</body>
</html>
