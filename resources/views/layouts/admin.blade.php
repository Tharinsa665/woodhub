<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title','Admin Dashboard')</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Boxicons -->
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
  @stack('styles')
</head>
<body>

  <!-- Sidebar -->
  @include('layouts.sidebar')

  <!-- Main Content -->
  <div class="main-content">
    <!-- Top Navbar -->
     @auth
    <div class="top-navbar mb-4 d-flex justify-content-between align-items-center">
      <div class="d-flex align-items-center">
      </div>
      <div class="dropdown">
        <a class="d-flex align-items-center text-decoration-none" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          @if(Auth::user()->roles->count() > 0)
           <span class="text-dark me-2">{{ Auth::user()->getRoleNames()->first() }}</span>
          @endif
          <i class='bx bx-user-circle fs-4 me-2'></i>
          <span>{{ Auth::user()->name }}</span>
          <i class='bx bx-chevron-down ms-1'></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li>
            <a class="dropdown-item text-danger" href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
               <i class='bx bx-log-out me-2'></i>Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
              @csrf
            </form>
          </li>
        </ul>
      </div>
    </div>
    @endauth

    @yield('content')
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <!-- Custom JS -->
  <script src="{{ asset('admin/js/script.js') }}"></script>
  @stack('scripts')
</body>
</html>
