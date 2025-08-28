<header class="header_section">
    <nav class="navbar navbar-expand-lg custom_nav-container ">
        <a class="navbar-brand" href="{{ url('/') }}">
            <span>Giftos</span>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class=""></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav">
                <li class="nav-item active">
                    <a class="nav-link" href="{{ url('/') }}">Home <span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/shop') }}">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/why') }}">Why Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/testimonial') }}">Testimonial</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/contact') }}">Contact Us</a>
                </li>
            </ul>

            <div class="user_option">
                @if (Route::has('login'))
                    @auth
                        {{-- Cart link --}}
                        <a href="{{ url('mycart') }}">
                            <i class="fa fa-shopping-bag" aria-hidden="true"></i>
                            {{ $count ?? 0 }}
                        </a>

                        {{-- My Orders link (if user has orders) --}}
                        @php
                            $userOrdersCount = \App\Models\Order::where('user_id', Auth::id())->count();
                        @endphp
                        @if ($userOrdersCount > 0)
                            <a href="{{ route('orders.vieworder') }}">
                                <i class="fa fa-truck" aria-hidden="true"></i>
                                <span>My Orders</span>
                            </a>
                        @endif

                        {{-- Search button --}}
                        <form class="form-inline">
                            <button class="btn nav_search-btn" type="submit">
                                <i class="fa fa-search" aria-hidden="true"></i>
                            </button>
                        </form>

                        {{-- Logout --}}
                        <form method="POST" action="{{ route('logout') }}" style="padding: 15px">
                            @csrf
                            <button type="submit" class="btn btn-link text-dark p-0 m-0"
                                style="background-color: transparent; text-decoration: none;">
                                <i class="fa fa-sign-out" aria-hidden="true"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    @else
                        {{-- Login/Register --}}
                        <a href="{{ url('/login') }}">
                            <i class="fa fa-user" aria-hidden="true"></i>
                            <span>Login</span>
                        </a>
                        <a href="{{ url('/register') }}">
                            <i class="fa fa-vcard" aria-hidden="true"></i>
                            <span>Register</span>
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>
</header>
