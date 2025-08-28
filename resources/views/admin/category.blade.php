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

        .glass-input {
            background-color: rgba(255, 255, 255, 0.05);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .glass-input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .glass-table thead th {
            background-color: rgba(255, 255, 255, 0.08);
        }

        .btn-outline-light:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .text-white {
            color: #fff;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
    </style>
</head>

<body>
    @include('admin.header')

    <div class="d-flex align-items-stretch">
        @include('admin.sidebar')

        <!-- Page Content -->
        <div class="page-content w-100 p-4">
            <div class="container-fluid">

                <!-- Add Category Form -->
                <div class="card glass-card shadow-sm mb-5">
                    <div class="card-header border-0">
                        <h4 class="text-white m-0">Add New Category</h4>
                    </div>
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ url('add_category') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="category_name" class="text-white">Category Name</label>
                                <input type="text" name="category_name" id="category_name"
                                       class="form-control glass-input" placeholder="Enter category name" required>
                            </div>

                            <button type="submit" class="btn btn-outline-light mt-3">Add Category</button>
                        </form>
                    </div>
                </div>

                <!-- Category Table -->
                <div class="card glass-card shadow-sm">
                    <div class="card-header border-0">
                        <h4 class="text-white m-0">All Categories</h4>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-bordered table-hover text-white mb-0 glass-table">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Category Name</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $index => $category)
                                    <tr>
                                        <th scope="row">{{ $index + 1 }}</th>
                                        <td>{{ $category->category_name }}</td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="{{ url('edit_category/' . $category->id) }}"
                                                   class="btn btn-sm btn-primary">Edit</a>

                                                <form action="{{ url('delete_category', $category->id) }}" method="POST"
                                                      onsubmit="return confirm('Are you sure you want to delete this category?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach

                                @if ($data->isEmpty())
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">No categories found.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- JavaScript -->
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
