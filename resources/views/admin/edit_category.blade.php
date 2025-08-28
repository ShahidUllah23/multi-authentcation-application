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

        .text-white {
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

                <div class="card glass-card shadow-sm">
                    <div class="card-header border-0">
                        <h4 class="text-white m-0">Edit Category</h4>
                    </div>
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ url('update_category', $category->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="category_name" class="text-white">Category Name</label>
                                <input type="text" name="category_name" id="category_name"
                                    class="form-control glass-input" value="{{ $category->category_name }}" required>
                            </div>

                            <button type="submit" class="btn btn-outline-light mt-3">Update Category</button>
                        </form>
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
