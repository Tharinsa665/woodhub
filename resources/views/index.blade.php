<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>WoodHub - Premium Furniture</title>

  <!-- Bootstrap CSS & Boxicons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: white;
      background-color: #111;
    }

    .bg-slideshow, .bg-slide {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      z-index: -1;
    }

    .bg-slide {
      opacity: 0;
      transition: opacity 1.5s ease-in-out;
    }

    .bg-slide.active {
      opacity: 1;
    }

    .overlay {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background-color: rgba(0, 0, 0, 0.4);
      z-index: -1;
    }

    .welcome-section {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 90vh;
      text-align: center;
      z-index: 1;
      padding: 1rem;
    }

    .btn-explore {
      background-color: #cf8f74;
      border: none;
      padding: 12px 30px;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .btn-explore:hover {
      transform: scale(1.05);
    }

    
  </style>
</head>
<body>

  <!-- Background Slideshow -->
  <div class="bg-slideshow">
    <!-- <div class="bg-slide active" style="background-image: url('{{ asset('images/pic2.jpg') }}');"></div>
    <div class="bg-slide" style="background-image: url('{{ asset('images/pic5.jpg') }}');"></div>
    <div class="bg-slide" style="background-image: url('{{ asset('images/pic1.jpg') }}');"></div> -->
    @forelse($homes as $home)
    @php
        $images = $home->images ?? [];
        if (empty($images) && $home->image_link) {
            $images = [['path' => $home->image_link]];
        }
    @endphp
    
    @foreach(array_slice($images, 0, 5) as $image)
    <div class="bg-slide active" style="background-image: url('{{ asset('storage/' . ($image['path'] ?? $image)) }}');"></div>
    @endforeach
    @empty
    @endforelse
    <div class="overlay"></div>
  </div>

  <!-- Navbar -->
  @include('layouts.navbar')

  <!-- Welcome Section -->
   @foreach($homes as $home)
  <section class="welcome-section">
    <div class="container">
      <h1 class="display-3 fw-bold mb-3">{{ $home-> heading }}</h1>
      <p class="lead mb-4">{{ $home-> sub_heading }}</p>
      <a href="{{ $home-> more_info_link}}" class="btn btn-explore btn-lg">{{ $home-> btn_name}}</a>
    </div>
  </section>
  @endforeach

 <!-- === FOOTER === -->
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

  
  <!-- JS Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/background.js') }}"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      // Update year
      document.getElementById('year').textContent = new Date().getFullYear();

      // Background Slideshow
      const slides = document.querySelectorAll('.bg-slide');
      let current = 0;

      setInterval(() => {
        slides[current].classList.remove('active');
        current = (current + 1) % slides.length;
        slides[current].classList.add('active');
      }, 2000); // every 2 seconds
    });
  </script>
</body>
</html>
