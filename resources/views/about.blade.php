<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About</title>
  

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

  <!-- Boxicons CDN -->
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">


  <!-- External CSS -->
  <link rel="stylesheet" href="{{ asset('style.css') }}">

  <!-- Review Section CSS -->
  <style>
    
    .review-section {
      background-color: #f8f9fa;
      
      padding: 60px 20px;
    }

    .review-container {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
    }

    .review-box {
      background-color: white;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease;
    }

    .review-box:hover {
      transform: translateY(-8px);
    }

    .review-box h3 {
      font-weight: bold;
      margin-bottom: 15px;
      color: brown;
    }

    .review-box p {
      font-size: 16px;
      margin-bottom: 10px;
      color: #333;
    }

    .review-box span {
      display: block;
      font-weight: 500;
      margin-bottom: 10px;
      color: brown;
    }

    .stars i {
      color: #f1c40f;
      font-size: 20px;
      margin-right: 2px;
    }

    @media (max-width: 768px) {
      .review-container {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body>
  
  

  <!-- Navbar -->
  @include('layouts.navbar')

  <!-- About us  -->
   
   <br>
  <h1 style="text-align: center; color: brown;">About Us</h1>
  
  
<br><br>
  <section class="container mb-5">
  <div class="row align-items-center">
    <!-- Left Column: Text -->
    <div class="col-lg-6 mb-4 mb-lg-0">
      <h2 class="mb-4">Inspired by Nature, Built for Living</h2>
      <p>
        Welcome to Woodhub, your trusted destination for stylish, high-quality furniture that transforms your house into a home.
        We specialize in offering timeless designs, modern comfort, and durable craftsmanship to suit every taste and lifestyle.
        Whether you're furnishing a cozy apartment or a spacious home, our curated collections blend elegance with functionality.
        With a passion for excellence and a commitment to customer satisfaction, we strive to make your shopping experience easy,
        enjoyable, and inspiring. Discover furniture that fits your space and your story only at Woodhub.
      </p>
    </div>

    <!-- Right Column: Video -->
    <div class="col-lg-6">
      <video autoplay muted loop playsinline class="w-200 rounded shadow" style="height: 400px; object-fit: cover;">
        <source src="/images/vi3.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    </div>
  </div>
</section>
  

<!-- Why Choose Us Section -->
<h1 style="text-align: center; color: brown;">Why You Choose Us?</h1>

<section class="bg-light p-5 rounded mb-5">
  <div class="row g-4">

    <!-- Fast & Reliable Delivery -->
    <div class="col-md-4">
      <div class="card h-100 border-0 bg-transparent">
        <div class="card-body text-center">
          <i class='bx bx-cart bx-lg mb-3'></i>
          

          <h5>Fast & Reliable Delivery</h5>
          <p>Enjoy hassle-free delivery right to your doorstep. Our team ensures that your furniture arrives on time and in perfect condition, 
            with professional setup if needed.</p>
        </div>
      </div>
    </div>         

    <!-- Craftsmanship You Can Trust -->
    <div class="col-md-4">
      <div class="card h-100 border-0 bg-transparent">
        <div class="card-body text-center">
          <i class='bx bx-cube bx-lg mb-3'></i>
          <h5>Craftsmanship You Can Trust</h5>
          <p>We take pride in offering handcrafted furniture made with premium materials and attention to detail. 
            Every piece is designed to last, combining beauty and durability.</p>
        </div>
      </div>
    </div>

    <!-- Excellent Customer Support -->
    <div class="col-md-4">
      <div class="card h-100 border-0 bg-transparent">
        <div class="card-body text-center">
          <i class='bx bx-support bx-lg mb-3'></i>
          <h5>Excellent Customer Support</h5>
          <p>Our friendly customer service is always ready to assist you before, during, and after your purchase. 
            Your satisfaction is our top priority.</p>
        </div>
      </div>
    </div>
  </div>
</section>


  <!-- Review Section -->
   
  <h1 style="text-align: center; color: brown;">Customer Reviews</h1>
  

  <section class="review-section">
    <div class="review-container">
      <div class="review-box">

        <h3 style="color:black;">Excellent Craftsmanship</h3>
        <p>"Absolutely love the quality of the dining table I bought from WoodHub. Elegant finish and great delivery service!"</p>
        <span>- Yasali Edirimanna, Homagama</span>
        <span class="stars">
          <i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i>
          
        </span>
      </div>

      <div class="review-box">
        <h3 style="color:black;">Perfect Fit!</h3>
        <p>"The custom-made cupboard matched perfectly with my interior. Reliable and affordable!"</p>
        <span>- Maheli Gallage, Wattala</span>
        <span class="stars">
          <i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i>
        </span>
      </div>

      <div class="review-box">
        <h3 style="color:black;">Highly Recommended</h3>
        <p>"WoodHub craftsmanship is outstanding. My new bed is strong and stylish. Highly recommend!"</p>
        <span>- Rashandi Wijendra, Weliweriya</span>
        <span class="stars">
          <i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i>
        </span>
      </div>

      <div class="review-box">
        <h3 style="color:black;">Beautiful Chairs</h3>
        <p>"Received my chairs in perfect condition. Very comfortable and beautifully designed."</p>
        <span>- Hiruni Panditharathne, Kaluthara.</span>
        <span class="stars">
          <i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i>
        </span>
      </div>
    </div>
  </section> 

  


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

  
  

</body>
</html>