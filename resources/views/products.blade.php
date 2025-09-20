<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Products</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

  <!-- Boxicons -->
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

  <!-- CSS -->
  <link rel="stylesheet" href="{{ asset('style.css') }}">

  <!-- Inline Styles for Product Card Layout -->
  <style>
    
    .product-card {
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .product-card img {
      height: 250px;
      object-fit: cover;
    }

    .product-card .card-body {
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .product-card h5 {
      min-height: 48px;
    }
  </style>
</head>

<body class="products">
  <body style="background-image: url('{{ asset('images/wooden2.jpg') }}'); background-size: cover; background-repeat: no-repeat;">


  <!-- Navbar -->
  @include('layouts.navbar')
  
  <!-- Products Section -->
  <section class="products py-5">
    <div class="container">
      <div class="row g-4">
        @foreach($products as $product)
        <div class="col-md-6 col-lg-4 d-flex">
          <div class="card product-card w-100">
            @if($product->image_url)
            <img src="{{ $product->image_url }}" class="card-img-top" alt="{{ $product->name }}">
            @else
            <span class="text-muted">No image</span>
            @endif
            <div class="card-body text-center">
              <h5 class="card-title">{{ $product->name }}</h5>
              <h6 class="card-text">{{ $product->category->name }}</h6>
              <p class="card-text">{{ $product->description }}</p>
              <p class="card-text">LKR {{ $product->price }}</p>
              <a href="#" class="btn btn-warning">Add to cart</a>
            </div>
          </div>
        </div>
        @endforeach

      </div>
    </div>
  </section>

  
 <!--footer-->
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
