<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('/') }}"><img src="{{ asset('images/Logo.jpg') }}" alt="Logo" style="width:70px;" class="rounded-pill"></a>
        <a class="navbar-brand" href="{{ url('/') }}">WoodHub</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/products') }}">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/about') }}">About</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/contactus') }}">Contact Us</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/cart') }}"><i class='bx bx-cart'></i></a></li>
                
                @auth
                <!-- Show when user is logged in -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end bg-dark" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item bg-dark text-light" href="{{ route('dashboard') }}"><i class="fas fa-user me-2"></i>Dashboard</a></li>
                        <li><a class="dropdown-item bg-dark text-light" href="/profile"><i class="fas fa-user me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item bg-dark text-light" href=""><i class="fas fa-shopping-bag me-2"></i>Orders</a></li>
                        <li><hr class="dropdown-divider bg-light"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item bg-danger text-light"><i class="fas fa-sign-out-alt me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
                @else
                <!-- Show when user is not logged in -->
                <li class="nav-item"><a href="{{ url('/login')}}" class="btn btn-outline-light btn-sm ms-2">Login</a></li>
                <li class="nav-item"><a href="{{ url('/register') }}" class="btn btn-outline-light btn-sm ms-2">Register</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>