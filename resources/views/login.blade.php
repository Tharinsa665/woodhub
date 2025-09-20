<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> 

  <!-- Boxicons -->
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="{{ asset('style.css') }}">

  <style>
    body {
      background-image: url('{{ asset('images/bloor.jpg') }}');
      background-size: cover;
      background-repeat: no-repeat;
    }

    .loginform {
      background-image: url('{{ asset('images/pic11.jpg') }}');
      background-size: cover;
      background-position: center;
      width:800px;
      height: 500px;
      border-radius: 20px;
      overflow: hidden;
      display: flex;
    }

    .loginform-left {
      background-color: rgba(138, 87, 87, 0.9); /* brown shade */
      padding: 40px;
      width: 50%;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .loginform-left h1,
    .loginform-left p,
    .loginform-left label {
      color: black;
    }

    .loginform-right {
      width: 50%;
    }

    .loginform input {
      margin-bottom: 15px;
    }

    .btn-primary {
      background-color: #6a2a2aff;
      border: none;
    }

    .btn-primary:hover {
      background-color: #3d1f1f;
    }

    .signup-link a {
      font-weight: bold;
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  @include('layouts.navbar')
  
<!-- Login Section -->
<section class="login py-5">
  <div class="container">
    <div class="loginform mx-auto">
      <!-- LEFT SIDE (Brown background form) -->
      <div class="loginform-left">
        <form method="POST" action="{{ url('/login') }}">
          @csrf
          <h1><i class="bx bx-user"></i> Log in to your <br>account.</h1>
          <p><b>Login to explore exclusive furniture deals and manage your orders easily.</b></p>

          <label><b>Username:</b></label>
          <input type="text" name="username" class="form-control" required>

          <label><b>Password:</b></label>
          <input type="password" name="password" class="form-control" required>

          <button type="submit" class="btn btn-primary w-100 mt-3">Login</button>

          <div class="signup-link mt-3 text-center">
            <b> Don't have an account? </b>
            <a href="{{ url('/signup') }}" class="text-dark">Sign Up</a>
          </div>
        </form>
      </div>

      <!-- RIGHT SIDE (Just background image, no content) -->
      <div class="loginform-right d-none d-md-block"></div>
    </div>
  </div>
</section>

<!-- footer-->
<footer class="bg-dark text-light py-5">
  <div class="container">
    <div class="row">
      <div class="col-lg-4 mb-4">
        <h5><a class="footer" href="#"><img src="{{ asset('images/Logo.jpg') }}" style="width:40px;" class="rounded-pill" alt="Logo"></a> </i>Woodhub</h5>
        <p>Where Your Dream Home Begins.</p>
        <div class="mt-3">
          <a href="#" class="text-light me-3"><i class="bi bi-facebook fs-5"></i></a>
          <a href="#" class="text-light me-3"><i class="bi bi-instagram fs-5"></i></a>
          <a href="#" class="text-light me-3"><i class="bi bi-twitter fs-5"></i></a>
          <a href="#" class="text-light"><i class="bi bi-pinterest fs-5"></i></a>
        </div>
      </div>
      <div class="col-lg-2 col-md-6 mb-4">
        <h5>Shop</h5>
        <ul class="list-unstyled">
          <li class="mb-2"><a href="{{ url('/products') }}" class="text-light">All Products</a></li>
          <li class="mb-2"><a href ="#" class="text-light">Sale Items</a></li>
        </ul>
      </div>
      <div class="col-lg-2 col-md-6 mb-4">
        <h5>Company</h5>
        <ul class="list-unstyled">
          <li class="mb-2"><a href="{{ url('/about') }}" class="text-light">About Us</a></li>
          <li class="mb-2"><a href="#" class="text-light">Our Story</a></li>
          
          
        </ul>
      </div>
      <div class="col-lg-4 mb-4">
        <h5>Stay Updated</h5>
        <p>Subscribe to our newsletter for the latest products and offers</p>
        
        <p><i class="bi bi-envelope me-2"></i>Woodhub@gmail.com</p>
        <p><i class="bi bi-telephone me-2"></i>+94 77 328 5934</p>
      </div>
    </div>
    <hr class="my-4">
    <div class="row">
      <div class="col-md-6 text-center text-md-start">
        <p>&copy; 2025 Woodhub. All rights reserved.</p>
      </div>
      <div class="col-md-6 text-center text-md-end">
        <a href="#" class="text-light me-3">Privacy Policy</a>
        <a href="#" class="text-light me-3">Terms of Service</a>
        
      </div>
    </div>
  </div>
</footer> 

  
</body>
</html>