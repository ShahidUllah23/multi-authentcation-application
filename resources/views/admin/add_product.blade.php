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

                <!-- Add Product Form -->
                <div class="card glass-card shadow-sm mb-5">
                    <div class="card-header border-0">
                        <h4 class="text-white m-0">Add New Product</h4>
                    </div>
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ url('upload_product') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="title" class="text-white">Product Title</label>
                                <input type="text" name="title" id="title" class="form-control glass-input" required>
                            </div>

                            <div class="form-group mt-3">
                                <label for="description" class="text-white">Description</label>
                                <textarea name="description" id="description" rows="3" class="form-control glass-input" required></textarea>
                            </div>

                            <div class="form-group mt-3">
                                <label for="image" class="text-white">Image</label>
                                <input type="file" name="image" id="image" class="form-control glass-input" required onchange="previewImage(event)">
                                <img id="preview" class="mt-3" style="max-width: 150px; display: none; border-radius: 8px;" />
                            </div>

                            <div class="form-group mt-3">
                                <label for="price" class="text-white">Price</label>
                                <input type="number" name="price" id="price" class="form-control glass-input" required>
                            </div>

                            <div class="form-group mt-3">
                                <label for="category" class="text-white">Category</label>
                                <select name="category" id="category" class="form-control glass-input" required>
                                    <option value="">Select Category</option>
                                    @foreach($category as $cat)
                                        <option value="{{ $cat->category_name }}">{{ $cat->category_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group mt-3">
                                <label for="quantity" class="text-white">Quantity</label>
                                <input type="number" name="quantity" id="quantity" class="form-control glass-input" required>
                            </div>

                            <button type="submit" class="btn btn-outline-light mt-4">Add Product</button>
                        </form>

                        {{-- Show uploaded image after redirect (optional) --}}
                        @if(session('image_path'))
                            <div class="mt-4">
                                <p class="text-white">Uploaded Image:</p>
                                <img src="{{ asset('storage/' . session('image_path')) }}" style="max-width: 150px; border-radius: 10px;" />
                            </div>
                        @endif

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

    <!-- Image preview -->
    <script>
        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function () {
                var output = document.getElementById('preview');
                output.src = reader.result;
                output.style.display = 'block';
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</body>

</html>
