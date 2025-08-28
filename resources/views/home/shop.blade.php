<section class="shop_section layout_padding">
    <div class="container">
        <div class="heading_container heading_center">
            <h2>Latest Products</h2>
        </div>

        <!-- Flash Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            @foreach ($products as $product)
                <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
                    <div class="box h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="img-box text-center">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="" class="img-fluid" style="max-height: 180px; object-fit: contain;">
                            </div>

                            <div class="detail-box text-center mt-3">
                                <h6>{{ $product->title }}</h6>
                                <h6>RS: <span>{{ $product->price }}</span></h6>
                            </div>

                            <div class="new">
                                <span>New</span>
                            </div>
                        </div>

                        <div class="text-center mt-3">
                            <a class="btn btn-danger me-2" href="{{ url('product', $product->id) }}">Details</a>

                            @php
                                $alreadyInCart = false;
                                if (Auth::check()) {
                                    $alreadyInCart = \App\Models\Cart::where('user_id', Auth::id())
                                        ->where('product_id', $product->id)
                                        ->exists();
                                }
                            @endphp

                            @if ($alreadyInCart)
                                <button class="btn btn-secondary" disabled>Added to Cart</button>
                            @else
                                <a class="btn btn-primary" href="{{ url('add_cart', $product->id) }}">Add To Cart</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
