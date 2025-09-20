<div class="sidebar">
  <a href="{{ url('/') }}">
    <img src="{{ asset('images/Logo.jpg') }}" alt="Logo" style="width:50px;" class="rounded-pill">
    <h4 class="text-white mt-4 px-3">WoodHub</h4>
  </a>
  <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
    <i class='bx bxs-dashboard'></i> <span>Dashboard</span>
  </a>
  <a href="{{ route('admin.categories.index') }}" 
   class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
    <i class='bx bx-category'></i>
    <span>Categories</span>
  </a>
  <a href="{{ route('admin.products.index') }}" 
   class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
    <i class='bx bx-package'></i>
    <span>Products</span>
  </a>
  <a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders') ? 'active' : '' }}">
    <i class='bx bx-cart'></i> <span>Orders</span>
  </a>
  <a href="{{ route('admin.homes') }}" class="{{ request()->routeIs('admin.homes') ? 'active' : '' }}">
    <i class='bx bx-cog'></i> <span>Home Settings</span>
  </a>
  <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">
    <i class='bx bx-user'></i> <span>Users</span>
  </a>
  <a href="{{ route('admin.roles') }}" class="{{ request()->routeIs('admin.roles') ? 'active' : '' }}">
    <i class='bx  bx-user-check'  ></i> <span>Roles</span>
  </a>
  <div class="mx-5 mt-5 mb-4">
    <form method="POST" action="{{ route('logout') }}">
      @csrf
        <button type="submit" class="btn btn-danger d-flex align-items-center rounded-pill px-4 py-2 mx-auto mt-3">
          <i class='bx bx-log-out me-2'></i> <span>Logout</span>
      </button>
    </form>
  </div>
  
</div>
 