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

        .table thead th {
            color: #fff;
            background-color: #333;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }
    </style>
</head>

<body>
    @include('admin.header')

    <div class="d-flex align-items-stretch">
        @include('admin.sidebar')

        <div class="page-content w-100 p-4">
            <div class="container-fluid">
                <!-- View Products -->
                <div class="card glass-card shadow-sm mb-5">
                    <div class="card-header border-0 d-flex justify-content-between align-items-center">
                        <h4 class="text-white m-0">View Products</h4>
                        <a href="{{ url('add_product') }}" class="btn btn-outline-light btn-sm">+ Add Product</a>
                    </div>

                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <!-- Search Form -->
                        <form method="GET" action="{{ url('view_product') }}" class="mb-3 d-flex justify-content-end">
                            <input type="text" name="search" class="form-control me-2 w-auto"
                                placeholder="Search by title or category" value="{{ request('search') }}">
                            <button type="submit" class="btn btn-outline-light">Search</button>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-hover table-bordered text-white">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Price</th>
                                        <th>Category</th>
                                        <th>Quantity</th>
                                        <th>Image</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($products as $index => $product)
                                        <tr>
                                            <td>{{ $products->firstItem() + $index }}</td>
                                            <td>{{ $product->title }}</td>
                                            <td>Rs. {{ number_format($product->price) }}</td>
                                            <td>{{ $product->category }}</td>
                                            <td>{{ $product->quantity }}</td>
                                            <td>
                                                <img src="{{ asset('storage/' . $product->image) }}" alt="Product Image"
                                                    width="70" class="rounded">
                                            </td>
                                            <td>
                                                <a href="{{ url('edit_product/' . $product->id) }}"
                                                    class="btn btn-sm btn-primary mb-1">Edit</a>
                                                <form action="{{ url('delete_product/' . $product->id) }}" method="POST"
                                                    style="display:inline-block;"
                                                    onsubmit="return confirm('Are you sure to delete this product?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-white">No products found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-center">
                                {{ $products->appends(['search' => request('search')])->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="{{ asset('admincss/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('admincss/vendor/popper.js/umd/popper.min.js') }}"></script>
    <script src="{{ asset('admincss/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('admincss/vendor/jquery.cookie/jquery.cookie.js') }}"></script>
    <script src="{{ asset('admincss/vendor/chart.js/Chart.min.js') }}"></script>
    <script src="{{ asset('admincss/vendor/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('admincss/js/charts-home.js') }}"></script>
    <script src="{{ asset('admincss/js/front.js') }}"></script>
</body>

</html>
